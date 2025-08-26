<?php

namespace Tests\Feature\Admin;

use App\Enums\Direction;
use App\Models\Language;
use App\Models\User;
use Database\Seeders\LanguageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class LanguageControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
    }

    public function test_index_page_displays_languages_with_pagination()
    {
        $this->seed(LanguageSeeder::class);
        
        $response = $this->actingAs($this->user)->get(route('admin.languages.index'));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/Languages/Index')
                    ->has('languages')
                    ->has('languages.data')
                    ->has('directions')
                    ->where('languages.total', 12)
                    ->where('languages.per_page', 10)
            );
    }

    public function test_index_page_shows_languages_in_correct_order()
    {
        Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.languages.index'));

        $response->assertInertia(fn (AssertableInertia $page) =>
            $page->where('languages.data.0.code', 'en')
                 ->where('languages.data.1.code', 'fr')
        );
    }

    public function test_create_page_displays_form_with_directions()
    {
        $response = $this->actingAs($this->user)->get(route('admin.languages.create'));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/Languages/Create')
                    ->has('directions')
                    ->has('directions.0.value')
                    ->has('directions.0.label')
            );
    }

    public function test_store_creates_new_language_successfully()
    {
        $languageData = [
            'code' => 'es',
            'name' => 'Spanish',
            'native_name' => 'Español',
            'direction' => Direction::LTR->value,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('admin.languages.store'), $languageData);

        $response->assertRedirect(route('admin.languages.index'))
            ->assertSessionHas('success', 'Language created successfully.');

        $this->assertDatabaseHas('languages', [
            'code' => 'es',
            'name' => 'Spanish',
            'native_name' => 'Español',
        ]);
    }

    public function test_store_validates_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('admin.languages.store'), []);

        $response->assertSessionHasErrors([
            'code', 'name', 'native_name', 'direction'
        ]);
    }

    public function test_store_validates_unique_code()
    {
        Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $languageData = [
            'code' => 'en',
            'name' => 'English US',
            'native_name' => 'English US',
            'direction' => Direction::LTR->value,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('admin.languages.store'), $languageData);

        $response->assertSessionHasErrors(['code']);
    }

    public function test_store_validates_code_format()
    {
        $languageData = [
            'code' => 'invalid-code',
            'name' => 'Invalid',
            'native_name' => 'Invalid',
            'direction' => Direction::LTR->value,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('admin.languages.store'), $languageData);

        $response->assertSessionHasErrors(['code']);
    }

    public function test_show_displays_language_details()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.languages.show', $language));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/Languages/Show')
                    ->has('language')
                    ->where('language.code', 'fr')
                    ->where('language.name', 'French')
            );
    }

    public function test_edit_displays_form_with_language_data()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.languages.edit', $language));

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) =>
                $page->component('Admin/Languages/Edit')
                    ->has('language')
                    ->has('directions')
                    ->where('language.code', 'fr')
            );
    }

    public function test_update_modifies_language_successfully()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $updateData = [
            'code' => 'fr',
            'name' => 'French Updated',
            'native_name' => 'Français Mis à Jour',
            'direction' => Direction::LTR->value,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 2,
        ];

        $response = $this->actingAs($this->user)
            ->put(route('admin.languages.update', $language), $updateData);

        $response->assertRedirect(route('admin.languages.index'))
            ->assertSessionHas('success', 'Language updated successfully.');

        $this->assertDatabaseHas('languages', [
            'id' => $language->id,
            'name' => 'French Updated',
            'native_name' => 'Français Mis à Jour',
            'sort_order' => 2,
        ]);
    }

    public function test_update_can_toggle_active_status()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('admin.languages.update', $language), [
                'is_active' => false
            ]);

        $response->assertRedirect(route('admin.languages.index'));

        $this->assertDatabaseHas('languages', [
            'id' => $language->id,
            'is_active' => false,
        ]);
    }

    public function test_update_can_toggle_default_status()
    {
        $defaultLanguage = Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $newDefaultLanguage = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('admin.languages.update', $newDefaultLanguage), [
                'is_default' => true
            ]);

        $response->assertRedirect(route('admin.languages.index'));

        $this->assertDatabaseHas('languages', [
            'id' => $newDefaultLanguage->id,
            'is_default' => true,
        ]);

        $this->assertDatabaseHas('languages', [
            'id' => $defaultLanguage->id,
            'is_default' => false,
        ]);
    }

    public function test_update_prevents_deactivating_default_language()
    {
        $language = Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('admin.languages.update', $language), [
                'is_active' => false
            ]);

        $response->assertRedirect(route('admin.languages.index'))
            ->assertSessionHas('error', 'Cannot deactivate the default language.');

        $this->assertDatabaseHas('languages', [
            'id' => $language->id,
            'is_active' => true,
        ]);
    }

    public function test_update_prevents_removing_default_status_from_default_language()
    {
        $language = Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $updateData = [
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR->value,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];

        $response = $this->actingAs($this->user)
            ->put(route('admin.languages.update', $language), $updateData);

        $response->assertRedirect(route('admin.languages.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('languages', [
            'id' => $language->id,
            'is_default' => true,
        ]);
    }

    public function test_destroy_deletes_language_successfully()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('admin.languages.destroy', $language));

        $response->assertRedirect(route('admin.languages.index'))
            ->assertSessionHas('success', 'Language deleted successfully.');

        $this->assertDatabaseMissing('languages', [
            'id' => $language->id,
        ]);
    }

    public function test_destroy_prevents_deleting_default_language()
    {
        $language = Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('admin.languages.destroy', $language));

        $response->assertRedirect(route('admin.languages.index'))
            ->assertSessionHas('error', 'Cannot delete the default language.');

        $this->assertDatabaseHas('languages', [
            'id' => $language->id,
        ]);
    }

    public function test_guest_cannot_access_language_routes()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('admin.languages.index'))->assertRedirect();
        $this->get(route('admin.languages.create'))->assertRedirect();
        $this->post(route('admin.languages.store'), [])->assertRedirect();
        $this->get(route('admin.languages.show', $language))->assertRedirect();
        $this->get(route('admin.languages.edit', $language))->assertRedirect();
        $this->put(route('admin.languages.update', $language), [])->assertRedirect();
        $this->delete(route('admin.languages.destroy', $language))->assertRedirect();
    }

    public function test_language_resource_returns_correct_structure()
    {
        $language = Language::create([
            'code' => 'ar',
            'name' => 'Arabic',
            'native_name' => 'العربية',
            'direction' => Direction::RTL,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('admin.languages.show', $language));

        $response->assertInertia(fn (AssertableInertia $page) =>
            $page->has('language.id')
                 ->has('language.code')
                 ->has('language.name')
                 ->has('language.native_name')
                 ->has('language.display_name')
                 ->has('language.direction.value')
                 ->has('language.direction.label')
                 ->has('language.is_default')
                 ->has('language.is_active')
                 ->has('language.sort_order')
                 ->has('language.created_at')
                 ->has('language.updated_at')
                 ->where('language.direction.value', 'rtl')
                 ->where('language.direction.label', 'Right to Left')
        );
    }
}