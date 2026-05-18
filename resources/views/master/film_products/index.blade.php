@extends('layouts.app2')
@section('title', 'Data Produk Kaca Film')
@section('content')
<div class="container">

    {{-- Header halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0"><i class="bi bi-film"></i> Data Produk Kaca Film</h1>
        <a href="{{ route('master.film-products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Produk Baru
        </a>
    </div>

    <form action="{{ route('master.film-products.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Cari Produk atau Merek Film..." value="{{ request('search') }}">
            <button class="btn btn-secondary" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel dalam card --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 10%;">ID</th>
                        <th>Nama Produk</th>
                        <th>Merek</th>
                        <th class="text-center" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                            @php
                                $nomor = $filmProducts->firstItem();
                            @endphp
                    @forelse ($filmProducts as $product)
                        <tr>
                            <td class="text-center">{{ $nomor }}</td>
                            @php
                                $nomor++;
                            @endphp
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->filmBrand->name }}</td>
                            <td class="text-center">
                                {{-- Tombol aksi dengan ikon --}}
                                <a href="{{ route('master.film-products.edit', $product->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('master.film-products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Anda yakin ingin menghapus produk ini?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        {{-- Tampilan jika data kosong --}}
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <div class="my-4">
                                    <i class="bi bi-folder-x fs-1"></i>
                                    <p class="mt-2">Belum ada data produk kaca film.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-3">
        {{ $filmProducts->appends(request()->query())->links() }}
    </div>
</div>
@endsection