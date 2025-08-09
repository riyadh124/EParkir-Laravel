@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-success">Tambah Tempat Parkir</h2>

    <form action="{{ route('spots.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Tempat</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Latitude</label>
            <input type="text" name="latitude" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Longitude</label>
            <input type="text" name="longitude" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga / Jam (Rp)</label>
            <input type="number" name="rate_per_hour" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('spots.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
