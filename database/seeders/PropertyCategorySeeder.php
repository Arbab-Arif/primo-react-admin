<?php

namespace Database\Seeders;

use App\Models\PropertyCategory;
use Illuminate\Database\Seeder;

class PropertyCategorySeeder extends Seeder
{
    public function run(): void
    {
        $propertyCategories = [
            [
                'name' => 'APARTMENT',
                'slug' => 'apartment',
                'icon' => 'images/property-categories/apartment.png',
                'sort_order' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'PENTHOUSE',
                'slug' => 'penthouse',
                'icon' => 'images/property-categories/penthouse.png',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'VILLA',
                'slug' => 'villa',
                'icon' => 'images/property-categories/villa.png',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'DUPLEX',
                'slug' => 'duplex',
                'icon' => 'images/property-categories/duplex.png',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Townhouse',
                'slug' => 'townhouse',
                'icon' => 'images/property-categories/townhouse.png',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'STUDIO',
                'slug' => 'studio',
                'icon' => 'images/property-categories/studio.png',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'PLOT',
                'slug' => 'plot',
                'icon' => 'images/property-categories/plot.png',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'MANSION',
                'slug' => 'mansion',
                'icon' => 'images/property-categories/mansion.png',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'HOTEL APARTMENTS',
                'slug' => 'hotel-apartments',
                'icon' => 'images/property-categories/hotel-apartments.png',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'SKY VILLA',
                'slug' => 'sky-villa',
                'icon' => 'images/property-categories/sky-villa.png',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'Full Floor',
                'slug' => 'full-floor',
                'icon' => 'images/property-categories/full-floor.png',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Half Floor',
                'slug' => 'half-floor',
                'icon' => 'images/property-categories/half-floor.png',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Commercial Building',
                'slug' => 'commercial-building',
                'icon' => 'images/property-categories/commercial-building.png',
                'sort_order' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'PREMIUM VILLA',
                'slug' => 'premium-villa',
                'icon' => 'images/property-categories/premium-villa.png',
                'sort_order' => 13,
                'is_active' => true,
            ],
            [
                'name' => 'Apartment + Private Pool',
                'slug' => 'apartment-private-pool',
                'icon' => 'images/property-categories/apartment-private-pool.png',
                'sort_order' => 14,
                'is_active' => true,
            ],
            [
                'name' => 'Studio + Pool',
                'slug' => 'studio-pool',
                'icon' => 'images/property-categories/studio-pool.png',
                'sort_order' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'SIMPEX + Sea views',
                'slug' => 'simpex-sea-views',
                'icon' => null,
                'sort_order' => 16,
                'is_active' => true,
            ],
            [
                'name' => 'Twin Villa',
                'slug' => 'twin-villa',
                'icon' => null,
                'sort_order' => 17,
                'is_active' => true,
            ],
            [
                'name' => 'Stand Alone Villa',
                'slug' => 'stand-alone-villa',
                'icon' => 'home',
                'sort_order' => 18,
                'is_active' => true,
            ],
            [
                'name' => 'Duplex + Maid',
                'slug' => 'duplex-maid',
                'icon' => null,
                'sort_order' => 19,
                'is_active' => true,
            ],
            [
                'name' => 'Apartment + Maid',
                'slug' => 'apartment-maid',
                'icon' => null,
                'sort_order' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Semi Detached',
                'slug' => 'semi-detached',
                'icon' => null,
                'sort_order' => 21,
                'is_active' => true,
            ],
            [
                'name' => 'Suite',
                'slug' => 'suite',
                'icon' => 'hotel',
                'sort_order' => 22,
                'is_active' => true,
            ],
            [
                'name' => 'Sky Mansions',
                'slug' => 'sky-mansions',
                'icon' => null,
                'sort_order' => 23,
                'is_active' => true,
            ],
            [
                'name' => 'Villa + Basement',
                'slug' => 'villa-basement',
                'icon' => null,
                'sort_order' => 24,
                'is_active' => true,
            ],
            [
                'name' => 'APARTMENT + DOUBLE HEIGHT',
                'slug' => 'apartment-double-height',
                'icon' => null,
                'sort_order' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Office',
                'slug' => 'office',
                'icon' => 'briefcase',
                'sort_order' => 26,
                'is_active' => true,
            ],
            [
                'name' => 'Triplex',
                'slug' => 'triplex',
                'icon' => 'layers-3',
                'sort_order' => 27,
                'is_active' => true,
            ],
            [
                'name' => '1 bedroom',
                'slug' => '1-bedroom',
                'icon' => 'bed-single',
                'sort_order' => 28,
                'is_active' => true,
            ],
            [
                'name' => '4 bedroom',
                'slug' => '4-bedroom',
                'icon' => 'bed-double',
                'sort_order' => 29,
                'is_active' => true,
            ],
            [
                'name' => '4 bedroom Penthouse',
                'slug' => '4-bedroom-penthouse',
                'icon' => 'crown',
                'sort_order' => 30,
                'is_active' => true,
            ],
            [
                'name' => '6 bedroom penthouse',
                'slug' => '6-bedroom-penthouse',
                'icon' => 'diamond',
                'sort_order' => 31,
                'is_active' => true,
            ],
        ];

        foreach ($propertyCategories as $categoryData) {
            PropertyCategory::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }
    }
}