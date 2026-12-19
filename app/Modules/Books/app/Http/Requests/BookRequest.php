<?php

namespace Modules\Books\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'judul'       => ['required', 'string', 'max:255'],
            'penulis'     => ['required', 'string', 'max:255'],
            'penerbit'    => ['required', 'string', 'max:255'],
            'tahun_terbit'=> ['required', 'integer', 'between:1000,2100'],
            'stok'        => ['required', 'integer', 'min:0'],
            'cover'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
