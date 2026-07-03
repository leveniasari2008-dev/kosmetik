@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            ✏️ Edit Kategori
        </h2>

        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div>
                <label class="block text-gray-600 mb-1">Nama Kategori</label>
                <input type="text"
                    name="nama_kategori"
                    value="{{ $kategori->nama_kategori }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-pink-400 focus:outline-none">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-gray-600 mb-1">Deskripsi</label>
                <textarea name="deskripsi"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-pink-400 focus:outline-none">{{ $kategori->deskripsi }}</textarea>
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 rounded-lg">
                💾 Update Kategori
            </button>

        </form>

    </div>
</div>

@endsection