<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LembahHijauSeeder extends Seeder
{
    public function run() {
        DB::table('informasi_umum')->insert([
            ['kunci' => 'nama_tempat', 'nilai' => 'Lembah Hijau Bandar Lampung'],
            ['kunci' => 'nomor_wa', 'nilai' => '628117978500'],
        ]);
        
        DB::table('fasilitas')->insert([
            ['nama_fasilitas' => 'Waterboom', 'deskripsi' => 'Wahana air seluas 1.3 ha dengan berbagai slide.', 'ikon' => '🌊'],
            ['nama_fasilitas' => 'Taman Satwa', 'deskripsi' => 'Edukasi dan konservasi satwa langka.', 'ikon' => '🦁'],
        ]);
    }
}