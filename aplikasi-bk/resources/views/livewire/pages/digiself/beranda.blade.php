<?php

use App\Models\DigiselfConfig;
use App\Models\DigiselfJurnalEvaluasi;
use App\Models\DigiselfRefleksi;
use App\Models\DigiselfRencanaAksi;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public ?string $modalMode = null; // 'hero', 'jenjang_header', 'jenjang_item', 'alur_header', 'alur_item', 'menu_item'
    public ?int $editIndex = null;

    public string $f1 = '';
    public string $f2 = '';
    public string $f3 = '';
    public string $f4 = '';

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function bukaModal(string $mode, ?int $index = null): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('beranda');

        $this->modalMode = $mode;
        $this->editIndex = $index;
        $this->f1 = $this->f2 = $this->f3 = $this->f4 = '';

        if ($mode === 'hero') {
            $this->f1 = $cfg['hero_badge'] ?? '';
            $this->f2 = $cfg['hero_title'] ?? '';
            $this->f3 = $cfg['hero_desc'] ?? '';
        } elseif ($mode === 'jenjang_header') {
            $this->f1 = $cfg['jenjang_title'] ?? '';
            $this->f2 = $cfg['jenjang_badge'] ?? '';
        } elseif ($mode === 'jenjang_item' && $index !== null && isset($cfg['jenjang_items'][$index])) {
            $it = $cfg['jenjang_items'][$index];
            $this->f1 = $it['label'] ?? '';
            $this->f2 = $it['judul'] ?? '';
            $this->f3 = $it['isi'] ?? '';
        } elseif ($mode === 'alur_header') {
            $this->f1 = $cfg['alur_title'] ?? '';
            $this->f2 = $cfg['alur_subtitle'] ?? '';
        } elseif ($mode === 'alur_item' && $index !== null && isset($cfg['alur_items'][$index])) {
            $it = $cfg['alur_items'][$index];
            $this->f1 = $it['judul'] ?? '';
            $this->f2 = $it['isi'] ?? '';
            $this->f3 = $it['aksi'] ?? 'Buka →';
            $this->f4 = $it['route'] ?? '';
        } elseif ($mode === 'menu_item' && $index !== null && isset($cfg['menu_items'][$index])) {
            $it = $cfg['menu_items'][$index];
            $this->f1 = $it['judul'] ?? '';
            $this->f2 = $it['isi'] ?? '';
            $this->f3 = $it['aksi'] ?? 'Buka Menu →';
            $this->f4 = $it['route'] ?? '';
        }
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('beranda');

        if ($this->modalMode === 'hero') {
            $this->validate(['f2' => 'required|string|max:255', 'f3' => 'required|string|max:1500']);
            $cfg['hero_badge'] = $this->f1;
            $cfg['hero_title'] = $this->f2;
            $cfg['hero_desc'] = $this->f3;
        } elseif ($this->modalMode === 'jenjang_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['jenjang_title'] = $this->f1;
            $cfg['jenjang_badge'] = $this->f2;
        } elseif ($this->modalMode === 'jenjang_item') {
            $this->validate(['f1' => 'required|string|max:50', 'f2' => 'required|string|max:150', 'f3' => 'required|string|max:1000']);
            $item = ['label' => $this->f1, 'judul' => $this->f2, 'isi' => $this->f3];
            if ($this->editIndex !== null) {
                $cfg['jenjang_items'][$this->editIndex] = $item;
            } else {
                $cfg['jenjang_items'][] = $item;
            }
        } elseif ($this->modalMode === 'alur_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['alur_title'] = $this->f1;
            $cfg['alur_subtitle'] = $this->f2;
        } elseif ($this->modalMode === 'alur_item') {
            $this->validate(['f1' => 'required|string|max:120', 'f2' => 'required|string|max:800']);
            $item = ['judul' => $this->f1, 'isi' => $this->f2, 'aksi' => $this->f3 ?: 'Buka →', 'route' => $this->f4];
            if ($this->editIndex !== null) {
                $cfg['alur_items'][$this->editIndex] = $item;
            } else {
                $cfg['alur_items'][] = $item;
            }
        } elseif ($this->modalMode === 'menu_item') {
            $this->validate(['f1' => 'required|string|max:120', 'f2' => 'required|string|max:1000']);
            $item = ['judul' => $this->f1, 'isi' => $this->f2, 'aksi' => $this->f3 ?: 'Buka →', 'route' => $this->f4];
            if ($this->editIndex !== null) {
                $cfg['menu_items'][$this->editIndex] = $item;
            } else {
                $cfg['menu_items'][] = $item;
            }
        }

        DigiselfConfig::saveModule('beranda', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Konten halaman Beranda DIGISELF berhasil diperbarui!');
    }

    public function hapusItem(string $listKey, int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('beranda');
        if (isset($cfg[$listKey][$index])) {
            array_splice($cfg[$listKey], $index, 1);
            DigiselfConfig::saveModule('beranda', $cfg, auth()->id());
            session()->flash('success', 'Item berhasil dihapus.');
        }
    }

    public function with(): array
    {
        $userId = auth()->id();
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('beranda'),
            'totalRefleksi' => DigiselfRefleksi::where('user_id', $userId)->count(),
            'rencanaAktif' => DigiselfRencanaAksi::where('user_id', $userId)->where('status', 'dalam_proses')->count(),
            'rencanaTercapai' => DigiselfRencanaAksi::where('user_id', $userId)->where('status', 'tercapai')->count(),
            'totalJurnal' => DigiselfJurnalEvaluasi::where('user_id', $userId)->count(),
        ];
    }
}; ?>

