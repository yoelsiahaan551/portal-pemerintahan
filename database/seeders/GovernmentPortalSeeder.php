<?php

namespace Database\Seeders;

use App\Models\CitizenReport;
use App\Models\NewsArticle;
use App\Models\PublicService;
use Illuminate\Database\Seeder;

class GovernmentPortalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'administrasi-kependudukan',
                'code' => 'LYN-01',
                'name' => 'Administrasi Kependudukan & Pencatatan Sipil',
                'department' => 'Dinas Kependudukan dan Pencatatan Sipil',
                'category' => 'kependudukan',
                'summary' => 'Penerbitan KTP-el, Kartu Keluarga (KK), Akta Kelahiran, Akta Kematian, dan Surat Pindah Datang secara terintegrasi.',
                'description' => 'Layanan pencatatan kependudukan resmi Pemerintah Kota Nusantara yang dapat diajukan secara daring melalui SIPRAJA maupun secara langsung di Mal Pelayanan Publik tanpa pungutan biaya.',
                'processing_time' => '1 Hari Kerja',
                'fee_info' => 'Gratis (Rp 0)',
                'channel' => 'Daring 24 Jam & Loket MPP',
                'requirements' => [
                    'Kartu Keluarga (KK) asli atau dokumen pindai digital berformat PDF/JPG.',
                    'Surat Keterangan Kelahiran / Pernikahan / Kematian dari fasilitas berwenang.',
                    'Formulir permohonan F-1.01 yang terisi melalui sistem SIPRAJA.',
                    'Verifikasi identitas pemohon melalui Identitas Kependudukan Digital (IKD).',
                ],
                'steps' => [
                    'Unggah dokumen persyaratan melalui portal layanan daring SIPRAJA.',
                    'Petugas Dukcapil melakukan verifikasi berkas dalam maksimal 4 jam kerja.',
                    'Dokumen ditandatangani secara elektronik (TTE) oleh Kepala Dinas.',
                    'Unduh dokumen PDF ber-QR resmi atau ambil kartu fisik di loket kecamatan.',
                ],
                'is_priority' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'perizinan-berusaha-oss',
                'code' => 'LYN-02',
                'name' => 'Perizinan Berusaha & Persetujuan Bangunan (OSS-RBA)',
                'department' => 'Dinas Penanaman Modal dan PTSP',
                'category' => 'perizinan',
                'summary' => 'Penerbitan Nomor Induk Berusaha (NIB), izin operasional UMKM, Persetujuan Bangunan Gedung (PBG), dan Sertifikat Laik Fungsi.',
                'description' => 'Pelayanan perizinan satu pintu berbasis risiko guna memberikan kepastian hukum dan kemudahan berusaha bagi pelaku UMKM maupun investor skala regional.',
                'processing_time' => '1–3 Hari Kerja',
                'fee_info' => 'NIB Gratis · PBG Sesuai Perda',
                'channel' => 'Terintegrasi OSS-RBA & MPP',
                'requirements' => [
                    'NIK penanggung jawab usaha dan NPWP aktif.',
                    'Rencana tapak lokasi usaha yang sesuai dengan RDTR Kota Nusantara.',
                    'Dokumen teknis arsitektur dan struktur khusus pengajuan PBG.',
                    'Surat pernyataan kesanggupan pengelolaan lingkungan (SPPL).',
                ],
                'steps' => [
                    'Lakukan registrasi klasifikasi KBLI dan skala risiko usaha.',
                    'Unggah berkas kesesuaian tata ruang (KKPR) dan dokumen teknis.',
                    'Tim teknis PTSP & Dinas PUPR melakukan peninjauan dan validasi.',
                    'Sertifikat NIB atau dokumen PBG terbit secara digital dan dapat diverifikasi QR.',
                ],
                'is_priority' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'layanan-kesehatan-rsud',
                'code' => 'LYN-03',
                'name' => 'Pendaftaran RSUD & Fasilitas Kesehatan Daerah',
                'department' => 'Dinas Kesehatan & RSUD Nusantara',
                'category' => 'kesehatan',
                'summary' => 'Antrean poliklinik daring, informasi ketersediaan ruang rawat inap real-time, rujukan BPJS, dan layanan ambulans darurat 119.',
                'description' => 'Integrasi layanan kesehatan daerah di 14 Puskesmas dan RSUD Kota Nusantara untuk memangkas waktu tunggu pasien serta menjamin transparansi ketersediaan tempat tidur.',
                'processing_time' => 'Real-Time (Instan)',
                'fee_info' => 'Ditanggung JKN / Sesuai Tarif BLUD',
                'channel' => 'Daring & Call Center 119',
                'requirements' => [
                    'NIK / Nomor Kartu BPJS Kesehatan aktif (untuk peserta JKN).',
                    'Surat rujukan FKTP/Puskesmas khusus kunjungan poliklinik spesialis.',
                    'Nomor telepon aktif untuk menerima kode antrean elektronik.',
                ],
                'steps' => [
                    'Pilih fasilitas kesehatan (Puskesmas atau Poliklinik RSUD) dan jadwal dokter.',
                    'Masukkan nomor rekam medis atau NIK untuk verifikasi kepesertaan.',
                    'Terima nomor antrean elektronik dan estimasi jam pemeriksaan.',
                    'Datang ke loket pendaftaran 15 menit sebelum jadwal pemeriksaan.',
                ],
                'is_priority' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'pajak-retribusi-daerah',
                'code' => 'LYN-04',
                'name' => 'Pajak Bumi & Bangunan (e-PBB) serta Retribusi Daerah',
                'department' => 'Badan Pendapatan Daerah (Bapenda)',
                'category' => 'keuangan',
                'summary' => 'Cek tagihan SPPT PBB-P2, mutasi objek pajak, pengajuan keberatan/keringanan, serta pembayaran nontunai QRIS dan Virtual Account.',
                'description' => 'Portal layanan perpajakan daerah yang akuntabel untuk memudahkan wajib pajak memeriksa tunggakan, mengunduh e-SPPT, dan menerima bukti bayar sah secara langsung.',
                'processing_time' => 'Instan (Pembayaran) · 5 Hari (Mutasi)',
                'fee_info' => 'Sesuai Ketetapan NJOP / Perda',
                'channel' => 'e-PBB Daring & Bank Daerah',
                'requirements' => [
                    'Nomor Objek Pajak (NOP) 18 digit sesuai SPPT PBB-P2.',
                    'Fotokopi sertifikat hak atas tanah/AJB (khusus pengajuan mutasi nama).',
                    'Identitas wajib pajak (KTP-el).',
                ],
                'steps' => [
                    'Masukkan 18 digit NOP untuk melihat rincian ketetapan pajak tahunan.',
                    'Pilih kanal pembayaran nontunai (QRIS, Virtual Account, atau teller bank).',
                    'Sistem mencatat pelunasan otomatis ke kas daerah secara real-time.',
                    'Unduh Surat Tanda Terima Setoran (STTS) elektronik bertanda tangan digital.',
                ],
                'is_priority' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'pendidikan-beasiswa-daerah',
                'code' => 'LYN-05',
                'name' => 'Informasi Pendidikan, SPMB & Beasiswa Daerah',
                'department' => 'Dinas Pendidikan dan Kebudayaan',
                'category' => 'pendidikan',
                'summary' => 'Sistem Penerimaan Murid Baru (SPMB) jenjang SD/SMP negeri, legalisir ijazah digital, dan pendaftaran Beasiswa Prestasi Daerah.',
                'description' => 'Akses informasi pendidikan terpadu yang menjamin proses seleksi penerimaan siswa serta penyaluran beasiswa mahasiswa berprestasi berlangsung objektif dan terbuka.',
                'processing_time' => 'Sesuai Kalender Akademik',
                'fee_info' => 'Gratis (Rp 0)',
                'channel' => 'Portal Pendidikan & Sekolah',
                'requirements' => [
                    'Nomor Induk Siswa Nasional (NISN) dan Kartu Keluarga domisili daerah.',
                    'Rapor semester terakhir atau surat keterangan lulus dari sekolah asal.',
                    'Sertifikat prestasi tingkat kota/provinsi/nasional (untuk jalur prestasi).',
                ],
                'steps' => [
                    'Buat akun pendaftaran peserta menggunakan NISN dan tanggal lahir.',
                    'Pilih jalur penerimaan (Domisili, Afirmasi, Prestasi, atau Mutasi).',
                    'Pantau pemeringkatan sementara secara transparan di papan informasi daring.',
                    'Lakukan daftar ulang bagi peserta yang dinyatakan lulus seleksi.',
                ],
                'is_priority' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'bantuan-sosial-dtks',
                'code' => 'LYN-06',
                'name' => 'Verifikasi Data Terpadu & Layanan Kesejahteraan Sosial',
                'department' => 'Dinas Sosial',
                'category' => 'sosial',
                'summary' => 'Pengecekan status kepesertaan DTKS, usulan jaminan kesehatan PBI Daerah, surat rekomendasi sosial, serta bantuan kebencanaan.',
                'description' => 'Layanan perlindungan sosial berbasis pemutakhiran data kelurahan untuk memastikan bantuan pemerintah tepat sasaran bagi keluarga prasejahtera, lansia, dan penyandang disabilitas.',
                'processing_time' => '3–7 Hari Kerja',
                'fee_info' => 'Gratis (Rp 0)',
                'channel' => 'Kelurahan & Dinas Sosial',
                'requirements' => [
                    'KTP-el dan Kartu Keluarga (KK) warga berdomisili di Kota Nusantara.',
                    'Berita acara hasil musyawarah kelurahan (Muskel) untuk usulan baru DTKS.',
                    'Dokumentasi kondisi tempat tinggal oleh petugas pendamping sosial.',
                ],
                'steps' => [
                    'Ajukan usulan pemutakhiran data melalui operator kelurahan atau portal daring.',
                    'Pendamping sosial melakukan verifikasi dan validasi lapangan (groundcheck).',
                    'Hasil verifikasi dibahas dan ditetapkan dalam berita acara Dinas Sosial.',
                    'Status kepesertaan bantuan sosial dapat dipantau secara berkala melalui NIK.',
                ],
                'is_priority' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $item) {
            PublicService::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $articles = [
            [
                'slug' => 'peluncuran-mal-pelayanan-publik-digital-sipraja-2026',
                'release_number' => 'HMS/042/XII/2026',
                'title' => 'Pemerintah Kota Nusantara Resmikan Integrasi 38 Layanan Terpadu di Portal SIPRAJA',
                'category' => 'Layanan Publik',
                'summary' => 'Integrasi layanan kependudukan, perizinan berusaha, dan perpajakan daerah kini dapat diakses dalam satu pintu digital guna memangkas birokrasi tatap muka.',
                'body' => "Pemerintah Kota Nusantara secara resmi meluncurkan pembaruan Sistem Informasi Pelayanan Publik dan Tata Kelola Daerah (SIPRAJA) versi 2026 yang mengintegrasikan 38 jenis layanan dari 12 Organisasi Perangkat Daerah (OPD).\n\nMelalui integrasi ini, masyarakat tidak lagi perlu membawa berkas fisik berulang kali antar-instansi. Seluruh dokumen kependudukan dan perizinan yang diterbitkan telah dilengkapi Tanda Tangan Elektronik (TTE) tersertifikasi Balai Sertifikasi Elektronik (BSrE) sehingga sah secara hukum di seluruh wilayah Indonesia.\n\nSekretaris Daerah menegaskan bahwa digitalisasi ini tetap disertai pendampingan loket prioritas di Mal Pelayanan Publik bagi warga lanjut usia dan penyandang disabilitas agar seluruh lapisan masyarakat memperoleh akses pelayanan yang setara.",
                'author_unit' => 'Bagian Protokol dan Komunikasi Pimpinan',
                'published_at' => '2026-12-22',
                'is_headline' => true,
            ],
            [
                'slug' => 'realisasi-anggaran-infrastruktur-drainase-dan-jalan-lingkungan',
                'release_number' => 'HMS/039/XII/2026',
                'title' => 'Realisasi Peningkatan Jalan Lingkungan dan Sistem Drainase Kota Capai 94,6 Persen',
                'category' => 'Infrastruktur',
                'summary' => 'Dinas PUPR melaporkan penyelesaian perbaikan 42 ruas jalan lingkungan dan normalisasi 18 titik saluran drainase prioritas menjelang puncak musim hujan.',
                'body' => "Dinas Pekerjaan Umum dan Penataan Ruang (PUPR) Kota Nusantara mencatat capaian fisik program peningkatan jalan lingkungan dan pengendalian genangan tahun anggaran 2026 telah mencapai 94,6 persen hingga pertengahan Desember.\n\nPekerjaan difokuskan pada ruas-ruas strategis penghubung permukiman, pasar rakyat, dan fasilitas pendidikan, serta pemasangan box culvert berkapasitas besar di kawasan rawan genangan.\n\nPemerintah Kota mengajak warga turut mengawasi kualitas hasil pekerjaan dan melaporkan apabila ditemukan kerusakan saluran atau penerangan jalan umum melalui kanal Pengaduan Warga SIPRAJA.",
                'author_unit' => 'Dinas Pekerjaan Umum & Penataan Ruang',
                'published_at' => '2026-12-18',
                'is_headline' => false,
            ],
            [
                'slug' => 'publikasi-ringkasan-apbd-transparansi-anggaran-2026',
                'release_number' => 'HMS/035/XII/2026',
                'title' => 'Laporan Transparansi Realisasi APBD Triwulan IV Dibuka untuk Akses Publik',
                'category' => 'Kebijakan',
                'summary' => 'Sebagai wujud akuntabilitas pengelolaan keuangan daerah, Badan Pengelolaan Keuangan dan Aset Daerah merilis ringkasan realisasi belanja sektor pendidikan, kesehatan, dan infrastruktur.',
                'body' => "Badan Pengelolaan Keuangan dan Aset Daerah (BPKAD) resmi mempublikasikan dokumen Ringkasan Realisasi Anggaran Pendapatan dan Belanja Daerah (APBD) Triwulan IV Tahun Anggaran 2026 pada portal transparansi terbuka.\n\nPorsi terbesar belanja daerah tetap diarahkan pada urusan wajib pelayanan dasar, yakni sektor Pendidikan sebesar 31 persen, Infrastruktur & Tata Ruang 26 persen, Kesehatan 22 persen, serta Transformasi Layanan Publik dan Pemberdayaan Ekonomi 21 persen.\n\nLangkah keterbukaan informasi ini merupakan bagian dari komitmen mempertahankan opini Wajar Tanpa Pengecualian (WTP) serta meningkatkan Indeks Keterbukaan Informasi Publik daerah.",
                'author_unit' => 'Badan Pengelolaan Keuangan & Aset Daerah',
                'published_at' => '2026-12-14',
                'is_headline' => false,
            ],
            [
                'slug' => 'fasilitasi-sertifikasi-halal-dan-nib-gratis-umkm-lokal',
                'release_number' => 'HMS/031/XII/2026',
                'title' => 'Lebih dari 1.250 Pelaku UMKM Daerah Terima Fasilitasi NIB dan Sertifikasi Halal Gratis',
                'category' => 'Ekonomi Daerah',
                'summary' => 'Program pendampingan terpadu Dinas Koperasi dan PTSP mendorong daya saing produk pangan lokal agar siap masuk rantai pasok ritel modern dan ekspor.',
                'body' => "Pemerintah Kota Nusantara melalui kolaborasi Dinas Koperasi, UKM, dan Perdagangan bersama Dinas Penanaman Modal dan PTSP telah memfasilitasi penerbitan Nomor Induk Berusaha (NIB) serta sertifikasi halal gratis bagi 1.258 pelaku usaha mikro sepanjang tahun 2026.\n\nSelain legalitas usaha, peserta program memperoleh pendampingan pembukuan digital, standar kemasan pangan, serta akses pembiayaan bunga rendah melalui bank pembangunan daerah.\n\nPendaftaran gelombang pertama tahun 2027 akan kembali dibuka pada awal Januari melalui menu Perizinan Berusaha di portal resmi ini.",
                'author_unit' => 'Dinas Koperasi, UKM & Perdagangan',
                'published_at' => '2026-12-09',
                'is_headline' => false,
            ],
        ];

        foreach ($articles as $article) {
            NewsArticle::updateOrCreate(['slug' => $article['slug']], $article);
        }

        // Seed 2 public sample tracking tickets (no personal emails) so citizens can test the live Ticket Tracker immediately
        $sampleReports = [
            [
                'ticket_code' => 'SPRJ-2026-0001',
                'reporter_name' => 'Warga Kecamatan Utara (Contoh Publik)',
                'reporter_email' => 'layanan@nusantara.go.id',
                'reporter_phone' => null,
                'category' => 'infrastruktur',
                'district' => 'Kecamatan Nusantara Utara',
                'subject' => 'Perbaikan Lampu Penerangan Jalan Umum di Jl. Merdeka Km 4',
                'description' => 'Tiga titik lampu penerangan jalan umum padam sejak dua hari terakhir sehingga ruas jalan gelap pada malam hari.',
                'status' => 'selesai',
                'assigned_unit' => 'Dinas Pekerjaan Umum & Penataan Ruang (PUPR)',
                'official_note' => 'Tim teknis PJU telah mengganti komponen ballast dan lampu LED pada 3 titik lokasi. Penerangan kembali normal pada 20 Desember 2026.',
            ],
            [
                'ticket_code' => 'SPRJ-2026-0002',
                'reporter_name' => 'Warga Kecamatan Tengah (Contoh Publik)',
                'reporter_email' => 'layanan@nusantara.go.id',
                'reporter_phone' => null,
                'category' => 'lingkungan',
                'district' => 'Kecamatan Nusantara Tengah',
                'subject' => 'Pembersihan Sedimentasi Saluran Drainase Depan Pasar Sentral',
                'description' => 'Saluran air di sisi barat Pasar Sentral mengalami pendangkalan akibat endapan lumpur sehingga air meluap saat hujan deras.',
                'status' => 'dalam_penanganan',
                'assigned_unit' => 'Dinas Lingkungan Hidup & Kebersihan',
                'official_note' => 'Laporan telah diverifikasi. Regu pengerukan dan armada pengangkut sedimen dijadwalkan bekerja di lokasi mulai pukul 08.00 WIB.',
            ],
        ];

        foreach ($sampleReports as $report) {
            CitizenReport::updateOrCreate(['ticket_code' => $report['ticket_code']], $report);
        }
    }
}
