@extends('layouts.app') {{-- Menggunakan layout yang baru dibuat --}}

@section('title', 'Beranda')

@section('content')



<section class="min-h-[70vh] flex items-center justify-center py-16">
<div class="max-w-4xl w-full mx-auto text-center p-8 sm:p-12 bg-white rounded-3xl shadow-2xl transition duration-500 hover:shadow-indigo-300/50 border border-gray-100">

<div class="mb-8 flex justify-center">
    <div class="p-1.5 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 transform transition duration-500 hover:scale-105 hover:rotate-2">
        <img 
            src="img/naruto.jpg" 
            alt="Foto Profil Raehan Aldiansyah" 
            class="h-40 w-40 object-cover rounded-full border-4 border-white shadow-xl"
        >
    </div>
</div>

<p class="text-xl sm:text-2xl text-gray-500 mb-2 font-medium">
    Halo! Perkenalkan saya Mahasiswa Telkom University.
</p>
<h1 class="text-5xl sm:text-7xl font-extrabold mb-4 text-gradient leading-tight transition duration-500 hover:tracking-wide">
    Raehan Aldiansyah
</h1>
<p class="text-xl sm:text-3xl text-gray-700 font-light mb-8 max-w-2xl mx-auto">
    Saya adalah seorang mahasiswa aktif dari Telkom University. Portofolio ini adalah bukti nyata passion saya dalam web development, dibangun dengan elegan menggunakan <span class="text-indigo-600 font-semibold">Laravel.</span>
</p>

<div class="mt-10">
    <a href="{{ route('about') }}" class="inline-block px-10 py-4 text-lg font-bold text-white rounded-full 
        bg-gradient-to-r from-indigo-500 to-purple-600 
        shadow-xl shadow-indigo-400/50 
        transition duration-400 ease-in-out 
        transform hover:scale-105 hover:shadow-2xl hover:shadow-purple-500/60 
        focus:outline-none focus:ring-4 focus:ring-purple-300 focus:ring-opacity-75">
        Lihat Karya dan Kisah Saya
    </a>
</div>


</div>

</section>
@endsection