<div class="space-y-8">
    <x-digiself-header 
        active="beranda" 
        title="Beranda DIGISELF" 
        description="Media Digital Bimbingan dan Konseling untuk Penguatan Literasi Digital dan Regulasi Peserta Didik SMA Kelas X–XII" 
    />

    <!-- Hero Banner Utama DIGISELF -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-purple-900 via-purple-800 to-indigo-900 text-white p-7 sm:p-10 shadow-xl shadow-purple-950/15">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-1/4 -bottom-16 w-56 h-56 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>

        @if ($canManage)
            <div class="relative z-20 flex justify-end mb-2">
                <button wire:click="bukaModal('hero')" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 hover:bg-white/30 text-white border border-white/25 text-xs font-bold backdrop-blur-sm transition">
                    Edit Banner Beranda
                </button>
            </div>
        @endif

        <div class="relative z-10 max-w-3xl">
            @if (!empty($cfg['hero_badge']))
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-xs font-semibold text-purple-200 mb-4 border border-white/10">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>{{ $cfg['hero_badge'] }}</span>
                </div>
            @endif

            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                {{ $cfg['hero_title'] }}
            </h2>
            
            <p class="mt-3 text-xs sm:text-sm text-purple-100/90 leading-relaxed">
                {{ $cfg['hero_desc'] }}
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('digiself.literasi') }}" wire:navigate class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-purple-900 hover:bg-purple-50 text-xs font-bold rounded-xl shadow-md transition transform hover:-translate-y-0.5">
                    Mulai Belajar: Literasi Digital
                </a>
                <a href="{{ route('digiself.refleksi') }}" wire:navigate class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white border border-white/25 text-xs font-bold rounded-xl backdrop-blur-sm transition">
                    Isi Refleksi Kebiasaan
                </a>
            </div>
        </div>
    </div>

    <!-- Panel Informasi & Pembaruan Kurikulum -->
    <livewire:digiself.konten-panel modul="beranda" judulSeksi="Informasi Program DIGISELF Tahun Ajaran Berjalan" />

    <!-- Ringkasan Progres Regulasi Diri Siswa -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-5 shadow-xs flex flex-col justify-between">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Refleksi Diisi</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-purple-700">{{ $totalRefleksi }}</span>
                <span class="text-[11px] font-semibold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-lg">Catatan</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-2">Pola kebiasaan gawai &amp; distraksi yang dicatat</p>
        </div>

        <div class="bg-white/95 backdrop-blur-md border border-indigo-100 rounded-3xl p-5 shadow-xs flex flex-col justify-between">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Rencana Aktif</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-indigo-700">{{ $rencanaAktif }}</span>
                <span class="text-[11px] font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-lg">Target</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-2">Target kebiasaan digital yang sedang dijalankan</p>
        </div>

        <div class="bg-white/95 backdrop-blur-md border border-emerald-100 rounded-3xl p-5 shadow-xs flex flex-col justify-between">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Target Tercapai</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-emerald-600">{{ $rencanaTercapai }}</span>
                <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-lg">Berhasil</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-2">Kebiasaan positif yang berhasil dibangun</p>
        </div>

        <div class="bg-white/95 backdrop-blur-md border border-amber-100 rounded-3xl p-5 shadow-xs flex flex-col justify-between">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Log Jurnal</span>
            <div class="mt-2 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-amber-600">{{ $totalJurnal }}</span>
                <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-lg">Evaluasi</span>
            </div>
            <p class="text-[11px] text-gray-400 mt-2">Jurnal pemantauan dan evaluasi diri mandiri</p>
        </div>
    </div>

    <!-- Relevansi DIGISELF Sesuai Tingkat Kelas SMA -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100/90 rounded-3xl p-6 sm:p-7 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Sasaran Jenjang SMA</span>
                <h3 class="text-lg font-extrabold text-gray-900">{{ $cfg['jenjang_title'] }}</h3>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (!empty($cfg['jenjang_badge']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-100">
                        {{ $cfg['jenjang_badge'] }}
                    </span>
                @endif
                @if ($canManage)
                    <button wire:click="bukaModal('jenjang_header')" type="button" class="px-3 py-1 rounded-xl text-xs font-bold bg-white border border-purple-200 text-purple-700 hover:bg-purple-50">Edit Judul</button>
                    <button wire:click="bukaModal('jenjang_item')" type="button" class="px-3 py-1 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Kelas</button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($cfg['jenjang_items'] as $idx => $item)
                <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5 flex flex-col justify-between">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-purple-700 text-white text-[11px] font-bold">{{ $item['label'] }}</span>
                            @if ($canManage)
                                <div class="inline-flex items-center gap-1">
                                    <button wire:click="bukaModal('jenjang_item', {{ $idx }})" type="button" class="px-2 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                    <button wire:click="hapusItem('jenjang_items', {{ $idx }})" wire:confirm="Hapus kartu jenjang ini?" type="button" class="px-2 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">Hapus</button>
                                </div>
                            @endif
                        </div>
                        <h4 class="font-bold text-sm text-gray-900 pt-1">{{ $item['judul'] }}</h4>
                        <p class="text-xs text-gray-600 leading-relaxed">{{ $item['isi'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Flowchart Alur Penggunaan -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100/90 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Alur Bertahap</span>
                <h3 class="text-xl font-extrabold text-gray-900">{{ $cfg['alur_title'] }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ $cfg['alur_subtitle'] }}</p>
            </div>
            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="bukaModal('alur_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white border border-purple-200 text-purple-700 hover:bg-purple-50">Edit Judul Alur</button>
                    <button wire:click="bukaModal('alur_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Tahap</button>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach ($cfg['alur_items'] as $idx => $alur)
                <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-purple-700 text-white font-extrabold text-xs flex items-center justify-center">{{ $idx + 1 }}</div>
                            @if ($canManage)
                                <div class="inline-flex gap-1">
                                    <button wire:click="bukaModal('alur_item', {{ $idx }})" type="button" class="px-1.5 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                    <button wire:click="hapusItem('alur_items', {{ $idx }})" wire:confirm="Hapus tahap ini?" type="button" class="px-1.5 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">×</button>
                                </div>
                            @endif
                        </div>
                        <h4 class="font-bold text-xs text-gray-900">{{ $alur['judul'] }}</h4>
                        <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">{{ $alur['isi'] }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-purple-100/80">
                        @if (!empty($alur['route']) && Route::has($alur['route']))
                            <a href="{{ route($alur['route']) }}" wire:navigate class="text-[10px] font-bold text-purple-700 hover:underline">{{ $alur['aksi'] }}</a>
                        @else
                            <span class="text-[10px] font-bold text-purple-700">{{ $alur['aksi'] }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Daftar Menu Utama DIGISELF -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-gray-900">Jelajahi Menu Utama DIGISELF</h3>
            @if ($canManage)
                <button wire:click="bukaModal('menu_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Kartu Menu</button>
            @else
                <span class="text-xs text-gray-500">{{ count($cfg['menu_items']) }} Menu Terpadu</span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($cfg['menu_items'] as $idx => $m)
                <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 shadow-xs hover:shadow-md hover:border-purple-300 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-700 font-extrabold text-xs flex items-center justify-center">
                                0{{ $idx + 1 }}
                            </div>
                            @if ($canManage)
                                <div class="inline-flex gap-1">
                                    <button wire:click="bukaModal('menu_item', {{ $idx }})" type="button" class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 text-[10px] font-bold">Edit</button>
                                    <button wire:click="hapusItem('menu_items', {{ $idx }})" wire:confirm="Hapus kartu menu ini?" type="button" class="px-2 py-0.5 rounded bg-rose-50 text-rose-600 text-[10px] font-bold">Hapus</button>
                                </div>
                            @endif
                        </div>
                        <h4 class="font-extrabold text-base text-gray-900">{{ $m['judul'] }}</h4>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">{{ $m['isi'] }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-gray-100">
                        @if (!empty($m['route']) && Route::has($m['route']))
                            <a href="{{ route($m['route']) }}" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-700 hover:text-purple-900 transition">
                                {{ $m['aksi'] }}
                            </a>
                        @else
                            <span class="text-[11px] font-bold text-purple-700">{{ $m['aksi'] }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Editor Beranda (Khusus Admin & Guru BK) -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">Kelola Konten Beranda</h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4 text-xs">
                    @if ($modalMode === 'hero')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Badge Atas</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Utama Banner</label>
                            <input type="text" wire:model="f2" class="w-full text-xs rounded-xl border-gray-200">
                            @error('f2') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Deskripsi Banner</label>
                            <textarea wire:model="f3" rows="3" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('f3') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                    @elseif ($modalMode === 'jenjang_header' || $modalMode === 'alur_header')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Seksi</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Subjudul / Badge</label>
                            <input type="text" wire:model="f2" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                    @elseif ($modalMode === 'jenjang_item')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Label Kelas (Contoh: Kelas X)</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Fokus</label>
                            <input type="text" wire:model="f2" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Penjelasan</label>
                            <textarea wire:model="f3" rows="3" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                    @else
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Kartu</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Uraian Singkat</label>
                            <textarea wire:model="f2" rows="3" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Teks Tombol/Label</label>
                                <input type="text" wire:model="f3" placeholder="Buka →" class="w-full text-xs rounded-xl border-gray-200">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Tujuan Halaman (Opsional)</label>
                                <select wire:model="f4" class="w-full text-xs rounded-xl border-gray-200">
                                    <option value="">-- Tanpa Link --</option>
                                    <option value="digiself.beranda">Beranda</option>
                                    <option value="digiself.literasi">Literasi Digital</option>
                                    <option value="digiself.refleksi">Refleksi Kebiasaan</option>
                                    <option value="digiself.regulasi">Regulasi Diri</option>
                                    <option value="digiself.rencana-aksi">Rencana Aksi</option>
                                    <option value="digiself.jurnal">Jurnal &amp; Evaluasi</option>
                                    <option value="digiself.bantuan">Bantuan BK</option>
                                    <option value="digiself.tentang">Tentang &amp; Privasi</option>
                                </select>
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" wire:click="$set('modalMode', null)" class="px-4 py-2 rounded-xl font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl font-bold bg-purple-700 text-white hover:bg-purple-800">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
