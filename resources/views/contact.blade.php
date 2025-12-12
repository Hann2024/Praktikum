@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="max-w-5xl mx-auto">
    
    {{-- HEADER SECTION --}}
    <div class="text-center mb-16">
        <h1 class="text-5xl sm:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 mb-6 pb-2">
            Mari Terhubung!
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Saya selalu terbuka untuk diskusi tentang proyek baru, peluang kolaborasi, atau sekadar menyapa sesama mahasiswa <span class="text-indigo-600 font-bold">Telkom University</span>.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
        
        {{-- KOLOM KIRI: KARTU KONTAK --}}
        <div class="space-y-6">
            
            {{-- Kartu Email --}}
            <a href="mailto:raehan2062@gmail.com" class="block group">
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-indigo-50 transition duration-300 transform group-hover:-translate-y-2 group-hover:shadow-indigo-200/50 flex items-center space-x-6">
                    <div class="p-4 bg-indigo-100 rounded-full text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                        {{-- Icon Email --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Email Pribadi</p>
                        <p class="text-xl font-bold text-gray-800 group-hover:text-indigo-600 transition duration-300">raehan2062@gmail.com</p>
                    </div>
                </div>
            </a>

            {{-- Kartu Instagram --}}
            <a href="https://instagram.com/raehan_hann" target="_blank" class="block group">
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-purple-50 transition duration-300 transform group-hover:-translate-y-2 group-hover:shadow-purple-200/50 flex items-center space-x-6">
                    <div class="p-4 bg-purple-100 rounded-full text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition duration-300">
                        {{-- Icon Instagram --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.35 3.832c3.887.007 5.25.163 5.922.424.81.314 1.405.795 2.01 1.408.614.606 1.094 1.202 1.408 2.012.261.672.417 2.035.424 5.92.007 3.889-.163 5.252-.424 5.923-.314.81-.795 1.406-1.408 2.011-.606.614-1.202 1.094-2.012 1.408-.672.262-2.035.418-5.92.425-3.889.007-5.252-.163-5.923-.425-.81-.314-1.406-.795-2.011-1.408-.614-.606-1.094-1.202-1.408-2.012-.262-.672-.418-2.035-.425-5.92-.007-3.888.163-5.251.425-5.922.314-.81.795-1.406 1.408-2.011.606-.614 1.202-1.094 2.012-1.408.672-.261 2.035-.417 5.92-.424zM12 16a4 4 0 100-8 4 4 0 000 8zm0-6.5a2.5 2.5 0 110 5 2.5 2.5 0 010-5zm4.8-1.7a1 1 0 110-2 1 1 0 010 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Instagram</p>
                        <p class="text-xl font-bold text-gray-800 group-hover:text-purple-600 transition duration-300">@raehan_hann</p>
                    </div>
                </div>
            </a>

            {{-- Kartu Info Tambahan --}}
            <div class="p-6 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border border-gray-200">
                <p class="text-gray-600 italic">
                    "Saya selalu antusias untuk belajar hal baru. Jangan ragu untuk menghubungi saya kapan saja!"
                </p>
                <div class="mt-4 flex items-center">
                     <span class="h-1 w-12 bg-indigo-500 rounded-full"></span>
                     <span class="ml-2 text-sm font-bold text-indigo-700">Raehan Aldiansyah</span>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: MOCKUP FORMULIR (VISUAL SAJA) --}}
        <div class="bg-white p-8 rounded-3xl shadow-2xl shadow-purple-200/40 relative overflow-hidden">
            {{-- Dekorasi Background Blob --}}
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-purple-100 rounded-full blur-2xl opacity-50"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-indigo-100 rounded-full blur-2xl opacity-50"></div>

            <h2 class="text-2xl font-bold text-gray-800 mb-6 relative z-10">Kirim Pesan Cepat</h2>
            
            <form class="space-y-5 relative z-10" onsubmit="event.preventDefault(); alert('Ini hanya demo tampilan UI, tidak ada database yang terhubung.');">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition duration-200 bg-gray-50" placeholder="Nama Anda">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                    <textarea rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition duration-200 bg-gray-50" placeholder="Apa yang ingin Anda diskusikan?"></textarea>
                </div>
                <button class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-lg shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transform hover:scale-[1.02] transition duration-300">
                    Kirim Pesan
                </button>
            </form>

            {{-- Pesan Peringatan Tugas --}}
            <div class="mt-6 flex items-start space-x-3 p-3 bg-red-50 rounded-lg border border-red-100">
            </div>
        </div>
    </div>
</div>
@endsection