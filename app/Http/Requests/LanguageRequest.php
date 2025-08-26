<?php

namespace App\Http\Requests;

use App\Enums\Direction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class LanguageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $languageId = $this->route('language')?->id;
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'code'         => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:10',
                'regex:/^[a-z]{2,3}(_[A-Z]{2})?$/',
                Rule::unique('languages', 'code')->ignore($languageId),
            ],
            'name'         => ($isUpdate ? 'sometimes' : 'required') . '|string|max:100',
            'native_name'  => ($isUpdate ? 'sometimes' : 'required') . '|string|max:100',
            'flag'         => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'direction'    => [$isUpdate ? 'sometimes' : 'required', new Enum(Direction::class)],
            'is_default'   => 'boolean',
            'is_active'    => 'boolean',
            'sort_order'   => 'integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'code.regex'  => 'Language code must be in format like: en, en_US, ar, fr_CA',
            'code.unique' => 'This language code already exists',
        ];
    }
}
