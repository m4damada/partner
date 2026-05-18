@extends('layouts.app2')
@section('title', 'Tambah Merek Mobil')
@section('content')
<div class="container">
    <h1>Tambah Merek Mobil Baru</h1>
    <form action="{{ route('master.car-brands.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Merek</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection