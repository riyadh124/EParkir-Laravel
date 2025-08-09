@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Petugas Parkir</h2>
    <a href="{{ route('admin.petugas.create') }}" class="btn btn-success mb-3">Tambah Petugas</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">

        <thead>
            <tr>
              <th>Nama</th><th>Email</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          @foreach ($petugas as $p)
            <tr>
              <td>{{ $p->name }}</td>
              <td>{{ $p->email }}</td>
              <td>
                <a href="{{ route('admin.petugas.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
          </tbody>          
    </table>
</div>
@endsection
