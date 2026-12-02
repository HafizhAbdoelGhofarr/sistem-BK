<?php

namespace App\Support;

class DigiselfDefaults
{
    public static function for(string $modul): array
    {
        return match ($modul) {
            'beranda' => static::beranda(),
            'literasi' => static::literasi(),
            'refleksi' => static::refleksi(),
            'regulasi' => static::regulasi(),
            'rencana-aksi' => static::rencanaAksi(),
            'jurnal' => static::jurnal(),
            'bantuan' => static::bantuan(),
            'tentang' => static::tentang(),
            default => [],
        };
    }

    public static function beranda(): array
    {
        return [
            'hero_badge' => 'DIGISELF • Khusus Peserta Didik SMA Kelas X–XII',
            'hero_title' => 'Kembangkan Literasi Digital & Kendalikan Kebiasaan Gawai Anda',
            'hero_desc' => 'DIGISELF dirancang sebagai media pendukung layanan BK sekolah yang edukatif, preventif, dan reflektif untuk membantu peserta didik SMA menggunakan teknologi secara kritis, aman, etis, mencegah perundungan siber, serta mengelola waktu layar dan fokus belajar secara terarah.',
            'jenjang_title' => 'Manfaat DIGISELF Sesuai Tingkat Kelas Anda',
            'jenjang_badge' => 'Kelas X • XI • XII',
            'jenjang_items' => [
                [
                    'label' => 'Kelas X',
                    'judul' => 'Adaptasi & Kebiasaan Belajar',
                    'isi' => 'Menyesuaikan diri dengan lingkungan dan tuntutan belajar SMA, membangun kebiasaan menggunakan gawai secara sehat, serta beretika di grup kelas baru.',
                ],
                [
                    'label' => 'Kelas XI',
                    'judul' => 'Seimbangkan Tugas & Organisasi',
                    'isi' => 'Mengelola peningkatan beban akademik, kegiatan ekstrakurikuler/organisasi, pengembangan minat, dan aktivitas sosial agar tidak terganggu distraksi gawai.',
                ],
                [
                    'label' => 'Kelas XII',
                    'judul' => 'Persiapan Ujian, Studi Lanjut & Karier',
                    'isi' => 'Mengatur waktu fokus menghadapi ujian akhir, menilai informasi seleksi perguruan tinggi/dunia kerja secara kritis, serta menjaga reputasi dan jejak digital.',
                ],
            ],
            'alur_title' => 'Alur Penggunaan Media DIGISELF',
            'alur_subtitle' => 'Belajar materi → refleksi → memilih strategi → menyusun rencana → memantau → mengevaluasi',
            'alur_items' => [
                ['judul' => 'Beranda', 'isi' => 'Membaca tujuan, manfaat, dan petunjuk penggunaan DIGISELF.', 'aksi' => 'Titik Mulai', 'route' => 'digiself.beranda'],
                ['judul' => 'Literasi Digital', 'isi' => 'Mempelajari cek fakta, privasi, jejak digital, etika, cyberbullying, & belajar.', 'aksi' => 'Pelajari →', 'route' => 'digiself.literasi'],
                ['judul' => 'Refleksi Kebiasaan', 'isi' => 'Mengenali durasi, tujuan, pemicu, dan potensi distraksi gawai.', 'aksi' => 'Isi Form →', 'route' => 'digiself.refleksi'],
                ['judul' => 'Regulasi Diri', 'isi' => 'Memilih strategi fokus, mengatur notifikasi, dan menetapkan prioritas.', 'aksi' => 'Pilih Strategi →', 'route' => 'digiself.regulasi'],
                ['judul' => 'Rencana Aksi', 'isi' => 'Menentukan target, langkah konkret, waktu pelaksanaan, & tanda kemajuan.', 'aksi' => 'Buat Target →', 'route' => 'digiself.rencana-aksi'],
                ['judul' => 'Jurnal & Evaluasi', 'isi' => 'Mencatat pengalaman, hambatan, keberhasilan, & langkah penyesuaian.', 'aksi' => 'Tulis Catatan →', 'route' => 'digiself.jurnal'],
            ],
            'menu_items' => [
                ['judul' => 'Literasi Digital', 'isi' => 'Materi 5 dimensi: cek fakta & evaluasi sumber, keamanan & jejak digital, etika komunikasi & hak cipta, pencegahan cyberbullying, serta teknologi untuk belajar.', 'aksi' => 'Buka Materi & Kuis →', 'route' => 'digiself.literasi'],
                ['judul' => 'Refleksi Kebiasaan', 'isi' => 'Mengenali durasi waktu layar, tujuan pemakaian, situasi pemicu (notifikasi, gim, video pendek), dan dampaknya terhadap belajar serta istirahat.', 'aksi' => 'Mulai Refleksi →', 'route' => 'digiself.refleksi'],
                ['judul' => 'Regulasi Diri', 'isi' => 'Latihan penetapan tujuan, pengelolaan waktu seimbang, pengaturan notifikasi & distraksi, pemantauan perilaku, dan evaluasi diri + Timer Pomodoro.', 'aksi' => 'Pelajari Strategi →', 'route' => 'digiself.regulasi'],
                ['judul' => 'Rencana Aksi', 'isi' => 'Ubah refleksi menjadi target perubahan kebiasaan digital yang spesifik, realistis, dan terukur lengkap dengan jadwal dan tanda kemajuan.', 'aksi' => 'Susun Rencana Aksi →', 'route' => 'digiself.rencana-aksi'],
                ['judul' => 'Jurnal & Evaluasi', 'isi' => 'Catat pelaksanaan rencana, hambatan yang muncul, keberhasilan harian, dan langkah penyesuaian tanpa menghakimi diri sendiri.', 'aksi' => 'Catat Jurnal →', 'route' => 'digiself.jurnal'],
                ['judul' => 'Bantuan BK', 'isi' => 'Alur konsultasi Guru BK sekolah, panduan aman pelaporan perundungan siber, dan formulir permohonan konseling langsung.', 'aksi' => 'Akses Layanan Guru BK →', 'route' => 'digiself.bantuan'],
                ['judul' => 'Tentang & Privasi', 'isi' => 'Penjelasan batas fungsi media (bukan diagnosis & tidak memantau diam-diam), perlindungan peserta didik usia < 18 tahun, dan prinsip privasi.', 'aksi' => 'Baca Kebijakan Privasi →', 'route' => 'digiself.tentang'],
                ['judul' => 'Petunjuk Penggunaan', 'isi' => 'Tidak wajib menyelesaikan semua aktivitas dalam satu sesi. Gunakan secara bertahap dan jangan menuliskan data sensitif di kolom refleksi.', 'aksi' => 'Fleksibel • Aman • Mandiri', 'route' => ''],
            ],
        ];
    }

