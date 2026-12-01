<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    // Static presentation component for proposal specifications
}; ?>

<div class="space-y-6">
    <!-- Header Navigasi Submodul -->
    <x-digiself-header 
        active="tentang" 
        title="Tentang Produk & Kebijakan Privasi" 
        description="Informasi tujuan pengembangan DIGISELF, batas sistem, batas otomatisasi, dan prinsip perlindungan data peserta didik SMA." 
    />

    <!-- Panel Pembaruan Kebijakan Sekolah & Privasi (Dapat Diedit Admin & Guru BK) -->
    <livewire:digiself.konten-panel modul="tentang" judulSeksi="Pembaruan Kebijakan Sekolah & Privasi Peserta Didik" />

    <!-- 1. Identitas & Profil Produk DIGISELF Sesuai Bab II Proposal SMA -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Profil Produk Resmi</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-0.5">DIGISELF (Digital Self-Development for Students)</h3>
                <p class="text-xs text-gray-500 mt-1">Media Digital Bimbingan dan Konseling untuk Penguatan Literasi Digital dan Regulasi Peserta Didik SMA Kelas X–XII</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                Tahun Pengembangan 2026
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs text-gray-700">
            <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5">
                <span class="font-bold text-purple-900 block uppercase tracking-wider text-[10px]">Jenis Produk</span>
                <p class="leading-relaxed">Media digital Bimbingan dan Konseling berbasis edukasi, refleksi diri, dan pengembangan keterampilan literasi digital serta regulasi diri.</p>
            </div>
            <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5">
                <span class="font-bold text-purple-900 block uppercase tracking-wider text-[10px]">Sasaran Pengguna</span>
                <p class="leading-relaxed"><strong>Utama:</strong> Peserta didik SMA kelas X, XI, dan XII.<br><strong>Pendukung:</strong> Guru BK / konselor sekolah dalam layanan dasar, bimbingan klasikal/kelompok, dan dukungan layanan responsif.</p>
            </div>
            <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5">
                <span class="font-bold text-purple-900 block uppercase tracking-wider text-[10px]">Materi Utama & Model Pengembangan</span>
                <p class="leading-relaxed">Cek fakta, keamanan & privasi, jejak digital, etika komunikasi, hak cipta, pencegahan cyberbullying, teknologi untuk belajar, pengelolaan waktu layar, fokus belajar, dan evaluasi kebiasaan (Model ADDIE).</p>
            </div>
            <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5">
                <span class="font-bold text-purple-900 block uppercase tracking-wider text-[10px]">Lembaga Pengembangan</span>
                <p class="leading-relaxed">Program Studi Bimbingan dan Konseling Pendidikan Islam, Fakultas Tarbiyah dan Keguruan, Universitas Islam Negeri Raden Intan Lampung.</p>
            </div>
        </div>
    </div>

    <!-- 2. Batas Produk & Etika Perlindungan Peserta Didik (Bab I.F.3 & Bab II.D Proposal) -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Etika, Perlindungan Data & Batas Otomatisasi (Bab I.F.3 & Bab II.D)</span>
            <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">Batasan Produk & Hak Privasi Peserta Didik</h3>
            <p class="text-xs text-gray-500 mt-1">Menjamin keselamatan peserta didik SMA dan menjaga batas kewenangan layanan Bimbingan dan Konseling.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
            <!-- A. Batas Fungsi -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    a. Batas Fungsi Media
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    DIGISELF adalah media edukasi dan refleksi diri, <strong>bukan aplikasi diagnosis</strong>, <strong>bukan pengganti konseling</strong>, dan <strong>bukan sistem pemantauan peserta didik secara diam-diam</strong>.
                </p>
            </div>

            <!-- B. Batas Materi -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    b. Batas Materi
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Materi difokuskan pada literasi digital dan regulasi diri peserta didik SMA; produk tidak dirancang untuk membahas seluruh masalah psikologis, sosial, akademik, atau klinis.
                </p>
            </div>

            <!-- C. Batas Otomatisasi -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    c. Batas Otomatisasi
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Fitur hanya membantu navigasi, penyajian materi, pencatatan rencana, dan tampilan refleksi—<strong>tidak memberi label, peringkat psikologis, diagnosis, atau keputusan layanan otomatis</strong>.
                </p>
            </div>

            <!-- D. Perlindungan Usia < 18 Tahun & Persetujuan -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    d. Persetujuan & Usia &lt; 18 Tahun
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Penggunaan bagi peserta didik di bawah 18 tahun mengikuti ketentuan sekolah, menjelaskan tujuan pengumpulan data secara transparan, serta <strong>melibatkan persetujuan orang tua/wali apabila diperlukan</strong>.
                </p>
            </div>

            <!-- E. Minimisasi Data & Kendali Siswa -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    e. Minimisasi & Kendali Data
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    DIGISELF tidak meminta data sensitif (kata sandi, alamat rumah, nomor identitas) dalam aktivitas refleksi. <strong>Peserta didik memiliki kendali penuh</strong> dan berhak memilih tidak mengisi bagian refleksi tertentu.
                </p>
            </div>

            <!-- F. Perundungan Siber & Klaim Produk -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    f. Keamanan Kasus & Batas Klaim
                </h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Menyediakan arahan aman pelaporan perundungan siber ke Guru BK/orang dewasa tepercaya. Produk ini merupakan prototipe awal yang terus dievaluasi kelayakan dan manfaatnya secara bertahap.
                </p>
            </div>
        </div>
    </div>

    <!-- 3. Tim Penyusun Proposal -->
    <div class="bg-gradient-to-r from-purple-900 to-indigo-900 text-white rounded-3xl p-6 sm:p-8 shadow-md">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-purple-300">Identitas Pengembangan Proposal</span>
            <h4 class="text-xl font-extrabold leading-snug">Proposal Pengembangan Teknologi Bimbingan & Konseling</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-xs text-purple-100">
                <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                    <span class="block text-[11px] text-purple-300">Disusun Oleh:</span>
                    <strong class="text-white text-sm block mt-0.5">Pata Ursida</strong>
                    <span class="text-purple-200">2411080043 &bull; Kelas E</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                    <span class="block text-[11px] text-purple-300">Pembimbing Mata Kuliah:</span>
                    <strong class="text-white text-sm block mt-0.5">Mega Aria Monica, M.Pd</strong>
                    <span class="text-purple-200">Pengembangan Teknologi Bimbingan dan Konseling</span>
                </div>
            </div>
            <p class="text-xs text-purple-200/90 pt-1">
                Fakultas Tarbiyah dan Keguruan, Jurusan Bimbingan dan Konseling Pendidikan Islam, Universitas Islam Negeri Raden Intan Lampung, Tahun 2026.
            </p>
        </div>
    </div>
</div>
