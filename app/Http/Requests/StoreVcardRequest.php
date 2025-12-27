<?php

// app/Http/Requests/StoreVcardRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVcardRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'slug'        => 'required|alpha_dash|unique:vcards,slug',
            'full_name'   => 'required|string|max:150',
            'first_name'  => 'nullable|string|max:100',
            'last_name'   => 'nullable|string|max:100',
            'org'         => 'nullable|string|max:150',
            'title'       => 'nullable|string|max:150',
            'email'       => 'nullable|email|max:150',
            'tel_cell'    => 'nullable|string|max:50',
            'tel_work'    => 'nullable|string|max:50',
            'tel_hotline' => 'nullable|string|max:50',
            'address'     => 'nullable|string',
            'maps_url'    => 'nullable|url|max:255',
            'website_url' => 'nullable|string|max:255',
            'photo'       => 'nullable|image|max:2048', // jpg/png/webp 2MB
            'active'      => 'nullable|boolean',
        ];
    }
}