    public static function literasi(): array
    {
        return [
            'tabs' => [
                [
                    'key' => 'kritis',
                    'label' => '1. Cek Fakta & Kritis',
                    'judul' => 'Keterampilan Informasi & Berpikir Kritis (Cek Fakta)',
                    'subjudul' => 'Membedakan informasi faktual, opini, iklan, dan informasi menyesatkan sebelum percaya atau membagikannya.',
                    'cards' => [
                        [
                            'judul' => '5 Langkah Cek Fakta Sebelum Percaya',
                            'isi' => "1. Identitas Penulis/Penerbit: Pastikan berasal dari instansi resmi sekolah, media terverifikasi, bukan akun anonim.\n2. Tanggal Publikasi: Periksa kapan info dibuat agar tidak terjebak kabar lama yang diunggah ulang.\n3. Bukti yang Disertakan: Pastikan ada data, surat edaran resmi, atau rujukan jelas.\n4. Tujuan Konten: Bedakan fakta, opini pribadi, iklan/promosi, atau clickbait.\n5. Perbandingan Sumber: Cek silang minimal ke 2 sumber tepercaya sebelum meneruskan pesan.",
                            'catatan' => '',
                            'tipe' => 'utama',
                        ],
                        [
                            'judul' => 'Kenali Ciri Informasi Menyesatkan (Hoaks)',
                            'isi' => 'Waspadai pesan berantai di grup WhatsApp atau video pendek dengan judul provokatif ("SEBARKAN SEGERA!", "RESMI LIBUR BESOK!"), huruf kapital berlebihan, tidak menyertakan tanggal, atau tautan mencurigakan ke situs tidak resmi.',
                            'catatan' => 'Aturan Emas: Berhenti sejenak sebelum meneruskan informasi yang belum terverifikasi. Tidak ikut menyebarkan hoaks berarti ikut melindungi teman sekelas.',
                            'tipe' => 'info',
                        ],
                        [
                            'judul' => 'Contoh Kasus Sekolah SMA: Informasi Viral di Grup Kelas & Tautan PIP Palsu',
                            'isi' => 'Beredar pesan berantai di grup kelas mengenai "Pencairan Bantuan PIP Rp 1.500.000 Hari Ini" lengkap dengan tautan formulir tidak resmi yang meminta NISN, kata sandi email, dan foto kartu pelajar.',
                            'catatan' => 'Tindakan Literasi Kritis: Jangan klik atau isi data! Cek kebenarannya langsung kepada Wali Kelas, Tata Usaha, atau Guru BK.',
                            'tipe' => 'kasus',
                        ],
                    ],
                ],
                [
                    'key' => 'keamanan',
                    'label' => '2. Keamanan & Jejak Digital',
                    'judul' => 'Keamanan, Privasi & Jejak Digital',
                    'subjudul' => 'Melindungi kata sandi, autentikasi akun, izin aplikasi, data pribadi, dan menyadari dampak jangka panjang jejak digital.',
                    'cards' => [
                        [
                            'judul' => 'A. Kata Sandi & Autentikasi 2 Langkah (2FA)',
                            'isi' => 'Gunakan sandi unik (minimal 10–12 karakter kombinasi huruf, angka, simbol) dan aktifkan Autentikasi 2 Faktor (2FA) di WhatsApp, email, dan media sosial. Jangan samakan sandi di semua akun.',
                            'catatan' => '',
                            'tipe' => 'utama',
                        ],
                        [
                            'judul' => 'B. Pengaturan Privasi & Izin Aplikasi',
                            'isi' => 'Atur siapa yang bisa melihat profil, story, dan nomor telepon Anda. Periksa izin aplikasi di ponsel—matikan akses lokasi, kamera, dan kontak untuk aplikasi yang tidak membutuhkannya.',
                            'catatan' => '',
                            'tipe' => 'utama',
                        ],
                        [
                            'judul' => 'C. Hati-hati Membagikan Foto & Lokasi',
                            'isi' => 'Hindari membagikan lokasi rumah, jadwal pulang sekolah real-time, foto kartu pelajar, rapor, atau KTP orang tua di media sosial publik karena berisiko disalahgunakan.',
                            'catatan' => '',
                            'tipe' => 'info',
                        ],
                        [
                            'judul' => 'D. Kesadaran Jejak Digital',
                            'isi' => 'Setiap unggahan, komentar, dan foto yang dikirim dapat bertahan lama, di-screenshot, dan tersebar meski sudah dihapus. Jaga reputasi digital Anda demi studi lanjut dan masa depan karier.',
                            'catatan' => 'Jangan pernah membagikan kode OTP, kata sandi, alamat rumah, atau nomor identitas kepada orang tidak dikenal.',
                            'tipe' => 'peringatan',
                        ],
                    ],
                ],
                [
                    'key' => 'etika',
                    'label' => '3. Etika & Hak Cipta',
                    'judul' => 'Etika Komunikasi & Tanggung Jawab Digital',
                    'subjudul' => 'Berkomunikasi santun di grup kelas dan media sosial, menghormati privasi teman, serta menghargai hak cipta.',
                    'cards' => [
                        [
                            'judul' => 'Santun di Grup Kelas & Menghubungi Guru',
                            'isi' => "1. Awali dengan salam pembuka yang sopan (Selamat pagi/siang atau Assalamu'alaikum).\n2. Sebutkan identitas diri dengan jelas (Nama lengkap dan Kelas X/XI/XII).\n3. Sampaikan maksud pesan secara ringkas, sopan, dan tidak menggunakan bahasa kasar.\n4. Hargai perbedaan pendapat di grup kelas dan hindari komentar yang merendahkan.\n5. Perhatikan waktu yang wajar (hindari menghubungi guru di larut malam kecuali darurat).",
                            'catatan' => '',
                            'tipe' => 'utama',
                        ],
                        [
                            'judul' => 'Izin Sebelum Berbagi & Menghormati Hak Cipta',
                            'isi' => "• Minta Izin Teman: Selalu tanyakan persetujuan teman sebelum mengunggah foto, video candid, atau tangkapan layar percakapan mereka ke media sosial.\n• Komentar Bertanggung Jawab: Pikirkan perasaan orang lain sebelum menulis komentar.\n• Hargai Hak Cipta: Jangan mengklaim karya gambar, tulisan, desain, atau video milik orang lain sebagai milik sendiri. Cantumkan sumbernya.",
                            'catatan' => '',
                            'tipe' => 'info',
                        ],
                        [
                            'judul' => 'Contoh Kasus Sekolah SMA: Mengunggah Foto Candid Teman Tanpa Izin',
                            'isi' => 'Saat jam istirahat, seorang teman memotret teman lain yang sedang tertidur lalu mengunggahnya ke story dengan keterangan yang menertawakan.',
                            'catatan' => 'Sikap Etis: Meminta izin sebelum memposting foto orang lain, tidak ikut menertawakan atau membagikan ulang, dan segera menghapus unggahan jika teman merasa tidak nyaman.',
                            'tipe' => 'kasus',
                        ],
                    ],
                ],
                [
                    'key' => 'cyberbullying',
                    'label' => '4. Pencegahan Cyberbullying',
                    'judul' => 'Pencegahan Perundungan Siber (Cyberbullying)',
                    'subjudul' => 'Mengenali bentuk perundungan daring, dampaknya, langkah aman menyimpan bukti, dan cara mencari bantuan.',
                    'cards' => [
                        [
                            'judul' => 'Kamu Tidak Sendirian & Bukan Salah Korban',
                            'isi' => 'Jika kamu mengalami perundungan siber, ingatlah bahwa perundungan tidak pernah menjadi kesalahan korban. Kamu berhak merasa aman dan berhak mendapatkan perlindungan dari Guru BK atau orang dewasa tepercaya.',
                            'catatan' => '',
                            'tipe' => 'info',
                        ],
                        [
                            'judul' => 'Bentuk & Dampak Cyberbullying',
                            'isi' => "• Komentar Merendahkan: Mengejek fisik, latar belakang, atau memaki di kolom komentar / grup kelas.\n• Menyebar Konten Mempermalukan: Membagikan foto/video aib, meme ejekan, atau rumor palsu tanpa izin.\n• Pengucilan & Ancaman Daring: Sengaja mengeluarkan teman dari grup untuk mengucilkan, atau mengirim pesan ancaman.\n• Dampaknya: Menurunkan rasa percaya diri, membuat cemas/takut ke sekolah, mengganggu tidur, dan menurunkan semangat belajar.",
                            'catatan' => '',
                            'tipe' => 'peringatan',
                        ],
                        [
                            'judul' => '4 Langkah Aman Menghadapi Cyberbullying',
                            'isi' => "1. Jangan Membalas & Jangan Ikut Menyebar: Membalas dengan emosi sering memicu serangan lebih lanjut.\n2. Simpan Bukti Secara Aman: Ambil screenshot pesan, komentar, nama akun pelaku, serta catat tanggal kejadian.\n3. Blokir & Laporkan Akun: Gunakan fitur Block dan Report pada aplikasi media sosial.\n4. Lapor ke Guru BK / Orang Dewasa Tepercaya: Ceritakan kepada Guru BK, Wali Kelas, atau orang tua/wali secara aman.",
                            'catatan' => 'Hubungi Guru BK melalui menu Bantuan BK untuk pendampingan aman dan rahasia.',
                            'tipe' => 'utama',
                        ],
                    ],
                ],
                [
                    'key' => 'belajar',
                    'label' => '5. Teknologi untuk Belajar',
                    'judul' => 'Penggunaan Teknologi untuk Belajar',
                    'subjudul' => 'Memanfaatkan mesin pencari dan aplikasi belajar untuk memperdalam pemahaman, mengutip benar, dan menghindari plagiarisme.',
                    'cards' => [
                        [
                            'judul' => 'Pencarian Sumber Belajar Kredibel',
                            'isi' => 'Gunakan kata kunci spesifik di mesin pencari dan prioritaskan sumber pendidikan tepercaya (buku digital Kemendikbud, situs edukasi resmi, video pembelajaran terverifikasi) untuk memahami konsep materi pelajaran sekolah.',
                            'catatan' => '',
                            'tipe' => 'utama',
                        ],
                        [
                            'judul' => 'Hindari Plagiarisme & Jawaban Instan',
                            'isi' => 'Jangan hanya menyalin-tempel (copy-paste) dari internet atau alat jawaban instan tanpa membaca. Pahami inti materinya, tulis ulang dengan bahasa sendiri, dan selalu cantumkan sumber kutipan dengan benar.',
                            'catatan' => '',
                            'tipe' => 'info',
                        ],
                        [
                            'judul' => 'Jaga Kesehatan Mata & Tidur',
                            'isi' => 'Terapkan aturan 20-20-20 (setiap 20 menit melihat layar, istirahatkan mata 20 detik ke objek sejauh 6 meter) dan hentikan gawai minimal 30–45 menit sebelum tidur agar siap belajar esok hari.',
                            'catatan' => '',
                            'tipe' => 'utama',
                        ],
                    ],
                ],
            ],
            'kuis_judul' => 'Uji Pemahaman Literasi Digital',
            'kuis_deskripsi' => 'Jawab studi kasus kehidupan siswa SMA berikut. Tidak ada sanksi nilai—ini hanya untuk melatih kepekaan digital Anda.',
            'kuis' => [
                [
                    'pertanyaan' => '[Cek Fakta] Di grup kelas beredar pesan viral bertuliskan "SEBARKAN! Bantuan PIP Cair Hari Ini" dengan tautan formulir asing yang meminta NISN dan sandi email. Tindakan terbaik adalah:',
                    'opsi_a' => 'Langsung meneruskan ke grup teman lain supaya tidak ketinggalan.',
                    'opsi_b' => 'Segera mengisi NISN dan kata sandi email di tautan tersebut.',
                    'opsi_c' => 'Tidak mengisi maupun menyebarkan, lalu memeriksa kebenarannya ke Wali Kelas / pihak sekolah resmi.',
                    'kunci' => 'c',
                ],
                [
                    'pertanyaan' => '[Keamanan & Jejak Digital] Langkah paling aman untuk melindungi akun dan privasi pelajar di media sosial adalah:',
                    'opsi_a' => 'Mengunggah foto kartu pelajar dan alamat rumah agar mudah dikenali teman baru.',
                    'opsi_b' => 'Menggunakan kata sandi unik, mengaktifkan autentikasi 2 langkah (2FA), mengatur privasi akun, dan menjaga jejak digital.',
                    'opsi_c' => 'Memakai tanggal lahir sebagai kata sandi yang sama di semua aplikasi.',
                    'kunci' => 'b',
                ],
                [
                    'pertanyaan' => '[Etika Digital] Sebelum mengunggah foto teman sekelas ke media sosial atau menghubungi Guru BK melalui chat, sikap yang paling etis adalah:',
                    'opsi_a' => 'Meminta izin teman sebelum mengunggah fotonya, serta memberi salam, menyebut nama & kelas, dan berbahasa santun saat menghubungi guru.',
                    'opsi_b' => 'Bebas mengunggah foto candid teman tanpa izin karena dianggap bercanda.',
                    'opsi_c' => 'Mengirim pesan "P" berkali-kali di tengah malam kepada guru.',
                    'kunci' => 'a',
                ],
                [
                    'pertanyaan' => '[Cyberbullying] Jika Anda atau teman mengalami komentar merendahkan dan penyebaran konten memalukan di media sosial, langkah aman yang tepat adalah:',
                    'opsi_a' => 'Membalas dengan ejekan yang lebih kasar dan menyebarkan balik aib pelaku.',
                    'opsi_b' => 'Tidak ikut menyebarkan, menyimpan bukti (screenshot) secara aman, memblokir/melaporkan akun, dan meminta bantuan Guru BK atau orang dewasa tepercaya.',
                    'opsi_c' => 'Memendam sendiri sambil menyalahkan diri sendiri tanpa bercerita kepada siapa pun.',
                    'kunci' => 'b',
                ],
                [
                    'pertanyaan' => '[Teknologi untuk Belajar] Cara menggunakan internet dan aplikasi belajar yang bertanggung jawab saat mengerjakan tugas sekolah adalah:',
                    'opsi_a' => 'Langsung menyalin penuh (copy-paste) jawaban pertama yang muncul tanpa dibaca dan tanpa mencantumkan sumber.',
                    'opsi_b' => 'Mengandalkan jawaban instan untuk semua tugas tanpa berusaha memahami materinya.',
                    'opsi_c' => 'Membandingkan sumber belajar tepercaya, memahami konsepnya, menulis dengan bahasa sendiri, dan mencantumkan sumber rujukan.',
                    'kunci' => 'c',
                ],
            ],
        ];
    }

