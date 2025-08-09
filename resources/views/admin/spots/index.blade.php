@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4 text-success">Daftar Tempat Parkir</h2>

        <a href="{{ route('spots.create') }}" class="btn btn-success mb-3">+ Tambah Tempat Parkir</a>

        <table class="table table-striped">
            <thead class="table-success">
                <tr>
                    <th>QR</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Lat</th>
                    <th>Long</th>
                    <th>Harga / Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spots as $spot)
                    <tr>
                        <td>
                            <!-- Tombol untuk buka modal QR -->
                            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#qrModal{{ $spot->id }}">
                                Lihat QR
                            </button>

                            <!-- Modal QR -->
                            <div class="modal fade" id="qrModal{{ $spot->id }}" tabindex="-1"
                                aria-labelledby="qrModalLabel{{ $spot->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">QR Code Tempat Parkir</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            {!! QrCode::format('svg')->size(200)->generate($spot->id) !!}
                                            <p class="mt-2 text-muted">ID: {{ $spot->id }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $spot->name }}</td>
                        <td>{{ $spot->address }}</td>
                        <td>{{ $spot->latitude }}</td>
                        <td>{{ $spot->longitude }}</td>
                        <td>Rp {{ number_format($spot->rate_per_hour, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('spots.edit', $spot->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('spots.destroy', $spot->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
