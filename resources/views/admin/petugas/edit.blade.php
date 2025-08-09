@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Petugas Parkir</h2>
    <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" value="{{ $petugas->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $petugas->email }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
