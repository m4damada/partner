@extends('layouts.app2')
@section('title', 'Edit Merek Kaca Film')
@section('content')
<div class="container">
    <h1><i class="bi bi-shield-shaded"></i> Edit Merek Kaca Film</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif

    <form action="{{ route('master.film-brands.update', $filmBrand->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Merek</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $filmBrand->name) }}" required>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('master.film-brands.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui</button>
            </div>
        </div>
    </form>
</div>
@endsection