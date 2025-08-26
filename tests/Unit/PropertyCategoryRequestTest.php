<?php

namespace Tests\Unit;

use App\Http\Requests\PropertyCategoryRequest;
use App\Models\PropertyCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PropertyCategoryRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    protected function getValidationRules(?PropertyCategory $propertyCategory = null): array
    {
        $request = new PropertyCategoryRequest();
        if ($propertyCategory) {
            $request->setRouteResolver(function () use ($propertyCategory) {
                return new class($propertyCategory) {
                    private $propertyCategory;
                    
                    public function __construct($propertyCategory) {
                        $this->propertyCategory = $propertyCategory;
                    }
                    
                    public function parameter($key) {
                        return $key === 'property_category' ? $this->propertyCategory : null;
                    }
                };
            });
        }
        
        return $request->rules();
    }

    public function test_authorize_returns_true_when_user_is_authenticated()
    {
        $request = new PropertyCategoryRequest();
        $this->assertTrue($request->authorize());
    }

    public function test_authorize_returns_false_when_user_is_not_authenticated()
    {
        auth()->logout();
        
        $request = new PropertyCategoryRequest();
        $this->assertFalse($request->authorize());
    }

    public function test_valid_data_passes_validation()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertFalse($validator->fails());
    }

    public function test_name_is_required_for_create()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_name_must_be_string()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 123,
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_name_must_not_exceed_max_length()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => str_repeat('A', 256), // Exceeds 255 character limit
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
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

        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential-2',
            'icon' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_name_uniqueness_ignores_current_record_on_update()
    {
        $propertyCategory = PropertyCategory::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $rules = $this->getValidationRules($propertyCategory);
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertFalse($validator->fails());
    }

    public function test_slug_must_be_valid_format()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'Residential Properties!',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('slug', $validator->errors()->toArray());
    }

    public function test_slug_can_be_null()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => null,
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertFalse($validator->fails());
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

        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential Properties',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('slug', $validator->errors()->toArray());
    }

    public function test_icon_is_optional()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertFalse($validator->fails());
    }

    public function test_icon_must_be_string()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 123,
            'sort_order' => 0,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('icon', $validator->errors()->toArray());
    }

    public function test_sort_order_must_be_integer()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 'not-a-number',
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('sort_order', $validator->errors()->toArray());
    }

    public function test_sort_order_must_be_non_negative()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => -1,
            'is_active' => true,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('sort_order', $validator->errors()->toArray());
    }

    public function test_is_active_must_be_boolean()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => 'not-a-boolean',
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('is_active', $validator->errors()->toArray());
    }

    public function test_is_active_accepts_boolean_values()
    {
        $rules = $this->getValidationRules();
        
        $data = [
            'name' => 'Residential',
            'slug' => 'residential',
            'icon' => 'home',
            'sort_order' => 0,
            'is_active' => false,
        ];

        $validator = Validator::make($data, $rules);
        $this->assertFalse($validator->fails());
    }

    public function test_custom_messages_are_defined()
    {
        $request = new PropertyCategoryRequest();
        $messages = $request->messages();

        $this->assertArrayHasKey('name.unique', $messages);
        $this->assertArrayHasKey('slug.regex', $messages);
        $this->assertArrayHasKey('slug.unique', $messages);
    }
}