    public static function refleksi(): array
    {
        return [
            'form_badge' => 'Instrumen Refleksi Diri',
            'form_judul' => 'Kenali Pola Kebiasaan Gawai Anda',
            'form_subjudul' => 'Jawablah secara santai dan jujur tanpa merasa dinilai. Catatan ini hanya untuk refleksi pribadi, bukan alat diagnosis atau peringkat psikologis.',
            'privasi_notice' => 'Prinsip Privasi: Jangan menuliskan data sensitif (kata sandi, alamat rumah, atau nomor identitas). Anda berhak melewati kolom yang bertanda opsional.',
            'info_judul' => 'Refleksi adalah Langkah Pertama Regulasi Diri',
            'info_isi' => 'Menyadari pemicu kebiasaan (habit loop) membantu Anda menghentikan siklus otomatis. Ketika Anda tahu pemicunya (misal: rasa bosan atau notifikasi masuk), Anda bisa memilih alternatif tindakan sehat sebelum menyentuh gawai.',
            'questions' => [
                [
                    'key' => 'durasi_layar',
                    'label' => 'Berapa rata-rata waktu layar (Screen Time) ponsel/laptop Anda per hari?',
                    'tipe' => 'radio',
                    'opsi' => '< 3 Jam (Rendah), 3 - 5 Jam (Sedang), 6 - 8 Jam (Tinggi), > 8 Jam (Sangat Tinggi)',
                    'placeholder' => '',
                    'wajib' => true,
                ],
                [
                    'key' => 'tujuan_penggunaan',
                    'label' => 'Untuk aktivitas apa waktu digital Anda paling banyak dihabiskan?',
                    'tipe' => 'select',
                    'opsi' => 'Tugas Sekolah & Materi Pelajaran, Video Pendek & Media Sosial (TikTok/Reels/Shorts), Streaming Video & Film (YouTube/Anime), Bermain Gim Daring (Mobile Legends/Free Fire/dll), Chatting Grup Kelas & Komunikasi',
                    'placeholder' => '-- Pilih Tujuan Terbanyak --',
                    'wajib' => true,
                ],
                [
                    'key' => 'aplikasi_distraksi',
                    'label' => 'Aplikasi atau aktivitas digital apa yang paling sering membuat Anda lupa waktu / terdistraksi?',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Video pendek TikTok/Reels, gim daring, notifikasi grup chat',
                    'wajib' => true,
                ],
                [
                    'key' => 'situasi_pemicu',
                    'label' => 'Dalam situasi apa Anda biasanya terdorong untuk membuka gawai secara refleks?',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Saat ada notifikasi masuk ketika belajar, bosan mengerjakan PR, atau sebelum tidur',
                    'wajib' => true,
                ],
                [
                    'key' => 'dampak_negatif',
                    'label' => 'Apa dampak yang Anda rasakan pada belajar, tidur, atau kegiatan sehari-hari?',
                    'tipe' => 'textarea',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Tugas tertunda karena menonton video pendek, tidur terlalu malam, atau sulit fokus di kelas',
                    'wajib' => false,
                ],
                [
                    'key' => 'catatan_refleksi',
                    'label' => 'Catatan Refleksi Pribadi & Niat Awal',
                    'tipe' => 'textarea',
                    'opsi' => '',
                    'placeholder' => 'Tuliskan pemikiran atau perasaan Anda saat ini...',
                    'wajib' => false,
                ],
            ],
        ];
    }

