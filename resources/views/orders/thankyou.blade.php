@extends('layouts.public')

@section('title', 'Terima Kasih - Lamtama Funeral Service')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h1 class="h2 mb-4">Terima Kasih!</h1>
                    <p class="lead mb-4">Pesanan Anda telah berhasil diterima.</p>
                    
                    <div class="card mb-4 bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Detail Pesanan</h5>
                            <hr>
                            <div class="row text-start">
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Nomor Pesanan:</strong></p>
                                    <p class="text-muted">#{{ $order->id }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Tanggal Pemesanan:</strong></p>
                                    <p class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Nama:</strong></p>
                                    <p class="text-muted">{{ $order->customer->name }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Email:</strong></p>
                                    <p class="text-muted">{{ $order->customer->email }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Produk:</strong></p>
                                    <p class="text-muted">
                                        @if($order->package)
                                            {{ $order->package->name }}
                                        @elseif($order->coffin)
                                            {{ $order->coffin->name }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Total:</strong></p>
                                    <p class="text-muted">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Nama Jenazah:</strong></p>
                                    <p class="text-muted">{{ $order->deceased_name ?? '-' }}</p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="mb-1"><strong>Tanggal Kematian:</strong></p>
                                    <p class="text-muted">{{ optional($order->date_of_death)->format('d/m/Y') ?? '-' }}</p>
                                </div>
                                <div class="col-12">
                                    <p class="mb-1"><strong>Tanggal Pelaksanaan:</strong></p>
                                    <p class="text-muted">{{ optional($order->scheduled_at)->format('d/m/Y') ?? '-' }}</p>
                                </div>
                                @if($order->notes)
                                <div class="col-12">
                                    <p class="mb-1"><strong>Catatan:</strong></p>
                                    <p class="text-muted">{{ $order->notes }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        Tim kami akan segera menghubungi Anda untuk konfirmasi lebih lanjut.
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endpush
@endsection
