<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Tes langkah A5. Memakai actingAs(), jadi bisa dijalankan sebelum auth ter-merge.
 * Database tes memakai SQLite di memori (lihat phpunit.xml), data MySQL tidak tersentuh.
 */
class WargaLaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $warga;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
        Storage::fake('public');

        $this->warga = User::where('email', 'warga@sigap.test')->firstOrFail();
    }

    public function test_warga_bisa_membuat_laporan_dengan_foto(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->isian(['foto' => $this->foto()]))
            ->assertRedirect(route('warga.laporan.index'))
            ->assertSessionHas('success');

        $laporan = Laporan::where('judul', 'Jalan berlubang')->firstOrFail();

        $this->assertSame('dilaporkan', $laporan->status);
        $this->assertSame($this->warga->id, $laporan->user_id);
        Storage::disk('public')->assertExists($laporan->foto);

        $this->assertDatabaseHas('riwayat_statuses', [
            'laporan_id' => $laporan->id,
            'status_lama' => null,
            'status_baru' => 'dilaporkan',
        ]);
    }

    public function test_isian_kosong_dan_file_bukan_gambar_ditolak(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), [
                'foto' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['judul', 'deskripsi', 'kategori_id', 'rt_id', 'foto']);
    }

    public function test_semua_halaman_bisa_dibuka(): void
    {
        $laporan = $this->buatLaporan(['foto' => 'laporan/contoh.png']);

        $this->actingAs($this->warga);

        $this->get(route('warga.laporan.index'))->assertOk()->assertSee('Lampu mati');
        $this->get(route('warga.laporan.create'))->assertOk()->assertSee('RW 05 / RT 15');
        $this->get(route('warga.laporan.show', $laporan))->assertOk()->assertSee('laporan/contoh.png');
        $this->get(route('warga.laporan.edit', $laporan))->assertOk()->assertSee('Lampu mati');
    }

    public function test_laporan_dilaporkan_bisa_diedit_dan_dihapus(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->warga)
            ->put(route('warga.laporan.update', $laporan), $this->isian(['judul' => 'Judul baru']))
            ->assertRedirect(route('warga.laporan.show', $laporan));

        $this->assertSame('Judul baru', $laporan->fresh()->judul);

        $this->delete(route('warga.laporan.destroy', $laporan))
            ->assertRedirect(route('warga.laporan.index'));

        $this->assertModelMissing($laporan);
    }

    public function test_laporan_diproses_tidak_bisa_diedit_atau_dihapus(): void
    {
        $laporan = $this->buatLaporan(['status' => 'diproses']);

        $this->actingAs($this->warga);

        $this->get(route('warga.laporan.edit', $laporan))->assertForbidden();
        $this->put(route('warga.laporan.update', $laporan), $this->isian())->assertForbidden();
        $this->delete(route('warga.laporan.destroy', $laporan))->assertForbidden();

        $this->assertModelExists($laporan);
    }

    public function test_warga_lain_tidak_bisa_melihat_laporan(): void
    {
        $laporan = $this->buatLaporan();

        $wargaLain = User::create([
            'name' => 'Warga Lain',
            'email' => 'warga2@sigap.test',
            'password' => 'password',
            'role' => 'warga',
        ]);

        $this->actingAs($wargaLain);

        $this->get(route('warga.laporan.index'))->assertOk()->assertDontSee('Lampu mati');
        $this->get(route('warga.laporan.show', $laporan))->assertForbidden();
        $this->delete(route('warga.laporan.destroy', $laporan))->assertForbidden();
    }

    private function isian(array $ubah = []): array
    {
        return $ubah + [
            'judul' => 'Jalan berlubang',
            'deskripsi' => 'Lubang di depan balai warga.',
            'kategori_id' => Kategori::firstOrFail()->id,
            'rt_id' => Rt::firstOrFail()->id,
        ];
    }

    private function buatLaporan(array $ubah = []): Laporan
    {
        return Laporan::create($ubah + [
            'user_id' => $this->warga->id,
            'kategori_id' => Kategori::firstOrFail()->id,
            'rt_id' => Rt::firstOrFail()->id,
            'judul' => 'Lampu mati',
            'deskripsi' => 'Lampu jalan mati sejak kemarin.',
            'status' => 'dilaporkan',
            'tanggal_lapor' => now()->toDateString(),
        ]);
    }

    // PNG 1x1 piksel, supaya tes tidak membutuhkan ekstensi GD.
    private function foto(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('bukti.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }
}
