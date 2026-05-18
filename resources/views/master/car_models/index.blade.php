@extends('layouts.app2')
@section('title', 'Data Tipe Mobil')
@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0"><i class="bi bi-car-front-fill"></i> Data Tipe Mobil</h1>
        <a href="{{ route('master.car-models.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Tipe Baru
        </a>
    </div>

    <form action="{{ route('master.car-models.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Cari Tipe atau Merek Mobil..." value="{{ request('search') }}">
            <button class="btn btn-secondary" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 10%;">ID</th>
                        <th>Nama Tipe</th>
                        <th>Merek</th>
                        <th class="text-center" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                            @php
                                $nomor = $carModels->firstItem();
                            @endphp
                    @forelse ($carModels as $model)
                        <tr>
                            <td class="text-center">{{ $nomor }}</td>
                            @php
                                $nomor++;
                            @endphp
                            <td>{{ $model->name }}</td>
                            <td>{{ $model->carBrand->name }}</td>
                            <td class="text-center">
                                {{-- 4. Menggunakan ikon pada tombol aksi --}}
                                <a href="{{ route('master.car-models.edit', $model->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('master.car-models.destroy', $model->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Anda yakin ingin menghapus tipe ini?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <div class="my-4">
                                    <i class="bi bi-folder-x fs-1"></i>
                                    <p class="mt-2">Belum ada data tipe mobil.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-3">
        {{ $carModels->appends(request()->query())->links() }}
    </div>
</div>
@endsection