    public static function regulasi(): array
    {
        return [
            'dimensi_judul' => 'Dimensi Regulasi Diri Peserta Didik SMA',
            'dimensi_deskripsi' => 'Dalam konteks digital, regulasi diri berarti menggunakan perangkat berdasarkan tujuan dan kebutuhan—bukan semata-mata mengikuti notifikasi atau dorongan sesaat.',
            'dimensi_items' => [
                [
                    'judul' => 'Penetapan Tujuan',
                    'isi' => 'Menentukan tujuan yang jelas dan realistis. Contoh: Menyelesaikan satu bagian tugas sekolah sebelum membuka hiburan digital, atau membatasi pemeriksaan media sosial pada jam tertentu.',
                ],
                [
                    'judul' => 'Perencanaan & Pengelolaan Waktu',
                    'isi' => 'Menyusun jadwal yang seimbang antara belajar, istirahat, kegiatan sekolah/organisasi, aktivitas keluarga, dan hiburan agar tugas tidak menumpuk.',
                ],
                [
                    'judul' => 'Pengendalian Perhatian & Distraksi',
                    'isi' => 'Mengenali pemicu gangguan seperti notifikasi, perpindahan aplikasi, gim, atau video pendek, lalu menerapkan mode fokus, meletakkan gawai jauh dari meja belajar, atau mematikan notifikasi tidak penting.',
                ],
                [
                    'judul' => 'Pemantauan Perilaku',
                    'isi' => 'Mencatat secara sederhana apakah target penggunaan teknologi terlaksana, situasi apa yang memudahkan atau menghambat, serta dampaknya terhadap kegiatan belajar.',
                ],
                [
                    'judul' => 'Evaluasi & Penyesuaian',
                    'isi' => 'Menilai kemajuan tanpa menyalahkan diri sendiri saat target belum tercapai, mengenali hambatan utama, dan memperbaiki target atau strategi agar tetap realistis.',
                ],
            ],
            'penerapan_judul' => 'Penerapan Regulasi Diri di Kelas X–XII SMA',
            'penerapan_deskripsi' => 'Target dan latihan bersifat fleksibel agar sesuai dengan kebutuhan masing-masing peserta didik.',
            'penerapan_items' => [
                [
                    'kelas' => 'Kelas X',
                    'isi' => 'Membangun kebiasaan belajar rutin, mengatur waktu tidur, dan menyesuaikan diri dengan tuntutan pembelajaran jenjang SMA.',
                ],
                [
                    'kelas' => 'Kelas XI',
                    'isi' => 'Menyeimbangkan tugas mata pelajaran, kegiatan organisasi/OSIS, ekstrakurikuler, serta interaksi sosial tanpa kewalahan.',
                ],
                [
                    'kelas' => 'Kelas XII',
                    'isi' => 'Mengatur fokus persiapan ujian sekolah, seleksi pendidikan lanjutan (SNBP/SNBT), atau persiapan memasuki dunia kerja secara mandiri.',
                ],
            ],
            'pomodoro_judul' => 'Teknik Pomodoro Fokus',
            'pomodoro_deskripsi' => 'Fokus penuh belajar tanpa menyentuh media sosial sesuai durasi fokus, diselingi istirahat sehat.',
            'pomodoro_fokus_menit' => 25,
            'pomodoro_istirahat_menit' => 5,
            'checklist_judul' => 'Trik Cepat Pengendalian Distraksi Digital',
            'checklist_deskripsi' => 'Centang strategi yang ingin atau sudah Anda laksanakan hari ini.',
            'checklist_items' => [
                'Nyalakan Mode Fokus / Do Not Disturb saat jam belajar berlangsung.',
                'Letakkan ponsel minimal 2 meter dari meja belajar agar tidak mudah diraih.',
                'Tentukan 1 target tugas spesifik yang harus beres sebelum membuka media sosial atau gim.',
                'Terapkan aturan 20-20-20 untuk relaksasi mata dari layar gawai.',
                'Hentikan pemakaian gawai minimal 30 menit sebelum tidur di malam hari.',
                'Batasi aplikasi video pendek atau gim yang paling menyita waktu selama masa ujian.',
            ],
        ];
    }

