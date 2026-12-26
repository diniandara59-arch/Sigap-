<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Pengumuman;
use App\Models\RiwayatStatus;
use App\Models\Rt;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Master RT/RW
        $rt1 = Rt::create(['nama_rt' => 'RT 15', 'nama_rw' => 'RW 05']);
        $rt2 = Rt::create(['nama_rt' => 'RT 17', 'nama_rw' => 'RW 05']);
        $rt3 = Rt::create(['nama_rt' => 'RT 20', 'nama_rw' => 'RW 05']);

        // 2. Data Master Kategori Isu Kelurahan (SDG 11)
        $katInfrastruktur = Kategori::create([
            'nama' => 'Infrastruktur & Jalan',
            'deskripsi' => 'Jalan berlubang, lampu PJU mati, saluran air tersumbat.',
        ]);
        $katKebersihan = Kategori::create([
            'nama' => 'Kebersihan & Lingkungan',
            'deskripsi' => 'Tumpukan sampah liar, pencemaran selokan, pohon tumbang.',
        ]);
        $katKeamanan = Kategori::create([
            'nama' => 'Keamanan & Ketertiban',
            'deskripsi' => 'Gangguan kamtibmas, parkir liar, fasilitas umum rusak.',
        ]);

        // 3. Akun Awal (Admin, Pegawai, Warga)
        $admin = User::create([
            'name' => 'Ryan Admin Kelurahan',
            'email' => 'admin@sigap.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'rt_id' => null,
            'no_hp' => '081234567890',
        ]);

        $pegawai = User::create([
            'name' => 'Eko Pegawai',
            'email' => 'pegawai@sigap.test',
            'password' => Hash::make('pegawai123'),
            'role' => 'pegawai',
            'rt_id' => null,
            'no_hp' => '081234567891',
        ]);

        $warga = User::create([
            'name' => 'Zany Warga',
            'email' => 'warga@sigap.test',
            'password' => Hash::make('warga123'),
            'role' => 'warga',
            'rt_id' => $rt1->id,
            'no_hp' => '081234567892',
        ]);

        // 4. Contoh 1 Laporan Awal + Tanggapan + Riwayat Status
        $laporan = Laporan::create([
            'user_id' => $warga->id,
            'kategori_id' => $katInfrastruktur->id,
            'rt_id' => $rt1->id,
            'judul' => 'Lampu PJU Gang Melati Mati Total',
            'deskripsi' => 'Sudah 3 hari lampu penerangan jalan di depan pos kamling RT 15 mati sehingga rawan saat malam hari.',
            'foto' => null,
            'status' => 'diproses',
            'tanggal_lapor' => now()->toDateString(),
        ]);

        RiwayatStatus::create([
            'laporan_id' => $laporan->id,
            'user_id' => $pegawai->id,
            'status_lama' => 'dilaporkan',
            'status_baru' => 'diproses',
        ]);

        Tanggapan::create([
            'laporan_id' => $laporan->id,
            'user_id' => $pegawai->id,
            'isi' => 'Laporan sudah diterima, teknisi kelurahan dijadwalkan mengecek lokasi besok pagi.',
        ]);

        // 5. Contoh Pengumuman Kelurahan
        Pengumuman::create([
            'user_id' => $admin->id,
            'judul' => 'Kerja Bakti Pembersihan Saluran Air RW 05',
            'isi' => 'Diharapkan seluruh warga RW 05 berpartisipasi dalam kerja bakti pada hari Minggu pukul 07.00 WIB.',
            'tanggal' => now()->toDateString(),
        ]);

        // 6. Data demo: 20 laporan acak dari factory
        Laporan::factory(20)->create();
    }
}
