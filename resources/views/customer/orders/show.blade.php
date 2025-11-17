@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Detail Pesanan #{{ $order->id }}</h2>
    
    <div class="row">
        <div class="col-md-8">
            <!-- Status Timeline -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Status Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($order->statusHistories as $history)
                        <div class="timeline-item mb-4">
                            <div class="d-flex">
                                <div class="timeline-marker" style="width: 40px; height: 40px; border-radius: 50%; background: #007bff; color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</h6>
                                    <p class="text-muted small mb-1">{{ $history->created_at->format('d M Y H:i') }}</p>
                                    @if($history->note)
                                    <p class="mb-0">{{ $history->note }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Informasi Pesanan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Informasi Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Paket:</strong>
                            <p>{{ $order->package->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>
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
                            </p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tanggal Pesanan:</strong>
                            <p>{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Jadwal Layanan:</strong>
                            <p>
                                @if($order->scheduled_at)
                                {{ $order->scheduled_at->format('d M Y H:i') }}
                                @else
                                <span class="text-muted">Belum dijadwalkan</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <strong>Lokasi:</strong>
                            <p>{{ $order->location_address ?? 'Belum diisi' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Item Pesanan -->
            @if($order->items->isNotEmpty())
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Layanan Tambahan</h5>
                </div>
                <div class="card-body">
                    @foreach($order->items as $item)
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <strong>{{ $item->addon->name }}</strong>
                            <p class="text-muted small mb-0">{{ $item->addon->description }}</p>
                        </div>
                        <div class="text-end">
                            <p class="mb-0">Rp {{ number_format($item->line_total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Dokumen -->
            @if($order->documents->isNotEmpty())
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Dokumen Terunggah</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($order->documents as $doc)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $doc->original_name }}</h6>
                                    <p class="text-muted small mb-0">{{ ucfirst(str_replace('_', ' ', $doc->type)) }} - {{ $doc->created_at->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <span class="badge bg-secondary">{{ strtoupper($doc->mime_type) }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Summary -->
        <div class="col-md-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Ringkasan Biaya</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-8">Subtotal:</div>
                        <div class="col-4 text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-8">PPN (10%):</div>
                        <div class="col-4 text-end">Rp {{ number_format(($order->subtotal * 0.10), 0, ',', '.') }}</div>
                    </div>
                    @if($order->discount > 0)
                    <div class="row mb-3 text-success">
                        <div class="col-8">Diskon:</div>
                        <div class="col-4 text-end">-Rp {{ number_format($order->discount, 0, ',', '.') }}</div>
                    </div>
                    @endif
                    <hr>
                    <div class="row">
                        <div class="col-8"><strong>Total:</strong></div>
                        <div class="col-4 text-end"><h5 class="mb-0 text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</h5></div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <strong class="d-block mb-2">Status Pembayaran:</strong>
                        @switch($order->payment_status)
                            @case('pending')
                            <span class="badge bg-warning w-100">Menunggu Pembayaran</span>
                            @break
                            @case('verified')
                            <span class="badge bg-success w-100">Sudah Dibayar</span>
                            @break
                            @case('rejected')
                            <span class="badge bg-danger w-100">Pembayaran Ditolak</span>
                            @break
                        @endswitch
                    </div>
                    
                    @if($order->payment_status === 'pending' && $order->status === 'verified')
                    <button class="btn btn-primary w-100" disabled>
                        Proses Pembayaran (Segera Hadir)
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 19px;
    top: 40px;
    width: 2px;
    height: 50px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    padding-left: 60px;
}
</style>
@endsection
