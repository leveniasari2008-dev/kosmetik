@extends('layouts.app')

@section('content')

    <x-slot name="header">
    </x-slot>

    <div style="padding:10px 40px; text-align:center;">

        <!-- JUDUL -->
        <h1 class="glow-title">
            🌸 All Your Beauty, One Place 🌸
        </h1>

        <!-- FOTO (PINDAH KE SINI) -->
        <img src="{{ asset('storage/admin.jpg') }}"
     style="display:block; margin:15px auto; width:180px; height:180px; object-fit:cover; border-radius:50%;">

        <!-- TEKS SELAMAT DATANG -->
        <p class="text-gray-600 text-lg mt-4">
    ✨ Selamat datang di <span class="font-semibold text-pink-500">Toko Kosmetik Levenia {{ Auth::user()->name }} ✨
</p>

        <br>

        <!-- CARD -->
        <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap;">

            <div style="background:#ffe4ec; padding:20px; width:220px; border-radius:15px;">
                <h2>📦 Produk</h2>
                <h1>{{ \App\Models\Produk::count() }}</h1>
            </div>

            <div style="background:#e8f5e9; padding:20px; width:220px; border-radius:15px;">
                <h2>🗂️ Kategori</h2>
                <h1>{{ \App\Models\Kategori::count() }}</h1>
            </div>

        </div>

    </div>

@endsection