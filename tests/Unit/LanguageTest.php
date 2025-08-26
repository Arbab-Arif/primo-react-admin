<?php

namespace Tests\Unit;

use App\Enums\Direction;
use App\Models\Language;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_can_be_created_with_valid_data()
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

        $this->assertInstanceOf(Language::class, $language);
        $this->assertEquals('en', $language->code);
        $this->assertEquals('English', $language->name);
        $this->assertEquals('English', $language->native_name);
        $this->assertEquals(Direction::LTR, $language->direction);
        $this->assertTrue($language->is_default);
        $this->assertTrue($language->is_active);
        $this->assertEquals(0, $language->sort_order);
    }

    public function test_language_casts_direction_to_enum()
    {
        $language = Language::create([
            'code' => 'ar',
            'name' => 'Arabic',
            'native_name' => 'العربية',
            'direction' => 'rtl',
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->assertInstanceOf(Direction::class, $language->direction);
        $this->assertEquals(Direction::RTL, $language->direction);
    }

    public function test_language_casts_boolean_fields()
    {
        $language = Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => 0,
            'is_active' => 1,
            'sort_order' => 2,
        ]);

        $this->assertIsBool($language->is_default);
        $this->assertIsBool($language->is_active);
        $this->assertFalse($language->is_default);
        $this->assertTrue($language->is_active);
    }

    public function test_language_casts_sort_order_to_integer()
    {
        $language = Language::create([
            'code' => 'es',
            'name' => 'Spanish',
            'native_name' => 'Español',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => '3',
        ]);

        $this->assertIsInt($language->sort_order);
        $this->assertEquals(3, $language->sort_order);
    }

    public function test_display_name_returns_native_name_when_available()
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

        $this->assertEquals('العربية', $language->display_name);
    }

    public function test_display_name_returns_name_when_native_name_is_null()
    {
        $language = Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => null,
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->assertEquals('English', $language->display_name);
    }

    public function test_display_name_returns_name_when_native_name_is_empty()
    {
        $language = Language::create([
            'code' => 'en',
            'name' => 'English',
            'native_name' => '',
            'direction' => Direction::LTR,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->assertEquals('English', $language->display_name);
    }

    public function test_active_scope_returns_only_active_languages()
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

        Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => false,
            'sort_order' => 1,
        ]);

        $activeLanguages = Language::active()->get();

        $this->assertCount(1, $activeLanguages);
        $this->assertEquals('en', $activeLanguages->first()->code);
    }

    public function test_default_scope_returns_only_default_language()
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

        Language::create([
            'code' => 'fr',
            'name' => 'French',
            'native_name' => 'Français',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $defaultLanguages = Language::default()->get();

        $this->assertCount(1, $defaultLanguages);
        $this->assertEquals('en', $defaultLanguages->first()->code);
        $this->assertTrue($defaultLanguages->first()->is_default);
    }

    public function test_ordered_scope_sorts_by_sort_order_then_name()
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
            'code' => 'es',
            'name' => 'Spanish',
            'native_name' => 'Español',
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

        $orderedLanguages = Language::ordered()->get();

        $this->assertEquals('en', $orderedLanguages->get(0)->code);
        $this->assertEquals('es', $orderedLanguages->get(1)->code);
        $this->assertEquals('fr', $orderedLanguages->get(2)->code);
    }

    public function test_language_code_must_be_unique()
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

        $this->expectException(\Illuminate\Database\QueryException::class);

        Language::create([
            'code' => 'en',
            'name' => 'English US',
            'native_name' => 'English US',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_language_fillable_attributes()
    {
        $language = new Language();
        $fillable = $language->getFillable();

        $expectedFillable = [
            'code',
            'name',
            'native_name',
            'direction',
            'is_default',
            'is_active',
            'sort_order',
        ];

        $this->assertEquals($expectedFillable, $fillable);
    }

    public function test_language_can_combine_multiple_scopes()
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
            'code' => 'es',
            'name' => 'Spanish',
            'native_name' => 'Español',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $activeOrderedLanguages = Language::active()->ordered()->get();

        $this->assertCount(2, $activeOrderedLanguages);
        $this->assertEquals('en', $activeOrderedLanguages->first()->code);
        $this->assertEquals('fr', $activeOrderedLanguages->last()->code);
    }
}