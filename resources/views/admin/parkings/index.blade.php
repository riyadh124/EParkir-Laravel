@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-success">Riwayat Parkir</h2>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-success">
                <tr>
                    <th>ID</th>
                    <th>Tiket</th>
                    <th>Kendaraan</th>
                    <th>Zona</th>
                    <th>Lokasi</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parkings as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->ticket_id }}</td>
                    <td>{{ $p->vehicle_number }}</td>
                    <td>{{ $p->zone }}</td>
                    <td>{{ $p->location }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->check_in)->format('d/m/Y H:i') }}</td>
                    <td>
                        {{ $p->check_out ? \Carbon\Carbon::parse($p->check_out)->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td>Rp {{ number_format($p->total_payment ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $p->payment_method == 'cash' ? 'Tunai' : 'E-Wallet' }}</td>
                    <td>
                        <span class="badge {{ $p->status === 'in' ? 'bg-warning' : 'bg-success' }}">
                            {{ strtoupper($p->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Data parkir belum tersedia</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $parkings->links() }}
    </div>
</div>
@endsection
