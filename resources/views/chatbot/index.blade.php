@extends('layouts.app')
@section('content')
<div class="h-[calc(100vh-80px)] bg-gradient-to-br from-green-50 to-emerald-100 p-4 flex flex-col overflow-hidden">
    <div class="max-w-4xl mx-auto w-full flex flex-col flex-1 overflow-hidden">
        <div class="text-center mb-2">
            <h2 class="text-2xl font-black text-green-900">Virtual Assistant</h2>
        </div>

        <div id="chat-box" class="flex-1 overflow-y-auto bg-white/60 backdrop-blur-lg border border-white/50 rounded-3xl p-6 space-y-4 shadow-2xl shadow-green-900/10 mb-4">
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-green-600 flex items-center justify-center text-white text-sm font-bold shadow-md shrink-0">LH</div>
                <div class="bg-white p-5 rounded-2xl rounded-tl-none shadow-sm text-base text-stone-700 border border-stone-100 max-w-[80%]">
                    Halo! Selamat datang di Lembah Hijau. Ada yang bisa saya bantu hari ini?
                </div>
            </div>
        </div>

        <form id="chat-form" class="flex gap-3 mb-2">
            @csrf
            <input type="text" id="user-input" class="flex-1 bg-white border border-stone-200 rounded-2xl px-6 py-4 text-base focus:ring-4 focus:ring-green-500 outline-none shadow-lg transition" placeholder="Ketik pertanyaan Anda..." required>
            <button class="bg-green-900 text-white px-8 rounded-2xl font-bold hover:bg-black transition shadow-lg">KIRIM</button>
        </form>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    document.getElementById('chat-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('user-input');
        chatBox.innerHTML += `<div class="text-right text-base text-white bg-green-700 p-5 rounded-2xl rounded-tr-none ml-auto w-max max-w-[80%] shadow-lg">${input.value}</div>`;
        const msg = input.value;
        input.value = '';
        
        try {
            const res = await fetch("{{ route('chatbot.send') }}", {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                body: JSON.stringify({ message: msg })
            });
            const data = await res.json();
            chatBox.innerHTML += `<div class="flex gap-4"><div class="w-10 h-10 rounded-full bg-green-600 flex items-center justify-center text-white text-sm font-bold shadow-md shrink-0">LH</div><div class="bg-white p-5 rounded-2xl rounded-tl-none shadow-sm text-base text-stone-700 border border-stone-100 max-w-[80%]">${data.reply}</div></div>`;
        } catch(err) {
            chatBox.innerHTML += `<div class="text-red-500 text-sm text-center">Gagal terhubung.</div>`;
        }
        chatBox.scrollTop = chatBox.scrollHeight;
    });
</script>
@endsection