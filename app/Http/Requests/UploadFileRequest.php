<?php

namespace App\Http\Requests;

use App\Enums\FileCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UploadFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // For simplicity, we're allowing all requests. In a real app, you'd check user permissions here.
        // return auth()->check();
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
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:4096'],
            'category' => ['required', new Enum(FileCategory::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Please upload a file.',
            'file.mimes' => 'Only PDF, JPG and PNG files are allowed.',
            'file.mimetypes' => 'Invalid file format.',
            'file.max' => 'The file size must not exceed 4MB.',
            'category.required' => 'Please select a category.',
        ];
    }
}
