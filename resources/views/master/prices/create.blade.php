@extends('layouts.app2')
@section('title', 'Tambah Data Harga Baru')
@section('content')
<div class="container">
    <h1 class="mb-1"><i class="bi bi-tags-fill"></i> Tambah Data Harga Baru</h1>
    <p class="text-muted">Hubungkan Tipe Mobil dengan Produk Film untuk menentukan harga pemasangan.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif

    <form action="{{ route('master.prices.store') }}" method="POST">
        @csrf
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row">
                    {{-- 1. Tambahkan Dropdown untuk Merek Mobil --}}
                    <div class="col-md-4 mb-3">
                        <label for="car_brand_id" class="form-label">Merek Mobil</label>
                        <select class="form-select" id="car_brand_id" name="car_brand_id" required>
                            <option value="">-- Pilih Merek Mobil --</option>
                            @foreach($carBrands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. Dropdown Tipe Mobil yang awalnya kosong & disabled --}}
                    <div class="col-md-4 mb-3">
                        <label for="car_model_id" class="form-label">Tipe Mobil</label>
                        <select class="form-select" id="car_model_id" name="car_model_id" required disabled>
                            <option value="">-- Pilih Merek Dahulu --</option>
                        </select>
                    </div>

                    {{-- 3. Dropdown Produk Film --}}
                    <div class="col-md-4 mb-3">
                        <label for="film_product_id" class="form-label">Produk Kaca Film</label>
                        <select class="form-select" id="film_product_id" name="film_product_id" required>
                            <option value="">-- Pilih Produk Film --</option>
                            @foreach($filmProducts as $product)
                                <option value="{{ $product->id }}" {{ old('film_product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->filmBrand->name }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr>
                <h5>Input Harga Pemasangan</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="price_front" class="form-label">Harga Kaca Depan</label>
                        <input type="number" class="form-control" id="price_front" name="price_front" value="{{ old('price_front', 0) }}" min="0">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="price_side" class="form-label">Harga Kaca Samping</label>
                        <input type="number" class="form-control" id="price_side" name="price_side" value="{{ old('price_side', 0) }}" min="0">
                    </div>
                     <div class="col-md-4 mb-3">
                        <label for="price_rear" class="form-label">Harga Kaca Belakang</label>
                        <input type="number" class="form-control" id="price_rear" name="price_rear" value="{{ old('price_rear', 0) }}" min="0">
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                 <a href="{{ route('master.prices.index') }}" class="btn btn-secondary">Batal</a>
                 <button type="submit" class="btn btn-primary">Simpan Harga</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi Select2 untuk semua dropdown
    $('#car_brand_id, #car_model_id, #film_product_id').select2({
        theme: 'bootstrap-5'
    });

    const carBrandSelect = $('#car_brand_id');
    const carModelSelect = $('#car_model_id');

    // Event listener saat Merek Mobil dipilih
    carBrandSelect.on('change', function () {
        const brandId = $(this).val();

        // Kosongkan dan nonaktifkan dropdown Tipe Mobil
        carModelSelect.empty().prop('disabled', true);
        carModelSelect.append(new Option('-- Pilih Merek Dahulu --', '')).trigger('change');

        if (!brandId) {
            return;
        }

        // Ambil data Tipe Mobil dari API
        fetch(`/api/car-models/${brandId}`)
            .then(response => response.json())
            .then(models => {
                // Hapus placeholder dan aktifkan dropdown
                carModelSelect.empty().prop('disabled', false);
                carModelSelect.append(new Option('-- Pilih Tipe Mobil --', ''));

                // Isi dropdown dengan data baru
                models.forEach(model => {
                    carModelSelect.append(new Option(model.name, model.id));
                });
                
                // Refresh Select2
                carModelSelect.trigger('change');
            });
    });
});
</script>
@endpush