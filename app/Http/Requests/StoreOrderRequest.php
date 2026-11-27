<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'concert_id' => ['required', 'exists:concerts,id'],
            'payment_method' => ['required', 'in:qris,bank_transfer,ewallet'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'concert_id.required' => 'Konser wajib dipilih.',
            'concert_id.exists' => 'Konser tidak ditemukan.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran harus QRIS, Bank Transfer, atau E-Wallet.',
            'quantities.required' => 'Jumlah tiket wajib diisi.',
            'quantities.array' => 'Format jumlah tiket tidak valid.',
            'quantities.*.integer' => 'Jumlah tiket harus berupa angka bulat.',
            'quantities.*.min' => 'Jumlah tiket tidak boleh negatif.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $quantities = array_filter($this->input('quantities', []), fn ($q) => (int) $q > 0);
            $total = array_sum(array_map('intval', $quantities));

            if ($total < 1) {
                $validator->errors()->add('quantities', 'Minimal 1 tiket wajib dipilih.');
            } elseif ($total > 5) {
                $validator->errors()->add('quantities', 'Maksimal pembelian adalah 5 tiket dalam 1 transaksi.');
            }
        });
    }
}
