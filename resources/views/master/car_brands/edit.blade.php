@extends('layouts.app2')
@section('title', 'Edit Merek Mobil')
@section('content')
<div class="container">
    <h1>Edit Merek Mobil</h1>
    <form action="{{ route('master.car-brands.update', $carBrand->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Merek</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $carBrand->name }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</div>
@endsection