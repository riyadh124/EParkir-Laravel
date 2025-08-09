@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-success">Topup Saldo - Menunggu Persetujuan</h2>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-success">
            <tr>
                <th>User</th>
                <th>Jumlah</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topups as $t)
            <tr>
                <td>{{ $t->user->name }}</td>
                <td>Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                <td><a href="{{ asset('storage/'.$t->proof) }}" target="_blank">Lihat</a></td>
                <td>{{ strtoupper($t->status) }}</td>
                <td>
                    @if($t->status === 'pending')
                    <form method="POST" action="{{ route('topups.approve', $t->id) }}" style="display:inline;">
                        @csrf
                        <button class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('topups.reject', $t->id) }}" style="display:inline;">
                        @csrf
                        <button class="btn btn-danger btn-sm">Reject</button>
                    </form>
                    @else
                    <span class="text-muted">Done</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
