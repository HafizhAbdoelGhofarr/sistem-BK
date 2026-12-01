<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('digiself_konten', function (Blueprint $table) {
            $table->id();
            $table->string('modul', 50)->index();
            $table->string('kategori', 100)->nullable();
            $table->string('tahun_ajaran', 100)->nullable();
            $table->string('judul');
            $table->text('isi');
            $table->text('catatan_tambahan')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        $now = now();

        DB::table('digiself_konten')->insert([
            [
                'modul' => 'beranda',
                'kategori' => 'Program BK Tahun Ajaran',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Fokus Layanan Dasar BK Digital Semester Berjalan',
                'isi' => 'Pada tahun ajaran berjalan, layanan bimbingan klasikal dan mandiri DIGISELF difokuskan pada penguatan budaya digital sehat, pencegahan perundungan siber, dan kesiapan belajar peserta didik SMA Kelas X–XII.',
                'catatan_tambahan' => 'Silakan mulai dari menu Literasi Digital lalu lanjutkan ke Refleksi Kebiasaan secara bertahap.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'literasi',
                'kategori' => '1. Cek Fakta & Kritis',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Suplemen Materi Kurikulum: Etika AI & Cek Fakta Akademik',
                'isi' => 'Peserta didik didorong memanfaatkan teknologi pencarian dan kecerdasan buatan secara bijak sebagai alat bantu memahami konsep pelajaran, memverifikasi kebenaran referensi, serta tetap menulis tugas dengan pemikiran mandiri.',
                'catatan_tambahan' => 'Selalu periksa ulang fakta dari minimal 2 sumber buku/portal pendidikan resmi.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'refleksi',
                'kategori' => 'Panduan Pembiasaan Siswa',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Tema Refleksi Pembiasaan Bulanan: Keseimbangan Layar & Waktu Tidur',
                'isi' => 'Guru BK mengajak peserta didik meninjau kebiasaan pemakaian gawai di atas pukul 21.00 WIB agar kualitas istirahat malam terjaga dan konsentrasi belajar di kelas tetap optimal.',
                'catatan_tambahan' => 'Isi refleksi minimal 1 kali setiap pekan tanpa mencantumkan data pribadi sensitif.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'regulasi',
                'kategori' => 'Strategi Fokus Belajar',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Rekomendasi Jam Belajar Mandiri Bebas Notifikasi',
                'isi' => 'Tetapkan blok waktu fokus 25–45 menit di sore atau malam hari dengan mengaktifkan fitur Mode Fokus / Jangan Ganggu (Do Not Disturb) selama mengerjakan tugas sekolah maupun persiapan ujian.',
                'catatan_tambahan' => 'Sesuaikan durasi target dengan beban kegiatan kelas X, XI, atau XII masing-masing.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'rencana-aksi',
                'kategori' => 'Target Kebiasaan Positif',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Panduan Menyusun Rencana Aksi Sesuai Kalender Akademik',
                'isi' => 'Susun 1–2 target sederhana yang realistis setiap minggu (misalnya menyelesaikan PR sebelum membuka gim atau membatasi video pendek maksimal 45 menit sepulang sekolah).',
                'catatan_tambahan' => 'Perbarui status rencana menjadi Tercapai apabila target berhasil dijalankan konsisten selama 7 hari.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'jurnal',
                'kategori' => 'Evaluasi Mandiri Berkala',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Petunjuk Pengisian Jurnal & Evaluasi Diri Semester Ini',
                'isi' => 'Gunakan jurnal harian untuk memantau perkembangan kebiasaan digital secara jujur. Jika target hari ini belum tercapai, tuliskan hambatannya dan tentukan langkah perbaikan ringan untuk besok.',
                'catatan_tambahan' => 'Catatan jurnal bersifat reflektif dan suportif, bukan komponen nilai rapor mata pelajaran.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'bantuan',
                'kategori' => 'Jadwal & Kanal Layanan BK',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Informasi Layanan Konseling Tatap Muka & Pelaporan Aman',
                'isi' => 'Ruang BK terbuka setiap hari sekolah Senin–Jumat pukul 07.30–15.00 WIB untuk konsultasi belajar, pengelolaan waktu gawai, maupun pendampingan rahasia kasus perundungan siber (cyberbullying).',
                'catatan_tambahan' => 'Peserta didik dapat mengajukan jadwal melalui formulir di halaman ini atau menemui Guru BK langsung.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'modul' => 'tentang',
                'kategori' => 'Kebijakan Sekolah & Privasi',
                'tahun_ajaran' => 'TA 2026/2027 • Kurikulum Merdeka',
                'judul' => 'Ketentuan Pembaruan Materi & Perlindungan Data Peserta Didik',
                'isi' => 'Seluruh suplemen materi pada DIGISELF diperbarui secara berkala oleh Guru BK dan Administrator menyesuaikan kurikulum serta kebijakan perlindungan peserta didik SMA yang berlaku.',
                'catatan_tambahan' => 'Penggunaan bagi peserta didik usia di bawah 18 tahun mengedepankan prinsip minimisasi data dan pelibatan orang tua/wali sesuai ketentuan sekolah.',
                'urutan' => 1,
                'is_active' => true,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digiself_konten');
    }
};
