<?php

namespace Tests\Feature;

use App\Models\DigiselfKonten;
use App\Models\JenisPelanggaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DigiselfAndTataTertibRoleTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create([
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_and_guru_bk_can_manage_digiself_content_across_modules(): void
    {
        $admin = $this->userWithRole('admin');
        $guruBk = $this->userWithRole('guru_bk');

        $this->actingAs($admin);
        Volt::test('digiself.konten-panel', ['modul' => 'literasi'])
            ->call('bukaTambah')
            ->set('judul', 'Materi Baru Admin TA 2026/2027')
            ->set('isi', 'Isi materi literasi digital kurikulum terbaru.')
            ->call('simpan')
            ->assertHasNoErrors();

        $item = DigiselfKonten::where('judul', 'Materi Baru Admin TA 2026/2027')->firstOrFail();

        $this->actingAs($guruBk);
        Volt::test('digiself.konten-panel', ['modul' => 'literasi'])
            ->call('bukaEdit', $item->id)
            ->set('judul', 'Materi Diperbarui Guru BK')
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('digiself_konten', [
            'id' => $item->id,
            'judul' => 'Materi Diperbarui Guru BK',
        ]);

        Volt::test('digiself.konten-panel', ['modul' => 'literasi'])
            ->call('hapus', $item->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('digiself_konten', ['id' => $item->id]);
    }

    public function test_siswa_cannot_create_edit_or_delete_digiself_content(): void
    {
        $siswa = $this->userWithRole('siswa');
        $item = DigiselfKonten::firstOrFail();

        $this->actingAs($siswa);

        Volt::test('digiself.konten-panel', ['modul' => $item->modul])
            ->call('bukaTambah')
            ->assertForbidden();

        Volt::test('digiself.konten-panel', ['modul' => $item->modul])
            ->call('bukaEdit', $item->id)
            ->assertForbidden();

        Volt::test('digiself.konten-panel', ['modul' => $item->modul])
            ->call('hapus', $item->id)
            ->assertForbidden();
    }

    public function test_admin_and_guru_bk_can_manage_tata_tertib_and_poin_while_siswa_is_forbidden(): void
    {
        $guruBk = $this->userWithRole('guru_bk');
        $siswa = $this->userWithRole('siswa');

        $this->actingAs($guruBk);
        Volt::test('pages.master.tata-tertib')
            ->call('bukaTambahPelanggaran')
            ->set('kode', 'P-99')
            ->set('nama', 'Pelanggaran Uji Kurikulum Baru')
            ->set('kategori', 'sedang')
            ->set('poin', 15)
            ->call('simpanPelanggaran')
            ->assertHasNoErrors();

        $jp = JenisPelanggaran::where('kode', 'P-99')->firstOrFail();

        // Siswa tidak boleh menambah, mengedit, atau menghapus tata tertib & poin
        $this->actingAs($siswa);
        Volt::test('pages.master.tata-tertib')
            ->assertDontSee('Tambah Aturan & Poin')
            ->call('bukaEditPelanggaran', $jp->id)
            ->assertForbidden();

        Volt::test('pages.master.tata-tertib')
            ->call('hapusPelanggaran', $jp->id)
            ->assertForbidden();

        // Guru BK bisa mengedit & menghapus
        $this->actingAs($guruBk);
        Volt::test('pages.master.tata-tertib')
            ->call('bukaEditPelanggaran', $jp->id)
            ->set('poin', 20)
            ->call('simpanPelanggaran')
            ->assertHasNoErrors();

        $this->assertSame(20, $jp->refresh()->poin);

        Volt::test('pages.master.tata-tertib')
            ->call('hapusPelanggaran', $jp->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('jenis_pelanggaran', ['id' => $jp->id]);
    }
}
