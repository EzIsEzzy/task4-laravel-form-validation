<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class storePostRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required','string', 'min:3'],
            'content' => ['required','string','min:10'],
            'category' =>  ['required','exists:categories,id']
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'The title is needed!',
            'title.min' => 'The title needs to be at least 3 characters',
            'content.required' => 'The content is needed!',
            'content.min' => 'The content needs to be at least 10 characters',
            'category.required' => 'category is needed!',
            'category.exists' => 'this category is not in the database!'
        ];
    }
}
