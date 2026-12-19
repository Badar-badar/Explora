<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogFilterRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:120'], 'q' => ['nullable', 'string', 'max:120'],
            'brand' => ['sometimes', 'array', 'max:20'], 'brand.*' => ['string', 'max:120'],
            'ram' => ['sometimes', 'array', 'max:12'], 'ram.*' => ['integer', 'min:1', 'max:1024'],
            'storage' => ['sometimes', 'array', 'max:12'], 'storage.*' => ['integer', 'min:1', 'max:8192'],
            'network' => ['sometimes', 'array', 'max:4'], 'network.*' => ['in:2G,3G,4G,5G'],
            'status' => ['sometimes', 'array', 'max:8'], 'status.*' => ['in:Latest,Popular,Upcoming,Discontinued'],
            'category' => ['sometimes', 'array', 'max:30'], 'category.*' => ['string', 'max:100'],
            'refresh' => ['sometimes', 'array', 'max:8'], 'refresh.*' => ['integer', 'min:1', 'max:1000'],
            'rating' => ['sometimes', 'array', 'max:6'], 'rating.*' => ['numeric', 'between:0,5'],
            'price' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,popularity,rating'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
