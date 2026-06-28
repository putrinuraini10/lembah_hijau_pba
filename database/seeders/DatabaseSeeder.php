<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── USERS ────────────────────────────────────────────────────────────
        DB::table('users')->insert([
            'name'       => 'Putri Nuraini',
            'email'      => 'putri@gmail.com',
            'password'   => Hash::make('password123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ─── FASILITAS ────────────────────────────────────────────────────────
        // Sumber: Farm Bay Mountainside (nama baru Penangkaran Rusa Tahura WAR)
        DB::table('fasilitas')->insert([
            [
                'nama_fasilitas' => 'Area Interaksi Rusa',
                'deskripsi'      => 'Kandang khusus tempat pengunjung bisa menyentuh, berinteraksi, dan memberi makan langsung ke Rusa Timor didampingi petugas terlatih.',
                'ikon'           => '🦌',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Pondokan & Gazebo',
                'deskripsi'      => 'Gazebo kayu rindang di bawah pohon untuk tempat istirahat dan piknik cantik keluarga dengan suasana alam yang sejuk.',
                'ikon'           => '🏡',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Jembatan Selfie',
                'deskripsi'      => 'Jembatan kayu ikonik yang membelah area rawa penangkaran dengan latar Gunung Betung — spot foto paling populer di kawasan.',
                'ikon'           => '📸',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Camping Ground',
                'deskripsi'      => 'Area berkemah yang luas dan aman di alam terbuka kawasan Tahura untuk pengunjung yang ingin merasakan pengalaman bermalam di alam.',
                'ikon'           => '⛺',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Pameran & Bursa Anggrek',
                'deskripsi'      => 'Pameran dan bursa berbagai jenis bunga anggrek langka dan eksotis. Pengunjung bisa membeli langsung untuk dibawa pulang sebagai oleh-oleh.',
                'ikon'           => '🌸',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Cafe & Kuliner',
                'deskripsi'      => 'Cafe bergaya estetik yang menyajikan aneka makanan, minuman segar, dan kopi khas Lampung dengan suasana alam pegunungan yang menenangkan.',
                'ikon'           => '☕',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Official Merchandise',
                'deskripsi'      => 'Gerai merchandise resmi Farm Bay: kaos, topi, dan kopi Lampung pilihan sebagai kenang-kenangan eksklusif kunjungan Anda.',
                'ikon'           => '🛍',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nama_fasilitas' => 'Mushola & Fasilitas Umum',
                'deskripsi'      => 'Mushola bersih, toilet umum, tempat bermain anak, dan area parkir luas tersedia untuk kenyamanan seluruh pengunjung.',
                'ikon'           => '🕌',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);

        // ─── SATWAS ───────────────────────────────────────────────────────────
        // Hanya Rusa Timor — tidak ada merak atau kelinci di lokasi ini
        DB::table('satwas')->insert([
            [
                'nama'        => 'Rusa Timor',
                'nama_ilmiah' => 'Rusa timorensis',
                'deskripsi'   => 'Satwa inti penangkaran yang jinak dan sangat ramah terhadap pengunjung. Anda bisa masuk ke kandang, berinteraksi, dan memberi makan langsung didampingi petugas. Tergolong satwa dilindungi di Indonesia.',
                'ikon'        => '🦌',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

        // ─── TESTIMONIS ───────────────────────────────────────────────────────
        DB::table('testimonis')->insert([
            [
                'nama_pengunjung' => 'Clara',
                'ulasan'          => 'Tempatnya sejuk banget, anak-anak suka bisa kasih makan rusa langsung! Cafe-nya juga estetik, worth it banget!',
                'bintang'         => 5,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'nama_pengunjung' => 'Hikmah',
                'ulasan'          => 'Akses jalan mudah, tiket terjangkau, cocok buat refreshing akhir pekan. Spot fotonya kece-kece, apalagi di jembatan kayu berlatar gunung.',
                'bintang'         => 5,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'nama_pengunjung' => 'Reza Mahendra',
                'ulasan'          => 'Farm Bay Mountainside ini vibes-nya beda banget dari wisata biasa. Bisa healing sambil nongki, foto cantik, dan beli anggrek. Pasti balik lagi!',
                'bintang'         => 5,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'nama_pengunjung' => 'Nadia Fitriani',
                'ulasan'          => 'Konsep ekowisata yang keren, udara super sejuk, dan rusanya jinak banget. Kopi Lampung di cafe-nya juga enak. Highly recommended!',
                'bintang'         => 5,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);

        DB::table('informasi_umum')->insert([
            [
                'kunci'      => 'jam_operasional',
                'nilai'      => '08.00 - 17.00 WIB (Buka Setiap Hari)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci'      => 'harga_tiket',
                'nilai'      => 'Rp 15.000 per orang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci'      => 'harga_pakan_rusa',
                'nilai'      => 'Rp 5.000 per ikat (dijual petugas)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci'      => 'nama_tempat',
                'nilai'      => 'Farm Bay Mountainside — Penangkaran Rusa Tahura Wan Abdul Rachman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci'      => 'alamat',
                'nilai'      => 'Jl. Wan Abdurrahman, Sumber Agung, Kec. Kemiling, Kota Bandar Lampung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci'      => 'nomor_wa',
                'nilai'      => '089692783848',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci'      => 'deskripsi_singkat',
                'nilai'      => 'Destinasi ekowisata estetik di kawasan Tahura WAR. Healing cantik, piknik asik, interaksi langsung dengan Rusa Timor, pameran anggrek, cafe, dan merchandise khas Lampung.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}