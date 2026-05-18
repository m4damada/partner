@extends('layouts.app2')
@section('title', 'Tambah Tipe Mobil')
@section('content')
<div class="container">
    <h1>Tambah Tipe Mobil Baru</h1>
    <form action="{{ route('master.car-models.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="car_brand_id" class="form-label">Merek Mobil</label>
            <select class="form-control" id="car_brand_id" name="car_brand_id" required>
                <option value="">-- Pilih Merek --</option>
                @foreach($carBrands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Tipe</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection