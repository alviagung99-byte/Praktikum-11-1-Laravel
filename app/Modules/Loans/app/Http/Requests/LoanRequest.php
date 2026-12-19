<?php

namespace Modules\Loans\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'book_id'          => ['required', 'integer', 'exists:books,id'],
            'tanggal_pinjam'   => ['required', 'date'],
            'tanggal_kembali'  => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'status'           => ['required', 'in:Dipinjam,Dikembalikan'],
        ];
    }
}
