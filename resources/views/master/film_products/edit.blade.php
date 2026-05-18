@extends('layouts.app2')
@section('title', 'Edit Produk Kaca Film')
@section('content')
<div class="container">
    <h1><i class="bi bi-film"></i> Edit Produk Kaca Film</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif

    <form action="{{ route('master.film-products.update', $filmProduct->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label for="film_brand_id" class="form-label">Merek Kaca Film</label>
                    <select class="form-control" id="film_brand_id" name="film_brand_id" required>
                        <option value="">-- Pilih Merek --</option>
                        @foreach($filmBrands as $brand)
                            <option value="{{ $brand->id }}" {{ old('film_brand_id', $filmProduct->film_brand_id) == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Produk/Tipe</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $filmProduct->name) }}" required>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('master.film-products.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui</button>
            </div>
        </div>
    </form>
</div>
@endsection