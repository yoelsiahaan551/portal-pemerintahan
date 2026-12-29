<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitizenReport extends Model
{
    protected $fillable = [
        'ticket_code',
        'reporter_name',
        'reporter_email',
        'reporter_phone',
        'category',
        'district',
        'subject',
        'description',
        'status',
        'assigned_unit',
        'official_note',
    ];

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'diterima' => 'Laporan Diterima',
            'diverifikasi' => 'Terverifikasi Admin',
            'dalam_penanganan' => 'Dalam Penanganan OPD',
            'selesai' => 'Tindak Lanjut Selesai',
            default => 'Dalam Antrean',
        };
    }

    public static function defaultUnitForCategory(string $category): string
    {
        return match ($category) {
            'infrastruktur' => 'Dinas Pekerjaan Umum & Penataan Ruang (PUPR)',
            'layanan_publik' => 'Dinas Kependudukan & Mal Pelayanan Publik',
            'kesehatan' => 'Dinas Kesehatan & RSUD Kota Nusantara',
            'ketertiban' => 'Satuan Polisi Pamong Praja & Dinas Perhubungan',
            'lingkungan' => 'Dinas Lingkungan Hidup & Kebersihan',
            default => 'Sekretariat Daerah Kota Nusantara',
        };
    }
}
