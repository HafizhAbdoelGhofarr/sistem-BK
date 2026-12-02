<?php

use App\Models\BatasStatus;
use App\Models\JenisPelanggaran;
use App\Models\TataTertib;
use App\Services\BatasStatusService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    // Modal & Form Pedoman Tata Tertib
    public bool $showPedomanModal = false;
    public string $tt_kode = 'TT-01';
    public string $tt_nama = '';
    public string $tt_deskripsi = '';

    // Modal & Form Ambang Batas Status
    public bool $showBatasModal = false;
    public int $poin_perhatian = 15;
    public int $poin_pembinaan = 35;
    public int $poin_kritis = 55;

    // Modal & Form Jenis Pelanggaran (Create / Edit)
    public bool $showPelanggaranModal = false;
    public ?int $editingId = null;
    public string $kode = '';
    public string $nama = '';
    public string $kategori = 'ringan';
    public int $poin = 5;
    public bool $is_active = true;

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    // 1. Kelola Informasi Pedoman Tata Tertib (Tahun Ajaran / Kurikulum)
    public function bukaEditPedoman(): void
    {
        $this->authorizeStaff();

        $tt = TataTertib::first();
        $this->tt_kode = $tt?->kode ?? 'TT-01';
        $this->tt_nama = $tt?->nama ?? 'Tata Tertib Kedisiplinan Siswa';
        $this->tt_deskripsi = $tt?->deskripsi ?? 'Pedoman aturan kedisiplinan sekolah, klasifikasi sanksi, dan ambang batas poin bimbingan sesuai tahun ajaran berjalan.';
        $this->showPedomanModal = true;
    }

    public function simpanPedoman(): void
    {
        $this->authorizeStaff();

        $validated = $this->validate([
            'tt_kode' => ['required', 'string', 'max:20'],
            'tt_nama' => ['required', 'string', 'max:150'],
            'tt_deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $tt = TataTertib::first();
        if ($tt) {
            $tt->update([
                'kode' => $validated['tt_kode'],
                'nama' => $validated['tt_nama'],
                'deskripsi' => $validated['tt_deskripsi'],
            ]);
        } else {
            TataTertib::create([
                'kode' => $validated['tt_kode'],
                'nama' => $validated['tt_nama'],
                'deskripsi' => $validated['tt_deskripsi'],
            ]);
        }

        $this->showPedomanModal = false;
        session()->flash('success', 'Informasi pedoman Tata Tertib berhasil diperbarui!');
    }

    // 2. Kelola Ambang Batas Poin Kedisiplinan
    public function bukaEditBatas(): void
    {
        $this->authorizeStaff();

        $batas = BatasStatus::query()->get()->keyBy('status');
        $this->poin_perhatian = (int) ($batas['perhatian']->min_poin ?? 15);
        $this->poin_pembinaan = (int) ($batas['pembinaan']->min_poin ?? 35);
        $this->poin_kritis = (int) ($batas['kritis']->min_poin ?? 55);
        $this->resetValidation();
        $this->showBatasModal = true;
    }

    public function simpanBatas(BatasStatusService $service): void
    {
        $this->authorizeStaff();

        $this->validate([
            'poin_perhatian' => ['required', 'integer', 'min:1'],
            'poin_pembinaan' => ['required', 'integer', 'gt:poin_perhatian'],
            'poin_kritis' => ['required', 'integer', 'gt:poin_pembinaan'],
        ], [
            'poin_pembinaan.gt' => 'Batas poin Pembinaan harus lebih besar dari Perhatian.',
            'poin_kritis.gt' => 'Batas poin Kritis harus lebih besar dari Pembinaan.',
        ]);

        $batas = BatasStatus::query()->get()->keyBy('status');
        if ($batas->count() === 4) {
            $service->perbarui([
                'batas' => [
                    ['id' => $batas['aman']->id, 'min_poin' => 0],
                    ['id' => $batas['perhatian']->id, 'min_poin' => $this->poin_perhatian],
                    ['id' => $batas['pembinaan']->id, 'min_poin' => $this->poin_pembinaan],
                    ['id' => $batas['kritis']->id, 'min_poin' => $this->poin_kritis],
                ],
            ]);
        }

        $this->showBatasModal = false;
        session()->flash('success', 'Ambang batas poin kedisiplinan berhasil diperbarui dan status siswa telah dihitung ulang!');
    }

    // 3. Tambah / Edit / Hapus Jenis Pelanggaran & Bobot Poin
    public function bukaTambahPelanggaran(): void
    {
        $this->authorizeStaff();

        $this->resetValidation();
        $this->editingId = null;
        $nextNum = JenisPelanggaran::count() + 1;
        $this->kode = 'P-' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);
        $this->nama = '';
        $this->kategori = 'ringan';
        $this->poin = 5;
        $this->is_active = true;
        $this->showPelanggaranModal = true;
    }

    public function bukaEditPelanggaran(int $id): void
    {
        $this->authorizeStaff();

        $this->resetValidation();
        $jp = JenisPelanggaran::findOrFail($id);
        $this->editingId = $jp->id;
        $this->kode = $jp->kode;
        $this->nama = $jp->nama;
        $this->kategori = $jp->kategori;
        $this->poin = (int) $jp->poin;
        $this->is_active = (bool) $jp->is_active;
        $this->showPelanggaranModal = true;
    }

    public function simpanPelanggaran(): void
    {
        $this->authorizeStaff();

        $uniqueRule = 'unique:jenis_pelanggaran,kode' . ($this->editingId ? ',' . $this->editingId : '');

        $validated = $this->validate([
            'kode' => ['required', 'string', 'max:20', $uniqueRule],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:ringan,sedang,berat'],
            'poin' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_active' => ['boolean'],
        ], [
            'kode.unique' => 'Kode aturan/pelanggaran sudah digunakan.',
        ]);

        $tataTertib = TataTertib::firstOrCreate(
            ['kode' => 'TT-01'],
            [
                'nama' => 'Tata Tertib Kedisiplinan Siswa',
                'deskripsi' => 'Ketentuan kedisiplinan dan tata tertib sekolah.',
            ]
        );

        if ($this->editingId) {
            $jp = JenisPelanggaran::findOrFail($this->editingId);
            $jp->update([
                'kode' => strtoupper(trim($validated['kode'])),
                'nama' => $validated['nama'],
                'kategori' => $validated['kategori'],
                'poin' => $validated['poin'],
                'is_active' => $this->is_active,
            ]);
            $msg = 'Data aturan tata tertib & bobot poin berhasil diperbarui!';
        } else {
            JenisPelanggaran::create([
                'tata_tertib_id' => $tataTertib->id,
                'kode' => strtoupper(trim($validated['kode'])),
                'nama' => $validated['nama'],
                'kategori' => $validated['kategori'],
                'poin' => $validated['poin'],
                'is_active' => $this->is_active,
            ]);
            $msg = 'Aturan tata tertib & poin baru berhasil ditambahkan!';
        }

        $this->showPelanggaranModal = false;
        $this->editingId = null;
        session()->flash('success', $msg);
    }

    public function hapusPelanggaran(int $id): void
    {
        $this->authorizeStaff();

        $jp = JenisPelanggaran::findOrFail($id);

        if ($jp->pelanggaran()->withTrashed()->exists()) {
            $jp->update(['is_active' => false]);
            session()->flash('success', 'Aturan ini sudah memiliki riwayat pencatatan siswa sehingga statusnya dinonaktifkan agar histori poin tetap aman.');
            return;
        }

        $jp->delete();
        session()->flash('success', 'Aturan tata tertib & poin berhasil dihapus!');
    }

    public function with(): array
    {
        $canManage = $this->canManage();

        $query = JenisPelanggaran::with('tataTertib')->orderBy('poin')->orderBy('kode');
        if (! $canManage) {
            $query->where('is_active', true);
        }

        return [
            'canManage' => $canManage,
            'tataTertib' => TataTertib::first(),
            'jenisPelanggaran' => $query->get(),
            'batasStatus' => BatasStatus::orderBy('min_poin')->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('dashboard') }}" wire:navigate class="hover:text-purple-700">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-purple-700 font-semibold">Buku Saku Tata Tertib</span>
                @if ($canManage)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                        Mode Kelola: Admin &amp; Guru BK
                    </span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                {{ $tataTertib->nama ?? 'Tata Tertib & Bobot Poin Pelanggaran' }}
            </h1>
            <p class="text-xs text-gray-500 mt-1 max-w-3xl leading-relaxed">
                {{ $tataTertib->deskripsi ?? 'Pedoman aturan kedisiplinan peserta didik SMA, klasifikasi sanksi, dan ambang batas poin bimbingan sesuai tahun ajaran berjalan.' }}
            </p>
        </div>

        @if ($canManage)
            <div class="flex flex-wrap items-center gap-2">
                <button wire:click="bukaEditPedoman" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-purple-800 border border-purple-200 hover:bg-purple-50 shadow-xs transition">
                    <svg class="w-3.5 h-3.5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Info Pedoman
                </button>
                <button wire:click="bukaTambahPelanggaran" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Aturan &amp; Poin
                </button>
            </div>
        @endif
    </div>

    <!-- 1. Ambang Batas Status Kedisiplinan -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100/90 rounded-3xl p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-xs font-bold text-purple-700 uppercase tracking-wider">Tingkat Penanganan</span>
                <h3 class="text-base font-extrabold text-gray-900 mt-0.5">Ambang Batas Status Kedisiplinan Siswa</h3>
                <p class="text-xs text-gray-500">Tingkat pembinaan ditentukan otomatis berdasarkan akumulasi poin pelanggaran siswa</p>
            </div>
            @if ($canManage && $batasStatus->count() === 4)
                <button wire:click="bukaEditBatas" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-800 border border-purple-200 hover:bg-purple-100 transition self-start sm:self-auto">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Edit Ambang Poin
                </button>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($batasStatus as $bs)
                <div class="p-4 rounded-2xl border {{ $bs->status === 'aman' ? 'border-emerald-200 bg-emerald-50/50' : ($bs->status === 'perhatian' ? 'border-amber-200 bg-amber-50/50' : ($bs->status === 'pembinaan' ? 'border-orange-200 bg-orange-50/50' : 'border-rose-200 bg-rose-50/50')) }}">
                    <div class="flex items-center justify-between mb-2">
                        <x-status-badge :status="$bs->status" />
                        <span class="text-xs font-bold {{ $bs->status === 'kritis' ? 'text-rose-700' : 'text-gray-800' }}">
                            &ge; {{ $bs->min_poin }} Poin
                        </span>
                    </div>
                    <div class="text-xs text-gray-600 mt-2 leading-relaxed">
                        @if ($bs->status === 'aman')
                            Siswa tertib. Bebas sanksi kedisiplinan dan berhak mengikuti seluruh program sekolah.
                        @elseif ($bs->status === 'perhatian')
                            Mendapat teguran lisan dan evaluasi komitmen kedisiplinan bersama Wali Kelas.
                        @elseif ($bs->status === 'pembinaan')
                            Wajib mengikuti sesi bimbingan konseling dan menandatangani surat perjanjian binaan.
                        @else
                            Status kritis. Pemanggilan resmi orang tua/wali ke sekolah untuk penanganan khusus.
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. Tabel Master Jenis Pelanggaran & Bobot Poin -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100/90 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-gray-900">Daftar Jenis Pelanggaran &amp; Poin Sanksi</h3>
                <p class="text-xs text-gray-500 mt-0.5">Snapshot poin pelanggaran berlaku tetap saat dicatat sesuai aturan kurikulum/tahun ajaran</p>
            </div>
            <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-full self-start sm:self-auto">
                {{ $jenisPelanggaran->count() }} Jenis Terdaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-purple-50/60 border-b border-purple-100/80 text-[11px] font-bold uppercase tracking-wider text-purple-900">
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Uraian Pelanggaran Tata Tertib</th>
                        <th class="py-3.5 px-4 text-center">Kategori</th>
                        <th class="py-3.5 px-4 text-center">Bobot Poin</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        @if ($canManage)
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($jenisPelanggaran as $jp)
                        <tr class="hover:bg-purple-50/30 transition {{ ! $jp->is_active ? 'opacity-60 bg-gray-50/60' : '' }}">
                            <td class="py-3.5 px-4 font-mono font-bold text-purple-800">{{ $jp->kode }}</td>
                            <td class="py-3.5 px-4 font-semibold text-gray-900">{{ $jp->nama }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $jp->kategori === 'berat' ? 'bg-rose-100 text-rose-800' : ($jp->kategori === 'sedang' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $jp->kategori }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center font-black text-rose-600 text-sm">
                                +{{ $jp->poin }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($jp->is_active)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-gray-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            @if ($canManage)
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button wire:click="bukaEditPelanggaran({{ $jp->id }})" type="button" class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 font-bold text-[11px] transition">
                                            Edit
                                        </button>
                                        <button wire:click="hapusPelanggaran({{ $jp->id }})" wire:confirm="Yakin ingin menghapus aturan pelanggaran {{ $jp->kode }} ini?" type="button" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold text-[11px] transition">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canManage ? 6 : 5 }}" class="py-8 text-center text-xs text-gray-400">
                                Belum ada daftar jenis pelanggaran yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal 1: Edit Info Pedoman Tata Tertib (Khusus Admin & Guru BK) -->
    @if ($canManage && $showPedomanModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Kelola Pedoman Sekolah</span>
                        <h3 class="text-lg font-extrabold text-gray-900">Edit Informasi Tata Tertib</h3>
                    </div>
                    <button wire:click="$set('showPedomanModal', false)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanPedoman" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1">Kode Dokumen</label>
                            <input type="text" wire:model="tt_kode" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                            @error('tt_kode') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-800 mb-1">Judul Pedoman / Tahun Ajaran</label>
                            <input type="text" wire:model="tt_nama" placeholder="Contoh: Tata Tertib Siswa TA 2026/2027" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                            @error('tt_nama') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Deskripsi / Keterangan Kurikulum</label>
                        <textarea wire:model="tt_deskripsi" rows="3" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500"></textarea>
                        @error('tt_deskripsi') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" wire:click="$set('showPedomanModal', false)" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-purple-700 hover:bg-purple-800 text-white shadow-sm transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal 2: Edit Ambang Batas Poin (Khusus Admin & Guru BK) -->
    @if ($canManage && $showBatasModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Konfigurasi Status Disiplin</span>
                        <h3 class="text-lg font-extrabold text-gray-900">Edit Ambang Batas Poin</h3>
                    </div>
                    <button wire:click="$set('showBatasModal', false)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanBatas" class="space-y-4">
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                        Status <strong>Aman</strong> selalu dimulai dari <strong>0 Poin</strong>. Pastikan batas poin meningkat secara berurutan.
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-amber-800 mb-1">Perhatian (&ge;)</label>
                            <input type="number" wire:model="poin_perhatian" min="1" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-orange-800 mb-1">Pembinaan (&ge;)</label>
                            <input type="number" wire:model="poin_pembinaan" min="2" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-rose-800 mb-1">Kritis (&ge;)</label>
                            <input type="number" wire:model="poin_kritis" min="3" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        </div>
                    </div>
                    @error('poin_perhatian') <span class="text-rose-600 text-[11px] font-semibold block">{{ $message }}</span> @enderror
                    @error('poin_pembinaan') <span class="text-rose-600 text-[11px] font-semibold block">{{ $message }}</span> @enderror
                    @error('poin_kritis') <span class="text-rose-600 text-[11px] font-semibold block">{{ $message }}</span> @enderror
                    @error('batas') <span class="text-rose-600 text-[11px] font-semibold block">{{ $message }}</span> @enderror

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" wire:click="$set('showBatasModal', false)" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-purple-700 hover:bg-purple-800 text-white shadow-sm transition">Simpan Ambang Poin</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal 3: Tambah / Edit Jenis Pelanggaran & Poin (Khusus Admin & Guru BK) -->
    @if ($canManage && $showPelanggaranModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Master Tata Tertib &amp; Poin</span>
                        <h3 class="text-lg font-extrabold text-gray-900">
                            {{ $editingId ? 'Edit Aturan & Bobot Poin' : 'Tambah Aturan & Bobot Poin Baru' }}
                        </h3>
                    </div>
                    <button wire:click="$set('showPelanggaranModal', false)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanPelanggaran" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1">Kode Aturan</label>
                            <input type="text" wire:model="kode" placeholder="P-09" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500 uppercase">
                            @error('kode') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1">Kategori</label>
                            <select wire:model="kategori" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                                <option value="ringan">Ringan</option>
                                <option value="sedang">Sedang</option>
                                <option value="berat">Berat</option>
                            </select>
                            @error('kategori') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1">Bobot Poin (+)</label>
                            <input type="number" wire:model="poin" min="1" max="1000" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                            @error('poin') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Uraian Pelanggaran Tata Tertib</label>
                        <input type="text" wire:model="nama" placeholder="Contoh: Melakukan perundungan siber (cyberbullying) terhadap warga sekolah" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        @error('nama') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-gray-700">
                        <input type="checkbox" wire:model="is_active" class="rounded text-purple-600 focus:ring-purple-500">
                        <span>Aktif berlaku pada tahun ajaran berjalan</span>
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                        <button type="button" wire:click="$set('showPelanggaranModal', false)" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-purple-700 hover:bg-purple-800 text-white shadow-sm transition">
                            {{ $editingId ? 'Simpan Perubahan' : 'Tambahkan Aturan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
