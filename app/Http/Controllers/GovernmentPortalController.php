<?php

namespace App\Http\Controllers;

use App\Models\CitizenReport;
use App\Models\NewsArticle;
use App\Models\PublicService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class GovernmentPortalController extends Controller
{
    public function index(): View
    {
        $services = PublicService::query()->ordered()->get();
        $articles = NewsArticle::query()->latestOfficial()->get();
        $totalReports = CitizenReport::query()->count();

        $keyIndicators = [
            ['value' => '38', 'label' => 'Layanan Terintegrasi', 'sub' => '12 Perangkat Daerah'],
            ['value' => '96,4%', 'label' => 'Indeks Kepuasan Masyarakat', 'sub' => 'Survei Semester II 2026'],
            ['value' => '94,8%', 'label' => 'Tindak Lanjut Aduan', 'sub' => 'Rata-rata respons < 24 jam'],
            ['value' => 'WTP', 'label' => 'Opini Audit BPK RI', 'sub' => '7 Tahun Berturut-turut'],
        ];

        $leaders = [
            [
                'initials' => 'HW',
                'name' => 'Dr. H. Hendra Wijaya, M.Si.',
                'role' => 'Wali Kota Nusantara',
                'period' => 'Masa Jabatan 2025 – 2030',
                'focus' => 'Tata kelola pemerintahan bersih, transformasi layanan publik digital, dan pemerataan pembangunan wilayah.',
            ],
            [
                'initials' => 'RL',
                'name' => 'Ir. Ratna Lestari, M.T.',
                'role' => 'Wakil Wali Kota Nusantara',
                'period' => 'Masa Jabatan 2025 – 2030',
                'focus' => 'Penguatan ekonomi UMKM daerah, infrastruktur berkelanjutan, serta peningkatan mutu pendidikan dan kesehatan.',
            ],
            [
                'initials' => 'BS',
                'name' => 'Drs. Bambang Santoso, M.A.P.',
                'role' => 'Sekretaris Daerah',
                'period' => 'Pembina Utama Madya (IV/d)',
                'focus' => 'Koordinasi kinerja seluruh Organisasi Perangkat Daerah, akuntabilitas anggaran, dan reformasi birokrasi.',
            ],
        ];

        $budgetAllocations = [
            ['sector' => 'Pendidikan & Pengembangan SDM', 'amount' => 'Rp 1,18 Triliun', 'percent' => 31, 'bar' => 'bg-[#0F2744]'],
            ['sector' => 'Infrastruktur, Jalan & Tata Ruang', 'amount' => 'Rp 990 Miliar', 'percent' => 26, 'bar' => 'bg-[#1E3A5F]'],
            ['sector' => 'Kesehatan & Jaminan Daerah', 'amount' => 'Rp 838 Miliar', 'percent' => 22, 'bar' => 'bg-[#335C81]'],
            ['sector' => 'Layanan Publik, Ekonomi & Sosial', 'amount' => 'Rp 800 Miliar', 'percent' => 21, 'bar' => 'bg-[#B8862D]'],
        ];

        $regulations = [
            [
                'number' => 'Perda No. 04 Tahun 2026',
                'title' => 'Penyelenggaraan Pemerintahan Berbasis Elektronik & Satu Data Daerah',
                'date' => '18 Oktober 2026',
                'status' => 'Berlaku',
            ],
            [
                'number' => 'Perwali No. 19 Tahun 2026',
                'title' => 'Standar Pelayanan Minimal pada Mal Pelayanan Publik Kota Nusantara',
                'date' => '02 September 2026',
                'status' => 'Berlaku',
            ],
            [
                'number' => 'Perda No. 02 Tahun 2026',
                'title' => 'Anggaran Pendapatan dan Belanja Daerah Tahun Anggaran 2026',
                'date' => '12 Januari 2026',
                'status' => 'Berlaku',
            ],
        ];

        return view('government.index', compact(
            'services',
            'articles',
            'totalReports',
            'keyIndicators',
            'leaders',
            'budgetAllocations',
            'regulations'
        ));
    }

    public function showService(PublicService $service): JsonResponse
    {
        return response()->json(['service' => $service]);
    }

    public function showArticle(NewsArticle $article): JsonResponse
    {
        return response()->json(['article' => $article]);
    }
}
