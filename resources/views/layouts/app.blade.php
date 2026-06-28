<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembah Hijau Bandar Lampung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-stone-50">
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-black text-green-900 tracking-tighter">LEMBAH HIJAU</a>
            <div class="hidden md:flex gap-8 text-[11px] font-bold uppercase tracking-widest text-stone-600">
                <a href="{{ route('home') }}" class="hover:text-green-700 transition">Beranda</a>
                <a href="/waterboom" class="hover:text-green-700 transition">Waterboom</a>
                <a href="/taman-satwa" class="hover:text-green-700 transition">Taman Satwa</a>
                <a href="{{ route('chatbot.index') }}" class="hover:text-green-700 transition">ASISTEN VIRTUAL</a>
            </div>
            <a href="https://wa.me/628117978500" class="bg-green-700 text-white px-6 py-2.5 rounded-full text-[10px] font-bold hover:bg-green-800 transition shadow-lg">HUBUNGI WA</a>
        </div>
    </nav>
    <main class="min-h-screen">
        @yield('content')
    </main>
</body>
</html>