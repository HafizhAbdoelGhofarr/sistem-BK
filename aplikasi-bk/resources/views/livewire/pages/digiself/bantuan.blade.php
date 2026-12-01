<?php

use App\Models\DigiselfBantuanBk;
use App\Models\DigiselfConfig;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public $topik = '';
    public $urgensi = 'sedang';
    public $cerita_kendala = '';

    // Tanggapan Staff
    public ?int $editingPermohonanId = null;
    public string $statusPermohonan = 'menunggu';
    public string $tanggapanKonselor = '';

    // Editor Konten Halaman
    public ?string $modalMode = null; // 'notice', 'indikator_header', 'indikator_item', 'kontak'
    public ?int $editIndex = null;
    public string $f1 = '';
    public string $f2 = '';
    public string $f3 = '';
    public string $f4 = '';
    public string $f5 = '';
    public string $f6 = '';

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function kirimPermohonan(): void
    {
        $this->validate([
            'topik' => 'required|string|max:255',
            'urgensi' => 'required|in:rendah,sedang,tinggi',
            'cerita_kendala' => 'required|string|max:1500',
        ]);

        DigiselfBantuanBk::create([
            'user_id' => auth()->id(),
            'topik' => $this->topik,
            'urgensi' => $this->urgensi,
            'cerita_kendala' => $this->cerita_kendala,
            'status' => 'menunggu',
        ]);

        $this->reset(['topik', 'cerita_kendala']);
        $this->urgensi = 'sedang';
        session()->flash('success', 'Permohonan bantuan konseling telah terkirim kepada Guru BK sekolah!');
    }

    public function bukaTanggapan(int $id): void
    {
        $this->authorizeStaff();
        $item = DigiselfBantuanBk::findOrFail($id);
        $this->editingPermohonanId = $item->id;
        $this->statusPermohonan = $item->status;
        $this->tanggapanKonselor = $item->tanggapan_konselor ?? '';
    }

    public function simpanTanggapan(): void
    {
        $this->authorizeStaff();
        $this->validate([
            'statusPermohonan' => 'required|in:menunggu,dijadwalkan,selesai',
            'tanggapanKonselor' => 'nullable|string|max:1500',
        ]);

        DigiselfBantuanBk::findOrFail($this->editingPermohonanId)->update([
            'status' => $this->statusPermohonan,
            'tanggapan_konselor' => $this->tanggapanKonselor ?: null,
        ]);

        $this->editingPermohonanId = null;
        session()->flash('success', 'Status dan tanggapan konseling siswa berhasil diperbarui!');
    }

    public function hapusPermohonan(int $id): void
    {
        $this->authorizeStaff();
        DigiselfBantuanBk::findOrFail($id)->delete();
        session()->flash('success', 'Data permohonan bantuan konseling berhasil dihapus.');
    }

    // --- EDITOR KONTEN HALAMAN ---
    public function bukaModal(string $mode, ?int $index = null): void
    {
        $this->authorizeStaff();
        $this->resetValidation();
        $cfg = DigiselfConfig::loadModule('bantuan');
        $this->modalMode = $mode;
        $this->editIndex = $index;
        $this->f1 = $this->f2 = $this->f3 = $this->f4 = $this->f5 = $this->f6 = '';

        if ($mode === 'notice') {
            $this->f3 = 'amber';
            if ($index !== null && isset($cfg['notices'][$index])) {
                $this->f1 = $cfg['notices'][$index]['judul'] ?? '';
                $this->f2 = $cfg['notices'][$index]['isi'] ?? '';
                $this->f3 = $cfg['notices'][$index]['warna'] ?? 'amber';
            }
        } elseif ($mode === 'indikator_header') {
            $this->f1 = $cfg['indikator_judul'] ?? '';
            $this->f2 = $cfg['indikator_subjudul'] ?? '';
        } elseif ($mode === 'indikator_item' && $index !== null && isset($cfg['indikator_items'][$index])) {
            $this->f1 = $cfg['indikator_items'][$index]['judul'] ?? '';
            $this->f2 = $cfg['indikator_items'][$index]['isi'] ?? '';
        } elseif ($mode === 'kontak') {
            $this->f1 = $cfg['kontak_judul'] ?? '';
            $this->f2 = $cfg['kontak_lokasi'] ?? '';
            $this->f3 = $cfg['kontak_jam'] ?? '';
            $this->f4 = $cfg['kontak_email'] ?? '';
            $this->f5 = $cfg['kontak_catatan'] ?? '';
            $this->f6 = $cfg['kontak_badge'] ?? '';
        }
    }

    public function simpanModal(): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('bantuan');

        if ($this->modalMode === 'notice') {
            $this->validate(['f1' => 'required|string|max:200', 'f2' => 'required|string|max:2000', 'f3' => 'required|in:amber,emerald,rose,purple']);
            $item = ['judul' => $this->f1, 'isi' => $this->f2, 'warna' => $this->f3];
            if ($this->editIndex !== null) {
                $cfg['notices'][$this->editIndex] = $item;
            } else {
                $cfg['notices'][] = $item;
            }
        } elseif ($this->modalMode === 'indikator_header') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['indikator_judul'] = $this->f1;
            $cfg['indikator_subjudul'] = $this->f2;
        } elseif ($this->modalMode === 'indikator_item') {
            $this->validate(['f1' => 'required|string|max:120', 'f2' => 'required|string|max:1000']);
            $item = ['judul' => $this->f1, 'isi' => $this->f2];
            if ($this->editIndex !== null) {
                $cfg['indikator_items'][$this->editIndex] = $item;
            } else {
                $cfg['indikator_items'][] = $item;
            }
        } elseif ($this->modalMode === 'kontak') {
            $this->validate(['f1' => 'required|string|max:200']);
            $cfg['kontak_judul'] = $this->f1;
            $cfg['kontak_lokasi'] = $this->f2;
            $cfg['kontak_jam'] = $this->f3;
            $cfg['kontak_email'] = $this->f4;
            $cfg['kontak_catatan'] = $this->f5;
            $cfg['kontak_badge'] = $this->f6;
        }

        DigiselfConfig::saveModule('bantuan', $cfg, auth()->id());
        $this->modalMode = null;
        $this->editIndex = null;
        session()->flash('success', 'Konten halaman Bantuan BK berhasil disimpan dan langsung tampil untuk siswa!');
    }

    public function hapusItem(string $listKey, int $index): void
    {
        $this->authorizeStaff();
        $cfg = DigiselfConfig::loadModule('bantuan');
        if (isset($cfg[$listKey][$index])) {
            array_splice($cfg[$listKey], $index, 1);
            DigiselfConfig::saveModule('bantuan', $cfg, auth()->id());
            session()->flash('success', 'Item berhasil dihapus.');
        }
    }

    public function with(): array
    {
        $canManage = $this->canManage();

        return [
            'canManage' => $canManage,
            'cfg' => DigiselfConfig::loadModule('bantuan'),
            'riwayatBantuan' => DigiselfBantuanBk::where('user_id', auth()->id())->latest()->get(),
            'semuaPermohonanSiswa' => $canManage ? DigiselfBantuanBk::with('user')->latest()->get() : collect(),
        ];
    }
}; ?>