    public static function rencanaAksi(): array
    {
        return [
            'form_badge' => 'Formulir Rencana Aksi',
            'form_judul' => 'Buat Target Perubahan Baru',
            'form_subjudul' => 'Pilih satu kebiasaan kecil yang realistis untuk Anda mulai ubah hari ini.',
            'fields' => [
                [
                    'key' => 'tujuan_perubahan',
                    'label' => 'Tujuan / Target Perubahan Kebiasaan',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Menyelesaikan 1 bagian tugas sekolah sebelum membuka video pendek/gim',
                    'wajib' => true,
                ],
                [
                    'key' => 'langkah_tindakan',
                    'label' => 'Langkah Tindakan Spesifik',
                    'tipe' => 'textarea',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Mengaktifkan mode fokus, meletakkan HP jauh dari meja belajar, dan menonaktifkan notifikasi gim/medsos saat belajar',
                    'wajib' => true,
                ],
                [
                    'key' => 'waktu_pelaksanaan',
                    'label' => 'Waktu & Frekuensi Pelaksanaan',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Setiap malam Senin - Jumat pukul 19.00 - 20.30',
                    'wajib' => true,
                ],
                [
                    'key' => 'indikator_keberhasilan',
                    'label' => 'Tanda Kemajuan / Indikator Sederhana',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Tugas sekolah selesai sebelum jam 21.00 dan tidur sebelum jam 22.00',
                    'wajib' => true,
                ],
            ],
        ];
    }

