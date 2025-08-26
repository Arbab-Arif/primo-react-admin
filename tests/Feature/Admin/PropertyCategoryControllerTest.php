<?php

namespace Tests\Feature\Admin;

use App\Models\PropertyCategory;
use App\Models\User;
use Database\Seeders\PropertyCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class PropertyCategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
    }

    public function test_index_page_displays_property_categories_with_pagination()
    {
        $this->seed(PropertyCategorySeeder::class);
        
        $response = $this->actingAs($this->user)->get(route('admin.property-categories.index'));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/PropertyCategories/Index')
                    ->has('propertyCategories')
                    ->has('propertyCategories.data')
                    ->where('propertyCategories.total', 32)
                    ->where('propertyCategories.per_page', 10)
            );
    }

    public function test_index_page_shows_property_categories_in_correct_order()
    {
        PropertyCategory::create([
            'name' => 'Commercial',
            'slug' => 'commercial',
            'icon' => 'building',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.property-categories.index'));

        $response->assertInertia(fn (AssertableInertia $page) =>
            $page->where('propertyCategories.data.0.slug', 'residential')
                 ->where('propertyCategories.data.1.slug', 'commercial')
        );
    }

    public function test_create_page_displays_form()
    {
        $response = $this->actingAs($this->user)->get(route('admin.property-categories.create'));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/PropertyCategories/Create')
            );
    }

    public function test_store_creates_new_property_category_successfully()
    {
        $propertyCategoryData = [
            'name' => 'Industrial',
            'slug' => 'industrial',
            'icon' => 'factory',
            'sort_order' => 2,
            'is_active' => true,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('admin.property-categories.store'), $propertyCategoryData);

        $response->assertRedirect(route('admin.property-categories.index'))
            ->assertSessionHas('success', 'Property category created successfully.');

        $this->assertDatabaseHas('property_categories', [
            'name' => 'Industrial',
            'slug' => 'industrial',
            'icon' => 'factory',
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }

    public function test_store_validates_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('admin.property-categories.store'), []);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_store_validates_unique_name()
    {
        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('admin.property-categories.store'), [
                'name' => 'Residential',
                'slug' => 'residential-2',
                'icon' => 'home',
                'sort_order' => 1,
                'is_active' => true,
            ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_store_validates_unique_slug()
    {
        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('admin.property-categories.store'), [
                'name' => 'Residential Properties',
                'slug' => 'residential',
                'icon' => 'home',
                'sort_order' => 1,
                'is_active' => true,
            ]);

        $response->assertSessionHasErrors(['slug']);
    }

    public function test_show_displays_property_category_details()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.property-categories.show', $propertyCategory));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/PropertyCategories/Show')
                    ->where('propertyCategory.name', 'Residential')
                    ->where('propertyCategory.slug', 'residential')
                    ->where('propertyCategory.icon', 'home')
                    ->where('propertyCategory.is_active', true)
            );
    }

    public function test_edit_displays_property_category_form()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.property-categories.edit', $propertyCategory));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/PropertyCategories/Edit')
                    ->where('propertyCategory.name', 'Residential')
                    ->where('propertyCategory.slug', 'residential')
            );
    }

    public function test_update_modifies_property_category_successfully()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $updatedData = [
            'name' => 'Residential Properties',
            'slug' => 'residential-properties',
            'icon' => 'home-heart',
            'sort_order' => 1,
            'is_active' => false,
        ];

        $response = $this->actingAs($this->user)
            ->put(route('admin.property-categories.update', $propertyCategory), $updatedData);

        $response->assertRedirect(route('admin.property-categories.index'))
            ->assertSessionHas('success', 'Property category updated successfully.');

        $this->assertDatabaseHas('property_categories', [
            'id' => $propertyCategory->id,
            'name' => 'Residential Properties',
            'slug' => 'residential-properties',
            'icon' => 'home-heart',
            'sort_order' => 1,
            'is_active' => false,
        ]);
    }

    public function test_destroy_deletes_property_category()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('admin.property-categories.destroy', $propertyCategory));

        $response->assertRedirect(route('admin.property-categories.index'))
            ->assertSessionHas('success', 'Property category deleted successfully.');

        $this->assertDatabaseMissing('property_categories', [
            'id' => $propertyCategory->id,
        ]);
    }

    public function test_export_generates_csv_file()
    {
        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.property-categories.export'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/csv')
            ->assertHeaderContains('Content-Disposition', 'attachment; filename="property_categories_');
    }

    public function test_import_processes_csv_file()
    {
        $csvContent = "Name,Slug,Icon,Sort Order,Is Active\n";
        $csvContent .= "Residential,residential,home,0,Yes\n";
        $csvContent .= "Commercial,commercial,building,1,Yes\n";

        $tempFile = tmpfile();
        fwrite($tempFile, $csvContent);
        $tempPath = stream_get_meta_data($tempFile)['uri'];

        $uploadedFile = new \Illuminate\Http\UploadedFile(
            $tempPath,
            'property_categories.csv',
            'text/csv',
            null,
            true
        );

        $response = $this->actingAs($this->user)
            ->post(route('admin.property-categories.import'), [
                'file' => $uploadedFile
            ]);

        $response->assertRedirect(route('admin.property-categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('property_categories', [
            'name' => 'Residential',
            'slug' => 'residential',
        ]);

        $this->assertDatabaseHas('property_categories', [
            'name' => 'Commercial',
            'slug' => 'commercial',
        ]);

        fclose($tempFile);
    }

    public function test_search_filters_property_categories()
    {
        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        PropertyCategory::create([
            'name' => 'Commercial',
            'slug' => 'commercial',
            'icon' => 'building',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.property-categories.index', ['search' => 'Residential']));

        $response->assertInertia(fn (AssertableInertia $page) =>
            $page->where('propertyCategories.total', 1)
                 ->where('propertyCategories.data.0.name', 'Residential')
        );
    }

    public function test_sorting_works_correctly()
    {
        PropertyCategory::create([
            'name' => 'Commercial',
            'slug' => 'commercial',
            'icon' => 'building',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.property-categories.index', [
                'sort' => 'name',
                'direction' => 'desc'
            ]));

        $response->assertInertia(fn (AssertableInertia $page) =>
            $page->where('propertyCategories.data.0.name', 'Residential')
                 ->where('propertyCategories.data.1.name', 'Commercial')
        );
    }

    public function test_unauthenticated_user_cannot_access_admin_routes()
    {
        $response = $this->get(route('admin.property-categories.index'));
        $response->assertRedirect(route('login'));
    }
}