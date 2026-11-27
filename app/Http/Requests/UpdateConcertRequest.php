<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConcertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'artist_lineup' => ['sometimes', 'required', 'string', 'max:255'],
            'venue' => ['sometimes', 'required', 'string', 'max:255'],
            'event_date' => ['sometimes', 'required', 'date'],
            'description' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'required', 'in:upcoming,completed,cancelled'],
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
            'status.in' => 'Status konser harus upcoming, completed, atau cancelled.',
        ];
    }
}
