@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-success">Edit Tempat Parkir</h2>

    <form action="{{ route('spots.update', $spot->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Tempat</label>
            <input type="text" name="name" class="form-control" value="{{ $spot->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $spot->address }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Latitude</label>
            <input type="text" name="latitude" class="form-control" value="{{ $spot->latitude }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Longitude</label>
            <input type="text" name="longitude" class="form-control" value="{{ $spot->longitude }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga / Jam (Rp)</label>
            <input type="number" name="rate_per_hour" class="form-control" value="{{ $spot->rate_per_hour }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('spots.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
