@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-stone-50">

    {{-- HERO --}}
    <section class="relative h-[450px] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-green-950 via-green-900 to-green-800"></div>

        <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-6 text-white">
            <h1 class="text-6xl font-black mb-4">
                TAMAN SATWA
            </h1>

            <p class="max-w-3xl text-lg text-green-100">
                Jelajahi berbagai koleksi satwa dari Indonesia dan mancanegara
                sambil belajar mengenai konservasi serta pentingnya menjaga
                kelestarian alam.
            </p>
        </div>
    </section>

    {{-- TENTANG --}}
    <section class="max-w-5xl mx-auto px-6 py-16 text-center">
        <h2 class="text-4xl font-black text-stone-900 mb-6">
            Mengenal Taman Satwa Lembah Hijau
        </h2>

        <p class="text-stone-600 leading-relaxed text-lg">
            Taman Satwa Lembah Hijau merupakan sarana edukasi dan konservasi
            yang menjadi rumah bagi berbagai jenis mamalia, primata, reptil,
            dan unggas. Pengunjung dapat mengenal lebih dekat beragam satwa
            sekaligus memahami pentingnya menjaga keseimbangan ekosistem.
        </p>
    </section>

    {{-- INFO SINGKAT --}}
    <section class="max-w-6xl mx-auto px-6 pb-16">
        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white rounded-3xl p-8 shadow-lg text-center">
                <h3 class="text-5xl font-black text-green-600 mb-2">
                    65+
                </h3>
                <p class="text-stone-600 font-medium">
                    Jenis Satwa
                </p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-lg text-center">
                <h3 class="text-5xl font-black text-green-600 mb-2">
                    465+
                </h3>
                <p class="text-stone-600 font-medium">
                    Koleksi Hewan
                </p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-lg text-center">
                <h3 class="text-5xl font-black text-green-600 mb-2">
                    4
                </h3>
                <p class="text-stone-600 font-medium">
                    Kategori Utama Satwa
                </p>
            </div>

        </div>
    </section>

    {{-- DAFTAR SATWA --}}
    <section class="max-w-7xl mx-auto px-6 pb-20">

        <div class="text-center mb-12">
            <h2 class="text-4xl font-black text-stone-900">
                Koleksi Satwa
            </h2>

            <p class="text-stone-500 mt-3">
                Temui berbagai satwa yang menjadi bagian dari program edukasi dan konservasi.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @foreach($satwa as $item)
            <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300">

                <div class="h-56 overflow-hidden">
                    <img
                        src="{{ asset('storage/'.$item->foto) }}"
                        alt="{{ $item->nama }}"
                        class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>

                <div class="p-5">

                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold mb-3">
                        {{ $item->kategori }}
                    </span>

                    <h3 class="text-xl font-black text-stone-900 mb-2">
                        {{ $item->nama }}
                    </h3>

                    @if(!empty($item->deskripsi))
                    <p class="text-sm text-stone-600 leading-relaxed">
                        {{ Str::limit($item->deskripsi, 100) }}
                    </p>
                    @else
                    <p class="text-sm text-stone-500">
                        Satwa koleksi Taman Satwa Lembah Hijau.
                    </p>
                    @endif

                </div>
            </div>
            @endforeach

        </div>

    </section>

    {{-- SATWA UNGGULAN --}}
    <section class="bg-green-900 py-20">

        <div class="max-w-6xl mx-auto px-6">

            <h2 class="text-4xl font-black text-white text-center mb-12">
                Satwa Unggulan
            </h2>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="bg-green-800 rounded-3xl p-8 text-white">
                    <div class="text-5xl mb-4">🦧</div>

                    <h3 class="text-2xl font-bold mb-3">
                        Orangutan
                    </h3>

                    <p class="text-green-100">
                        Primata cerdas yang dikenal memiliki kemampuan belajar dan menggunakan alat sederhana.
                    </p>
                </div>

                <div class="bg-green-800 rounded-3xl p-8 text-white">
                    <div class="text-5xl mb-4">🐻</div>

                    <h3 class="text-2xl font-bold mb-3">
                        Beruang Madu
                    </h3>

                    <p class="text-green-100">
                        Beruang terkecil di dunia yang hidup di kawasan hutan tropis Asia Tenggara.
                    </p>
                </div>

                <div class="bg-green-800 rounded-3xl p-8 text-white">
                    <div class="text-5xl mb-4">🦅</div>

                    <h3 class="text-2xl font-bold mb-3">
                        Pelikan
                    </h3>

                    <p class="text-green-100">
                        Burung air dengan kantong paruh besar yang digunakan untuk menangkap ikan.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- FAKTA MENARIK --}}
    <section class="py-20">

        <div class="max-w-6xl mx-auto px-6">

            <h2 class="text-4xl font-black text-center text-stone-900 mb-12">
                Fakta Menarik Satwa
            </h2>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="text-4xl mb-4">🦧</div>

                    <p class="text-stone-700">
                        Orangutan memiliki tingkat kecerdasan yang tinggi dan mampu mempelajari berbagai keterampilan baru.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="text-4xl mb-4">🐻</div>

                    <p class="text-stone-700">
                        Beruang madu memiliki lidah panjang yang membantu mengambil madu dari sarang lebah.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="text-4xl mb-4">🦅</div>

                    <p class="text-stone-700">
                        Pelikan dapat membawa ikan dalam kantong paruhnya sebelum ditelan.
                    </p>
                </div>

            </div>

        </div>

    </section>

</div>
@endsection