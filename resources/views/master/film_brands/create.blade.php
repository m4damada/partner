@extends('layouts.app2')
@section('title', 'Tambah Merek Kaca Film')
@section('content')
<div class="container">
    <h1><i class="bi bi-shield-shaded"></i> Tambah Merek Kaca Film Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif

    <form action="{{ route('master.film-brands.store') }}" method="POST">
        @csrf
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Merek</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('master.film-brands.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection