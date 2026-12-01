<?php

use App\Models\DigiselfConfig;
use App\Models\DigiselfRencanaAksi;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public array $formAnswers = [];

    // Modal Editor Staff (Admin & Guru BK)
    public ?string $modalMode = null; // 'header', 'field'
    public ?int $editIndex = null;

    public string $hBadge = '';
    public string $hJudul = '';
    public string $hSubjudul = '';

    public string $fLabel = '';
    public string $fTipe = 'text';
    public string $fOpsi = '';
    public string $fPlaceholder = '';
    public bool $fWajib = true;

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function simpanRencana(): void
    {
        $cfg = DigiselfConfig::loadModule('rencana-aksi');
        $fields = $cfg['fields'] ?? [];

        $rules = [];
        $messages = [];
        foreach ($fields as $f) {
            $k = $f['key'];
            $rules["formAnswers.$k"] = ! empty($f['wajib']) ? 'required|string|max:1000' : 'nullable|string|max:1000';
            $messages["formAnswers.$k.required"] = 'Bagian ini wajib diisi.';
        }
        if (! empty($rules)) {
            $this->validate($rules, $messages);
        }

        $detailJawaban = [];
        foreach ($fields as $f) {
            $k = $f['key'];
            $val = trim((string) ($this->formAnswers[$k] ?? ''));
            if ($val !== '') {
                $detailJawaban[] = [
                    'key' => $k,
                    'label' => $f['label'],
                    'nilai' => $val,
                ];
            }
        }

        DigiselfRencanaAksi::create([
            'user_id' => auth()->id(),
            'tujuan_perubahan' => $this->formAnswers['tujuan_perubahan'] ?? ($detailJawaban[0]['nilai'] ?? 'Target Perubahan Digital'),
            'langkah_tindakan' => $this->formAnswers['langkah_tindakan'] ?? ($detailJawaban[1]['nilai'] ?? '-'),
            'waktu_pelaksanaan' => $this->formAnswers['waktu_pelaksanaan'] ?? ($detailJawaban[2]['nilai'] ?? '-'),
            'indikator_keberhasilan' => $this->formAnswers['indikator_keberhasilan'] ?? ($detailJawaban[3]['nilai'] ?? '-'),
            'status' => 'dalam_proses',
            'jawaban_json' => $detailJawaban,
        ]);

        $this->formAnswers = [];
        session()->flash('success', 'Rencana aksi regulasi diri berhasil disimpan!');
    }

    public function toggleStatus(int $id): void
    {
        $rencana = DigiselfRencanaAksi::where('user_id', auth()->id())->findOrFail($id);
        $rencana->status = $rencana->status === 'tercapai' ? 'dalam_proses' : 'tercapai';
        $rencana->save();

        session()->flash('success', 'Status rencana aksi berhasil diperbarui!');
    }

    public function hapusRencana(int $id): void
    {
        $rencana = DigiselfRencanaAksi::where('user_id', auth()->id())->findOrFail($id);
        $rencana->delete();

        session()->flash('success', 'Rencana aksi berhasil dihapus.');
    }

    // --- KELOLA FORMULIR RENCANA AKSI (ADMIN & GURU BK) ---
    public function bukaEditHeader(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('rencana-aksi');
        $this->modalMode = 'header';
        $this->hBadge = $cfg['form_badge'] ?? '';
        $this->hJudul = $cfg['form_judul'] ?? '';
        $this->hSubjudul = $cfg['form_subjudul'] ?? '';
    }

    public function bukaTambahField(): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $this->modalMode = 'field';
        $this->editIndex = null;
        $this->fLabel = '';
        $this->fTipe = 'text';
        $this->fOpsi = '';
        $this->fPlaceholder = '';
        $this->fWajib = true;
    }

    public function bukaEditField(int $index): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('rencana-aksi');
        $f = $cfg['fields'][$index] ?? abort(404);
        $this->modalMode = 'field';
        $this->editIndex = $index;
        $this->fLabel = $f['label'] ?? '';
        $this->fTipe = $f['tipe'] ?? 'text';
        $this->fOpsi = $f['opsi'] ?? '';
        $this->fPlaceholder = $f['placeholder'] ?? '';
        $this->fWajib = (bool) ($f['wajib'] ?? true);
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('rencana-aksi');

        if ($this->modalMode === 'header') {
            $this->validate(['hJudul' => 'required|string|max:200']);
            $cfg['form_badge'] = $this->hBadge;
            $cfg['form_judul'] = $this->hJudul;
            $cfg['form_subjudul'] = $this->hSubjudul;
        } elseif ($this->modalMode === 'field') {
            $this->validate([
                'fLabel' => 'required|string|max:250',
                'fTipe' => 'required|in:text,textarea,select',
            ]);

            $existingKey = $this->editIndex !== null
                ? ($cfg['fields'][$this->editIndex]['key'] ?? ('f_' . uniqid()))
                : ('f_' . Str::slug(Str::limit($this->fLabel, 20, ''), '_') . '_' . rand(10, 99));

            $fData = [
                'key' => $existingKey,
                'label' => $this->fLabel,
                'tipe' => $this->fTipe,
                'opsi' => $this->fOpsi,
                'placeholder' => $this->fPlaceholder,
                'wajib' => $this->fWajib,
            ];

            if ($this->editIndex !== null) {
                $cfg['fields'][$this->editIndex] = $fData;
            } else {
                $cfg['fields'][] = $fData;
            }
        }

        DigiselfConfig::saveModule('rencana-aksi', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Formulir Rencana Aksi berhasil diperbarui!');
    }

    public function hapusField(int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('rencana-aksi');
        if (isset($cfg['fields'][$index])) {
            array_splice($cfg['fields'], $index, 1);
            DigiselfConfig::saveModule('rencana-aksi', $cfg, auth()->id());
            session()->flash('success', 'Poin formulir rencana aksi berhasil dihapus.');
        }
    }

    public function with(): array
    {
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('rencana-aksi'),
            'daftarRencana' => DigiselfRencanaAksi::where('user_id', auth()->id())
                ->latest()
                ->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="rencana-aksi" 
        title="Rencana Aksi Digital" 
        description="Mengarahkan hasil refleksi kebiasaan menjadi langkah perubahan perilaku digital yang spesifik, terencana, dan realistis." 
    />

    <livewire:digiself.konten-panel modul="rencana-aksi" judulSeksi="Panduan Penyusunan Rencana Aksi Tahun Ajaran Ini" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Form Penyusunan Rencana Aksi Dinamis -->
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="border-b border-gray-100 pb-4 space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700">{{ $cfg['form_badge'] }}</span>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['form_judul'] }}</h3>
                    </div>
                    @if ($canManage)
                        <button wire:click="bukaEditHeader" type="button" class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 border border-purple-200 text-[11px] font-bold">
                            Edit Judul
                        </button>
                    @endif
                </div>
                <p class="text-xs text-gray-500">{{ $cfg['form_subjudul'] }}</p>
                @if ($canManage)
                    <button wire:click="bukaTambahField" type="button" class="w-full py-1.5 rounded-xl bg-purple-50 text-purple-800 border border-dashed border-purple-300 hover:bg-purple-100 text-xs font-bold transition">
                        + Tambah Poin Formulir Rencana Aksi
                    </button>
                @endif
            </div>

            <form wire:submit.prevent="simpanRencana" class="space-y-4">
                @foreach ($cfg['fields'] as $idx => $f)
                    @php
                        $fKey = $f['key'];
                        $options = array_values(array_filter(array_map('trim', explode(',', (string) ($f['opsi'] ?? '')))));
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-start justify-between gap-2">
                            <label class="block text-xs font-bold text-gray-800">
                                {{ $idx + 1 }}. {{ $f['label'] }}
                                @if (empty($f['wajib']))
                                    <span class="font-normal text-gray-400">(Opsional)</span>
                                @endif
                            </label>
                            @if ($canManage)
                                <div class="inline-flex gap-1 flex-shrink-0">
                                    <button wire:click="bukaEditField({{ $idx }})" type="button" class="px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 text-[10px] font-bold">Edit</button>
                                    <button wire:click="hapusField({{ $idx }})" wire:confirm="Hapus poin formulir ini?" type="button" class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 text-[10px] font-bold">×</button>
                                </div>
                            @endif
                        </div>

                        @if ($f['tipe'] === 'textarea')
                            <textarea wire:model="formAnswers.{{ $fKey }}" rows="3" placeholder="{{ $f['placeholder'] }}" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500"></textarea>
                        @elseif ($f['tipe'] === 'select')
                            <select wire:model="formAnswers.{{ $fKey }}" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                                <option value="">-- Pilih --</option>
                                @foreach ($options as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" wire:model="formAnswers.{{ $fKey }}" placeholder="{{ $f['placeholder'] }}" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        @endif
                        @error("formAnswers.$fKey") <span class="text-rose-600 text-xs font-semibold block">{{ $message }}</span> @enderror
                    </div>
                @endforeach

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Simpan Target Rencana Aksi
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Daftar Rencana Aksi Aktif & Selesai -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-extrabold text-gray-900">Daftar Rencana Aksi Anda</h3>
                    <p class="text-xs text-gray-500">Pantau eksekusi komitmen dan tandai jika sudah tercapai</p>
                </div>
                <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1 rounded-full border border-purple-100">
                    {{ $daftarRencana->count() }} Rencana Terdaftar
                </span>
            </div>

            @if($daftarRencana->isEmpty())
                <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-8 text-center space-y-3">
                    <h4 class="font-bold text-sm text-gray-800">Belum Ada Rencana Aksi</h4>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto">
                        Susun rencana aksi pertama Anda menggunakan formulir di sebelah kiri untuk mulai mengatur kebiasaan digital secara terencana.
                    </p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($daftarRencana as $rencana)
                        <div class="bg-white/95 backdrop-blur-md border rounded-3xl p-5 shadow-xs transition duration-200 {{ $rencana->status === 'tercapai' ? 'border-emerald-200 bg-emerald-50/20' : 'border-purple-100' }}">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div class="space-y-2 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $rencana->status === 'tercapai' ? 'bg-emerald-100 text-emerald-800' : 'bg-purple-100 text-purple-800' }}">
                                            {{ $rencana->status === 'tercapai' ? 'Tercapai' : 'Sedang Dijalankan' }}
                                        </span>
                                        <span class="text-[11px] text-gray-400">Dibuat {{ $rencana->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <h4 class="text-sm font-extrabold text-gray-900 leading-snug {{ $rencana->status === 'tercapai' ? 'line-through text-gray-500' : '' }}">
                                        {{ $rencana->tujuan_perubahan }}
                                    </h4>

                                    @if (!empty($rencana->jawaban_json) && is_array($rencana->jawaban_json))
                                        <div class="space-y-1 text-xs text-gray-600 pt-1">
                                            @foreach ($rencana->jawaban_json as $jIdx => $ans)
                                                @if ($jIdx > 0)
                                                    <div><strong class="text-gray-800">{{ $ans['label'] ?? '' }}:</strong> {{ $ans['nilai'] ?? '' }}</div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-600 leading-relaxed">
                                            <strong class="text-gray-800">Langkah:</strong> {{ $rencana->langkah_tindakan }}
                                        </p>
                                        <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500 pt-1">
                                            <span>Waktu: {{ $rencana->waktu_pelaksanaan }}</span>
                                            <span>Indikator: {{ $rencana->indikator_keberhasilan }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 pt-2 sm:pt-0 flex-shrink-0">
                                    <button wire:click="toggleStatus({{ $rencana->id }})" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $rencana->status === 'tercapai' ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm' }}">
                                        {{ $rencana->status === 'tercapai' ? 'Buka Kembali' : 'Tandai Tercapai' }}
                                    </button>
                                    <button wire:click="hapusRencana({{ $rencana->id }})" wire:confirm="Hapus rencana aksi ini?" type="button" class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Editor Formulir Rencana Aksi (Khusus Admin & Guru BK) -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 text-xs">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">Kelola Formulir Rencana Aksi</h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4">
                    @if ($modalMode === 'header')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Badge Atas</label>
                            <input type="text" wire:model="hBadge" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Formulir</label>
                            <input type="text" wire:model="hJudul" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Subjudul Petunjuk</label>
                            <textarea wire:model="hSubjudul" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                    @else
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Label Poin Pertanyaan / Kolom</label>
                            <input type="text" wire:model="fLabel" class="w-full text-xs rounded-xl border-gray-200">
                            @error('fLabel') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Tipe Input</label>
                            <select wire:model.live="fTipe" class="w-full text-xs rounded-xl border-gray-200">
                                <option value="text">Teks Singkat</option>
                                <option value="textarea">Teks Uraian</option>
                                <option value="select">Pilihan Dropdown</option>
                            </select>
                        </div>
                        @if ($fTipe === 'select')
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Daftar Opsi (Pisahkan dengan koma)</label>
                                <input type="text" wire:model="fOpsi" class="w-full text-xs rounded-xl border-gray-200">
                            </div>
                        @else
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Contoh Placeholder</label>
                                <input type="text" wire:model="fPlaceholder" class="w-full text-xs rounded-xl border-gray-200">
                            </div>
                        @endif
                        <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-gray-700">
                            <input type="checkbox" wire:model="fWajib" class="rounded text-purple-600 focus:ring-purple-500">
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
