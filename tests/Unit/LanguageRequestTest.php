<?php

namespace Tests\Unit;

use App\Enums\Direction;
use App\Http\Requests\LanguageRequest;
use App\Models\Language;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class LanguageRequestTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    protected function getValidationRules(?Language $language = null): array
    {
        $request = new LanguageRequest();
        if ($language) {
            $request->setRouteResolver(function () use ($language) {
                return new class($language) {
                    private $language;
                    
                    public function __construct($language) {
                        $this->language = $language;
                    }
                    
                    public function parameter($key) {
                        return $key === 'language' ? $this->language : null;
                    }
                };
            });
        }
        
        return $request->rules();
    }

    public function test_authorize_returns_true_when_user_is_authenticated()
    {
        $request = new LanguageRequest();
        
        $this->assertTrue($request->authorize());
    }

    public function test_authorize_returns_false_when_user_is_not_authenticated()
    {
        auth()->logout();
        
        $request = new LanguageRequest();
        
        $this->assertFalse($request->authorize());
    }

    public function test_validates_required_fields()
    {
        $rules = $this->getValidationRules();
        
        $validator = Validator::make([], $rules);
        
        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('code', $validator->errors()->toArray());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
        $this->assertArrayHasKey('native_name', $validator->errors()->toArray());
        $this->assertArrayHasKey('direction', $validator->errors()->toArray());
    }

    public function test_validates_code_format()
    {
        $rules = $this->getValidationRules();
        
        $validCodes = ['en', 'fr', 'de', 'pt', 'zh', 'ja', 'en_US', 'fr_CA', 'pt_BR'];
        $invalidCodes = ['e', 'eng', 'en-US', 'EN', '123', 'en_us', 'en_USA'];
        
        foreach ($validCodes as $code) {
            $validator = Validator::make([
                'code' => $code,
                'name' => 'Test',
                'native_name' => 'Test',
                'direction' => Direction::LTR,
            ], $rules);
            
            $this->assertTrue($validator->passes(), "Valid code '{$code}' should pass validation");
        }
        
        foreach ($invalidCodes as $code) {
            $validator = Validator::make([
                'code' => $code,
                'name' => 'Test',
                'native_name' => 'Test',
                'direction' => Direction::LTR,
            ], $rules);
            
            $this->assertFalse($validator->passes(), "Invalid code '{$code}' should fail validation");
        }
    }

    public function test_validates_code_uniqueness()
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

        $rules = $this->getValidationRules();
        
        $validator = Validator::make([
            'code' => 'en',
            'name' => 'English US',
            'native_name' => 'English US',
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('code', $validator->errors()->toArray());
    }

    public function test_ignores_current_language_when_updating()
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

        $rules = $this->getValidationRules($language);
        
        $validator = Validator::make([
            'code' => 'en',
            'name' => 'English Updated',
            'native_name' => 'English Updated',
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertTrue($validator->passes());
    }

    public function test_validates_name_requirements()
    {
        $rules = $this->getValidationRules();
        
        // Test required
        $validator = Validator::make([
            'code' => 'en',
            'name' => '',
            'native_name' => 'English',
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertFalse($validator->passes());
        
        // Test max length
        $validator = Validator::make([
            'code' => 'en',
            'name' => str_repeat('a', 101),
            'native_name' => 'English',
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertFalse($validator->passes());
        
        // Test valid length
        $validator = Validator::make([
            'code' => 'en',
            'name' => str_repeat('a', 100),
            'native_name' => 'English',
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertTrue($validator->passes());
    }

    public function test_validates_native_name_requirements()
    {
        $rules = $this->getValidationRules();
        
        // Test required
        $validator = Validator::make([
            'code' => 'en',
            'name' => 'English',
            'native_name' => '',
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertFalse($validator->passes());
        
        // Test max length
        $validator = Validator::make([
            'code' => 'en',
            'name' => 'English',
            'native_name' => str_repeat('a', 101),
            'direction' => Direction::LTR,
        ], $rules);
        
        $this->assertFalse($validator->passes());
    }

    public function test_validates_direction_enum()
    {
        $rules = $this->getValidationRules();
        
        // Test valid directions
        foreach ([Direction::LTR, Direction::RTL] as $direction) {
            $validator = Validator::make([
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => $direction,
            ], $rules);
            
            $this->assertTrue($validator->passes());
        }
        
        // Test invalid direction
        $validator = Validator::make([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => 'invalid',
        ], $rules);
        
        $this->assertFalse($validator->passes());
    }

    public function test_validates_boolean_fields()
    {
        $rules = $this->getValidationRules();
        
        // Test valid boolean values
        foreach ([true, false, 1, 0, '1', '0'] as $boolValue) {
            $validator = Validator::make([
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => Direction::LTR,
                'is_default' => $boolValue,
                'is_active' => $boolValue,
            ], $rules);
            
            $this->assertTrue($validator->passes(), "Boolean value should be valid: " . var_export($boolValue, true));
        }
        
        // Test invalid boolean values
        foreach (['invalid', 2, -1] as $invalidValue) {
            $validator = Validator::make([
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => Direction::LTR,
                'is_default' => $invalidValue,
                'is_active' => $invalidValue,
            ], $rules);
            
            $this->assertFalse($validator->passes(), "Invalid boolean value should fail: " . var_export($invalidValue, true));
        }
    }

    public function test_validates_sort_order()
    {
        $rules = $this->getValidationRules();
        
        // Test valid sort orders
        foreach ([0, 1, 100, 999] as $sortOrder) {
            $validator = Validator::make([
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => Direction::LTR,
                'sort_order' => $sortOrder,
            ], $rules);
            
            $this->assertTrue($validator->passes(), "Sort order {$sortOrder} should be valid");
        }
        
        // Test invalid sort orders
        foreach ([-1, 'invalid', 1.5] as $invalidSortOrder) {
            $validator = Validator::make([
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => Direction::LTR,
                'sort_order' => $invalidSortOrder,
            ], $rules);
            
            $this->assertFalse($validator->passes(), "Sort order {$invalidSortOrder} should be invalid");
        }
    }

    public function test_custom_error_messages()
    {
        $request = new LanguageRequest();
        $messages = $request->messages();
        
        $this->assertArrayHasKey('code.regex', $messages);
        $this->assertArrayHasKey('code.unique', $messages);
        $this->assertEquals('Language code must be in format like: en, en_US, ar, fr_CA', $messages['code.regex']);
        $this->assertEquals('This language code already exists', $messages['code.unique']);
    }

    public function test_optional_fields_can_be_omitted()
    {
        $rules = $this->getValidationRules();
        
        $validator = Validator::make([
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'direction' => Direction::LTR,
            // Omitting is_default, is_active, and sort_order
        ], $rules);
        
        $this->assertTrue($validator->passes());
    }
}