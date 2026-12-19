<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:120'], 'email' => ['nullable', 'email', 'max:255'], 'body' => ['required', 'string', 'min:5', 'max:5000'], 'rating' => ['required', 'numeric', 'between:1,5']];
    }
}
