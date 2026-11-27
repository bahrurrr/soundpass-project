<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'concert_id' => ['required', 'exists:concerts,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:standing,seating'],
            'price' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'concert_id.required' => 'Konser wajib dipilih.',
            'concert_id.exists' => 'Konser tidak ditemukan.',
            'name.required' => 'Nama kategori tiket wajib diisi.',
            'type.required' => 'Tipe tiket wajib dipilih.',
            'type.in' => 'Tipe tiket harus standing atau seating.',
            'price.required' => 'Harga tiket wajib diisi.',
            'price.integer' => 'Harga tiket harus berupa angka.',
            'price.min' => 'Harga tiket tidak boleh negatif.',
            'quota.required' => 'Kuota tiket wajib diisi.',
            'quota.integer' => 'Kuota tiket harus berupa angka.',
            'quota.min' => 'Kuota tiket tidak boleh negatif.',
        ];
    }
}
