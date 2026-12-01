<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public $activeTab = 'kritis'; // 'kritis', 'keamanan', 'etika', 'cyberbullying', 'belajar', 'kuis'

    // Kuis Interaktif State (5 Soal Sesuai 5 Dimensi Proposal SMA)
    public $q1 = null;
    public $q2 = null;
    public $q3 = null;
    public $q4 = null;
    public $q5 = null;
    public $score = null;
    public $feedback = null;

    public function submitQuiz()
    {
        $this->validate([
            'q1' => 'required',
            'q2' => 'required',
            'q3' => 'required',
            'q4' => 'required',
            'q5' => 'required',
        ], [
            'q1.required' => 'Silakan jawab Pertanyaan 1.',
            'q2.required' => 'Silakan jawab Pertanyaan 2.',
            'q3.required' => 'Silakan jawab Pertanyaan 3.',
            'q4.required' => 'Silakan jawab Pertanyaan 4.',
            'q5.required' => 'Silakan jawab Pertanyaan 5.',
        ]);

        $currentScore = 0;
        if ($this->q1 === 'c') $currentScore += 20;
        if ($this->q2 === 'b') $currentScore += 20;
        if ($this->q3 === 'a') $currentScore += 20;
        if ($this->q4 === 'b') $currentScore += 20;
        if ($this->q5 === 'c') $currentScore += 20;

        $this->score = $currentScore;
        if ($this->score >= 80) {
            $this->feedback = 'Luar biasa! Anda memahami 5 dimensi literasi digital SMA secara kritis, aman, etis, anti-perundungan, dan produktif untuk belajar.';
        } else {
            $this->feedback = 'Bagus! Cermati kembali materi cek fakta, jejak digital, etika berbagi konten, penanganan cyberbullying, dan penggunaan teknologi untuk belajar.';
        }
    }
}; ?>

