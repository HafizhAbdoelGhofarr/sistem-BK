<?php

use App\Models\DigiselfKonten;
use Illuminate\Support\Facades\Schema;
use Livewire\Volt\Component;

new class extends Component
{
    public string $modul = 'beranda';
    public string $judulSeksi = 'Informasi & Suplemen Materi Terkini';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $kategori = '';
    public string $tahun_ajaran = 'TA 2026/2027 • Kurikulum Merdeka';
    public string $judul = '';
    public string $isi = '';
    public string $catatan_tambahan = '';
    public int $urutan = 1;
    public bool $is_active = true;

    private function authorizeStaff(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']), 403);
    }

    public function canManage(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'guru_bk']);
    }

    public function bukaTambah(): void
    {
        $this->authorizeStaff();

        $this->resetValidation();
        $this->editingId = null;
        $this->kategori = $this->defaultKategori();
        $this->tahun_ajaran = 'TA 2026/2027 • Kurikulum Merdeka';
        $this->judul = '';
        $this->isi = '';
        $this->catatan_tambahan = '';
        $this->urutan = Schema::hasTable('digiself_konten')
            ? DigiselfKonten::where('modul', $this->modul)->count() + 1
            : 1;
        $this->is_active = true;
        $this->showModal = true;
    }

    public function bukaEdit(int $id): void
    {
        $this->authorizeStaff();

        $this->resetValidation();
        $item = DigiselfKonten::where('modul', $this->modul)->findOrFail($id);
        $this->editingId = $item->id;
        $this->kategori = $item->kategori ?? '';
        $this->tahun_ajaran = $item->tahun_ajaran ?? '';
        $this->judul = $item->judul;
        $this->isi = $item->isi;
        $this->catatan_tambahan = $item->catatan_tambahan ?? '';
        $this->urutan = (int) $item->urutan;
        $this->is_active = (bool) $item->is_active;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        $this->authorizeStaff();

        $validated = $this->validate([
            'kategori' => ['nullable', 'string', 'max:100'],
            'tahun_ajaran' => ['nullable', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:3000'],
            'catatan_tambahan' => ['nullable', 'string', 'max:1000'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ]);

        $payload = [
            'modul' => $this->modul,
            'kategori' => $validated['kategori'] ?: $this->defaultKategori(),
            'tahun_ajaran' => $validated['tahun_ajaran'] ?: null,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'catatan_tambahan' => $validated['catatan_tambahan'] ?: null,
            'urutan' => $validated['urutan'],
            'is_active' => $this->is_active,
            'updated_by' => auth()->id(),
        ];

        if ($this->editingId) {
            $item = DigiselfKonten::where('modul', $this->modul)->findOrFail($this->editingId);
            $item->update($payload);
        } else {
            DigiselfKonten::create($payload);
        }

        $this->showModal = false;
        $this->editingId = null;
    }

    public function hapus(int $id): void
    {
        $this->authorizeStaff();

        $item = DigiselfKonten::where('modul', $this->modul)->findOrFail($id);
        $item->delete();
    }

    private function defaultKategori(): string
    {
        return match ($this->modul) {
            'literasi' => 'Materi Literasi Digital',
            'refleksi' => 'Panduan Refleksi Pembiasaan',
            'regulasi' => 'Strategi Regulasi Diri',
            'rencana-aksi' => 'Panduan Rencana Aksi',
            'jurnal' => 'Panduan Jurnal & Evaluasi',
            'bantuan' => 'Informasi Layanan BK',
            'tentang' => 'Kebijakan & Privasi',
            default => 'Informasi Tahun Ajaran',
        };
    }

    public function with(): array
    {
        $canManage = $this->canManage();

        if (! Schema::hasTable('digiself_konten')) {
            return [
                'canManage' => $canManage,
                'items' => collect(),
            ];
        }

        $query = DigiselfKonten::with('editor')
            ->where('modul', $this->modul)
            ->orderBy('urutan')
            ->latest();

        if (! $canManage) {
            $query->where('is_active', true);
        }

        return [
            'canManage' => $canManage,
            'items' => $query->get(),
        ];
    }
}; ?>

<div>
    @if ($canManage || $items->isNotEmpty())
        <div class="bg-white/95 backdrop-blur-md border border-purple-200/90 rounded-3xl p-6 sm:p-7 shadow-sm space-y-5">
            <!-- Header Panel Konten Kurikulum / Tahun Ajaran -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-purple-100 pb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-purple-700">
                            Pembaruan Tahun Ajaran &amp; Kurikulum
                        </span>
                        @if ($canManage)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                Akses Edit: Admin &amp; Guru BK
                            </span>
                        @endif
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900 mt-0.5">{{ $judulSeksi }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        @if ($canManage)
                            Anda dapat menambah, mengubah, atau menghapus informasi dan materi terbaru sesuai tahun ajaran atau kurikulum berjalan.
                        @else
                            Informasi, panduan, dan materi tambahan terbaru dari Guru BK sesuai tahun ajaran &amp; kurikulum sekolah.
                        @endif
                    </p>
                </div>

                @if ($canManage)
                    <button wire:click="bukaTambah" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-purple-700 to-purple-600 hover:from-purple-800 hover:to-purple-700 text-white shadow-sm transition self-start sm:self-auto whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Informasi / Materi
                    </button>
                @endif
            </div>

            <!-- Daftar Kartu Konten -->
            @if ($items->isEmpty())
                <div class="p-6 rounded-2xl bg-purple-50/40 border border-dashed border-purple-200 text-center text-xs text-gray-500">
                    Belum ada informasi tambahan pada bagian ini. Klik tombol <strong>Tambah Informasi / Materi</strong> di kanan atas untuk menambahkan pembaruan sesuai tahun ajaran.
                </div>
            @else
                <div class="grid grid-cols-1 {{ $items->count() > 1 ? 'md:grid-cols-2' : '' }} gap-4">
                    @foreach ($items as $item)
                        <div class="p-5 rounded-2xl border transition flex flex-col justify-between gap-3 {{ $item->is_active ? 'bg-purple-50/40 border-purple-100' : 'bg-gray-50 border-gray-200 opacity-70' }}">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($item->kategori)
                                            <span class="px-2.5 py-0.5 rounded-lg bg-purple-700 text-white text-[10px] font-bold">
                                                {{ $item->kategori }}
                                            </span>
                                        @endif
                                        @if ($item->tahun_ajaran)
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white border border-purple-200 text-purple-800 text-[10px] font-semibold">
                                                {{ $item->tahun_ajaran }}
                                            </span>
                                        @endif
                                        @if ($canManage && ! $item->is_active)
                                            <span class="px-2 py-0.5 rounded-lg bg-gray-200 text-gray-700 text-[10px] font-bold uppercase">
                                                Disembunyikan
                                            </span>
                                        @endif
                                    </div>

                                    @if ($canManage)
                                        <div class="inline-flex items-center gap-1.5">
                                            <button wire:click="bukaEdit({{ $item->id }})" type="button" class="px-2.5 py-1 rounded-lg bg-white border border-purple-200 text-purple-700 hover:bg-purple-100 font-bold text-[11px] transition">
                                                Edit
                                            </button>
                                            <button wire:click="hapus({{ $item->id }})" wire:confirm="Hapus informasi/materi '{{ $item->judul }}' ini?" type="button" class="px-2.5 py-1 rounded-lg bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                <h4 class="font-extrabold text-sm text-gray-900 leading-snug pt-0.5">
                                    {{ $item->judul }}
                                </h4>

                                <p class="text-xs text-gray-700 leading-relaxed whitespace-pre-line">{{ $item->isi }}</p>

                                @if ($item->catatan_tambahan)
                                    <div class="p-3 rounded-xl bg-white/90 border border-purple-100 text-[11px] text-purple-900">
                                        <strong>Catatan Penting:</strong> {{ $item->catatan_tambahan }}
                                    </div>
                                @endif
                            </div>

                            <div class="pt-2 border-t border-purple-100/70 flex items-center justify-between text-[10px] text-gray-400">
                                <span>Diperbarui {{ $item->updated_at?->translatedFormat('d M Y') }}</span>
                                @if ($item->editor)
                                    <span>Oleh: {{ $item->editor->name }}</span>
                                @else
                                    <span>Tim BK Sekolah</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Modal Form Tambah / Edit Konten (Hanya Dirender untuk Admin & Guru BK) -->
    @if ($canManage && $showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl border border-purple-100 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Kelola Konten Modul DIGISELF</span>
                        <h3 class="text-lg font-extrabold text-gray-900">
                            {{ $editingId ? 'Edit Informasi / Materi' : 'Tambah Informasi / Materi Baru' }}
                        </h3>
                    </div>
                    <button wire:click="$set('showModal', false)" type="button" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="simpan" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1">Kategori / Topik Bagian</label>
                            <input type="text" wire:model="kategori" placeholder="Contoh: Materi Kurikulum / Panduan Siswa" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                            @error('kategori') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-800 mb-1">Tahun Ajaran / Kurikulum</label>
                            <input type="text" wire:model="tahun_ajaran" placeholder="Contoh: TA 2026/2027 • Kurikulum Merdeka" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                            @error('tahun_ajaran') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Judul Informasi / Materi</label>
                        <input type="text" wire:model="judul" placeholder="Tuliskan judul materi atau informasi terbaru..." class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        @error('judul') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Isi Materi / Penjelasan Lengkap</label>
                        <textarea wire:model="isi" rows="4" placeholder="Tuliskan uraian materi, panduan kegiatan, atau pengumuman terbaru sesuai kurikulum..." class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500"></textarea>
                        @error('isi') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Catatan Penting / Tips Praktis (Opsional)</label>
                        <input type="text" wire:model="catatan_tambahan" placeholder="Contoh: Berlaku untuk seluruh peserta didik Kelas X–XII semester genap" class="w-full text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        @error('catatan_tambahan') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-gray-800">Urutan:</label>
                            <input type="number" wire:model="urutan" min="0" max="999" class="w-20 text-xs rounded-xl border-gray-200 focus:border-purple-500 focus:ring-purple-500">
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-gray-700 font-semibold">
                            <input type="checkbox" wire:model="is_active" class="rounded text-purple-600 focus:ring-purple-500">
                            <span>Tampilkan ke Siswa</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-purple-700 hover:bg-purple-800 text-white shadow-sm transition">
                            {{ $editingId ? 'Simpan Perubahan' : 'Simpan & Terbitkan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
