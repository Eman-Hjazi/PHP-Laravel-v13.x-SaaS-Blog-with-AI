<?php

namespace App\Http\Requests;

use App\Rules\Restricted;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class PostRequest extends FormRequest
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
    $id = $this->route('post',0);
        return [
            'title' => ['required', 'string', 'min:3', 'max:255',Rule::unique('posts','title')->ignore($id)],
            'content' => [
                'required',
                'string',
                'max:999999',
                new Restricted(['gad','admin']),
            ],
            'cover' => [
                'nullable',
                'image',
                'mimetypes:image/png,image/jpeg',
                'dimensions:min_width=600,min_height=600,max_width=2000,max_height=2000',
                'max:1024'

            ],
            'tags' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date', 'after_or_equal:today'],
            'meta' => ['nullable', 'array'],
            'meta.title' => ['nullable', 'string', 'max:255'],
            'meta.description' => ['nullable', 'string', 'max:500'],
            'meta.keywords' => ['nullable', 'string', 'max:255'],
        ];
    }


    public function messages(): array
    {
        return [
            'title.required' => 'The title is required',
            'title.min' => 'The title must be at least 3 characters',
            'title.max' => 'The title must be less than 255 characters',
            'content.required' => 'The content is required',
            'content.max' => 'The content must be less than 999999 characters',
            'cover.image' => 'The cover must be an image',
            'cover.mimetypes' => 'The cover must be a valid image format',
            'cover.dimensions' => 'The cover must be at least 600x600 pixels',
            'cover.max' => 'The cover must be less than 1MB',
            'meta.title.max' => 'The meta title must be less than 255 characters',
            'meta.description.max' => 'The meta description must be less than 500 characters',
            'meta.keywords.max' => 'The meta keywords must be less than 255 characters',
        ];
    }


    #[Override]
    public function attributes()
    {
        return [
            'title' => 'Post Title',
            'content' => 'Post body',
            'cover' => 'Post cover image',
            'meta.title' => 'Meta Title',
            'meta.description' => 'Meta Description',
            'meta.keywords' => 'Meta Keywords',
        ];
    }
}
