@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Pesanan Saya</h2>
    
    @if($orders->isNotEmpty())
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Paket</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->package->name ?? 'N/A' }}</td>
                    <td>
                        @if($order->scheduled_at)
                        {{ $order->scheduled_at->format('d M Y H:i') }}
                        @else
                        <span class="badge bg-warning">Belum Dijadwalkan</span>
                        @endif
                    </td>
                    <td>
                        @switch($order->status)
                            @case('pending_verification')
                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                            @break
                            @case('verified')
                            <span class="badge bg-info">Terverifikasi</span>
                            @break
                            @case('scheduled')
                            <span class="badge bg-primary">Terjadwal</span>
                            @break
                            @case('in_progress')
                            <span class="badge bg-secondary">Sedang Berjalan</span>
                            @break
                            @case('completed')
                            <span class="badge bg-success">Selesai</span>
                            @break
                            @case('cancelled')
                            <span class="badge bg-danger">Dibatalkan</span>
                            @break
                        @endswitch
                    </td>
                    <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                    <td>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
    @else
    <div class="alert alert-info">
        <h5>Belum Ada Pesanan</h5>
        <p>Anda belum memiliki pesanan. <a href="{{ route('packages.index') }}">Lihat paket layanan kami</a></p>
    </div>
    @endif
</div>
@endsection
