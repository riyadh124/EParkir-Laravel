@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">Dashboard Admin</h2>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger">Logout</button>
        </form>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow border-start border-4 border-success">
                <div class="card-body">
                    <h6 class="text-muted">Total Parkir Hari Ini</h6>
                    <h3 class="fw-bold">{{ $totalParkirHariIni }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-start border-4 border-success">
                <div class="card-body">
                    <h6 class="text-muted">Pendapatan Hari Ini</h6>
                    <h3 class="fw-bold text-success">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-start border-4 border-success">
                <div class="card-body">
                    <h6 class="text-muted">Parkir Aktif Sekarang</h6>
                    <h3 class="fw-bold">{{ $aktifSekarang }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <a href="{{ route('spots.index') }}" class="btn btn-outline-success me-3">
            <i class="bi bi-geo-alt"></i> Tempat Parkir
        </a>
        <a href="{{ route('admin.petugas.index') }}" class="btn btn-outline-success me-3">
            <i class="bi bi-geo-alt"></i> Petugas Parkir
        </a>
        <a href="{{ route('parkings.index') }}" class="btn btn-outline-success me-3">
            <i class="bi bi-table"></i> Riwayat Parkir
        </a>
        <a href="{{ route('topups.index') }}" class="btn btn-outline-success me-3">
            <i class="bi bi-table"></i> Permintaan Topup
        </a>
    </div>

    <div>
        <h4>Log Aktivitas Terbaru</h4>
        <table class="table table-striped mt-3">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Plat Nomor</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Biaya</th>
                    <th>Metode</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentLogs as $i => $p)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->vehicle_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->check_in)->format('H:i') }}</td>
                    <td>
                      {{ $p->check_out ? \Carbon\Carbon::parse($p->check_out)->format('H:i') : '-' }}
                    </td>
                    <td>Rp {{ number_format($p->total_payment ?? 0, 0, ',', '.') }}</td>
                    <td>
                      <span class="badge bg-{{ $p->payment_method === 'cash' ? 'warning' : 'success' }}">
                        {{ $p->payment_method == 'cash' ? 'Tunai' : 'E-Wallet' }}
                      </span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
        </table>
    </div>
</div>
@endsection
