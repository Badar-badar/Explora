<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkCommentModerationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'Admin' && $this->user()?->status === 'Active';
    }

    public function rules(): array
    {
        return [
            'comment_ids' => ['required', 'array', 'min:1', 'max:100'],
            'comment_ids.*' => ['required', 'integer', 'distinct', 'exists:comments,id'],
            'action' => ['required', Rule::in(['approve', 'reject', 'delete'])],
            'status' => ['nullable', Rule::in(['Pending', 'Active', 'Blocked'])],
            'q' => ['nullable', 'string', 'max:120'],
        ];
    }
}
