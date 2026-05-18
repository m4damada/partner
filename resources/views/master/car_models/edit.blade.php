@extends('layouts.app2')
@section('title', 'Edit Tipe Mobil')
@section('content')
<div class="container">
    <h1>Edit Tipe Mobil</h1>
    <form action="{{ route('master.car-models.update', $carModel->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="car_brand_id" class="form-label">Merek Mobil</label>
            <select class="form-control" id="car_brand_id" name="car_brand_id" required>
                @foreach($carBrands as $brand)
                    <option value="{{ $brand->id }}" {{ $carModel->car_brand_id == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Tipe</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $carModel->name }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</div>
@endsection