    public static function jurnal(): array
    {
        return [
            'form_badge' => 'Self-Evaluation Log',
            'form_judul' => 'Tulis Catatan Hari Ini',
            'form_subjudul' => 'Catat pelaksanaan rencana, hambatan, dan keberhasilan Anda tanpa menyalahkan diri sendiri. Bukan penilaian atau diagnosis psikologis.',
            'skala_label' => 'Skor Kontrol Diri Digital Hari Ini (1 - 5)',
            'skala_keterangan' => '1 = Sangat Sulit Dikontrol • 5 = Sangat Terkendali & Fokus',
            'fields' => [
                [
                    'key' => 'pengalaman_harian',
                    'label' => 'Pengalaman & Keberhasilan Hari Ini',
                    'tipe' => 'textarea',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Berhasil fokus belajar 1 jam tanpa menyentuh ponsel. Screen time hari ini turun 40 menit dibanding kemarin...',
                    'wajib' => true,
                ],
                [
                    'key' => 'hambatan',
                    'label' => 'Hambatan / Distraksi yang Muncul',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Notifikasi grup kelas atau ajakan main gim sempat memecah konsentrasi',
                    'wajib' => false,
                ],
                [
                    'key' => 'langkah_perbaikan',
                    'label' => 'Langkah Penyesuaian untuk Esok Hari',
                    'tipe' => 'text',
                    'opsi' => '',
                    'placeholder' => 'Contoh: Besok aktifkan mode fokus & simpan ponsel di luar meja belajar',
                    'wajib' => false,
                ],
            ],
        ];
    }

