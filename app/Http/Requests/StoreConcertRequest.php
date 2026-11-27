<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConcertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist_lineup' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:upcoming,completed,cancelled'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul konser wajib diisi.',
            'artist_lineup.required' => 'Daftar artis wajib diisi.',
            'venue.required' => 'Lokasi/venue wajib diisi.',
            'event_date.required' => 'Tanggal acara wajib diisi.',
            'event_date.date' => 'Format tanggal acara tidak valid.',
            'description.required' => 'Deskripsi konser wajib diisi.',
            'status.required' => 'Status konser wajib dipilih.',
            'status.in' => 'Status konser harus upcoming, completed, atau cancelled.',
        ];
    }
}
