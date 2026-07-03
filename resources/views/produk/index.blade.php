@extends('layouts.admin')

@section('content')

<h2 class="mb-4">💄 Data Produk Kosmetik</h2>

<a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
    + Tambah Produk
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Kategori</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($produk as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 alt="{{ $item->nama_produk }}"
                                 width="80"
                                 class="img-thumbnail">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $item->kategori->nama_kategori }}</td>

                    <td>{{ $item->nama_produk }}</td>

                    <td>Rp {{ number_format($item->harga,0,',','.') }}</td>

                    <td>{{ $item->stok }}</td>

                    <td>

                        <a href="{{ route('produk.edit',$item->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('produk.destroy',$item->id) }}"
                              method="POST"
                              style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus produk?')">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center">
                        Belum ada produk.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection