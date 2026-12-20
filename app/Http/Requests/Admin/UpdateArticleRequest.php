<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends StoreArticleRequest
{
    protected function prepareForValidation(): void
    {
        if (!$this->filled('slug') && $this->filled('title')) $this->merge(['slug' => Str::slug($this->input('title'))]);
    }

    public function rules(): array
    {
        $article = $this->route('article');
        return [
            'title' => ['required', 'string', 'max:255'], 'slug' => ['required', 'string', 'alpha_dash', 'max:255', Rule::unique('articles', 'slug')->ignore($article)],
            'category' => ['required', 'string', 'max:100'], 'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'cover_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', 'in:Draft,Active'],
        ];
    }
}