    public static function bantuan(): array
    {
        return [
            'notices' => [
                [
                    'judul' => 'Batas Penggunaan & Peran Guru BK',
                    'isi' => 'DIGISELF adalah media digital pendukung edukasi dan refleksi diri peserta didik SMA, bukan pengganti konseling langsung, bukan alat diagnosis psikologis, dan bukan sistem pemantauan diam-diam. Apabila kebiasaan digital atau konflik daring sudah mengganggu ketenangan, tidur, atau kegiatan belajar Anda, segera hubungi Guru BK sekolah atau orang dewasa tepercaya.',
                    'warna' => 'amber',
                ],
                [
                    'judul' => 'Arahan Aman Jika Mengalami Perundungan Siber (Cyberbullying)',
                    'isi' => 'Simpan tangkapan layar (screenshot) sebagai bukti di tempat aman, blokir dan laporkan akun pelaku, lalu sampaikan secara rahasia kepada Guru BK, Wali Kelas, atau orang tua/wali. Laporan ditangani dengan mengutamakan keselamatan Anda tanpa menyalahkan korban.',
                    'warna' => 'emerald',
                ],
            ],
            'indikator_judul' => 'Kapan Anda Perlu Menghubungi Layanan BK?',
            'indikator_subjudul' => 'Perhatikan beberapa tanda peringatan dini (Red Flags) berikut:',
            'indikator_items' => [
                [
                    'judul' => 'Nomophobia Akut',
                    'isi' => 'Kecemasan atau kepanikan ekstrem ketika tidak memegang gawai, baterai habis, atau berada di luar jangkauan sinyal internet.',
                ],
                [
                    'judul' => 'Insomnia Kronis',
                    'isi' => 'Pola tidur rusak total akibat begadang scrolling media sosial atau bermain gim hingga larut malam setiap hari.',
                ],
                [
                    'judul' => 'Akademik Terbengkalai',
                    'isi' => 'Nilai mata pelajaran sekolah merosot tajam, bolos berulang, atau tugas penting diabaikan karena dorongan membuka gim/gawai.',
                ],
                [
                    'judul' => 'Tekanan Emosional',
                    'isi' => 'Mengalami pelecehan daring (cyberbullying), ancaman penyebaran privasi, penipuan digital, atau perasaan terisolasi dari lingkungan nyata.',
                ],
            ],
            'kontak_badge' => 'Kanal Layanan Sekolah',
            'kontak_judul' => 'Ruang Bimbingan & Konseling Sekolah',
            'kontak_lokasi' => 'Ruang BK SMA (Temui Guru BK / Wali Kelas)',
            'kontak_jam' => 'Senin - Jumat: 07.30 - 15.00 WIB',
            'kontak_email' => 'bk@sekolah.sch.id',
            'kontak_catatan' => 'Kanal bantuan dan jadwal konsultasi mengikuti kebijakan layanan BK sekolah masing-masing.',
        ];
    }

