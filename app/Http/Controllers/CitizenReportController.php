<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCitizenReportRequest;
use App\Models\CitizenReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CitizenReportController extends Controller
{
    public function store(StoreCitizenReportRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $nextNumber = (CitizenReport::query()->max('id') ?? 0) + 1;
        $ticketCode = sprintf('SPRJ-%s-%04d', date('Y'), $nextNumber);

        $report = CitizenReport::create([
            ...$validated,
            'ticket_code' => $ticketCode,
            'status' => 'diterima',
            'assigned_unit' => CitizenReport::defaultUnitForCategory($validated['category']),
            'official_note' => 'Laporan resmi tercatat pada sistem SIPRAJA dan sedang menunggu verifikasi awal petugas layanan.',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Laporan Anda telah resmi terdaftar. Simpan nomor tiket berikut untuk memantau tindak lanjut.',
                'ticket_code' => $report->ticket_code,
                'assigned_unit' => $report->assigned_unit,
                'status_label' => CitizenReport::statusLabel($report->status),
                'total_reports' => CitizenReport::query()->count(),
            ], 201);
        }

        return back()->with('report_success', "Laporan berhasil dicatat dengan nomor tiket {$report->ticket_code}.");
    }

    public function track(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->query('kode', '')));

        if ($code === '') {
            return response()->json([
                'found' => false,
                'message' => 'Masukkan nomor tiket laporan (contoh: SPRJ-2026-0001).',
            ], 422);
        }

        $report = CitizenReport::query()->where('ticket_code', $code)->first();

        if (! $report) {
            return response()->json([
                'found' => false,
                'message' => "Nomor tiket {$code} tidak ditemukan pada basis data layanan.",
            ], 404);
        }

        return response()->json([
            'found' => true,
            'report' => [
                'ticket_code' => $report->ticket_code,
                'subject' => $report->subject,
                'category' => $report->category,
                'district' => $report->district,
                'status' => $report->status,
                'status_label' => CitizenReport::statusLabel($report->status),
                'assigned_unit' => $report->assigned_unit,
                'official_note' => $report->official_note,
                'created_at' => $report->created_at?->format('d M Y, H:i') . ' WIB',
            ],
        ]);
    }
}
