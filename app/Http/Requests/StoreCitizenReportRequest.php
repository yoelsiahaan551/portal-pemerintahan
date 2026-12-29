<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCitizenReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'min:3', 'max:120'],
            'reporter_email' => ['required', 'email', 'max:150'],
            'reporter_phone' => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'in:infrastruktur,layanan_publik,kesehatan,ketertiban,lingkungan'],
            'district' => ['required', 'string', 'min:3', 'max:120'],
            'subject' => ['required', 'string', 'min:6', 'max:180'],
            'description' => ['required', 'string', 'min:15', 'max:2500'],
        ];
    }

    public function messages(): array
    {
        return [
            'reporter_name.required' => 'Nama lengkap pelapor wajib diisi.',
            'reporter_email.required' => 'Alamat email aktif wajib diisi untuk pengiriman nomor tiket.',
            'reporter_email.email' => 'Format alamat email tidak valid.',
            'category.required' => 'Silakan pilih kategori laporan.',
            'district.required' => 'Kecamatan atau lokasi kejadian wajib diisi.',
            'subject.required' => 'Judul ringkas laporan wajib diisi (minimal 6 karakter).',
            'description.required' => 'Uraian kronologi atau detail laporan wajib diisi.',
            'description.min' => 'Uraian laporan minimal 15 karakter agar petugas dapat menindaklanjuti dengan tepat.',
        ];
    }
}