    public static function tentang(): array
    {
        return [
            'profil_judul' => 'DIGISELF (Digital Self-Development for Students)',
            'profil_subjudul' => 'Media Digital Bimbingan dan Konseling untuk Penguatan Literasi Digital dan Regulasi Peserta Didik SMA Kelas X–XII',
            'profil_tahun' => 'Tahun Pengembangan 2026',
            'profil_cards' => [
                [
                    'label' => 'Jenis Produk',
                    'isi' => 'Media digital Bimbingan dan Konseling berbasis edukasi, refleksi diri, dan pengembangan keterampilan literasi digital serta regulasi diri.',
                ],
                [
                    'label' => 'Sasaran Pengguna',
                    'isi' => 'Utama: Peserta didik SMA kelas X, XI, dan XII. Pendukung: Guru BK / konselor sekolah dalam layanan dasar, bimbingan klasikal/kelompok, dan dukungan layanan responsif.',
                ],
                [
                    'label' => 'Materi Utama & Model Pengembangan',
                    'isi' => 'Cek fakta, keamanan & privasi, jejak digital, etika komunikasi, hak cipta, pencegahan cyberbullying, teknologi untuk belajar, pengelolaan waktu layar, fokus belajar, dan evaluasi kebiasaan (Model ADDIE).',
                ],
                [
                    'label' => 'Lembaga Pengembangan',
                    'isi' => 'Program Studi Bimbingan dan Konseling Pendidikan Islam, Fakultas Tarbiyah dan Keguruan, Universitas Islam Negeri Raden Intan Lampung.',
                ],
            ],
            'batasan_judul' => 'Batasan Produk & Hak Privasi Peserta Didik',
            'batasan_subjudul' => 'Menjamin keselamatan peserta didik SMA dan menjaga batas kewenangan layanan Bimbingan dan Konseling.',
            'batasan_items' => [
                [
                    'judul' => 'a. Batas Fungsi Media',
                    'isi' => 'DIGISELF adalah media edukasi dan refleksi diri, bukan aplikasi diagnosis, bukan pengganti konseling, dan bukan sistem pemantauan peserta didik secara diam-diam.',
                ],
                [
                    'judul' => 'b. Batas Materi',
                    'isi' => 'Materi difokuskan pada literasi digital dan regulasi diri peserta didik SMA; produk tidak dirancang untuk membahas seluruh masalah psikologis, sosial, akademik, atau klinis.',
                ],
                [
                    'judul' => 'c. Batas Otomatisasi',
                    'isi' => 'Fitur hanya membantu navigasi, penyajian materi, pencatatan rencana, dan tampilan refleksi—tidak memberi label, peringkat psikologis, diagnosis, atau keputusan layanan otomatis.',
                ],
                [
                    'judul' => 'd. Persetujuan & Usia < 18 Tahun',
                    'isi' => 'Penggunaan bagi peserta didik di bawah 18 tahun mengikuti ketentuan sekolah, menjelaskan tujuan pengumpulan data secara transparan, serta melibatkan persetujuan orang tua/wali apabila diperlukan.',
                ],
                [
                    'judul' => 'e. Minimisasi & Kendali Data',
                    'isi' => 'DIGISELF tidak meminta data sensitif (kata sandi, alamat rumah, nomor identitas) dalam aktivitas refleksi. Peserta didik memiliki kendali penuh dan berhak memilih tidak mengisi bagian refleksi tertentu.',
                ],
                [
                    'judul' => 'f. Keamanan Kasus & Batas Klaim',
                    'isi' => 'Menyediakan arahan aman pelaporan perundungan siber ke Guru BK/orang dewasa tepercaya. Produk ini merupakan prototipe awal yang terus dievaluasi kelayakan dan manfaatnya secara bertahap.',
                ],
            ],
            'tim_judul' => 'Proposal Pengembangan Teknologi Bimbingan & Konseling',
            'tim_penyusun' => 'Pata Ursida (2411080043 • Kelas E)',
            'tim_pembimbing' => 'Mega Aria Monica, M.Pd (Pengembangan Teknologi Bimbingan dan Konseling)',
            'tim_instansi' => 'Fakultas Tarbiyah dan Keguruan, Jurusan Bimbingan dan Konseling Pendidikan Islam, Universitas Islam Negeri Raden Intan Lampung, Tahun 2026.',
        ];
    }
}
