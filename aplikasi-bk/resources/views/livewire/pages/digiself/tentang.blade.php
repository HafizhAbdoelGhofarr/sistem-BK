<?php

use App\Models\DigiselfConfig;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public ?string $modalMode = null; // 'profil_header', 'profil_card', 'batasan_header', 'batasan_item', 'tim'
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
        $cfg = DigiselfConfig::loadModule('tentang');
        $this->modalMode = $mode;
        $this->editIndex = $index;
        $this->f1 = $this->f2 = $this->f3 = $this->f4 = '';

        if ($mode === 'profil_header') {
            $this->f1 = $cfg['profil_judul'] ?? '';
            $this->f2 = $cfg['profil_subjudul'] ?? '';
            $this->f3 = $cfg['profil_tahun'] ?? '';
        } elseif ($mode === 'profil_card' && $index !== null && isset($cfg['profil_cards'][$index])) {
            $this->f1 = $cfg['profil_cards'][$index]['label'] ?? '';
            $this->f2 = $cfg['profil_cards'][$index]['isi'] ?? '';
        } elseif ($mode === 'batasan_header') {
            $this->f1 = $cfg['batasan_judul'] ?? '';
            $this->f2 = $cfg['batasan_subjudul'] ?? '';
        } elseif ($mode === 'batasan_item' && $index !== null && isset($cfg['batasan_items'][$index])) {
            $this->f1 = $cfg['batasan_items'][$index]['judul'] ?? '';
            $this->f2 = $cfg['batasan_items'][$index]['isi'] ?? '';
        } elseif ($mode === 'tim') {
            $this->f1 = $cfg['tim_judul'] ?? '';
            $this->f2 = $cfg['tim_penyusun'] ?? '';
            $this->f3 = $cfg['tim_pembimbing'] ?? '';
            $this->f4 = $cfg['tim_instansi'] ?? '';
        }
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('tentang');

        if ($this->modalMode === 'profil_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['profil_judul'] = $this->f1;
            $cfg['profil_subjudul'] = $this->f2;
            $cfg['profil_tahun'] = $this->f3;
        } elseif ($this->modalMode === 'profil_card') {
            $this->validate(['f1' => 'required|string|max:120', 'f2' => 'required|string|max:1500']);
            $item = ['label' => $this->f1, 'isi' => $this->f2];
            if ($this->editIndex !== null) {
                $cfg['profil_cards'][$this->editIndex] = $item;
            } else {
                $cfg['profil_cards'][] = $item;
            }
        } elseif ($this->modalMode === 'batasan_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['batasan_judul'] = $this->f1;
            $cfg['batasan_subjudul'] = $this->f2;
        } elseif ($this->modalMode === 'batasan_item') {
            $this->validate(['f1' => 'required|string|max:150', 'f2' => 'required|string|max:1500']);
            $item = ['judul' => $this->f1, 'isi' => $this->f2];
            if ($this->editIndex !== null) {
                $cfg['batasan_items'][$this->editIndex] = $item;
            } else {
                $cfg['batasan_items'][] = $item;
            }
        } elseif ($this->modalMode === 'tim') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['tim_judul'] = $this->f1;
            $cfg['tim_penyusun'] = $this->f2;
            $cfg['tim_pembimbing'] = $this->f3;
            $cfg['tim_instansi'] = $this->f4;
        }

        DigiselfConfig::saveModule('tentang', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Konten halaman Tentang & Privasi berhasil disimpan dan langsung tampil untuk siswa!');
    }

    public function hapusItem(string $listKey, int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('tentang');
        if (isset($cfg[$listKey][$index])) {
            array_splice($cfg[$listKey], $index, 1);
            DigiselfConfig::saveModule('tentang', $cfg, auth()->id());
            session()->flash('success', 'Item berhasil dihapus.');
        }
    }

    public function with(): array
    {
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('tentang'),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="tentang" 
        title="Tentang Produk & Kebijakan Privasi" 
        description="Informasi tujuan pengembangan DIGISELF, batas sistem, batas otomatisasi, dan prinsip perlindungan data peserta didik SMA." 
    />

    <livewire:digiself.konten-panel modul="tentang" judulSeksi="Pembaruan Kebijakan Sekolah & Privasi Peserta Didik" />

    <!-- 1. Profil Produk -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Profil Produk Resmi</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['profil_judul'] }}</h3>
                <p class="text-xs text-gray-500 mt-1">{{ $cfg['profil_subjudul'] }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (!empty($cfg['profil_tahun']))
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">{{ $cfg['profil_tahun'] }}</span>
                @endif
                @if ($canManage)
                    <button wire:click="bukaModal('profil_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">Edit Judul</button>
                    <button wire:click="bukaModal('profil_card')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Kartu</button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs text-gray-700">
            @foreach ($cfg['profil_cards'] as $pIdx => $pc)
                <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-purple-900 block uppercase tracking-wider text-[10px]">{{ $pc['label'] }}</span>
                        @if ($canManage)
                            <div class="inline-flex gap-1">
                                <button wire:click="bukaModal('profil_card', {{ $pIdx }})" type="button" class="px-1.5 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                <button wire:click="hapusItem('profil_cards', {{ $pIdx }})" wire:confirm="Hapus kartu profil ini?" type="button" class="px-1.5 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">×</button>
                            </div>
                        @endif
                    </div>
                    <p class="leading-relaxed">{{ $pc['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. Batasan Produk & Privasi -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Etika, Perlindungan Data &amp; Batas Otomatisasi</span>
                <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['batasan_judul'] }}</h3>
                <p class="text-xs text-gray-500 mt-1">{{ $cfg['batasan_subjudul'] }}</p>
            </div>
            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="bukaModal('batasan_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">Edit Judul</button>
                    <button wire:click="bukaModal('batasan_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Batasan</button>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
            @foreach ($cfg['batasan_items'] as $bIdx => $b)
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="font-bold text-xs text-gray-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                            {{ $b['judul'] }}
                        </h4>
                        @if ($canManage)
                            <div class="inline-flex gap-1 flex-shrink-0">
                                <button wire:click="bukaModal('batasan_item', {{ $bIdx }})" type="button" class="px-1.5 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                <button wire:click="hapusItem('batasan_items', {{ $bIdx }})" wire:confirm="Hapus batasan ini?" type="button" class="px-1.5 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">×</button>
                            </div>
                        @endif
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">{{ $b['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. Identitas Pengembangan -->
    <div class="bg-gradient-to-r from-purple-900 to-indigo-900 text-white rounded-3xl p-6 sm:p-8 shadow-md">
        <div class="max-w-3xl space-y-3">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-purple-300">Identitas Pengembangan</span>
                @if ($canManage)
                    <button wire:click="bukaModal('tim')" type="button" class="px-2.5 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-white text-[10px] font-bold">Edit Identitas</button>
                @endif
            </div>
            <h4 class="text-xl font-extrabold leading-snug">{{ $cfg['tim_judul'] }}</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-xs text-purple-100">
                <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                    <span class="block text-[11px] text-purple-300">Disusun Oleh:</span>
                    <strong class="text-white text-sm block mt-0.5">{{ $cfg['tim_penyusun'] }}</strong>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/10 border border-white/15">
                    <span class="block text-[11px] text-purple-300">Pembimbing:</span>
                    <strong class="text-white text-sm block mt-0.5">{{ $cfg['tim_pembimbing'] }}</strong>
                </div>
            </div>
            <p class="text-xs text-purple-200/90 pt-1">{{ $cfg['tim_instansi'] }}</p>
        </div>
    </div>

    <!-- Modal Editor Tentang -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 text-xs">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">Kelola Konten Tentang &amp; Privasi</h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4">
                    @if ($modalMode === 'tim')
                        <div><label class="block font-bold text-gray-800 mb-1">Judul</label><input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Disusun Oleh</label><input type="text" wire:model="f2" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Pembimbing</label><input type="text" wire:model="f3" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Instansi</label><textarea wire:model="f4" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea></div>
                    @else
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">{{ $modalMode === 'profil_card' ? 'Label Kartu' : 'Judul' }}</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                            @error('f1') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">{{ in_array($modalMode, ['profil_header', 'batasan_header']) ? 'Subjudul' : 'Isi / Penjelasan' }}</label>
                            <textarea wire:model="f2" rows="4" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('f2') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        @if ($modalMode === 'profil_header')
                            <div><label class="block font-bold text-gray-800 mb-1">Badge Tahun</label><input type="text" wire:model="f3" class="w-full text-xs rounded-xl border-gray-200"></div>
                        @endif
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