<div class="space-y-6">
    <!-- Header Navigasi Submodul -->
    <x-digiself-header 
        active="literasi" 
        title="Literasi Digital" 
        description="5 Dimensi Literasi Digital SMA: cek fakta, keamanan & jejak digital, etika komunikasi, pencegahan cyberbullying, dan teknologi untuk belajar." 
    />

    <!-- Panel Suplemen Materi & Informasi Terbaru (Dapat Diedit Admin & Guru BK) -->
    <livewire:digiself.konten-panel modul="literasi" judulSeksi="Materi & Informasi Terbaru Literasi Digital" />

    <!-- Tab Selector 5 Dimensi (Bab II.A.1.b Proposal) + Kuis -->
    <div class="flex overflow-x-auto pb-1 gap-2 border-b border-purple-100">
        <button wire:click="$set('activeTab', 'kritis')" 
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'kritis' ? 'bg-purple-700 text-white shadow-md shadow-purple-700/20' : 'bg-white text-gray-600 hover:text-purple-700 hover:bg-purple-50' }}">
            <span class="w-2 h-2 rounded-full {{ $activeTab === 'kritis' ? 'bg-white' : 'bg-purple-500' }}"></span>
            1. Cek Fakta & Kritis
        </button>
        <button wire:click="$set('activeTab', 'keamanan')" 
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'keamanan' ? 'bg-purple-700 text-white shadow-md shadow-purple-700/20' : 'bg-white text-gray-600 hover:text-purple-700 hover:bg-purple-50' }}">
            <span class="w-2 h-2 rounded-full {{ $activeTab === 'keamanan' ? 'bg-white' : 'bg-purple-500' }}"></span>
            2. Keamanan & Jejak Digital
        </button>
        <button wire:click="$set('activeTab', 'etika')" 
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'etika' ? 'bg-purple-700 text-white shadow-md shadow-purple-700/20' : 'bg-white text-gray-600 hover:text-purple-700 hover:bg-purple-50' }}">
            <span class="w-2 h-2 rounded-full {{ $activeTab === 'etika' ? 'bg-white' : 'bg-purple-500' }}"></span>
            3. Etika & Hak Cipta
        </button>
        <button wire:click="$set('activeTab', 'cyberbullying')" 
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'cyberbullying' ? 'bg-rose-600 text-white shadow-md shadow-rose-600/20' : 'bg-white text-gray-600 hover:text-rose-700 hover:bg-rose-50' }}">
            <span class="w-2 h-2 rounded-full {{ $activeTab === 'cyberbullying' ? 'bg-white' : 'bg-rose-500' }}"></span>
            4. Pencegahan Cyberbullying
        </button>
        <button wire:click="$set('activeTab', 'belajar')" 
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'belajar' ? 'bg-purple-700 text-white shadow-md shadow-purple-700/20' : 'bg-white text-gray-600 hover:text-purple-700 hover:bg-purple-50' }}">
            <span class="w-2 h-2 rounded-full {{ $activeTab === 'belajar' ? 'bg-white' : 'bg-purple-500' }}"></span>
            5. Teknologi untuk Belajar
        </button>
        <button wire:click="$set('activeTab', 'kuis')" 
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'kuis' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/20' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Uji Pemahaman (5 Soal)
        </button>
    </div>

    <!-- Konten Tab 1: Keterampilan Informasi dan Berpikir Kritis (Cek Fakta) -->
    @if ($activeTab === 'kritis')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">1</div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900">Keterampilan Informasi & Berpikir Kritis (Cek Fakta)</h3>
                    <p class="text-xs text-gray-500">Membedakan informasi faktual, opini, iklan, dan informasi menyesatkan sebelum percaya atau membagikannya.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="p-5 rounded-2xl bg-purple-50/60 border border-purple-100 space-y-3">
                    <h4 class="font-bold text-sm text-purple-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        5 Langkah Cek Fakta Sebelum Percaya
                    </h4>
                    <ul class="text-xs text-gray-700 space-y-2">
                        <li><strong>1. Identitas Penulis/Penerbit:</strong> Siapa yang membuat konten tersebut? Apakah dari instansi resmi sekolah, media terverifikasi, atau akun anonim?</li>
                        <li><strong>2. Tanggal Publikasi:</strong> Kapan berita/info itu dibuat? Hati-hati dengan kabar lama yang diunggah ulang seolah baru terjadi.</li>
                        <li><strong>3. Bukti yang Disertakan:</strong> Apakah ada data, surat edaran resmi, atau sumber rujukan yang jelas—bukan sekadar "katanya"?</li>
                        <li><strong>4. Tujuan Konten:</strong> Bedakan apakah konten itu <em>fakta</em>, <em>opini pribadi</em>, <em>iklan/promosi</em>, atau pancingan klik (<em>clickbait</em>).</li>
                        <li><strong>5. Perbandingan Sumber:</strong> Cek silang minimal ke 2 sumber tepercaya sebelum menekan tombol "Teruskan/Bagikan".</li>
                    </ul>
                </div>

                <div class="p-5 rounded-2xl bg-indigo-50/60 border border-indigo-100 space-y-3">
                    <h4 class="font-bold text-sm text-indigo-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Kenali Ciri Informasi Menyesatkan (Hoaks)
                    </h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Waspadai pesan berantai di grup WhatsApp atau video pendek dengan judul provokatif ("SEBARKAN SEGERA!", "RESMI LIBUR BESOK!"), huruf kapital berlebihan, tidak menyertakan tanggal, atau tautan mencurigakan ke situs tidak resmi.
                    </p>
                    <div class="p-3 bg-white rounded-xl border border-indigo-100 text-xs text-indigo-800">
                        <strong>Aturan Emas:</strong> Berhenti sejenak sebelum meneruskan informasi yang belum terverifikasi. Tidak ikut menyebarkan hoaks berarti ikut melindungi teman sekelas.
                    </div>
                </div>
            </div>

            <!-- Contoh Kasus Sekolah SMA Sesuai Proposal Bab III.C.2 -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-700">Contoh Kasus Sekolah SMA</span>
                <h5 class="text-sm font-bold text-gray-900">Informasi Viral di Grup Kelas & Tautan Bantuan PIP Palsu</h5>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Beredar pesan berantai di grup kelas mengenai "Pencairan Bantuan PIP Rp 1.500.000 Hari Ini" lengkap dengan tautan formulir tidak resmi yang meminta NISN, kata sandi email, dan foto kartu pelajar.
                    <br><strong>Tindakan Literasi Kritis:</strong> <strong>Jangan klik atau isi data!</strong> Cek kebenarannya langsung kepada Wali Kelas, Tata Usaha, atau Guru BK, lalu ingatkan teman agar tidak meneruskan pesan penipuan tersebut.
                </p>
            </div>
        </div>
    @endif

    <!-- Konten Tab 2: Keamanan, Privasi & Jejak Digital -->
    @if ($activeTab === 'keamanan')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">2</div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900">Keamanan, Privasi & Jejak Digital</h3>
                    <p class="text-xs text-gray-500">Melindungi kata sandi, autentikasi akun, izin aplikasi, data pribadi, dan menyadari dampak jangka panjang jejak digital.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <div class="p-5 rounded-2xl bg-white border border-purple-100 shadow-xs space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs">A</div>
                    <h4 class="font-bold text-sm text-gray-900">Kata Sandi & Autentikasi</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Gunakan sandi unik (minimal 10–12 karakter kombinasi huruf, angka, simbol) dan aktifkan <strong>Autentikasi 2 Faktor (2FA)</strong> di WhatsApp, email, dan media sosial. Jangan samakan sandi di semua akun.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-purple-100 shadow-xs space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs">B</div>
                    <h4 class="font-bold text-sm text-gray-900">Pengaturan Privasi & Izin</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Atur siapa yang bisa melihat profil, cerita (story), dan nomor telepon Anda. Periksa izin aplikasi di ponsel—matikan akses lokasi, kamera, dan kontak untuk aplikasi yang tidak membutuhkannya.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-purple-100 shadow-xs space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">C</div>
                    <h4 class="font-bold text-sm text-gray-900">Hati-hati Foto & Lokasi</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Hindari membagikan lokasi rumah, jadwal pulang sekolah real-time, foto kartu pelajar, rapor, atau KTP orang tua di media sosial publik karena berisiko disalahgunakan.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-amber-200 shadow-xs space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs">D</div>
                    <h4 class="font-bold text-sm text-gray-900">Kesadaran Jejak Digital</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Setiap unggahan, komentar, dan foto yang dikirim dapat <strong>bertahan lama, di-screenshot, dan tersebar</strong> meski sudah dihapus. Jaga reputasi digital Anda demi studi lanjut dan masa depan karier.
                    </p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <strong>Ingat Prinsip Data Pribadi:</strong> Jangan pernah membagikan kode OTP, kata sandi, alamat rumah, atau nomor identitas kepada orang yang tidak dikenal, termasuk dalam grup atau formulir daring yang tidak resmi.
                </div>
            </div>
        </div>
    @endif

    <!-- Konten Tab 3: Etika Komunikasi & Tanggung Jawab Digital -->
    @if ($activeTab === 'etika')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">3</div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900">Etika Komunikasi & Tanggung Jawab Digital</h3>
                    <p class="text-xs text-gray-500">Berkomunikasi santun di grup kelas dan media sosial, menghormati privasi teman, serta menghargai hak cipta.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="p-5 rounded-2xl bg-purple-50/60 border border-purple-100 space-y-2.5">
                    <h4 class="font-bold text-sm text-purple-900">Santun di Grup Kelas & Menghubungi Guru</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Biasakan sopan santun saat berinteraksi di grup kelas maupun mengirim pesan kepada Guru BK / Wali Kelas:
                    </p>
                    <ol class="text-xs text-gray-700 list-decimal pl-4 space-y-1">
                        <li>Awali dengan salam pembuka yang sopan (Selamat pagi/siang atau Assalamu'alaikum).</li>
                        <li>Sebutkan identitas diri dengan jelas (Nama lengkap dan Kelas X/XI/XII).</li>
                        <li>Sampaikan maksud pesan secara ringkas, sopan, dan tidak menggunakan bahasa kasar.</li>
                        <li>Hargai perbedaan pendapat di grup kelas dan hindari komentar yang merendahkan.</li>
                        <li>Perhatikan waktu yang wajar (hindari menghubungi guru di larut malam kecuali darurat).</li>
                    </ol>
                </div>

                <div class="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-100 space-y-3">
                    <h4 class="font-bold text-sm text-emerald-900">Izin Sebelum Berbagi & Menghormati Hak Cipta</h4>
                    <ul class="text-xs text-gray-700 space-y-2">
                        <li><strong>Minta Izin Teman:</strong> Selalu tanyakan persetujuan teman sebelum mengunggah foto, video candid, atau tangkapan layar percakapan mereka ke media sosial.</li>
                        <li><strong>Komentar Bertanggung Jawab:</strong> Pikirkan perasaan orang lain sebelum menulis komentar—ingat bahwa di balik layar ada manusia sungguhan.</li>
                        <li><strong>Hargai Hak Cipta:</strong> Jangan mengklaim karya gambar, tulisan, desain, atau video milik orang lain sebagai milik sendiri. Cantumkan nama pembuat atau sumbernya.</li>
                    </ul>
                </div>
            </div>

            <!-- Contoh Kasus Sekolah -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-700">Contoh Kasus Sekolah SMA</span>
                <h5 class="text-sm font-bold text-gray-900">Mengunggah Foto Candid Teman Tanpa Izin di Media Sosial</h5>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Saat jam istirahat, seorang teman memotret teman lain yang sedang tertidur lalu mengunggahnya ke story dengan keterangan yang menertawakan.
                    <br><strong>Sikap Etis:</strong> Meminta izin sebelum memposting foto orang lain, tidak ikut menertawakan atau membagikan ulang, dan segera menghapus unggahan jika teman tersebut merasa tidak nyaman.
                </p>
            </div>
        </div>
    @endif

    <!-- Konten Tab 4: Pencegahan Perundungan Siber (Cyberbullying) - DIMENSI KHUSUS PROPOSAL BARU -->
    @if ($activeTab === 'cyberbullying')
        <div class="bg-white/95 backdrop-blur-md border border-rose-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">4</div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900">Pencegahan Perundungan Siber (Cyberbullying)</h3>
                    <p class="text-xs text-gray-500">Mengenali bentuk perundungan daring, dampaknya, langkah aman menyimpan bukti, dan cara mencari bantuan.</p>
                </div>
            </div>

            <!-- Prinsip Dukungan Korban (Sesuai Proposal Bab III.C.3) -->
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <div>
                    <strong>Kamu Tidak Sendirian & Bukan Salah Korban:</strong> Jika kamu mengalami perundungan siber, ingatlah bahwa perundungan <em>tidak pernah</em> menjadi kesalahan korban. Kamu berhak merasa aman dan berhak mendapatkan perlindungan dari Guru BK atau orang dewasa tepercaya.
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-5 rounded-2xl bg-rose-50/50 border border-rose-100 space-y-2.5">
                    <h4 class="font-bold text-sm text-rose-900">Bentuk & Dampak Cyberbullying</h4>
                    <ul class="text-xs text-gray-700 space-y-2">
                        <li><strong>Komentar Merendahkan:</strong> Mengejek fisik, latar belakang, atau memaki di kolom komentar / grup kelas.</li>
                        <li><strong>Menyebar Konten Mempermalukan:</strong> Membagikan foto/video aib, meme ejekan, atau rumor palsu tanpa izin.</li>
                        <li><strong>Pengucilan & Ancaman Daring:</strong> Sengaja mengeluarkan teman dari grup untuk mengucilkan, atau mengirim pesan ancaman/intimidasi.</li>
                        <li><strong>Dampaknya:</strong> Menurunkan rasa percaya diri, membuat cemas/takut ke sekolah, mengganggu tidur, dan menurunkan semangat belajar.</li>
                    </ul>
                </div>

                <div class="p-5 rounded-2xl bg-purple-50/60 border border-purple-100 space-y-2.5">
                    <h4 class="font-bold text-sm text-purple-900">4 Langkah Aman Menghadapi Cyberbullying</h4>
                    <ol class="text-xs text-gray-700 list-decimal pl-4 space-y-2">
                        <li><strong>Jangan Membalas & Jangan Ikut Menyebar:</strong> Membalas dengan emosi sering memicu serangan lebih lanjut. Jika melihat teman dirundung, jangan ikut membagikan kontennya.</li>
                        <li><strong>Simpan Bukti Secara Aman:</strong> Ambil tangkapan layar (<em>screenshot</em>) pesan, komentar, nama akun pelaku, serta catat tanggal kejadian, lalu simpan di folder pribadi.</li>
                        <li><strong>Blokir & Laporkan Akun:</strong> Gunakan fitur <em>Block</em> dan <em>Report</em> pada aplikasi media sosial agar pelaku tidak lagi bisa menghubungi Anda.</li>
                        <li><strong>Lapor ke Guru BK / Orang Dewasa Tepercaya:</strong> Ceritakan kepada Guru BK, Wali Kelas, atau orang tua/wali agar mendapatkan pendampingan aman tanpa risiko pembalasan.</li>
                    </ol>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-gray-700">
                    Sedang mengalami atau menyaksikan perundungan siber di lingkungan sekolah? Hubungi Guru BK secara aman dan rahasia.
                </p>
                <a href="{{ route('digiself.bantuan') }}" wire:navigate class="inline-flex items-center justify-center px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl whitespace-nowrap transition">
                    Buka Menu Bantuan BK &rarr;
                </a>
            </div>
        </div>
    @endif

    <!-- Konten Tab 5: Penggunaan Teknologi untuk Belajar - DIMENSI KHUSUS PROPOSAL BARU -->
    @if ($activeTab === 'belajar')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">5</div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900">Penggunaan Teknologi untuk Belajar</h3>
                    <p class="text-xs text-gray-500">Memanfaatkan mesin pencari dan aplikasi belajar untuk memperdalam pemahaman, mengutip benar, dan menghindari plagiarisme.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2">
                <div class="p-5 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-2">
                    <h4 class="font-bold text-sm text-purple-900">Pencarian Sumber Belajar Kredibel</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Gunakan kata kunci spesifik di mesin pencari dan prioritaskan sumber pendidikan tepercaya (buku digital Kemendikbud, situs edukasi resmi, video pembelajaran terverifikasi) untuk memahami konsep materi pelajaran sekolah.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-purple-100 shadow-xs space-y-2">
                    <h4 class="font-bold text-sm text-gray-900">Hindari Plagiarisme & Jawaban Instan</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Jangan hanya menyalin-tempel (<em>copy-paste</em>) dari internet atau alat jawaban instan tanpa membaca. Pahami inti materinya, tulis ulang dengan bahasa sendiri, dan selalu cantumkan sumber kutipan dengan benar.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-purple-100 shadow-xs space-y-2">
                    <h4 class="font-bold text-sm text-gray-900">Jaga Kesehatan Mata & Tidur</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Terapkan aturan <strong>20-20-20</strong> (setiap 20 menit melihat layar, istirahatkan mata 20 detik ke objek sejauh 6 meter) dan hentikan gawai minimal 30–45 menit sebelum tidur agar siap belajar esok hari.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Konten Tab 6: Kuis Pemahaman Literasi Digital (5 Soal SMA) -->
    @if ($activeTab === 'kuis')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Evaluasi Pemahaman Siswa</span>
                    <h3 class="text-xl font-extrabold text-gray-900">Uji Pemahaman 5 Dimensi Literasi Digital</h3>
                    <p class="text-xs text-gray-500">Jawab 5 studi kasus kehidupan siswa SMA berikut. Tidak ada sanksi nilai—ini hanya untuk melatih kepekaan digital Anda.</p>
                </div>
            </div>

            @if ($score !== null)
                <div class="p-5 rounded-2xl {{ $score >= 80 ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-amber-50 border border-amber-200 text-amber-900' }} space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider">Hasil Latihan Pemahaman</span>
                        <span class="text-2xl font-black">{{ $score }}/100</span>
                    </div>
                    <p class="text-xs leading-relaxed">{{ $feedback }}</p>
                    <button wire:click="$set('score', null)" class="text-xs font-bold underline mt-2 inline-block">
                        Ulangi Kuis
                    </button>
                </div>
            @endif

            <form wire:submit.prevent="submitQuiz" class="space-y-5">
                <!-- Soal 1: Cek Fakta -->
                <div class="p-5 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-3">
                    <p class="text-xs font-bold text-gray-800">1. [Cek Fakta] Di grup kelas beredar pesan viral bertuliskan "SEBARKAN! Bantuan PIP Cair Hari Ini" dengan tautan formulir asing yang meminta NISN dan sandi email. Tindakan terbaik adalah:</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q1" value="a" class="text-purple-600 focus:ring-purple-500">
                            <span>A. Langsung meneruskan ke grup teman lain supaya tidak ketinggalan.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q1" value="b" class="text-purple-600 focus:ring-purple-500">
                            <span>B. Segera mengisi NISN dan kata sandi email di tautan tersebut.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q1" value="c" class="text-purple-600 focus:ring-purple-500">
                            <span>C. Tidak mengisi maupun menyebarkan, lalu memeriksa kebenarannya ke Wali Kelas / pihak sekolah resmi.</span>
                        </label>
                    </div>
                    @error('q1') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Soal 2: Keamanan & Jejak Digital -->
                <div class="p-5 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-3">
                    <p class="text-xs font-bold text-gray-800">2. [Keamanan & Jejak Digital] Langkah paling aman untuk melindungi akun dan privasi pelajar di media sosial adalah:</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q2" value="a" class="text-purple-600 focus:ring-purple-500">
                            <span>A. Mengunggah foto kartu pelajar dan alamat rumah agar mudah dikenali teman baru.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q2" value="b" class="text-purple-600 focus:ring-purple-500">
                            <span>B. Menggunakan kata sandi unik, mengaktifkan autentikasi 2 langkah (2FA), mengatur privasi akun, dan menjaga jejak digital.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q2" value="c" class="text-purple-600 focus:ring-purple-500">
                            <span>C. Memakai tanggal lahir sebagai kata sandi yang sama di semua aplikasi.</span>
                        </label>
                    </div>
                    @error('q2') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Soal 3: Etika Komunikasi -->
                <div class="p-5 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-3">
                    <p class="text-xs font-bold text-gray-800">3. [Etika Digital] Sebelum mengunggah foto teman sekelas ke media sosial atau menghubungi Guru BK melalui chat, sikap yang paling etis adalah:</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q3" value="a" class="text-purple-600 focus:ring-purple-500">
                            <span>A. Meminta izin teman sebelum mengunggah fotonya, serta memberi salam, menyebut nama & kelas, dan berbahasa santun saat menghubungi guru.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q3" value="b" class="text-purple-600 focus:ring-purple-500">
                            <span>B. Bebas mengunggah foto candid teman tanpa izin karena dianggap bercanda.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q3" value="c" class="text-purple-600 focus:ring-purple-500">
                            <span>C. Mengirim pesan "P" berkali-kali di tengah malam kepada guru.</span>
                        </label>
                    </div>
                    @error('q3') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Soal 4: Pencegahan Cyberbullying -->
                <div class="p-5 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-3">
                    <p class="text-xs font-bold text-gray-800">4. [Cyberbullying] Jika Anda atau teman mengalami komentar merendahkan dan penyebaran konten memalukan di media sosial, langkah aman yang tepat adalah:</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q4" value="a" class="text-purple-600 focus:ring-purple-500">
                            <span>A. Membalas dengan ejekan yang lebih kasar dan menyebarkan balik aib pelaku.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q4" value="b" class="text-purple-600 focus:ring-purple-500">
                            <span>B. Tidak ikut menyebarkan, menyimpan bukti (screenshot) secara aman, memblokir/melaporkan akun, dan meminta bantuan Guru BK atau orang dewasa tepercaya.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q4" value="c" class="text-purple-600 focus:ring-purple-500">
                            <span>C. Memendam sendiri sambil menyalahkan diri sendiri tanpa bercerita kepada siapa pun.</span>
                        </label>
                    </div>
                    @error('q4') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Soal 5: Teknologi untuk Belajar -->
                <div class="p-5 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-3">
                    <p class="text-xs font-bold text-gray-800">5. [Teknologi untuk Belajar] Cara menggunakan internet dan aplikasi belajar yang bertanggung jawab saat mengerjakan tugas sekolah adalah:</p>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q5" value="a" class="text-purple-600 focus:ring-purple-500">
                            <span>A. Langsung menyalin penuh (copy-paste) jawaban pertama yang muncul tanpa dibaca dan tanpa mencantumkan sumber.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q5" value="b" class="text-purple-600 focus:ring-purple-500">
                            <span>B. Mengandalkan jawaban instan untuk semua tugas tanpa berusaha memahami materinya.</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="q5" value="c" class="text-purple-600 focus:ring-purple-500">
                            <span>C. Membandingkan sumber belajar tepercaya, memahami konsepnya, menulis dengan bahasa sendiri, dan mencantumkan sumber rujukan.</span>
                        </label>
                    </div>
                    @error('q5') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Periksa Jawaban Kuis
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
