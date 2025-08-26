<?php

namespace Tests\Feature;

use App\Enums\Direction;
use App\Models\Language;
use Database\Seeders\LanguageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_seeder_creates_all_expected_languages()
    {
        $this->seed(LanguageSeeder::class);

        $this->assertDatabaseCount('languages', 12);

        $expectedLanguages = [
            'en', 'ar', 'fr', 'es', 'de', 'it', 
            'pt', 'ru', 'zh', 'ja', 'ur', 'hi'
        ];

        foreach ($expectedLanguages as $code) {
            $this->assertDatabaseHas('languages', ['code' => $code]);
        }
    }

    public function test_language_seeder_sets_english_as_default()
    {
        $this->seed(LanguageSeeder::class);

        $defaultLanguage = Language::default()->first();
        
        $this->assertNotNull($defaultLanguage);
        $this->assertEquals('en', $defaultLanguage->code);
        $this->assertEquals('English', $defaultLanguage->name);
        $this->assertTrue($defaultLanguage->is_default);
        $this->assertTrue($defaultLanguage->is_active);
        $this->assertEquals(0, $defaultLanguage->sort_order);
    }

    public function test_language_seeder_creates_rtl_languages()
    {
        $this->seed(LanguageSeeder::class);

        $rtlLanguages = Language::where('direction', Direction::RTL)->get();
        
        $this->assertCount(2, $rtlLanguages);
        $this->assertTrue($rtlLanguages->pluck('code')->contains('ar'));
        $this->assertTrue($rtlLanguages->pluck('code')->contains('ur'));
    }

    public function test_language_seeder_creates_inactive_languages()
    {
        $this->seed(LanguageSeeder::class);

        $inactiveLanguages = Language::where('is_active', false)->get();
        
        $this->assertCount(2, $inactiveLanguages);
        $this->assertTrue($inactiveLanguages->pluck('code')->contains('ur'));
        $this->assertTrue($inactiveLanguages->pluck('code')->contains('hi'));
    }

    public function test_language_seeder_sets_correct_sort_order()
    {
        $this->seed(LanguageSeeder::class);

        $orderedLanguages = Language::ordered()->get();
        
        $this->assertEquals('en', $orderedLanguages->get(0)->code);
        $this->assertEquals(0, $orderedLanguages->get(0)->sort_order);
        
        $this->assertEquals('ar', $orderedLanguages->get(1)->code);
        $this->assertEquals(1, $orderedLanguages->get(1)->sort_order);
        
        $this->assertEquals('hi', $orderedLanguages->last()->code);
        $this->assertEquals(11, $orderedLanguages->last()->sort_order);
    }

    public function test_language_seeder_does_not_duplicate_existing_languages()
    {
        Language::create([
            'code' => 'en',
            'name' => 'English Original',
            'native_name' => 'English Original',
            'direction' => Direction::LTR,
            'is_default' => false,
            'is_active' => false,
            'sort_order' => 999,
        ]);

        $this->seed(LanguageSeeder::class);

        $this->assertDatabaseCount('languages', 12);

        $englishLanguage = Language::where('code', 'en')->first();
        $this->assertEquals('English Original', $englishLanguage->name);
        $this->assertFalse($englishLanguage->is_default);
        $this->assertFalse($englishLanguage->is_active);
        $this->assertEquals(999, $englishLanguage->sort_order);
    }

    public function test_language_seeder_creates_languages_with_native_names()
    {
        $this->seed(LanguageSeeder::class);

        $expectedNativeNames = [
            'ar' => 'العربية',
            'fr' => 'Français',
            'es' => 'Español',
            'de' => 'Deutsch',
            'it' => 'Italiano',
            'pt' => 'Português',
            'ru' => 'Русский',
            'zh' => '中文',
            'ja' => '日本語',
            'ur' => 'اردو',
            'hi' => 'हिन्दी',
        ];

        foreach ($expectedNativeNames as $code => $nativeName) {
            $language = Language::where('code', $code)->first();
            $this->assertEquals($nativeName, $language->native_name);
        }
    }

    public function test_language_seeder_ensures_only_one_default_language()
    {
        $this->seed(LanguageSeeder::class);

        $defaultLanguages = Language::where('is_default', true)->get();
        
        $this->assertCount(1, $defaultLanguages);
        $this->assertEquals('en', $defaultLanguages->first()->code);
    }

    public function test_language_seeder_creates_active_languages()
    {
        $this->seed(LanguageSeeder::class);

        $activeLanguages = Language::active()->get();
        
        $this->assertCount(10, $activeLanguages);
        $this->assertFalse($activeLanguages->pluck('code')->contains('ur'));
        $this->assertFalse($activeLanguages->pluck('code')->contains('hi'));
    }

    public function test_language_seeder_can_be_run_multiple_times_safely()
    {
        $this->seed(LanguageSeeder::class);
        $this->seed(LanguageSeeder::class);

        $this->assertDatabaseCount('languages', 12);

        $defaultLanguages = Language::where('is_default', true)->get();
        $this->assertCount(1, $defaultLanguages);
    }
}