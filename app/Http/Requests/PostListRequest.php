<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'string|max:255',
            'username' => 'string|max:255',
            'sortBy' => Rule::in(['title', 'text']),
            'sortOrder' => Rule::in(['asc', 'desc']),
        ];
    }

    public function messages()
    {
        return [
            'sortBy' => 'The \'sortBy\' parameter accepts only \'title\', \'text\'',
            'sortOrder' => 'The \'sortOrder\' parameter accepts only \'asc\' or \'desc\' value'
        ];
    }
}
