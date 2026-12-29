<?php

namespace Tests\Feature;

use Database\Seeders\GovernmentPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GovernmentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_government_portal_renders_services_news_and_transparency(): void
    {
        $this->seed(GovernmentPortalSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Pemerintah Kota Nusantara');
        $response->assertSee('Administrasi Kependudukan');
        $response->assertSee('Transparansi APBD 2026');
        $response->assertSee('SPRJ-2026-0001');
    }

    public function test_citizen_report_can_be_submitted_and_tracked(): void
    {
        $this->seed(GovernmentPortalSeeder::class);

        $create = $this->postJson('/pengaduan', [
            'reporter_name' => 'Ahmad Fauzi',
            'reporter_email' => 'ahmad@contoh.id',
            'reporter_phone' => '081234567890',
            'category' => 'infrastruktur',
            'district' => 'Kecamatan Nusantara Selatan',
            'subject' => 'Jalan berlubang di simpang pasar',
            'description' => 'Terdapat lubang cukup dalam di badan jalan depan simpang pasar yang membahayakan pengendara.',
        ]);

        $create->assertCreated()
            ->assertJsonPath('status', 'success');

        $ticketCode = $create->json('ticket_code');
        $this->assertStringStartsWith('SPRJ-', $ticketCode);

        $track = $this->getJson('/pengaduan/lacak?kode=' . $ticketCode);
        $track->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('report.ticket_code', $ticketCode)
            ->assertJsonPath('report.status', 'diterima');
    }

    public function test_report_validation_rejects_invalid_input(): void
    {
        $response = $this->postJson('/pengaduan', [
            'reporter_name' => 'A',
            'reporter_email' => 'invalid-email',
            'category' => 'unknown',
            'district' => '',
            'subject' => 'Hi',
            'description' => 'Pendek',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'reporter_name',
                'reporter_email',
                'category',
                'district',
                'subject',
                'description',
            ]);
    }

    public function test_seeded_public_ticket_can_be_tracked(): void
    {
        $this->seed(GovernmentPortalSeeder::class);

        $response = $this->getJson('/pengaduan/lacak?kode=SPRJ-2026-0001');

        $response->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('report.status', 'selesai');
    }
}
