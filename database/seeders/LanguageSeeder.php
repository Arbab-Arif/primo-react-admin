<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Enums\Direction;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            [
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => Direction::LTR,
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'code' => 'ar',
                'name' => 'Arabic',
                'native_name' => 'العربية',
                'direction' => Direction::RTL,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'fr',
                'name' => 'French',
                'native_name' => 'Français',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'es',
                'name' => 'Spanish',
                'native_name' => 'Español',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'de',
                'name' => 'German',
                'native_name' => 'Deutsch',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'it',
                'name' => 'Italian',
                'native_name' => 'Italiano',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'pt',
                'name' => 'Portuguese',
                'native_name' => 'Português',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'ru',
                'name' => 'Russian',
                'native_name' => 'Русский',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'zh',
                'name' => 'Chinese',
                'native_name' => '中文',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'code' => 'ja',
                'name' => 'Japanese',
                'native_name' => '日本語',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'code' => 'ur',
                'name' => 'Urdu',
                'native_name' => 'اردو',
                'direction' => Direction::RTL,
                'is_default' => false,
                'is_active' => false,
                'sort_order' => 10,
            ],
            [
                'code' => 'hi',
                'name' => 'Hindi',
                'native_name' => 'हिन्दी',
                'direction' => Direction::LTR,
                'is_default' => false,
                'is_active' => false,
                'sort_order' => 11,
            ],
        ];

        foreach ($languages as $languageData) {
            Language::firstOrCreate(
                ['code' => $languageData['code']],
                $languageData
            );
        }
    }
}