<div class="space-y-6">
    <x-digiself-header 
        active="bantuan" 
        title="Bantuan Konseling BK" 
        description="Informasi akses bantuan profesional, panduan kapan memerlukan konselor, dan formulir permohonan bimbingan konseling." 
    />

    <livewire:digiself.konten-panel modul="bantuan" judulSeksi="Informasi Jadwal & Kanal Bantuan BK Terkini" />

    <!-- Kotak Pemberitahuan (Dinamis) -->
    @if ($canManage)
        <div class="flex justify-end">
            <button wire:click="bukaModal('notice')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Kotak Pemberitahuan</button>
        </div>
    @endif

    @foreach ($cfg['notices'] as $nIdx => $notice)
        @php
            $warna = $notice['warna'] ?? 'amber';
            $box = match($warna) {
                'emerald' => 'bg-emerald-50/90 border-emerald-200/90 text-emerald-900',
                'rose' => 'bg-rose-50/90 border-rose-200/90 text-rose-900',
                'purple' => 'bg-purple-50/90 border-purple-200/90 text-purple-900',
                default => 'bg-amber-50/90 border-amber-200/90 text-amber-900',
            };
            $dot = match($warna) {
                'emerald' => 'bg-emerald-600',
                'rose' => 'bg-rose-600',
                'purple' => 'bg-purple-700',
                default => 'bg-amber-500',
            };
        @endphp
        <div class="p-5 rounded-3xl border shadow-xs flex items-start gap-3.5 {{ $box }}">
            <div class="w-9 h-9 rounded-xl {{ $dot }} text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="text-xs leading-relaxed flex-1">
                <strong class="font-bold">{{ $notice['judul'] }}:</strong> {{ $notice['isi'] }}
            </div>
            @if ($canManage)
                <div class="inline-flex gap-1 flex-shrink-0">
                    <button wire:click="bukaModal('notice', {{ $nIdx }})" type="button" class="px-2 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                    <button wire:click="hapusItem('notices', {{ $nIdx }})" wire:confirm="Hapus kotak pemberitahuan ini?" type="button" class="px-2 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">Hapus</button>
                </div>
            @endif
        </div>
    @endforeach

    <!-- Panel Staff: Permohonan Konseling Masuk -->
    @if ($canManage)
        <div class="bg-white/95 backdrop-blur-md border border-purple-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Panel Staff (Admin &amp; Guru BK)</span>
                    <h3 class="text-lg font-extrabold text-gray-900 mt-0.5">Daftar Permohonan Konseling Siswa Masuk</h3>
                </div>
                <span class="text-xs font-bold bg-purple-50 text-purple-800 px-3 py-1 rounded-full border border-purple-200 self-start sm:self-auto">
                    {{ $semuaPermohonanSiswa->count() }} Permohonan
                </span>
            </div>

            @if ($semuaPermohonanSiswa->isEmpty())
                <p class="text-xs text-gray-400 py-4 text-center">Belum ada permohonan bantuan konseling yang dikirimkan oleh siswa.</p>
            @else
                <div class="space-y-3">
                    @foreach ($semuaPermohonanSiswa as $req)
                        <div class="p-4 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-2 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-extrabold text-gray-900">{{ $req->user->name ?? 'Siswa' }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $req->urgensi === 'tinggi' ? 'bg-rose-100 text-rose-800' : ($req->urgensi === 'sedang' ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-purple-800') }}">
                                        Urgensi: {{ $req->urgensi }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $req->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($req->status === 'dijadwalkan' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $req->status }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button wire:click="bukaTanggapan({{ $req->id }})" type="button" class="px-2.5 py-1 rounded-lg bg-white border border-purple-200 text-purple-700 hover:bg-purple-100 font-bold text-[11px]">Edit / Tanggapi</button>
                                    <button wire:click="hapusPermohonan({{ $req->id }})" wire:confirm="Hapus permohonan konseling ini?" type="button" class="px-2.5 py-1 rounded-lg bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px]">Hapus</button>
                                </div>
                            </div>
                            <p class="font-bold text-gray-800">{{ $req->topik }}</p>
                            <p class="text-gray-600 leading-relaxed">{{ $req->cerita_kendala }}</p>
                            @if ($req->tanggapan_konselor)
                                <div class="p-2.5 rounded-xl bg-white border border-emerald-200 text-emerald-900 text-[11px]">
                                    <strong>Tanggapan Guru BK:</strong> {{ $req->tanggapan_konselor }}
                                </div>
                            @endif

                            @if ($editingPermohonanId === $req->id)
                                <form wire:submit.prevent="simpanTanggapan" class="pt-3 mt-2 border-t border-purple-200 space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Ubah Status</label>
                                            <select wire:model="statusPermohonan" class="w-full text-xs rounded-xl border-gray-200">
                                                <option value="menunggu">Menunggu</option>
                                                <option value="dijadwalkan">Dijadwalkan</option>
                                                <option value="selesai">Selesai</option>
                                            </select>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Catatan / Jadwal Tanggapan untuk Siswa</label>
                                            <input type="text" wire:model="tanggapanKonselor" placeholder="Contoh: Silakan datang ke Ruang BK hari Rabu pukul 09.30 WIB" class="w-full text-xs rounded-xl border-gray-200">
                                        </div>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" wire:click="$set('editingPermohonanId', null)" class="px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                                        <button type="submit" class="px-4 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">Simpan Tanggapan</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Indikator Kebutuhan Bantuan (Dinamis) -->
    <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Indikator Kebutuhan Pendampingan</span>
                <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">{{ $cfg['indikator_judul'] }}</h3>
                <p class="text-xs text-gray-500">{{ $cfg['indikator_subjudul'] }}</p>
            </div>
            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="bukaModal('indikator_header')" type="button" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">Edit Judul</button>
                    <button wire:click="bukaModal('indikator_item')" type="button" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-purple-700 text-white hover:bg-purple-800">+ Tambah Indikator</button>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
            @foreach ($cfg['indikator_items'] as $iIdx => $ind)
                <div class="p-4 rounded-2xl bg-rose-50/60 border border-rose-100 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-bold text-rose-800 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            {{ $ind['judul'] }}
                        </span>
                        @if ($canManage)
                            <div class="inline-flex gap-1 flex-shrink-0">
                                <button wire:click="bukaModal('indikator_item', {{ $iIdx }})" type="button" class="px-1.5 py-0.5 rounded bg-white border border-purple-200 text-purple-700 text-[10px] font-bold">Edit</button>
                                <button wire:click="hapusItem('indikator_items', {{ $iIdx }})" wire:confirm="Hapus indikator ini?" type="button" class="px-1.5 py-0.5 rounded bg-white border border-rose-200 text-rose-600 text-[10px] font-bold">×</button>
                            </div>
                        @endif
                    </div>
                    <p class="text-[11px] text-gray-600 leading-relaxed">{{ $ind['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Form Permohonan & Kontak -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <div class="border-b border-gray-100 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-purple-700">Konseling Mandiri &amp; Privat</span>
                <h3 class="text-xl font-extrabold text-gray-900 mt-0.5">Ajukan Permohonan Bimbingan Konseling</h3>
                <p class="text-xs text-gray-500 mt-1">Pesan ini hanya dapat dibaca oleh Guru BK untuk menjadwalkan sesi konsultasi.</p>
            </div>

            <form wire:submit.prevent="kirimPermohonan" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Topik / Masalah yang Ingin Dikonsultasikan</label>
                    <input type="text" wire:model="topik" placeholder="Contoh: Kesulitan mengendalikan waktu main gim dan penurunan motivasi belajar" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                    @error('topik') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Tingkat Urgensi</label>
                    <div class="grid grid-cols-3 gap-3 text-xs">
                        <label class="p-2.5 rounded-xl border cursor-pointer flex items-center gap-2 transition {{ $urgensi === 'rendah' ? 'border-purple-600 bg-purple-50 text-purple-900 font-bold' : 'border-gray-200' }}">
                            <input type="radio" wire:model.live="urgensi" value="rendah" class="text-purple-600 focus:ring-purple-500">
                            <span>Rendah</span>
                        </label>
                        <label class="p-2.5 rounded-xl border cursor-pointer flex items-center gap-2 transition {{ $urgensi === 'sedang' ? 'border-amber-600 bg-amber-50 text-amber-900 font-bold' : 'border-gray-200' }}">
                            <input type="radio" wire:model.live="urgensi" value="sedang" class="text-amber-600 focus:ring-amber-500">
                            <span>Sedang</span>
                        </label>
                        <label class="p-2.5 rounded-xl border cursor-pointer flex items-center gap-2 transition {{ $urgensi === 'tinggi' ? 'border-rose-600 bg-rose-50 text-rose-900 font-bold' : 'border-gray-200' }}">
                            <input type="radio" wire:model.live="urgensi" value="tinggi" class="text-rose-600 focus:ring-rose-500">
                            <span>Tinggi</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">Ceritakan Kendala yang Anda Alami</label>
                    <textarea wire:model="cerita_kendala" rows="4" placeholder="Tuliskan secara terbuka apa yang sedang Anda rasakan atau hadapi saat ini..." class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500"></textarea>
                    @error('cerita_kendala') <span class="text-rose-600 text-xs font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="text-[11px] text-gray-400">Prinsip kerahasiaan konseling terjamin</span>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        Kirim Permohonan Konseling
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-gradient-to-tr from-purple-900 to-indigo-900 text-white rounded-3xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-purple-200">{{ $cfg['kontak_badge'] }}</span>
                    @if ($canManage)
                        <button wire:click="bukaModal('kontak')" type="button" class="px-2.5 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-white text-[10px] font-bold">Edit Kontak</button>
                    @endif
                </div>
                <h4 class="font-extrabold text-base leading-snug">{{ $cfg['kontak_judul'] }}</h4>
                <div class="text-xs space-y-2 text-purple-100">
                    @if (!empty($cfg['kontak_lokasi']))
                        <div>📍 {{ $cfg['kontak_lokasi'] }}</div>
                    @endif
                    @if (!empty($cfg['kontak_jam']))
                        <div>🕒 {{ $cfg['kontak_jam'] }}</div>
                    @endif
                    @if (!empty($cfg['kontak_email']))
                        <div>✉️ {{ $cfg['kontak_email'] }}</div>
                    @endif
                </div>
                @if (!empty($cfg['kontak_catatan']))
                    <p class="text-[11px] text-purple-200/80 pt-2 border-t border-white/10">{{ $cfg['kontak_catatan'] }}</p>
                @endif
            </div>

            <div class="bg-white/95 backdrop-blur-md border border-purple-100 rounded-3xl p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                    <h4 class="font-extrabold text-xs text-gray-900 uppercase tracking-wider">Riwayat Pengajuan Anda</h4>
                    <span class="text-[11px] font-bold text-purple-700">{{ $riwayatBantuan->count() }} Pengajuan</span>
                </div>

                @if($riwayatBantuan->isEmpty())
                    <p class="text-xs text-gray-400 py-3 text-center">Belum ada permohonan bimbingan konseling yang diajukan.</p>
                @else
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        @foreach ($riwayatBantuan as $item)
                            <div class="p-3 rounded-2xl bg-purple-50/50 border border-purple-100 text-xs space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-gray-900 truncate max-w-[130px]">{{ $item->topik }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $item->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'dijadwalkan' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $item->status }}
                                    </span>
                                </div>
                                <p class="text-gray-600 text-[11px] line-clamp-2">{{ $item->cerita_kendala }}</p>
                                @if ($item->tanggapan_konselor)
                                    <div class="p-2 rounded-xl bg-white border border-emerald-200 text-[11px] text-emerald-900">
                                        <strong>Tanggapan BK:</strong> {{ $item->tanggapan_konselor }}
                                    </div>
                                @endif
                                <span class="text-[10px] text-gray-400 block pt-1 border-t border-purple-100/60">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Editor Bantuan BK -->
    @if ($canManage && $modalMode)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-4 text-xs max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-lg font-extrabold text-gray-900">Kelola Konten Bantuan BK</h3>
                    <button wire:click="$set('modalMode', null)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpanModal" class="space-y-4">
                    @if ($modalMode === 'kontak')
                        <div><label class="block font-bold text-gray-800 mb-1">Label Atas</label><input type="text" wire:model="f6" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Judul Kotak Kontak</label><input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">@error('f1') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror</div>
                        <div><label class="block font-bold text-gray-800 mb-1">Lokasi</label><input type="text" wire:model="f2" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Jam Layanan</label><input type="text" wire:model="f3" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Email / Kontak</label><input type="text" wire:model="f4" class="w-full text-xs rounded-xl border-gray-200"></div>
                        <div><label class="block font-bold text-gray-800 mb-1">Catatan</label><textarea wire:model="f5" rows="2" class="w-full text-xs rounded-xl border-gray-200"></textarea></div>
                    @else
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">Judul</label>
                            <input type="text" wire:model="f1" class="w-full text-xs rounded-xl border-gray-200">
                            @error('f1') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-gray-800 mb-1">{{ $modalMode === 'indikator_header' ? 'Subjudul' : 'Isi / Penjelasan' }}</label>
                            <textarea wire:model="f2" rows="4" class="w-full text-xs rounded-xl border-gray-200"></textarea>
                            @error('f2') <span class="text-rose-600 font-semibold">{{ $message }}</span> @enderror
                        </div>
                        @if ($modalMode === 'notice')
                            <div>
                                <label class="block font-bold text-gray-800 mb-1">Warna Kotak</label>
                                <select wire:model="f3" class="w-full text-xs rounded-xl border-gray-200">
                                    <option value="amber">Kuning (Perhatian)</option>
                                    <option value="emerald">Hijau (Arahan Aman)</option>
                                    <option value="rose">Merah (Peringatan)</option>
                                    <option value="purple">Teal (Informasi)</option>
                                </select>
                            </div>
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
