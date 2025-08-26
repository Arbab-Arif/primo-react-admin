<?php

namespace Tests\Unit;

use App\Models\PropertyCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_category_can_be_created_with_valid_data()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->assertInstanceOf(PropertyCategory::class, $propertyCategory);
        $this->assertEquals('Residential', $propertyCategory->name);
        $this->assertEquals('residential', $propertyCategory->slug);
        $this->assertEquals('home', $propertyCategory->icon);
        $this->assertEquals(0, $propertyCategory->sort_order);
        $this->assertTrue($propertyCategory->is_active);
    }

    public function test_property_category_casts_boolean_fields()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Commercial',
            'slug' => 'commercial',
            'icon' => 'building',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $this->assertIsBool($propertyCategory->is_active);
        $this->assertTrue($propertyCategory->is_active);
    }

    public function test_property_category_casts_sort_order_to_integer()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Industrial',
            'slug' => 'industrial',
            'icon' => 'factory',
            'sort_order' => '2',
            'is_active' => true,
        ]);

        $this->assertIsInt($propertyCategory->sort_order);
        $this->assertEquals(2, $propertyCategory->sort_order);
    }

    public function test_active_scope_returns_only_active_categories()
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
            'is_active' => false,
        ]);

        $activeCategories = PropertyCategory::active()->get();

        $this->assertCount(1, $activeCategories);
        $this->assertEquals('Residential', $activeCategories->first()->name);
    }

    public function test_ordered_scope_sorts_by_sort_order_then_name()
    {
        PropertyCategory::create([
            'name' => 'Commercial',
            'slug' => 'commercial',
            'icon' => 'building',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PropertyCategory::create([
            'name' => 'Agricultural',
            'slug' => 'agricultural',
            'icon' => 'wheat',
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

        $orderedCategories = PropertyCategory::ordered()->get();

        $this->assertEquals('Residential', $orderedCategories->get(0)->name);
        $this->assertEquals('Agricultural', $orderedCategories->get(1)->name);
        $this->assertEquals('Commercial', $orderedCategories->get(2)->name);
    }

    public function test_slug_must_be_unique()
    {
        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        PropertyCategory::create([
            'name' => 'Residential Properties',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_name_must_be_unique()
    {
        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential-2',
            'icon' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_property_category_fillable_attributes()
    {
        $propertyCategory = new PropertyCategory();
        $fillable = $propertyCategory->getFillable();

        $expectedFillable = [
            'name',
            'slug',
            'icon',
            'sort_order',
            'is_active',
        ];

        $this->assertEquals($expectedFillable, $fillable);
    }

    public function test_property_category_can_combine_multiple_scopes()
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

        PropertyCategory::create([
            'name' => 'Industrial',
            'slug' => 'industrial',
            'icon' => 'factory',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $activeOrderedCategories = PropertyCategory::active()->ordered()->get();

        $this->assertCount(2, $activeOrderedCategories);
        $this->assertEquals('Residential', $activeOrderedCategories->first()->name);
        $this->assertEquals('Commercial', $activeOrderedCategories->last()->name);
    }

    public function test_property_category_auto_generates_slug_on_creation()
    {
        $propertyCategory = new PropertyCategory();
        $propertyCategory->name = 'Mixed Use Properties';
        $propertyCategory->sort_order = 0;
        $propertyCategory->is_active = true;
        
        // Trigger the boot method
        $propertyCategory->save();
        
        $this->assertEquals('mixed-use-properties', $propertyCategory->slug);
    }

    public function test_property_category_auto_generates_slug_on_name_update()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $propertyCategory->update([
            'name' => 'Residential Properties',
            'slug' => '', // Empty slug to trigger auto-generation
        ]);

        $this->assertEquals('residential-properties', $propertyCategory->slug);
    }

    public function test_property_category_preserves_custom_slug()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Mixed Use Properties',
            'slug' => 'mixed-use',
            'icon' => 'layers',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->assertEquals('mixed-use', $propertyCategory->slug);
    }
}