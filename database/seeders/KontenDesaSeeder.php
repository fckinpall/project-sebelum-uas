<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ProfilDesa;
use Illuminate\Database\Seeder;

class KontenDesaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilDesa::updateOrCreate(
            ['id' => 1],
            [
                'nama_instansi' => 'Kantor Kepala Desa Gunungsindur',
                'kepala_desa' => 'Kepala Desa Gunungsindur',
                'alamat' => 'Jl. Raya Gunungsindur, Kec. Gunungsindur, Kab. Bogor, Jawa Barat',
                'jam_operasional' => 'Senin – Jumat, 08.00 – 15.00 WIB',
                'visi' => 'Mewujudkan tata kelola pemerintahan desa yang tertib, responsif, transparan, dan ramah pelayanan bagi seluruh warga.',
                'misi' => 'Meningkatkan mutu pelayanan administrasi kependudukan, pemberdayaan ekonomi masyarakat, serta pembangunan infrastruktur desa.',
                'deskripsi_umum' => 'Kantor Kepala Desa Gunungsindur berperan sebagai pusat pelayanan administrasi publik, pemberdayaan masyarakat, dan koordinasi pembangunan wilayah tingkat desa.',
            ]
        );

        Berita::updateOrCreate(
            ['judul' => 'Penertiban Administrasi Kependudukan Warga'],
            [
                'kategori' => 'Pelayanan Publik',
                'isi' => 'Warga diimbau membawa dokumen lengkap serta surat pengantar RT/RW saat mengurus keperluan administrasi di Kantor Kepala Desa Gunungsindur agar proses berjalan cepat dan tertib.',
                'penulis' => 'Sekretariat Desa',
                'tanggal_publish' => now()->toDateString(),
                'gambar' => 'images/layanan/domisili.jpg',
            ]
        );

        Galeri::updateOrCreate(
            ['judul_kegiatan' => 'Pelayanan Terpadu Kantor Desa'],
            [
                'kategori' => 'Pelayanan',
                'keterangan' => 'Suasana pelayanan administrasi harian masyarakat di Kantor Kepala Desa Gunungsindur.',
                'tanggal_kegiatan' => now()->toDateString(),
                'gambar' => 'images/layanan/ktp.jpg',
            ]
        );
    }
}