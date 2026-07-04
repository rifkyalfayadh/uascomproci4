<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insert([
            'username'     => 'admin',
            'password'     => password_hash('admin123', PASSWORD_DEFAULT),
            'nama_lengkap' => 'Administrator',
            'role'         => 'admin',
        ]);

        $this->db->table('profil_perusahaan')->insert([
            'nama_perusahaan' => 'PT Maju Jaya Digital',
            'logo'            => null,
            'deskripsi'        => 'Perusahaan bergerak di bidang layanan digital dan teknologi informasi.',
            'visi'             => 'Menjadi perusahaan digital terpercaya dan inovatif.',
            'misi'             => 'Memberikan layanan terbaik, membangun solusi modern, dan meningkatkan kepuasan pelanggan.',
            'alamat'           => 'Jl. Contoh No. 123, Jakarta',
            'telepon'          => '08123456789',
            'email'            => 'info@majujayadigital.com',
        ]);

        $this->db->table('layanan')->insertBatch([
            [
                'nama_layanan' => 'Web Development',
                'deskripsi'    => 'Pembuatan website company profile dan sistem informasi.',
                'gambar'       => null,
            ],
            [
                'nama_layanan' => 'Desain Grafis',
                'deskripsi'    => 'Layanan desain logo, banner, dan materi promosi.',
                'gambar'       => null,
            ],
            [
                'nama_layanan' => 'Digital Marketing',
                'deskripsi'    => 'Promosi digital melalui media sosial dan platform online.',
                'gambar'       => null,
            ],
        ]);

        $this->db->table('galeri')->insertBatch([
            [
                'judul'     => 'Project Website Sekolah',
                'gambar'    => null,
                'deskripsi' => 'Pembuatan website profil sekolah modern.',
            ],
            [
                'judul'     => 'Desain Banner Promosi',
                'gambar'    => null,
                'deskripsi' => 'Hasil desain banner promosi perusahaan.',
            ],
            [
                'judul'     => 'Kegiatan Tim',
                'gambar'    => null,
                'deskripsi' => 'Dokumentasi kegiatan internal perusahaan.',
            ],
        ]);

        $this->db->table('kontak_pesan')->insertBatch([
            [
                'nama'  => 'Budi',
                'email' => 'budi@gmail.com',
                'pesan' => 'Saya tertarik dengan layanan pembuatan website.',
            ],
            [
                'nama'  => 'Siti',
                'email' => 'siti@gmail.com',
                'pesan' => 'Apakah perusahaan melayani desain logo?',
            ],
        ]);
    }
}

