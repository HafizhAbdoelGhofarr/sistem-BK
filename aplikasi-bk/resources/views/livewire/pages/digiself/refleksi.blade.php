<?php

use App\Models\DigiselfConfig;
use App\Models\DigiselfRefleksi;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public array $formAnswers = [];

    // Modal Editor Staff (Admin & Guru BK)
    public ?string $modalMode = null; // 'header', 'question', 'info_box'
    public ?int $editIndex = null;

    public string $hBadge = '';
    public string $hJudul = '';
    public string $hSubjudul = '';
    public string $hPrivasi = '';

    public string $qLabel = '';
    public string $qTipe = 'text';
    public string $qOpsi = '';
    public string $qPlaceholder = '';
    public bool $qWajib = true;

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function simpanRefleksi(): void
    {
        $cfg = DigiselfConfig::loadModule('refleksi');
        $questions = $cfg['questions'] ?? [];

        $rules = [];
        $messages = [];
        foreach ($questions as $q) {
            $k = $q['key'];
            $rules["formAnswers.$k"] = ! empty($q['wajib']) ? 'required|string|max:1500' : 'nullable|string|max:1500';
            $messages["formAnswers.$k.required"] = 'Pertanyaan ini wajib diisi.';
        }
        if (! empty($rules)) {
            $this->validate($rules, $messages);
        }

        $detailJawaban = [];
        foreach ($questions as $q) {
            $k = $q['key'];
            $val = trim((string) ($this->formAnswers[$k] ?? ''));
            if ($val !== '') {
                $detailJawaban[] = [
                    'key' => $k,
                    'label' => $q['label'],
                    'nilai' => $val,
                ];
            }
        }

        $firstVal = $detailJawaban[0]['nilai'] ?? '-';

        DigiselfRefleksi::create([
            'user_id' => auth()->id(),
            'durasi_layar' => $this->formAnswers['durasi_layar'] ?? $firstVal,
            'tujuan_penggunaan' => $this->formAnswers['tujuan_penggunaan'] ?? ($detailJawaban[1]['nilai'] ?? '-'),
            'aplikasi_distraksi' => $this->formAnswers['aplikasi_distraksi'] ?? ($detailJawaban[2]['nilai'] ?? '-'),
            'situasi_pemicu' => $this->formAnswers['situasi_pemicu'] ?? ($detailJawaban[3]['nilai'] ?? '-'),
            'dampak_negatif' => $this->formAnswers['dampak_negatif'] ?? null,
            'catatan_refleksi' => $this->formAnswers['catatan_refleksi'] ?? null,
            'jawaban_json' => $detailJawaban,
        ]);

        $this->formAnswers = [];
        session()->flash('success', 'Catatan refleksi kebiasaan digital berhasil disimpan!');
    }

    // --- KELOLA INSTRUMEN REFLEKSI (ADMIN & GURU BK) ---
    public function bukaEditHeader(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('refleksi');
        $this->modalMode = 'header';
        $this->hBadge = $cfg['form_badge'] ?? '';
        $this->hJudul = $cfg['form_judul'] ?? '';
        $this->hSubjudul = $cfg['form_subjudul'] ?? '';
        $this->hPrivasi = $cfg['privasi_notice'] ?? '';
    }

    public function bukaEditInfoBox(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('refleksi');
        $this->modalMode = 'info_box';
        $this->hJudul = $cfg['info_judul'] ?? '';
        $this->hSubjudul = $cfg['info_isi'] ?? '';
    }

    public function bukaTambahPertanyaan(): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $this->modalMode = 'question';
        $this->editIndex = null;
        $this->qLabel = '';
        $this->qTipe = 'text';
        $this->qOpsi = '';
        $this->qPlaceholder = '';
        $this->qWajib = true;
    }

    public function bukaEditPertanyaan(int $index): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('refleksi');
        $q = $cfg['questions'][$index] ?? abort(404);
        $this->modalMode = 'question';
        $this->editIndex = $index;
        $this->qLabel = $q['label'] ?? '';
        $this->qTipe = $q['tipe'] ?? 'text';
        $this->qOpsi = $q['opsi'] ?? '';
        $this->qPlaceholder = $q['placeholder'] ?? '';
        $this->qWajib = (bool) ($q['wajib'] ?? false);
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('refleksi');

        if ($this->modalMode === 'header') {
            $this->validate(['hJudul' => 'required|string|max:200']);
            $cfg['form_badge'] = $this->hBadge;
            $cfg['form_judul'] = $this->hJudul;
            $cfg['form_subjudul'] = $this->hSubjudul;
            $cfg['privasi_notice'] = $this->hPrivasi;
        } elseif ($this->modalMode === 'info_box') {
            $this->validate(['hJudul' => 'required|string|max:200', 'hSubjudul' => 'required|string|max:1200']);
            $cfg['info_judul'] = $this->hJudul;
            $cfg['info_isi'] = $this->hSubjudul;
        } elseif ($this->modalMode === 'question') {
            $this->validate([
                'qLabel' => 'required|string|max:300',
                'qTipe' => 'required|in:radio,select,text,textarea',
            ]);
            if (in_array($this->qTipe, ['radio', 'select'], true) && trim($this->qOpsi) === '') {
                $this->addError('qOpsi', 'Masukkan daftar pilihan dipisahkan tanda koma (,).');
                return;
            }

            $existingKey = $this->editIndex !== null
                ? ($cfg['questions'][$this->editIndex]['key'] ?? ('q_' . uniqid()))
                : ('q_' . Str::slug(Str::limit($this->qLabel, 24, ''), '_') . '_' . rand(10, 99));

            $qData = [
                'key' => $existingKey,
                'label' => $this->qLabel,
                'tipe' => $this->qTipe,
                'opsi' => $this->qOpsi,
                'placeholder' => $this->qPlaceholder,
                'wajib' => $this->qWajib,
            ];

            if ($this->editIndex !== null) {
                $cfg['questions'][$this->editIndex] = $qData;
            } else {
                $cfg['questions'][] = $qData;
            }
        }

        DigiselfConfig::saveModule('refleksi', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Instrumen Refleksi Kebiasaan berhasil diperbarui!');
    }

    public function hapusPertanyaan(int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('refleksi');
        if (isset($cfg['questions'][$index])) {
            array_splice($cfg['questions'], $index, 1);
            DigiselfConfig::saveModule('refleksi', $cfg, auth()->id());
            session()->flash('success', 'Poin pertanyaan refleksi berhasil dihapus.');
        }
    }

    public function with(): array
    {
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('refleksi'),
            'riwayatRefleksi' => DigiselfRefleksi::where('user_id', auth()->id())
                ->latest()
                ->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="refleksi" 
        title="Refleksi Kebiasaan Digital" 
        description="Membantu peserta didik SMA mengenali durasi, tujuan, situasi pemicu, dan dampak penggunaan gawai terhadap belajar & istirahat." 
    />

    <livewire:digiself.konten-panel modul="refleksi" judulSeksi="Panduan & Tema Refleksi Pembiasaan Terkini" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Form Refleksi Interaktif Dinamis -->
        <div class="lg:col-span-2 bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="border-b border-gray-100 pb-4 space-y-2">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-700">{{ $cfg['form_badge'] }} ({{ count($cfg['questions'] ?? []) }} Poin)</span>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['form_judul'] }}</h3>
                    </div>
                    @if ($canManage)
                        <div class="flex flex-wrap items-center gap-2">
                            <button wire:click="bukaEditHeader" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100">
                                Edit Pengantar
                            </button>
                            <button wire:click="bukaTambahPertanyaan" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">
                                + Tambah Poin Pertanyaan
                            </button>
                        </div>
                    @endif
                </div>

                <p class="text-xs text-gray-500">{{ $cfg['form_subjudul'] }}</p>

                @if (!empty($cfg['privasi_notice']))
                    <div class="p-3 rounded-2xl bg-purple-50/70 border border-purple-100 text-[11px] text-purple-900">
                        {{ $cfg['privasi_notice'] }}
                    </div>
                @endif
            </div>

            <form wire:submit.prevent="simpanRefleksi" class="space-y-5">
                @foreach ($cfg['questions'] as $idx => $q)
                    @php
                        $qKey = $q['key'];
                        $options = array_values(array_filter(array_map('trim', explode(',', (string) ($q['opsi'] ?? '')))));
                    @endphp
                    <div class="p-4 rounded-2xl border border-gray-100 bg-purple-50/20 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <label class="block text-xs font-bold text-gray-800">
                                {{ $idx + 1 }}. {{ $q['label'] }}
                                @if (empty($q['wajib']))
                                    <span class="font-normal text-gray-400">(Opsional)</span>
                                @endif
                            </label>

                            @if ($canManage)
                                <div class="inline-flex items-center gap-1 flex-shrink-0">
                                    <button wire:click="bukaEditPertanyaan({{ $idx }})" type="button" class="px-2 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                    <button wire:click="hapusPertanyaan({{ $idx }})" wire:confirm="Hapus poin pertanyaan nomor {{ $idx + 1 }} ini?" type="button" class="px-2 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">Hapus</button>
                                </div>
                            @endif
                        </div>

                        @if ($q['tipe'] === 'radio')
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                @foreach ($options as $opt)
                                    <label class="flex items-center gap-2 p-3 rounded-2xl border bg-white cursor-pointer text-xs transition {{ ($formAnswers[$qKey] ?? '') === $opt ? 'border-purple-600 bg-purple-50 text-purple-900 font-bold' : 'border-gray-200 hover:border-purple-300' }}">
                                        <input type="radio" wire:model="formAnswers.{{ $qKey }}" value="{{ $opt }}" class="text-purple-600 focus:ring-purple-500">
                                        <span>{{ $opt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif ($q['tipe'] === 'select')
                            <select wire:model="formAnswers.{{ $qKey }}" class="w-full text-xs rounded-xl border-gray-200 bg-white focus:border-purple-500 focus:ring-purple-500">
                                <option value="">{{ $q['placeholder'] ?: '-- Pilih Jawaban --' }}</option>
                                @foreach ($options as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        @elseif ($q['tipe'] === 'textarea')
                            <textarea wire:model="formAnswers.{{ $qKey }}" rows="2" placeholder="{{ $q['placeholder'] }}" class="w-full text-xs rounded-xl border-gray-200 bg-white focus:border-purple-500 focus:ring-purple-500"></textarea>
                        @else
                            <input type="text" wire:model="formAnswers.{{ $qKey }}" placeholder="{{ $q['placeholder'] }}" class="w-full text-xs rounded-xl border-gray-200 bg-white focus:border-purple-500 focus:ring-purple-500">
                        @endif

                        @error("formAnswers.$qKey") <span class="text-rose-600 text-xs font-semibold block">{{ $message }}</span> @enderror
                    </div>
                @endforeach

                <div class="flex items-center justify-between pt-2">
                    <span class="text-[11px] text-gray-400">Catatan refleksi bersifat rahasia dan aman</span>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Simpan Catatan Refleksi
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Wawasan & Riwayat Refleksi -->
        <div class="space-y-6">
            <div class="bg-gradient-to-tr from-purple-900 to-indigo-900 text-white rounded-3xl p-6 shadow-md space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-purple-300">Prinsip Psikoedukasi</span>
                    @if ($canManage)
                        <button wire:click="bukaEditInfoBox" type="button" class="px-2.5 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-white text-[10px] font-bold">Edit Kotak Info</button>
                    @endif
                </div>
                <h4 class="font-extrabold text-base leading-snug">{{ $cfg['info_judul'] }}</h4>
                <p class="text-xs text-purple-100/90 leading-relaxed">{{ $cfg['info_isi'] }}</p>
                <div class="pt-2">
                    <a href="{{ route('digiself.regulasi') }}" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-200 hover:text-white underline">
                        Lanjut ke Menu Regulasi Diri &rarr;
                    </a>
                </div>
            </div>

            <!-- Daftar Riwayat Refleksi Sebelumnya -->
            <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h4 class="font-extrabold text-xs text-gray-900 uppercase tracking-wider">Riwayat Refleksi Anda</h4>
                    <span class="text-[11px] font-bold text-purple-700">{{ $riwayatRefleksi->count() }} Catatan</span>
                </div>

                @if($riwayatRefleksi->isEmpty())
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada catatan refleksi yang tersimpan.</p>
                @else
                    <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                        @foreach ($riwayatRefleksi as $item)
                            <div class="p-3.5 rounded-2xl bg-purple-50/50 border border-purple-100 text-xs space-y-1.5">
                                <div class="flex items-center justify-between text-[11px] text-gray-500 pb-1 border-b border-purple-100/70">
                                    <span class="font-bold text-purple-800">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-purple-100 text-purple-800 font-semibold">{{ $item->durasi_layar }}</span>
                                </div>

                                @if (!empty($item->jawaban_json) && is_array($item->jawaban_json))
                                    @foreach ($item->jawaban_json as $ans)
                                        <div class="text-[11px] text-gray-700">
                                            <strong class="text-gray-900">{{ $ans['label'] ?? '' }}:</strong> {{ $ans['nilai'] ?? '' }}
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-gray-700"><strong class="text-gray-900">Distraksi:</strong> {{ $item->aplikasi_distraksi }}</div>
                                    <div class="text-gray-600 text-[11px]"><strong class="text-gray-800">Pemicu:</strong> {{ $item->situasi_pemicu }}</div>
                                    @if($item->catatan_refleksi)
                                        <div class="mt-1 pt-1 border-t border-purple-100/80 text-gray-500 italic text-[11px]">"{{ $item->catatan_refleksi }}"</div>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Editor Instrumen Refleksi (Khusus Admin & Guru BK) -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 text-xs max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">
                        {{ $modalMode === 'question' ? ($editIndex !== null ? 'Edit Poin Pertanyaan Refleksi' : 'Tambah Poin Pertanyaan Baru') : 'Edit Pengantar Refleksi' }}
                    </h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4">
                    @if ($modalMode === 'header')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Label Badge Atas</label>
                            <input type="text" wire:model="hBadge" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Instrumen Refleksi</label>
                            <input type="text" wire:model="hJudul" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Subjudul Penjelasan</label>
                            <textarea wire:model="hSubjudul" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Pesan Prinsip Privasi</label>
                            <textarea wire:model="hPrivasi" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                    @elseif ($modalMode === 'info_box')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Kotak Psikoedukasi</label>
                            <input type="text" wire:model="hJudul" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Isi Penjelasan</label>
                            <textarea wire:model="hSubjudul" rows="4" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                    @elseif ($modalMode === 'question')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Teks Pertanyaan Refleksi</label>
                            <textarea wire:model="qLabel" rows="2" placeholder="Contoh: Apakah Anda merasa gelisah saat jauh dari gawai ketika belajar di sekolah?" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('qLabel') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Jenis Kolom Jawaban</label>
                            <select wire:model.live="qTipe" class="w-full text-xs rounded-xl border-gray-200">
                                <option value="text">Teks Singkat (1 Baris)</option>
                                <option value="textarea">Teks Uraian Panjang</option>
                                <option value="radio">Pilihan Kotak (Radio)</option>
                                <option value="select">Pilihan Dropdown</option>
                            </select>
                        </div>
                        @if (in_array($qTipe, ['radio', 'select'], true))
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Daftar Pilihan Jawaban (Pisahkan dengan koma)</label>
                                <textarea wire:model="qOpsi" rows="2" placeholder="Contoh: Selalu, Sering, Kadang-kadang, Tidak Pernah" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                                @error('qOpsi') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                            </div>
                        @else
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Contoh Teks Petunjuk / Placeholder (Opsional)</label>
                                <input type="text" wire:model="qPlaceholder" placeholder="Contoh: Tuliskan kebiasaan yang paling sering muncul..." class="w-full text-xs rounded-xl border-gray-200">
                            </div>
                        @endif
                        <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-gray-700">
                            <input type="checkbox" wire:model="qWajib" class="rounded text-purple-600 focus:ring-purple-500">
                            <span>Wajib diisi oleh siswa</span>
                        </label>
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
