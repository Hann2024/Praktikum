 @extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
    <div class="bg-white p-10 shadow-2xl rounded-xl">
        {{-- HEADER DAN DESKRIPSI UTAMA --}}
        <header class="text-center mb-12">
            <h1 class="text-5xl font-extrabold text-indigo-800 mb-3">
                Tentang Saya: Raehan Aldiansyah
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Mahasiswa pengembang web dengan semangat belajar tinggi, fokus pada teknologi PHP dan framework modern.
            </p>
        </header>

        {{-- PEMISAH GARIS --}}
        <hr class="my-12 border-gray-200">

        {{-- BAGIAN PROFIL & INTRO (DENGAN FOTO) --}}
        <section class="grid md:grid-cols-5 gap-8 mb-12 items-center">
            
            {{-- FOTO PROFIL (di kolom pertama/kedua) --}}
            <div class="md:col-span-2 flex justify-center">
                <img 
                    src="{{ asset('Rehan tidur.jpeg') }}"
                    alt="Foto Profil Raehan Aldiansyah" 
                    class="rounded-full w-64 h-64 object-cover shadow-xl border-4 border-indigo-100 transition duration-300 hover:scale-105"
                >
            </div>

            {{-- DESKRIPSI (di kolom kedua/ketiga dan seterusnya) --}}
            <div class="md:col-span-3 space-y-4 text-left">
                <h2 class="text-3xl font-bold text-indigo-700">Perjalanan Saya di Dunia Web</h2>
                <p class="text-gray-700 leading-relaxed">
                    Saya adalah mahasiswa Teknologi Informasi yang sedang mendalami pengembangan web. Sejak awal, saya tertarik dengan bagaimana kode dapat diterjemahkan menjadi antarmuka pengguna yang fungsional dan estetis. Fokus utama saya saat ini adalah menguasai alur kerja backend dengan PHP dan Laravel—sebuah fondasi kuat untuk membangun aplikasi web yang skalabel.
                </p>
                <p class="text-gray-700 leading-relaxed italic">
                    Tujuan saya adalah tidak hanya menyelesaikan tugas, tetapi juga mengaplikasikan struktur yang benar seperti pola MVC, meskipun pada tugas ini hanya menggunakan View dan Routing.
                </p>
                {{-- Kartu Info Cepat --}}
                <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-lg shadow-sm mt-6">
                    <p class="text-xl font-semibold text-indigo-700 mb-2">Info Cepat</p>
                    <ul class="space-y-1 text-gray-700 text-base">
                        <li><span class="font-bold">Status:</span> Mahasiswa Aktif</li>
                        <li><span class="font-bold">Fokus:</span> Full-Stack Development</li>
                        <li><span class="font-bold">Proyek:</span> Praktikum Laravel</li>
                    </ul>
                </div>
            </div>
            
        </section>
{{-- PEMISAH GARIS --}}
        <hr class="my-12 border-gray-200">

        {{-- BAGIAN KEAHLIAN BARU (Menggunakan Cards yang Rapi) --}}
        <section class="mb-12">
            <h2 class="text-4xl font-extrabold text-center text-indigo-800 mb-10">
                🛠️ Keahlian & Teknologi
            </h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                
                {{-- Card 1: BACKEND DEVELOPMENT --}}
                <div class="bg-white border-2 border-indigo-100 p-8 rounded-xl shadow-xl hover:shadow-indigo-300 transition duration-300">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl text-red-600 mr-4">⚙️</span> {{-- Ikon Sederhana --}}
                        <p class="text-2xl font-bold text-gray-800">Backend Development</p>
                    </div>
                    <p class="text-gray-600 mb-4 border-b pb-4">
                        Fokus pada logika aplikasi sisi server, menggunakan fondasi bahasa PHP untuk membangun sistem yang andal.
                    </p>
                    <ul class="list-disc list-inside space-y-1 text-gray-700 font-medium">
                        <li>PHP (Dasar-dasar Bahasa)</li>
                        <li>Laravel (Routing, Views, Layouting)</li>
                        <li>Konsep Dasar MVC</li>
                    </ul>
                </div>
                
                {{-- Card 2: FRONTEND & STYLING --}}
                <div class="bg-white border-2 border-indigo-100 p-8 rounded-xl shadow-xl hover:shadow-blue-300 transition duration-300">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl text-blue-600 mr-4">🎨</span> {{-- Ikon Sederhana --}}
                        <p class="text-2xl font-bold text-gray-800">Frontend & Styling</p>
                    </div>
                    <p class="text-gray-600 mb-4 border-b pb-4">
                        Kemampuan untuk menerjemahkan desain menjadi antarmuka web yang bersih dan responsif.
                    </p>
                    <ul class="list-disc list-inside space-y-1 text-gray-700 font-medium">
                        <li>HTML5 & CSS3</li>
                        <li>Styling dengan Tailwind CSS</li>
                        <li>Desain Responsif Sederhana</li>
                    </ul>
                </div>

                {{-- Card 3: TOOLING & ALUR KERJA --}}
                <div class="bg-white border-2 border-indigo-100 p-8 rounded-xl shadow-xl hover:shadow-green-300 transition duration-300">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl text-green-600 mr-4">🔧</span> {{-- Ikon Sederhana --}}
                        <p class="text-2xl font-bold text-gray-800">Tooling & Alur Kerja</p>
                    </div>
                    <p class="text-gray-600 mb-4 border-b pb-4">
                        Memahami dan menggunakan alat standar industri untuk pengelolaan proyek dan dependensi.
                    </p>
                    <ul class="list-disc list-inside space-y-1 text-gray-700 font-medium">
                        <li>Pengelolaan Paket (Composer & NPM)</li>
                        <li>Vite Asset Bundling</li>
                        <li>Version Control (Git Dasar)</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- PEMISAH GARIS --}}
        <hr class="my-12 border-gray-200">

        {{-- FOOTER / CATATAN KHUSUS --}}
        <p class="text-center pt-8 text-sm italic text-gray-500 border-t mt-12">
            Catatan: Semoga Kalian Sehat Selalu 
        </p>

    </div>
@endsection
 