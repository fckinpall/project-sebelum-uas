<?php

namespace Database\Seeders;

use App\Models\LayananDesa;
use Illuminate\Database\Seeder;

class LayananDesaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_layanan' => 'LYN-001',
                'nama_layanan' => 'Surat Keterangan Domisili',
                'kategori' => 'Kependudukan',
                'deskripsi' => 'Pelayanan penerbitan surat keterangan tempat tinggal warga di wilayah Desa Gunungsindur.',
                'persyaratan' => 'KTP, KK, dan surat pengantar RT/RW setempat.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/domisili.jpg',
            ],
            [
                'kode_layanan' => 'LYN-002',
                'nama_layanan' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'kategori' => 'Kesejahteraan Sosial',
                'deskripsi' => 'Surat keterangan kondisi ekonomi warga untuk keperluan pendidikan, kesehatan, atau bantuan sosial.',
                'persyaratan' => 'Fotokopi KTP, KK, dan pengantar RT/RW.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/sktm.jpg',
            ],
            [
                'kode_layanan' => 'LYN-003',
                'nama_layanan' => 'Surat Pengantar Pembuatan KTP-el',
                'kategori' => 'Kependudukan',
                'deskripsi' => 'Fasilitasi pengantar administrasi kependudukan bagi warga yang mengurus KTP elektronik.',
                'persyaratan' => 'Fotokopi KK dan akta kelahiran/ijazah.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/ktp.jpg',
            ],
            [
                'kode_layanan' => 'LYN-004',
                'nama_layanan' => 'Surat Pengantar Kartu Keluarga (KK)',
                'kategori' => 'Kependudukan',
                'deskripsi' => 'Pengantar pengurusan KK baru, penambahan anggota keluarga, atau pembaruan data KK.',
                'persyaratan' => 'KK lama, buku nikah/akta lahir, dan pengantar RT/RW.',
                'waktu_proses' => '1-2 Hari Kerja',
                'gambar' => 'images/layanan/kk.jpg',
            ],
            [
                'kode_layanan' => 'LYN-005',
                'nama_layanan' => 'Surat Keterangan Usaha (SKU)',
                'kategori' => 'Ekonomi & Usaha',
                'deskripsi' => 'Keterangan resmi bagi pelaku usaha mikro dan warga yang menjalankan usaha di Desa Gunungsindur.',
                'persyaratan' => 'Fotokopi KTP, KK, foto tempat usaha, dan pengantar RT/RW.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/sku.jpg',
            ],
            [
                'kode_layanan' => 'LYN-006',
                'nama_layanan' => 'Surat Keterangan Kelahiran',
                'kategori' => 'Kependudukan',
                'deskripsi' => 'Pengantar pencatatan kelahiran warga untuk pengurusan akta kelahiran.',
                'persyaratan' => 'Surat keterangan lahir bidan/RS, KTP orang tua, dan KK.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/kelahiran.jpg',
            ],
            [
                'kode_layanan' => 'LYN-007',
                'nama_layanan' => 'Surat Keterangan Kematian',
                'kategori' => 'Kependudukan',
                'deskripsi' => 'Pelayanan pencatatan peristiwa kematian warga untuk keperluan administrasi keluarga dan waris.',
                'persyaratan' => 'Surat keterangan kematian/RS, KTP almarhum/ah, dan KK.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/kematian.jpg',
            ],
            [
                'kode_layanan' => 'LYN-008',
                'nama_layanan' => 'Surat Pengantar SKCK',
                'kategori' => 'Keamanan & Ketertiban',
                'deskripsi' => 'Surat pengantar dari desa sebagai syarat pengajuan SKCK di kepolisian.',
                'persyaratan' => 'Fotokopi KTP, KK, akta lahir, dan pengantar RT/RW.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/skck.jpg',
            ],
            [
                'kode_layanan' => 'LYN-009',
                'nama_layanan' => 'Surat Keterangan Belum Menikah',
                'kategori' => 'Administrasi Umum',
                'deskripsi' => 'Penerbitan surat keterangan status belum menikah untuk keperluan administrasi kerja atau lainnya.',
                'persyaratan' => 'Fotokopi KTP, KK, dan surat pernyataan/pengantar RT/RW.',
                'waktu_proses' => '1 Hari Kerja',
                'gambar' => 'images/layanan/status.jpg',
            ],
            [
                'kode_layanan' => 'LYN-010',
                'nama_layanan' => 'Surat Keterangan Pindah Datang',
                'kategori' => 'Kependudukan',
                'deskripsi' => 'Fasilitasi administrasi perpindahan penduduk masuk atau keluar wilayah Desa Gunungsindur.',
                'persyaratan' => 'KTP, KK, dan dokumen pendukung kepindahan.',
                'waktu_proses' => '2 Hari Kerja',
                'gambar' => 'images/layanan/pindah.jpg',
            ],
        ];

        foreach ($items as $item) {
            LayananDesa::updateOrCreate(
                ['kode_layanan' => $item['kode_layanan']],
                $item
            );
        }
    }
}