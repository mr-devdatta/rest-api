<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BlogRequest extends FormRequest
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
            "blog_title" => "required|string|max:255",
            "blog_description" => "required|string",
            "blog_image" => "required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048",
        ];  
    }


    public function messages(): array
    {
        return [
            "blog_title.required" => "Blog title is required",
            "blog_title.string" => "Blog title must be a string",
            "blog_title.max" => "Blog title must be less than 255 characters",
            "blog_description.required" => "Blog description is required",
            "blog_description.string" => "Blog description must be a string",
            "blog_image.required" => "Blog image is required",
            "blog_image.mimes" => "Blog image must be a valid image",
            "blog_image.max" => "Blog image must be less than 2048 kb",
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'errors'=> $validator->errors(),
        ], 422));
    }
}
