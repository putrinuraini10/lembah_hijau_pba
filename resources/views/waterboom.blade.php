@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-stone-50 pb-20">
    <div class="relative h-[450px] w-full bg-green-900 overflow-hidden">
        <img src="https://travelspromo.com/wp-content/uploads/2018/10/kolam-dan-wahana-waterpark-lembah-hijau.jpg" 
             class="absolute inset-0 w-full h-full object-cover opacity-50 transition-transform duration-[2s] hover:scale-105" alt="Waterboom">
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center p-6">
            <h1 class="text-6xl md:text-7xl font-black mb-4 tracking-tight drop-shadow-2xl">WATERBOOM</h1>
            <p class="text-lg text-green-100 font-medium max-w-lg">Nikmati sensasi kesegaran wahana air keluarga di pusat kota Bandar Lampung.</p>
        </div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 -mt-16">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-3xl shadow-xl transition-all hover:-translate-y-4 hover:shadow-green-200 border border-green-50">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-6">🌊</div>
                <h3 class="text-xl font-black text-stone-900 mb-3">Kolam Arus</h3>
                <p class="text-stone-600 text-sm leading-relaxed">Rasakan relaksasi maksimal dengan mengelilingi area waterboom di atas ban pelampung.</p>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-xl transition-all hover:-translate-y-4 hover:shadow-green-200 border border-green-50">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-6">🚀</div>
                <h3 class="text-xl font-black text-stone-900 mb-3">Seluncuran Tinggi</h3>
                <p class="text-stone-600 text-sm leading-relaxed">Uji adrenalin Anda dengan meluncur dari ketinggian di wahana seluncuran air kami.</p>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-xl transition-all hover:-translate-y-4 hover:shadow-green-200 border border-green-50">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-6">⛱️</div>
                <h3 class="text-xl font-black text-stone-900 mb-3">Fasilitas Lengkap</h3>
                <p class="text-stone-600 text-sm leading-relaxed">Tersedia gazebo, penyewaan ban, kamar bilas bersih, dan loker penyimpanan yang aman.</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 mt-20 text-center">
        <h2 class="text-3xl font-black text-stone-900 mb-6">Siap untuk Berenang?</h2>
        <a href="https://wa.me/628117978500" class="inline-block bg-green-700 text-white px-10 py-4 rounded-full font-bold hover:bg-green-800 transition shadow-lg shadow-green-500/30">
            PESAN TIKET VIA WHATSAPP
        </a>
    </div>
</div>
@endsection