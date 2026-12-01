<?php

use App\Models\DigiselfConfig;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $selectedTab = 'dimensi'; // 'dimensi', 'pomodoro', 'checklist'

    public ?string $modalMode = null; // 'dimensi_header', 'dimensi_item', 'penerapan_header', 'penerapan_item', 'pomodoro', 'checklist_header', 'checklist_item'
    public ?int $editIndex = null;

    public string $f1 = '';
    public string $f2 = '';
    public int $num1 = 25;
    public int $num2 = 5;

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
        $cfg = DigiselfConfig::loadModule('regulasi');

        $this->modalMode = $mode;
        $this->editIndex = $index;
        $this->f1 = $this->f2 = '';

        if ($mode === 'dimensi_header') {
            $this->f1 = $cfg['dimensi_judul'] ?? '';
            $this->f2 = $cfg['dimensi_deskripsi'] ?? '';
        } elseif ($mode === 'dimensi_item' && $index !== null && isset($cfg['dimensi_items'][$index])) {
            $this->f1 = $cfg['dimensi_items'][$index]['judul'] ?? '';
            $this->f2 = $cfg['dimensi_items'][$index]['isi'] ?? '';
        } elseif ($mode === 'penerapan_header') {
            $this->f1 = $cfg['penerapan_judul'] ?? '';
            $this->f2 = $cfg['penerapan_deskripsi'] ?? '';
        } elseif ($mode === 'penerapan_item' && $index !== null && isset($cfg['penerapan_items'][$index])) {
            $this->f1 = $cfg['penerapan_items'][$index]['kelas'] ?? '';
            $this->f2 = $cfg['penerapan_items'][$index]['isi'] ?? '';
        } elseif ($mode === 'pomodoro') {
            $this->f1 = $cfg['pomodoro_judul'] ?? '';
            $this->f2 = $cfg['pomodoro_deskripsi'] ?? '';
            $this->num1 = (int) ($cfg['pomodoro_fokus_menit'] ?? 25);
            $this->num2 = (int) ($cfg['pomodoro_istirahat_menit'] ?? 5);
        } elseif ($mode === 'checklist_header') {
            $this->f1 = $cfg['checklist_judul'] ?? '';
            $this->f2 = $cfg['checklist_deskripsi'] ?? '';
        } elseif ($mode === 'checklist_item' && $index !== null && isset($cfg['checklist_items'][$index])) {
            $this->f1 = $cfg['checklist_items'][$index];
        }
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('regulasi');

        if ($this->modalMode === 'dimensi_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['dimensi_judul'] = $this->f1;
            $cfg['dimensi_deskripsi'] = $this->f2;
        } elseif ($this->modalMode === 'dimensi_item') {
            $this->validate(['f1' => 'required|string|max:150', 'f2' => 'required|string|max:1500']);
            $item = ['judul' => $this->f1, 'isi' => $this->f2];
            if ($this->editIndex !== null) {
                $cfg['dimensi_items'][$this->editIndex] = $item;
            } else {
                $cfg['dimensi_items'][] = $item;
            }
        } elseif ($this->modalMode === 'penerapan_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['penerapan_judul'] = $this->f1;
            $cfg['penerapan_deskripsi'] = $this->f2;
        } elseif ($this->modalMode === 'penerapan_item') {
            $this->validate(['f1' => 'required|string|max:80', 'f2' => 'required|string|max:1000']);
            $item = ['kelas' => $this->f1, 'isi' => $this->f2];
            if ($this->editIndex !== null) {
                $cfg['penerapan_items'][$this->editIndex] = $item;
            } else {
                $cfg['penerapan_items'][] = $item;
            }
        } elseif ($this->modalMode === 'pomodoro') {
            $this->validate([
                'f1' => 'required|string|max:200',
                'num1' => 'required|integer|min:1|max:180',
                'num2' => 'required|integer|min:1|max:60',
            ]);
            $cfg['pomodoro_judul'] = $this->f1;
            $cfg['pomodoro_deskripsi'] = $this->f2;
            $cfg['pomodoro_fokus_menit'] = $this->num1;
            $cfg['pomodoro_istirahat_menit'] = $this->num2;
        } elseif ($this->modalMode === 'checklist_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['checklist_judul'] = $this->f1;
            $cfg['checklist_deskripsi'] = $this->f2;
        } elseif ($this->modalMode === 'checklist_item') {
            $this->validate(['f1' => 'required|string|max:400']);
            if ($this->editIndex !== null) {
                $cfg['checklist_items'][$this->editIndex] = $this->f1;
            } else {
                $cfg['checklist_items'][] = $this->f1;
            }
        }

        DigiselfConfig::saveModule('regulasi', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Konten modul Regulasi Diri berhasil diperbarui!');
    }

    public function hapusItem(string $listKey, int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('regulasi');
        if (isset($cfg[$listKey][$index])) {
            array_splice($cfg[$listKey], $index, 1);
            DigiselfConfig::saveModule('regulasi', $cfg, auth()->id());
            session()->flash('success', 'Item berhasil dihapus.');
        }
    }

    public function with(): array
    {
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('regulasi'),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="regulasi" 
        title="Regulasi Diri Digital" 
        description="Pelajari strategi pengelolaan perilaku digital, pengendalian distraksi, dan simulasi manajemen fokus." 
    />

    <livewire:digiself.konten-panel modul="regulasi" judulSeksi="Panduan & Strategi Regulasi Diri Terkini" />

    <!-- Tab Navigasi Regulasi Diri -->
    <div class="flex overflow-x-auto pb-1 gap-2 border-b border-purple-100">
        <button wire:click="$set('selectedTab', 'dimensi')" type="button"
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $selectedTab === 'dimensi' ? 'bg-purple-700 text-white shadow-md shadow-purple-700/20' : 'bg-white text-gray-600 hover:text-purple-700 hover:bg-purple-50' }}">
            {{ count($cfg['dimensi_items'] ?? []) }} Dimensi Regulasi Diri
        </button>
        <button wire:click="$set('selectedTab', 'pomodoro')" type="button"
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $selectedTab === 'pomodoro' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-white text-gray-600 hover:text-emerald-700 hover:bg-emerald-50' }}">
            Simulasi Timer Fokus ({{ $cfg['pomodoro_fokus_menit'] ?? 25 }}:{{ $cfg['pomodoro_istirahat_menit'] ?? 5 }})
        </button>
        <button wire:click="$set('selectedTab', 'checklist')" type="button"
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $selectedTab === 'checklist' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-white text-gray-600 hover:text-indigo-700 hover:bg-indigo-50' }}">
            Checklist Strategi Harian ({{ count($cfg['checklist_items'] ?? []) }})
        </button>
    </div>

    <!-- 1. Konten Dimensi Regulasi Diri & Penerapan Kelas -->
    @if ($selectedTab === 'dimensi')
        <div class="space-y-6">
            <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="max-w-2xl">
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Landasan Konseptual</span>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['dimensi_judul'] }}</h3>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $cfg['dimensi_deskripsi'] }}</p>
                    </div>
                    @if ($canManage)
                        <div class="flex flex-wrap items-center gap-2">
                            <button wire:click="bukaModal('dimensi_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">Edit Pengantar</button>
                            <button wire:click="bukaModal('dimensi_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Dimensi</button>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6">
                    @foreach ($cfg['dimensi_items'] as $idx => $dim)
                        <div class="p-5 rounded-2xl bg-purple-50/60 border border-purple-100 space-y-2 flex flex-col justify-between">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="w-8 h-8 rounded-xl bg-purple-700 text-white flex items-center justify-center font-bold text-xs">{{ $idx + 1 }}</div>
                                    @if ($canManage)
                                        <div class="inline-flex gap-1">
                                            <button wire:click="bukaModal('dimensi_item', {{ $idx }})" type="button" class="px-2 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                            <button wire:click="hapusItem('dimensi_items', {{ $idx }})" wire:confirm="Hapus dimensi ini?" type="button" class="px-2 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">Hapus</button>
                                        </div>
                                    @endif
                                </div>
                                <h4 class="font-bold text-sm text-gray-900">{{ $dim['judul'] }}</h4>
                                <p class="text-xs text-gray-600 leading-relaxed whitespace-pre-line">{{ $dim['isi'] }}</p>
                            </div>
                        </div>
                    @endforeach

                    <div class="p-5 rounded-2xl bg-gradient-to-tr from-purple-800 to-indigo-800 text-white flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-200">Langkah Nyata</span>
                            <h4 class="font-extrabold text-sm mt-1">Siap Menyusun Rencana Aksi?</h4>
                            <p class="text-xs text-purple-100 mt-1 leading-relaxed">
                                Terapkan dimensi regulasi diri ini menjadi target harian yang sederhana di menu Rencana Aksi.
                            </p>
                        </div>
                        <div class="pt-3">
                            <a href="{{ route('digiself.rencana-aksi') }}" wire:navigate class="inline-flex items-center gap-1.5 px-4 py-2 bg-white text-purple-900 font-bold text-xs rounded-xl shadow-sm hover:bg-purple-50 transition">
                                Buat Rencana Aksi Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penerapan Regulasi Diri pada Kelas X–XII SMA -->
            <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Relevansi Berdasarkan Tingkat Kelas</span>
                        <h4 class="text-lg font-extrabold text-gray-900 mt-0.5">{{ $cfg['penerapan_judul'] }}</h4>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $cfg['penerapan_deskripsi'] }}</p>
                    </div>
                    @if ($canManage)
                        <div class="flex flex-wrap items-center gap-2">
                            <button wire:click="bukaModal('penerapan_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">Edit Judul</button>
                            <button wire:click="bukaModal('penerapan_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Penerapan Kelas</button>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($cfg['penerapan_items'] as $idx => $p)
                        <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-purple-800">{{ $p['kelas'] }}</span>
                                @if ($canManage)
                                    <div class="inline-flex gap-1">
                                        <button wire:click="bukaModal('penerapan_item', {{ $idx }})" type="button" class="px-2 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                        <button wire:click="hapusItem('penerapan_items', {{ $idx }})" wire:confirm="Hapus kartu penerapan ini?" type="button" class="px-2 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">Hapus</button>
                                    </div>
                                @endif
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $p['isi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- 2. Konten Simulasi Timer Pomodoro Fokus -->
    @if ($selectedTab === 'pomodoro')
        @php
            $fokusMenit = (int) ($cfg['pomodoro_fokus_menit'] ?? 25);
            $istirahatMenit = (int) ($cfg['pomodoro_istirahat_menit'] ?? 5);
        @endphp
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6"
             x-data="{
                fokusDefault: {{ $fokusMenit }},
                istirahatDefault: {{ $istirahatMenit }},
                mode: 'belajar',
                totalSeconds: {{ $fokusMenit * 60 }},
                isRunning: false,
                interval: null,
                startTimer() {
                    if (this.isRunning) return;
                    this.isRunning = true;
                    this.interval = setInterval(() => {
                        if (this.totalSeconds > 0) {
                            this.totalSeconds--;
                        } else {
                            this.pauseTimer();
                            alert(this.mode === 'belajar' ? 'Sesi fokus selesai! Saatnya istirahat.' : 'Waktu istirahat selesai! Siap fokus kembali.');
                            this.setMode(this.mode === 'belajar' ? 'istirahat' : 'belajar');
                        }
                    }, 1000);
                },
                pauseTimer() {
                    this.isRunning = false;
                    clearInterval(this.interval);
                },
                resetTimer() {
                    this.pauseTimer();
                    this.totalSeconds = (this.mode === 'belajar' ? this.fokusDefault : this.istirahatDefault) * 60;
                },
                setMode(newMode) {
                    this.pauseTimer();
                    this.mode = newMode;
                    this.totalSeconds = (newMode === 'belajar' ? this.fokusDefault : this.istirahatDefault) * 60;
                },
                formatTime() {
                    const m = Math.floor(this.totalSeconds / 60).toString().padStart(2, '0');
                    const s = (this.totalSeconds % 60).toString().padStart(2, '0');
                    return `${m}:${s}`;
                }
             }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Metode Regulasi Waktu</span>
                    <h3 class="text-xl font-extrabold text-gray-900">{{ $cfg['pomodoro_judul'] }} ({{ $fokusMenit }}:{{ $istirahatMenit }})</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $cfg['pomodoro_deskripsi'] }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($canManage)
                        <button wire:click="bukaModal('pomodoro')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">
                            Edit Durasi &amp; Judul
                        </button>
                    @endif
                    <div class="inline-flex p-1 bg-gray-100 rounded-2xl">
                        <button type="button" @click="setMode('belajar')" :class="mode === 'belajar' ? 'bg-purple-700 text-white font-bold' : 'text-gray-600'" class="px-3.5 py-1.5 rounded-xl text-xs transition">
                            Fokus ({{ $fokusMenit }}m)
                        </button>
                        <button type="button" @click="setMode('istirahat')" :class="mode === 'istirahat' ? 'bg-emerald-600 text-white font-bold' : 'text-gray-600'" class="px-3.5 py-1.5 rounded-xl text-xs transition">
                            Istirahat ({{ $istirahatMenit }}m)
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center justify-center py-8">
                <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full border-4 flex flex-col items-center justify-center shadow-lg transition"
                     :class="mode === 'belajar' ? 'border-purple-600 bg-purple-50/50 text-purple-900 shadow-purple-500/10' : 'border-emerald-600 bg-emerald-50/50 text-emerald-900 shadow-emerald-500/10'">
                    <span class="text-4xl sm:text-5xl font-black tracking-tight" x-text="formatTime()"></span>
                    <span class="text-xs uppercase tracking-widest font-bold mt-2 text-gray-500" x-text="mode === 'belajar' ? 'Sesi Fokus' : 'Sesi Istirahat'"></span>
                </div>

                <div class="mt-8 flex items-center gap-3">
                    <button type="button" x-show="!isRunning" @click="startTimer()" class="px-6 py-2.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Mulai Sesi
                    </button>
                    <button type="button" x-show="isRunning" @click="pauseTimer()" class="px-6 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Jeda (Pause)
                    </button>
                    <button type="button" @click="resetTimer()" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                        Reset
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- 3. Konten Checklist Strategi Harian Dinamis -->
    @if ($selectedTab === 'checklist')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6"
             x-data="{ checked: {} }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">Checklist Praktis</span>
                    <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['checklist_judul'] }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $cfg['checklist_deskripsi'] }}</p>
                </div>
                @if ($canManage)
                    <div class="flex flex-wrap items-center gap-2">
                        <button wire:click="bukaModal('checklist_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">Edit Judul</button>
                        <button wire:click="bukaModal('checklist_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Poin Checklist</button>
                    </div>
                @endif
            </div>

            <div class="space-y-3">
                @foreach ($cfg['checklist_items'] as $idx => $text)
                    <div class="flex items-center justify-between gap-3 p-4 rounded-2xl border transition"
                         :class="checked[{{ $idx }}] ? 'bg-purple-50/60 border-purple-300 text-purple-900' : 'bg-white border-gray-200 hover:border-purple-200 text-gray-800'">
                        <label class="flex items-center gap-3 cursor-pointer flex-1">
                            <input type="checkbox" x-model="checked[{{ $idx }}]" class="rounded text-purple-600 focus:ring-purple-500 w-4 h-4">
                            <span class="text-xs font-medium" :class="checked[{{ $idx }}] ? 'line-through' : ''">{{ $text }}</span>
                        </label>
                        @if ($canManage)
                            <div class="inline-flex items-center gap-1 flex-shrink-0">
                                <button wire:click="bukaModal('checklist_item', {{ $idx }})" type="button" class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 text-[10px] font-bold">Edit</button>
                                <button wire:click="hapusItem('checklist_items', {{ $idx }})" wire:confirm="Hapus poin checklist ini?" type="button" class="px-2 py-0.5 rounded bg-rose-50 text-rose-600 text-[10px] font-bold">Hapus</button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Modal Editor Regulasi Diri (Khusus Admin & Guru BK) -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 text-xs">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">Kelola Konten Regulasi Diri</h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4">
                    @if ($modalMode === 'checklist_item')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Teks Poin Checklist</label>
                            <textarea wire:model="f1" rows="3" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('f1') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                    @elseif ($modalMode === 'pomodoro')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Timer</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Deskripsi Panduan</label>
                            <textarea wire:model="f2" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Durasi Fokus (Menit)</label>
                                <input type="number" wire:model="num1" min="1" max="180" class="w-full text-xs rounded-xl border-gray-200">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Durasi Istirahat (Menit)</label>
                                <input type="number" wire:model="num2" min="1" max="60" class="w-full text-xs rounded-xl border-gray-200">
                            </div>
                        </div>
                    @else
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">
                                {{ $modalMode === 'penerapan_item' ? 'Nama Kelas (Contoh: Kelas X)' : 'Judul' }}
                            </label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                            @error('f1') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Penjelasan / Deskripsi</label>
                            <textarea wire:model="f2" rows="4" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('f2') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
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
