@extends('layouts.app')
@section('content')

{{-- HERO SECTION --}}
<section class="relative h-screen overflow-hidden">
    <img src="https://lampung77.com/wp-content/uploads/2023/06/Taman-Satwa-Lembah-Hijau-La.jpg" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 h-full flex items-center justify-center text-center px-6" data-aos="fade-up">
        <div class="text-white">
            <p class="uppercase tracking-[8px] text-emerald-400 mb-5">Ekowisata • Edukasi • Rekreasi</p>
            <h1 class="text-6xl md:text-8xl font-black mb-8">LEMBAH HIJAU</h1>
            <p class="max-w-2xl mx-auto text-lg md:text-2xl text-gray-200">Menikmati keindahan alam dan kebersamaan keluarga sejak 2007.</p>
            <a href="#info" class="inline-block mt-10 bg-emerald-600 hover:bg-emerald-700 px-10 py-4 rounded-full transition">Jelajahi Sekarang</a>
        </div>
    </div>
</section>

{{-- JAM BUKA --}}
<section class="py-10 bg-emerald-700 text-white text-center">
    <div class="max-w-4xl mx-auto flex flex-col md:flex-row justify-center gap-10 font-bold text-lg">
        <div><span class="block text-emerald-200">Weekday</span> 08.00 - 16.00 WIB</div>
        <div class="hidden md:block border-l border-emerald-500"></div>
        <div><span class="block text-emerald-200">Weekend</span> 08.00 - 17.00 WIB</div>
    </div>
</section>

{{-- FASILITAS GRID --}}
<section id="info" class="py-20 bg-stone-50">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-black text-center mb-16" data-aos="fade-up">Fasilitas Kami</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @foreach(['Waterboom', 'Outdoor Activity', 'Restaurant', 'Wahana Bermain', 'Taman Satwa', 'Meeting Room'] as $item)
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition border border-stone-200" data-aos="zoom-in">
                    <h3 class="text-xl font-bold mb-4">{{ $item }}</h3>
                    <a href="#" class="text-emerald-600 font-semibold hover:underline">Kunjungi →</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TABEL TIKETING & HARGA --}}
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-6">
        <h2 class="text-4xl font-black text-center mb-10">Daftar Harga</h2>
        <div class="overflow-x-auto shadow-2xl rounded-3xl">
            <table class="w-full text-left">
                <thead class="bg-emerald-600 text-white">
                    <tr><th class="p-4">Kategori</th><th class="p-4">Harga</th></tr>
                </thead>
                <tbody class="divide-y">
                    <tr><td class="p-4">Tiket Masuk</td><td class="p-4">Rp 15.000</td></tr>
                    <tr><td class="p-4">Waterboom</td><td class="p-4">Rp 25.000</td></tr>
                    <tr><td class="p-4">Taman Satwa</td><td class="p-4">Rp 50.000</td></tr>
                    <tr><td class="p-4">Paket Satwa + Waterboom</td><td class="p-4">Rp 60.000</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- GOOGLE MAPS --}}
<section class="py-20 bg-stone-900 text-white">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
        <div data-aos="fade-right">
            <h2 class="text-4xl font-black mb-6">Lokasi Kami</h2>
            <p class="text-gray-400 mb-4">Jl. Raden Imba Kesuma Ratu, Sukadana Ham, Tanjung Karang Barat, Bandar Lampung.</p>
        </div>
        <div class="h-[400px] rounded-3xl overflow-hidden" data-aos="fade-left">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.355157989916!2d105.23438347499695!3d-5.443588994539818!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40da1f7601f707%3A0x633526012753a830!2sTaman%20Wisata%20Lembah%20Hijau!5e0!3m2!1sid!2sid!4v1680000000000!5m2!1sid!2sid" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

@endsection