<?php

use App\Models\DigiselfConfig;
use App\Models\DigiselfJurnalEvaluasi;
use App\Models\DigiselfRencanaAksi;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public $rencana_aksi_id = '';
    public $tanggal = '';
    public $skor_regulasi = 4;
    public array $formAnswers = [];

    // Modal Editor Staff (Admin & Guru BK)
    public ?string $modalMode = null; // 'header', 'field'
    public ?int $editIndex = null;

    public string $hBadge = '';
    public string $hJudul = '';
    public string $hSubjudul = '';
    public string $hSkalaLabel = '';
    public string $hSkalaKet = '';

    public string $fLabel = '';
    public string $fTipe = 'text';
    public string $fPlaceholder = '';
    public bool $fWajib = true;

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function simpanJurnal(): void
    {
        $cfg = DigiselfConfig::loadModule('jurnal');
        $fields = $cfg['fields'] ?? [];

        $rules = [
            'tanggal' => 'required|date',
            'skor_regulasi' => 'required|integer|min:1|max:5',
            'rencana_aksi_id' => 'nullable|exists:digiself_rencana_aksi,id',
        ];
        $messages = [];
        foreach ($fields as $f) {
            $k = $f['key'];
            $rules["formAnswers.$k"] = ! empty($f['wajib']) ? 'required|string|max:1500' : 'nullable|string|max:1500';
            $messages["formAnswers.$k.required"] = 'Bagian ini wajib diisi.';
        }
        $this->validate($rules, $messages);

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

        DigiselfJurnalEvaluasi::create([
            'user_id' => auth()->id(),
            'rencana_aksi_id' => $this->rencana_aksi_id ?: null,
            'tanggal' => $this->tanggal,
            'skor_regulasi' => $this->skor_regulasi,
            'pengalaman_harian' => $this->formAnswers['pengalaman_harian'] ?? ($detailJawaban[0]['nilai'] ?? '-'),
            'hambatan' => $this->formAnswers['hambatan'] ?? null,
            'langkah_perbaikan' => $this->formAnswers['langkah_perbaikan'] ?? null,
            'jawaban_json' => $detailJawaban,
        ]);

        $this->formAnswers = [];
        $this->tanggal = now()->format('Y-m-d');
        $this->skor_regulasi = 4;

        session()->flash('success', 'Catatan jurnal evaluasi diri berhasil disimpan!');
    }

    public function hapusJurnal(int $id): void
    {
        $jurnal = DigiselfJurnalEvaluasi::where('user_id', auth()->id())->findOrFail($id);
        $jurnal->delete();

        session()->flash('success', 'Catatan jurnal berhasil dihapus.');
    }

    // --- KELOLA FORMULIR JURNAL (ADMIN & GURU BK) ---
    public function bukaEditHeader(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('jurnal');
        $this->modalMode = 'header';
        $this->hBadge = $cfg['form_badge'] ?? '';
        $this->hJudul = $cfg['form_judul'] ?? '';
        $this->hSubjudul = $cfg['form_subjudul'] ?? '';
        $this->hSkalaLabel = $cfg['skala_label'] ?? 'Skor Kontrol Diri Digital Hari Ini (1 - 5)';
        $this->hSkalaKet = $cfg['skala_keterangan'] ?? '';
    }

    public function bukaTambahField(): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $this->modalMode = 'field';
        $this->editIndex = null;
        $this->fLabel = '';
        $this->fTipe = 'text';
        $this->fPlaceholder = '';
        $this->fWajib = false;
    }

    public function bukaEditField(int $index): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('jurnal');
        $f = $cfg['fields'][$index] ?? abort(404);
        $this->modalMode = 'field';
        $this->editIndex = $index;
        $this->fLabel = $f['label'] ?? '';
        $this->fTipe = $f['tipe'] ?? 'text';
        $this->fPlaceholder = $f['placeholder'] ?? '';
        $this->fWajib = (bool) ($f['wajib'] ?? false);
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('jurnal');

        if ($this->modalMode === 'header') {
            $this->validate(['hJudul' => 'required|string|max:200']);
            $cfg['form_badge'] = $this->hBadge;
            $cfg['form_judul'] = $this->hJudul;
            $cfg['form_subjudul'] = $this->hSubjudul;
            $cfg['skala_label'] = $this->hSkalaLabel;
            $cfg['skala_keterangan'] = $this->hSkalaKet;
        } elseif ($this->modalMode === 'field') {
            $this->validate([
                'fLabel' => 'required|string|max:250',
                'fTipe' => 'required|in:text,textarea',
            ]);

            $existingKey = $this->editIndex !== null
                ? ($cfg['fields'][$this->editIndex]['key'] ?? ('j_' . uniqid()))
                : ('j_' . Str::slug(Str::limit($this->fLabel, 20, ''), '_') . '_' . rand(10, 99));

            $fData = [
                'key' => $existingKey,
                'label' => $this->fLabel,
                'tipe' => $this->fTipe,
                'opsi' => '',
                'placeholder' => $this->fPlaceholder,
                'wajib' => $this->fWajib,
            ];

            if ($this->editIndex !== null) {
                $cfg['fields'][$this->editIndex] = $fData;
            } else {
                $cfg['fields'][] = $fData;
            }
        }

        DigiselfConfig::saveModule('jurnal', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Formulir Jurnal & Evaluasi Diri berhasil diperbarui!');
    }

    public function hapusField(int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('jurnal');
        if (isset($cfg['fields'][$index])) {
            array_splice($cfg['fields'], $index, 1);
            DigiselfConfig::saveModule('jurnal', $cfg, auth()->id());
            session()->flash('success', 'Pertanyaan jurnal berhasil dihapus.');
        }
    }

    public function with(): array
    {
        $userId = auth()->id();
        return [
            'canManage' => $this->canManage(),
            'cfg' => DigiselfConfig::loadModule('jurnal'),
            'daftarRencana' => DigiselfRencanaAksi::where('user_id', $userId)->get(),
            'daftarJurnal' => DigiselfJurnalEvaluasi::with('rencanaAksi')
                ->where('user_id', $userId)
                ->orderBy('tanggal', 'desc')
                ->latest()
                ->get(),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="jurnal" 
        title="Jurnal dan Evaluasi Diri" 
        description="Mendukung pemantauan perkembangan secara mandiri, mencatat pengalaman harian, dan mengevaluasi pelaksanaan rencana aksi." 
    />

    <livewire:digiself.konten-panel modul="jurnal" judulSeksi="Informasi & Petunjuk Jurnal Evaluasi Diri" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Form Catatan Jurnal Harian Dinamis -->
        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="border-b border-gray-100 pb-4 space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-rose-700">{{ $cfg['form_badge'] }}</span>
                        <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['form_judul'] }}</h3>
                    </div>
                    @if ($canManage)
                        <button wire:click="bukaEditHeader" type="button" class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 border border-purple-200 text-[11px] font-bold">
                            Edit Pengantar
                        </button>
                    @endif
                </div>
                <p class="text-xs text-gray-500">{{ $cfg['form_subjudul'] }}</p>
                @if ($canManage)
                    <button wire:click="bukaTambahField" type="button" class="w-full py-1.5 rounded-xl bg-purple-50 text-purple-800 border border-dashed border-purple-300 hover:bg-purple-100 text-xs font-bold transition">
                        + Tambah Poin Pertanyaan Jurnal
                    </button>
                @endif
            </div>

            <form wire:submit.prevent="simpanJurnal" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Tanggal Evaluasi</label>
                    <input type="date" wire:model="tanggal" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                    @error('tanggal') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Kaitkan dengan Rencana Aksi (Opsional)</label>
                    <select wire:model="rencana_aksi_id" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        <option value="">-- Evaluasi Umum / Mandiri --</option>
                        @foreach ($daftarRencana as $rencana)
                            <option value="{{ $rencana->id }}">{{ $rencana->tujuan_perubahan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Skor Regulasi Diri (1 - 5 Bintang SVG) -->
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-2">
                        {{ $cfg['skala_label'] ?? 'Skor Kontrol Diri Digital Hari Ini (1 - 5)' }}
                    </label>
                    <div class="flex items-center gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="flex-1 text-center p-2.5 rounded-xl border cursor-pointer text-xs transition {{ (int)$skor_regulasi === $i ? 'border-purple-600 bg-purple-100 text-purple-900 font-bold' : 'border-gray-200 hover:border-purple-300' }}">
                                <input type="radio" wire:model="skor_regulasi" value="{{ $i }}" class="sr-only">
                                <div class="flex items-center justify-center gap-1"><svg class="w-3.5 h-3.5 text-amber-500 fill-amber-400" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg><span>{{ $i }}</span></div>
                            </label>
                        @endfor
                    </div>
                    <span class="text-[10px] text-gray-400 mt-1 block">{{ $cfg['skala_keterangan'] ?? '' }}</span>
                    @error('skor_regulasi') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Poin Pertanyaan Jurnal Dinamis -->
                @foreach ($cfg['fields'] as $idx => $f)
                    @php $fKey = $f['key']; @endphp
                    <div class="space-y-1">
                        <div class="flex items-start justify-between gap-2">
                            <label class="block text-xs font-bold text-gray-800">
                                {{ $f['label'] }}
                                @if (empty($f['wajib']))
                                    <span class="font-normal text-gray-400">(Opsional)</span>
                                @endif
                            </label>
                            @if ($canManage)
                                <div class="inline-flex gap-1 flex-shrink-0">
                                    <button wire:click="bukaEditField({{ $idx }})" type="button" class="px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 text-[10px] font-bold">Edit</button>
                                    <button wire:click="hapusField({{ $idx }})" wire:confirm="Hapus poin pertanyaan jurnal ini?" type="button" class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 text-[10px] font-bold">×</button>
                                </div>
                            @endif
                        </div>

                        @if ($f['tipe'] === 'textarea')
                            <textarea wire:model="formAnswers.{{ $fKey }}" rows="3" placeholder="{{ $f['placeholder'] }}" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500"></textarea>
                        @else
                            <input type="text" wire:model="formAnswers.{{ $fKey }}" placeholder="{{ $f['placeholder'] }}" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        @endif
                        @error("formAnswers.$fKey") <span class="text-rose-600 text-xs font-semibold block">{{ $message }}</span> @enderror
                    </div>
                @endforeach

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Simpan Evaluasi Harian
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Linimasa Catatan Jurnal -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-extrabold text-gray-900">Riwayat Jurnal Evaluasi</h3>
                    <p class="text-xs text-gray-500">Rekapitulasi catatan refleksi dan kemajuan kontrol diri Anda</p>
                </div>
                <span class="text-xs font-bold text-rose-700 bg-rose-50 px-3 py-1 rounded-full border border-rose-100">
                    {{ $daftarJurnal->count() }} Entri Jurnal
                </span>
            </div>

            @if($daftarJurnal->isEmpty())
                <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-8 text-center space-y-3">
                    <h4 class="font-bold text-sm text-gray-800">Belum Ada Catatan Jurnal</h4>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto">
                        Mulai tuliskan evaluasi harian pertama Anda untuk memantau sejauh mana strategi regulasi diri berjalan dengan baik.
                    </p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($daftarJurnal as $jurnal)
                        <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-5 shadow-xs space-y-3">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-xs text-gray-900">
                                        {{ \Carbon\Carbon::parse($jurnal->tanggal)->translatedFormat('l, d F Y') }}
                                    </span>
                                    @if($jurnal->rencanaAksi)
                                        <span class="text-[10px] font-semibold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md truncate max-w-xs">
                                            Target: {{ $jurnal->rencanaAksi->tujuan_perubahan }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                        <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-400" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                        <span>Skor: {{ $jurnal->skor_regulasi }}/5</span>
                                    </span>
                                    <button wire:click="hapusJurnal({{ $jurnal->id }})" wire:confirm="Hapus catatan jurnal ini?" type="button" class="p-1 text-gray-400 hover:text-rose-600 rounded-md transition" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            @if (!empty($jurnal->jawaban_json) && is_array($jurnal->jawaban_json))
                                <div class="space-y-2 text-xs">
                                    @foreach ($jurnal->jawaban_json as $ans)
                                        <div class="p-3 rounded-2xl bg-purple-50/40 border border-purple-100/80 text-gray-700">
                                            <span class="font-bold block text-[10px] uppercase tracking-wider text-purple-800 mb-0.5">{{ $ans['label'] ?? '' }}</span>
                                            {{ $ans['nilai'] ?? '' }}
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-gray-700 leading-relaxed">{{ $jurnal->pengalaman_harian }}</p>
                                @if($jurnal->hambatan || $jurnal->langkah_perbaikan)
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs">
                                        @if($jurnal->hambatan)
                                            <div class="p-3 rounded-2xl bg-rose-50/60 border border-rose-100 text-rose-900">
                                                <span class="font-bold block text-[10px] uppercase tracking-wider text-rose-700 mb-0.5">Hambatan / Distraksi:</span>
                                                {{ $jurnal->hambatan }}
                                            </div>
                                        @endif
                                        @if($jurnal->langkah_perbaikan)
                                            <div class="p-3 rounded-2xl bg-emerald-50/60 border border-emerald-100 text-emerald-900">
                                                <span class="font-bold block text-[10px] uppercase tracking-wider text-emerald-700 mb-0.5">Langkah Besok:</span>
                                                {{ $jurnal->langkah_perbaikan }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Editor Jurnal & Evaluasi (Khusus Admin & Guru BK) -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 text-xs">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">Kelola Formulir Jurnal &amp; Evaluasi</h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4">
                    @if ($modalMode === 'header')
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Badge Atas</label>
                            <input type="text" wire:model="hBadge" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul Formulir Jurnal</label>
                            <input type="text" wire:model="hJudul" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Subjudul Petunjuk</label>
                            <textarea wire:model="hSubjudul" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Label Skala Skor (1–5)</label>
                            <input type="text" wire:model="hSkalaLabel" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Keterangan Skala</label>
                            <input type="text" wire:model="hSkalaKet" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
                    @else
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Pertanyaan / Kolom Jurnal</label>
                            <input type="text" wire:model="fLabel" class="w-full text-xs rounded-xl border-gray-200">
                            @error('fLabel') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Tipe Input</label>
                            <select wire:model="fTipe" class="w-full text-xs rounded-xl border-gray-200">
                                <option value="text">Teks Singkat</option>
                                <option value="textarea">Teks Uraian</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Contoh Placeholder</label>
                            <input type="text" wire:model="fPlaceholder" class="w-full text-xs rounded-xl border-gray-200">
                        </div>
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
