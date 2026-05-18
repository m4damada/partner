@extends('layouts.app2')
@section('title', 'Data Harga Pemasangan')
@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0"><i class="bi bi-tags-fill"></i> Data Harga Pemasangan</h1>
        <a href="{{ route('master.prices.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Harga Baru
        </a>
    </div>

    <form action="{{ route('master.prices.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Cari Tipe Mobil atau Produk Film..." value="{{ request('search') }}">
            <button class="btn btn-secondary" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 5%;">No</th>
                            <th>Tipe Mobil</th>
                            <th>Produk Film</th>
                            <th class="text-end">Harga Depan</th>
                            <th class="text-end">Harga Samping</th>
                            <th class="text-end">Harga Belakang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                                @php
                                    $nomer = $prices->firstItem();
                                @endphp
                        @forelse ($prices as $price)
                            <tr>
                                <td class="text-center">{{ $nomer }}</td>
                                @php
                                    $nomer++;
                                @endphp
                                <td>{{ $price->carModel->carBrand->name }} {{ $price->carModel->name }}</td>
                                <td>{{ $price->filmProduct->filmBrand->name }} {{ $price->filmProduct->name }}</td>
                                <td class="text-end">Rp {{ number_format($price->price_front, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($price->price_side, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($price->price_rear, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('master.prices.edit', $price->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('master.prices.destroy', $price->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Anda yakin ingin menghapus data harga ini?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <div class="my-4">
                                        <i class="bi bi-folder-x fs-1"></i>
                                        <p class="mt-2">Belum ada data harga.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        {{ $prices->appends(request()->query())->links() }}
    </div>
</div>
@endsection