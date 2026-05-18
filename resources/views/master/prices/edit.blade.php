@extends('layouts.app2')
@section('title', 'Edit Data Harga')
@section('content')
<div class="container">
    <h1>Edit Data Harga</h1>
     <p class="text-muted">Perbarui data harga pemasangan untuk kombinasi mobil dan film yang dipilih.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
        </div>
    @endif

    <form action="{{ route('master.prices.update', $price->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="car_model_id" class="form-label">Tipe Mobil</label>
                        <select class="form-select" id="car_model_id" name="car_model_id"   >
                            <option value="">-- Pilih Tipe Mobil --</option>
                            @foreach($carModels as $model)
                                <option value="{{ $model->id }}" {{ $price->car_model_id == $model->id ? 'selected' : '' }}>
                                    {{ $model->carBrand->name }} - {{ $model->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="film_product_id" class="form-label">Produk Kaca Film</label>
                        <select class="form-select" id="film_product_id" name="film_product_id" required>
                            <option value="">-- Pilih Produk Film --</option>
                            @foreach($filmProducts as $product)
                                <option value="{{ $product->id }}" {{ $price->film_product_id == $product->id ? 'selected' : '' }}>
                                    {{ $product->filmBrand->name }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                 <hr>
                <h5>Input Harga Pemasangan (kosongkan jika tidak ada)</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="price_front" class="form-label">Harga Kaca Depan</label>
                        <input type="number" class="form-control" id="price_front" name="price_front" value="{{ $price->price_front }}" min="0">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="price_side" class="form-label">Harga Kaca Samping</label>
                        <input type="number" class="form-control" id="price_side" name="price_side" value="{{ $price->price_side }}" min="0">
                    </div>
                     <div class="col-md-4 mb-3">
                        <label for="price_rear" class="form-label">Harga Kaca Belakang</label>
                        <input type="number" class="form-control" id="price_rear" name="price_rear" value="{{ $price->price_rear }}" min="0">
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('master.prices.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui Harga</button>
            </div>
        </div>
    </form>
</div>
@endsection