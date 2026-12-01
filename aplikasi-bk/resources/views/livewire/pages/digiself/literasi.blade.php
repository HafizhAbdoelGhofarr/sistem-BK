<?php

use App\Models\DigiselfConfig;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $activeTab = 'kritis';

    // Kuis Interaktif Dinamis (Mendukung Berapa Pun Jumlah Soal!)
    public array $answers = [];
    public ?int $score = null;
    public ?string $feedback = null;

    // Modal Editor Staff (Admin & Guru BK)
    public ?string $modalMode = null; // 'tab', 'card', 'kuis_header', 'kuis_soal'
    public ?int $editTabIndex = null;
    public ?int $editItemIndex = null;

    public string $tabLabel = '';
    public string $tabJudul = '';
    public string $tabSubjudul = '';

    public string $cardJudul = '';
    public string $cardIsi = '';
    public string $cardCatatan = '';
    public string $cardTipe = 'utama';

    public string $kuisJudul = '';
    public string $kuisDeskripsi = '';

    public string $soalPertanyaan = '';
    public string $soalA = '';
    public string $soalB = '';
    public string $soalC = '';
    public string $soalKunci = 'a';

    public function mount(): void
    {
        $cfg = DigiselfConfig::loadModule('literasi');
        if (! empty($cfg['tabs'][0]['key'])) {
            $this->activeTab = $cfg['tabs'][0]['key'];
        }
    }

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function submitQuiz(): void
    {
        $cfg = DigiselfConfig::loadModule('literasi');
        $kuis = $cfg['kuis'] ?? [];

        if (empty($kuis)) {
            return;
        }

        $rules = [];
        $messages = [];
        foreach ($kuis as $idx => $q) {
            $rules["answers.$idx"] = 'required';
            $messages["answers.$idx.required"] = 'Silakan pilih jawaban untuk Soal ' . ($idx + 1) . '.';
        }
        $this->validate($rules, $messages);

        $benar = 0;
        foreach ($kuis as $idx => $q) {
            if (($this->answers[$idx] ?? null) === ($q['kunci'] ?? 'a')) {
                $benar++;
            }
        }

        $this->score = (int) round(($benar / count($kuis)) * 100);
        $this->feedback = $this->score >= 80
            ? 'Luar biasa! Anda memahami prinsip literasi digital kritis, aman, etis, anti-perundungan, dan produktif untuk belajar.'
            : 'Bagus! Cermati kembali materi pada tab literasi digital untuk memperkuat pemahaman Anda.';
    }

    // --- KELOLA TAB MATERI ---
    public function bukaTambahTab(): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('literasi');
        $next = count($cfg['tabs'] ?? []) + 1;
        $this->modalMode = 'tab';
        $this->editTabIndex = null;
        $this->tabLabel = $next . '. Materi Baru';
        $this->tabJudul = '';
        $this->tabSubjudul = '';
    }

    public function bukaEditTab(int $tabIndex): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('literasi');
        $tab = $cfg['tabs'][$tabIndex] ?? abort(404);
        $this->modalMode = 'tab';
        $this->editTabIndex = $tabIndex;
        $this->tabLabel = $tab['label'] ?? '';
        $this->tabJudul = $tab['judul'] ?? '';
        $this->tabSubjudul = $tab['subjudul'] ?? '';
    }

    public function simpanTab(): void
    {
        $this->authorizeStaff();
        $this->validate([
            'tabLabel' => 'required|string|max:60',
            'tabJudul' => 'required|string|max:200',
            'tabSubjudul' => 'nullable|string|max:400',
        ]);

        $cfg = DigiselfConfig::loadModule('literasi');
        if ($this->editTabIndex !== null && isset($cfg['tabs'][$this->editTabIndex])) {
            $cfg['tabs'][$this->editTabIndex]['label'] = $this->tabLabel;
            $cfg['tabs'][$this->editTabIndex]['judul'] = $this->tabJudul;
            $cfg['tabs'][$this->editTabIndex]['subjudul'] = $this->tabSubjudul;
            $activeKey = $cfg['tabs'][$this->editTabIndex]['key'];
        } else {
            $activeKey = Str::slug($this->tabLabel) . '-' . rand(10, 99);
            $cfg['tabs'][] = [
                'key' => $activeKey,
                'label' => $this->tabLabel,
                'judul' => $this->tabJudul,
                'subjudul' => $this->tabSubjudul,
                'cards' => [],
            ];
        }

        DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
        $this->activeTab = $activeKey;
        $this->modalMode = null;
        session()->flash('success', 'Tab materi Literasi Digital berhasil disimpan!');
    }

    public function hapusTab(int $tabIndex): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('literasi');
        if (isset($cfg['tabs'][$tabIndex])) {
            array_splice($cfg['tabs'], $tabIndex, 1);
            DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
            $this->activeTab = $cfg['tabs'][0]['key'] ?? 'kuis';
            session()->flash('success', 'Tab materi berhasil dihapus.');
        }
    }

    // --- KELOLA KARTU MATERI DALAM TAB ---
    public function bukaTambahCard(int $tabIndex): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $this->modalMode = 'card';
        $this->editTabIndex = $tabIndex;
        $this->editItemIndex = null;
        $this->cardJudul = '';
        $this->cardIsi = '';
        $this->cardCatatan = '';
        $this->cardTipe = 'utama';
    }

    public function bukaEditCard(int $tabIndex, int $cardIndex): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('literasi');
        $card = $cfg['tabs'][$tabIndex]['cards'][$cardIndex] ?? abort(404);
        $this->modalMode = 'card';
        $this->editTabIndex = $tabIndex;
        $this->editItemIndex = $cardIndex;
        $this->cardJudul = $card['judul'] ?? '';
        $this->cardIsi = $card['isi'] ?? '';
        $this->cardCatatan = $card['catatan'] ?? '';
        $this->cardTipe = $card['tipe'] ?? 'utama';
    }

    public function simpanCard(): void
    {
        $this->authorizeStaff();
        $this->validate([
            'cardJudul' => 'required|string|max:200',
            'cardIsi' => 'required|string|max:4000',
            'cardCatatan' => 'nullable|string|max:1000',
            'cardTipe' => 'required|in:utama,info,peringatan,kasus',
        ]);

        $cfg = DigiselfConfig::loadModule('literasi');
        $cardData = [
            'judul' => $this->cardJudul,
            'isi' => $this->cardIsi,
            'catatan' => $this->cardCatatan,
            'tipe' => $this->cardTipe,
        ];

        if ($this->editItemIndex !== null) {
            $cfg['tabs'][$this->editTabIndex]['cards'][$this->editItemIndex] = $cardData;
        } else {
            $cfg['tabs'][$this->editTabIndex]['cards'][] = $cardData;
        }

        DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
        $this->modalMode = null;
        session()->flash('success', 'Kartu materi berhasil disimpan!');
    }

    public function hapusCard(int $tabIndex, int $cardIndex): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('literasi');
        if (isset($cfg['tabs'][$tabIndex]['cards'][$cardIndex])) {
            array_splice($cfg['tabs'][$tabIndex]['cards'], $cardIndex, 1);
            DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
            session()->flash('success', 'Kartu materi berhasil dihapus.');
        }
    }

    // --- KELOLA KUIS PEMAHAMAN ---
    public function bukaEditKuisHeader(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('literasi');
        $this->modalMode = 'kuis_header';
        $this->kuisJudul = $cfg['kuis_judul'] ?? 'Uji Pemahaman Literasi Digital';
        $this->kuisDeskripsi = $cfg['kuis_deskripsi'] ?? '';
    }

    public function simpanKuisHeader(): void
    {
        $this->authorizeStaff();
        $this->validate(['kuisJudul' => 'required|string|max:200']);
        $cfg = DigiselfConfig::loadModule('literasi');
        $cfg['kuis_judul'] = $this->kuisJudul;
        $cfg['kuis_deskripsi'] = $this->kuisDeskripsi;
        DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
        $this->modalMode = null;
        session()->flash('success', 'Pengantar kuis berhasil diperbarui!');
    }

    public function bukaTambahSoal(): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $this->modalMode = 'kuis_soal';
        $this->editItemIndex = null;
        $this->soalPertanyaan = '';
        $this->soalA = '';
        $this->soalB = '';
        $this->soalC = '';
        $this->soalKunci = 'a';
    }

    public function bukaEditSoal(int $index): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('literasi');
        $q = $cfg['kuis'][$index] ?? abort(404);
        $this->modalMode = 'kuis_soal';
        $this->editItemIndex = $index;
        $this->soalPertanyaan = $q['pertanyaan'] ?? '';
        $this->soalA = $q['opsi_a'] ?? '';
        $this->soalB = $q['opsi_b'] ?? '';
        $this->soalC = $q['opsi_c'] ?? '';
        $this->soalKunci = $q['kunci'] ?? 'a';
    }

    public function simpanSoal(): void
    {
        $this->authorizeStaff();
        $this->validate([
            'soalPertanyaan' => 'required|string|max:600',
            'soalA' => 'required|string|max:400',
            'soalB' => 'required|string|max:400',
            'soalC' => 'required|string|max:400',
            'soalKunci' => 'required|in:a,b,c',
        ]);

        $cfg = DigiselfConfig::loadModule('literasi');
        $soal = [
            'pertanyaan' => $this->soalPertanyaan,
            'opsi_a' => $this->soalA,
            'opsi_b' => $this->soalB,
            'opsi_c' => $this->soalC,
            'kunci' => $this->soalKunci,
        ];

        if ($this->editItemIndex !== null) {
            $cfg['kuis'][$this->editItemIndex] = $soal;
        } else {
            $cfg['kuis'][] = $soal;
        }

        DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
        $this->modalMode = null;
        session()->flash('success', 'Soal kuis pemahaman berhasil disimpan!');
    }

    public function hapusSoal(int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('literasi');
        if (isset($cfg['kuis'][$index])) {
            array_splice($cfg['kuis'], $index, 1);
            DigiselfConfig::saveModule('literasi', $cfg, auth()->id());
            session()->flash('success', 'Soal kuis berhasil dihapus.');
        }
    }

    public function with(): array
    {
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('literasi'),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="literasi" 
        title="Literasi Digital" 
        description="Materi psikoedukasi literasi digital peserta didik SMA: cek fakta, keamanan & jejak digital, etika komunikasi, pencegahan cyberbullying, dan teknologi untuk belajar." 
    />

    <!-- Panel Suplemen Materi Tambahan -->
    <livewire:digiself.konten-panel modul="literasi" judulSeksi="Pengumuman & Suplemen Kurikulum Literasi Digital" />

    <!-- Tab Selector Dinamis (Bisa Diedit & Ditambah oleh Admin/Guru BK) -->
    <div class="flex overflow-x-auto pb-1 gap-2 border-b border-purple-100 items-center">
        @foreach ($cfg['tabs'] as $tIdx => $tab)
            <button wire:click="$set('activeTab', '{{ $tab['key'] }}')" type="button"
                    class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === $tab['key'] ? 'bg-purple-700 text-white shadow-md shadow-purple-700/20' : 'bg-white text-gray-600 hover:text-purple-700 hover:bg-purple-50' }}">
                <span class="w-2 h-2 rounded-full {{ $activeTab === $tab['key'] ? 'bg-white' : 'bg-purple-500' }}"></span>
                <span>{{ $tab['label'] }}</span>
            </button>
        @endforeach

        <button wire:click="$set('activeTab', 'kuis')" type="button"
                class="px-4 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $activeTab === 'kuis' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/20' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Uji Pemahaman ({{ count($cfg['kuis'] ?? []) }} Soal)
        </button>

        @if ($canManage)
            <button wire:click="bukaTambahTab" type="button"
                    class="px-3.5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap bg-purple-50 text-purple-800 border border-dashed border-purple-300 hover:bg-purple-100 transition">
                + Tambah Tab Materi
            </button>
        @endif
    </div>

    <!-- Konten Tab Materi Dinamis -->
    @foreach ($cfg['tabs'] as $tIdx => $tab)
        @if ($activeTab === $tab['key'])
            <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold flex-shrink-0">{{ $tIdx + 1 }}</div>
                        <div>
                            <h3 class="text-xl font-extrabold text-gray-900">{{ $tab['judul'] }}</h3>
                            @if (!empty($tab['subjudul']))
                                <p class="text-xs text-gray-500 mt-0.5">{{ $tab['subjudul'] }}</p>
                            @endif
                        </div>
                    </div>

                    @if ($canManage)
                        <div class="flex flex-wrap items-center gap-2">
                            <button wire:click="bukaEditTab({{ $tIdx }})" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">
                                Edit Judul Tab
                            </button>
                            <button wire:click="bukaTambahCard({{ $tIdx }})" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">
                                + Tambah Kartu Materi
                            </button>
                            @if (count($cfg['tabs']) > 1)
                                <button wire:click="hapusTab({{ $tIdx }})" wire:confirm="Hapus seluruh tab '{{ $tab['label'] }}' beserta kartunya?" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100">
                                    Hapus Tab
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                @if (empty($tab['cards']))
                    <p class="text-xs text-gray-400 text-center py-6">Belum ada kartu materi pada tab ini.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach ($tab['cards'] as $cIdx => $card)
                            @php
                                $tipe = $card['tipe'] ?? 'utama';
                                $boxClass = match($tipe) {
                                    'peringatan' => 'bg-rose-50/70 border-rose-200',
                                    'kasus' => 'bg-slate-50 border-slate-200 md:col-span-2',
                                    'info' => 'bg-emerald-50/60 border-emerald-200',
                                    default => 'bg-purple-50/60 border-purple-100',
                                };
                            @endphp
                            <div class="p-5 rounded-2xl border {{ $boxClass }} space-y-2.5 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-bold text-sm text-gray-900">{{ $card['judul'] }}</h4>
                                        @if ($canManage)
                                            <div class="inline-flex items-center gap-1 flex-shrink-0">
                                                <button wire:click="bukaEditCard({{ $tIdx }}, {{ $cIdx }})" type="button" class="px-2 py-0.5 rounded-lg bg-white border border-purple-200 text-purple-700 text-[10px] font-bold hover:bg-purple-50">Edit</button>
                                                <button wire:click="hapusCard({{ $tIdx }}, {{ $cIdx }})" wire:confirm="Hapus kartu materi ini?" type="button" class="px-2 py-0.5 rounded-lg bg-white border border-rose-200 text-rose-600 text-[10px] font-bold hover:bg-rose-50">Hapus</button>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-700 leading-relaxed whitespace-pre-line">{{ $card['isi'] }}</div>
                                </div>

                                @if (!empty($card['catatan']))
                                    <div class="p-3 bg-white/90 rounded-xl border border-purple-100 text-xs text-purple-900 mt-2">
                                        <strong>Poin Penting:</strong> {{ $card['catatan'] }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    @endforeach

    <!-- Konten Tab Uji Pemahaman (Kuis Dinamis) -->
    @if ($activeTab === 'kuis')
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Evaluasi Pemahaman Siswa</span>
                    <h3 class="text-xl font-extrabold text-gray-900">{{ $cfg['kuis_judul'] ?? 'Uji Pemahaman Literasi Digital' }}</h3>
                    <p class="text-xs text-gray-500">{{ $cfg['kuis_deskripsi'] ?? '' }}</p>
                </div>

                @if ($canManage)
                    <div class="flex flex-wrap items-center gap-2">
                        <button wire:click="bukaEditKuisHeader" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">
                            Edit Pengantar
                        </button>
                        <button wire:click="bukaTambahSoal" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">
                            + Tambah Soal Kuis
                        </button>
                    </div>
                @endif
            </div>

            @if ($score !== null)
                <div class="p-5 rounded-2xl {{ $score >= 80 ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-amber-50 border border-amber-200 text-amber-900' }} space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider">Hasil Latihan Pemahaman</span>
                        <span class="text-2xl font-black">{{ $score }}/100</span>
                    </div>
                    <p class="text-xs leading-relaxed">{{ $feedback }}</p>
                    <button wire:click="$set('score', null)" type="button" class="text-xs font-bold underline mt-2 inline-block">
                        Ulangi Kuis
                    </button>
                </div>
            @endif

            @if (empty($cfg['kuis']))
                <p class="text-xs text-gray-400 text-center py-6">Belum ada soal kuis yang ditambahkan.</p>
            @else
                <form wire:submit.prevent="submitQuiz" class="space-y-5">
                    @foreach ($cfg['kuis'] as $qIdx => $q)
                        <div class="p-5 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-xs font-bold text-gray-800">{{ $qIdx + 1 }}. {{ $q['pertanyaan'] }}</p>
                                @if ($canManage)
                                    <div class="inline-flex items-center gap-1.5 flex-shrink-0">
                                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">
                                            Kunci: {{ strtoupper($q['kunci']) }}
                                        </span>
                                        <button wire:click="bukaEditSoal({{ $qIdx }})" type="button" class="px-2 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                        <button wire:click="hapusSoal({{ $qIdx }})" wire:confirm="Hapus soal nomor {{ $qIdx + 1 }} ini?" type="button" class="px-2 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">Hapus</button>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" wire:model="answers.{{ $qIdx }}" value="a" class="text-purple-600 focus:ring-purple-500">
                                    <span>A. {{ $q['opsi_a'] }}</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" wire:model="answers.{{ $qIdx }}" value="b" class="text-purple-600 focus:ring-purple-500">
                                    <span>B. {{ $q['opsi_b'] }}</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" wire:model="answers.{{ $qIdx }}" value="c" class="text-purple-600 focus:ring-purple-500">
                                    <span>C. {{ $q['opsi_c'] }}</span>
                                </label>
                            </div>
                            @error("answers.$qIdx") <span class="text-rose-600 text-xs font-semibold block">{{ $message }}</span> @enderror
                        </div>
                    @endforeach

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                            Periksa Jawaban Kuis
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @endif

    <!-- Modal Editor Literasi Digital & Kuis (Khusus Admin & Guru BK) -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 max-h-[90vh] overflow-y-auto text-xs">
                @if ($modalMode === 'tab')
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h3 class="text-lg font-extrabold text-gray-900">{{ $editTabIndex !== null ? 'Edit Tab Materi' : 'Tambah Tab Materi Baru' }}</h3>
                        <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                    </div>
                    <form wire:submit.prevent="simpanTab" class="space-y-4">
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Nama Tombol Tab (Contoh: 6. Literasi AI)</label>
                            <input type="text" wire:model="tabLabel" class="w-full text-xs rounded-xl border-gray-200">
                            @error('tabLabel') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Materi di Dalam Tab</label>
                            <input type="text" wire:model="tabJudul" class="w-full text-xs rounded-xl border-gray-200">
                            @error('tabJudul') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Subjudul / Deskripsi Singkat</label>
                            <input type="text" wire:model="tabSubjudul" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                            <button type="button" wire:click="$set('modalMode', null)" class="px-4 py-2 rounded-xl font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl font-bold bg-purple-700 text-white hover:bg-purple-800">Simpan Tab</button>
                        </div>
                    </form>
                @elseif ($modalMode === 'card')
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h3 class="text-lg font-extrabold text-gray-900">{{ $editItemIndex !== null ? 'Edit Kartu Materi' : 'Tambah Kartu Materi' }}</h3>
                        <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                    </div>
                    <form wire:submit.prevent="simpanCard" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-gray-800 mb-1">Judul Kartu / Sub-Materi</label>
                                <input type="text" wire:model="cardJudul" class="w-full text-xs rounded-xl border-gray-200">
                                @error('cardJudul') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Gaya Kartu</label>
                                <select wire:model="cardTipe" class="w-full text-xs rounded-xl border-gray-200">
                                    <option value="utama">Materi Utama (Hijau Mint)</option>
                                    <option value="info">Tips / Info Positif</option>
                                    <option value="peringatan">Peringatan Penting (Merah Muda)</option>
                                    <option value="kasus">Contoh Kasus Lebar Penuh</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Isi Materi (Bisa multi-baris / poin-poin)</label>
                            <textarea wire:model="cardIsi" rows="5" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('cardIsi') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Kotak Poin Penting / Kesimpulan (Opsional)</label>
                            <input type="text" wire:model="cardCatatan" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                            <button type="button" wire:click="$set('modalMode', null)" class="px-4 py-2 rounded-xl font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl font-bold bg-purple-700 text-white hover:bg-purple-800">Simpan Kartu</button>
                        </div>
                    </form>
                @elseif ($modalMode === 'kuis_header')
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h3 class="text-lg font-extrabold text-gray-900">Edit Pengantar Kuis</h3>
                        <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                    </div>
                    <form wire:submit.prevent="simpanKuisHeader" class="space-y-4">
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Kuis</label>
                            <input type="text" wire:model="kuisJudul" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Deskripsi Petunjuk Kuis</label>
                            <textarea wire:model="kuisDeskripsi" rows="3" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                            <button type="button" wire:click="$set('modalMode', null)" class="px-4 py-2 rounded-xl font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl font-bold bg-purple-700 text-white hover:bg-purple-800">Simpan</button>
                        </div>
                    </form>
                @elseif ($modalMode === 'kuis_soal')
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h3 class="text-lg font-extrabold text-gray-900">{{ $editItemIndex !== null ? 'Edit Soal Kuis' : 'Tambah Soal Kuis Baru' }}</h3>
                        <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                    </div>
                    <form wire:submit.prevent="simpanSoal" class="space-y-3.5">
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Pertanyaan Studi Kasus</label>
                            <textarea wire:model="soalPertanyaan" rows="3" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('soalPertanyaan') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Pilihan A</label>
                            <input type="text" wire:model="soalA" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Pilihan B</label>
                            <input type="text" wire:model="soalB" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Pilihan C</label>
                            <input type="text" wire:model="soalC" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Kunci Jawaban Benar</label>
                            <select wire:model="soalKunci" class="w-full text-xs rounded-xl border-gray-200">
                                <option value="a">Pilihan A</option>
                                <option value="b">Pilihan B</option>
                                <option value="c">Pilihan C</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                            <button type="button" wire:click="$set('modalMode', null)" class="px-4 py-2 rounded-xl font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl font-bold bg-purple-700 text-white hover:bg-purple-800">Simpan Soal</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
