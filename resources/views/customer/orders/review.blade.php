@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Progress Bar -->
    <div class="row mb-5">
        <div class="col-md-8 offset-md-2">
            <div class="progress" style="height: 25px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100">
                    Langkah 4/5
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Konfirmasi Pesanan</h2>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    <!-- Paket -->
                    <div class="mb-4">
                        <h6>Paket Layanan</h6>
                        <p class="mb-2"><strong>{{ $order->package->name }}</strong></p>
                        <p class="text-muted">{{ $order->package->summary }}</p>
                    </div>
                    
                    <hr>
                    
                    <!-- Addons -->
                    @if($order->items->isNotEmpty())
                    <div class="mb-4">
                        <h6>Layanan Tambahan</h6>
                        @foreach($order->items as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->addon->name }}</span>
                            <span>Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                    <hr>
                    @endif
                    
                    <!-- Jadwal -->
                    <div class="mb-4">
                        <h6>Jadwal Layanan</h6>
                        <p class="mb-1"><strong>{{ $order->scheduled_at->format('d M Y') }}</strong></p>
                        <p class="mb-1"><strong>{{ $order->scheduled_at->format('H:i') }}</strong></p>
                        <p class="text-muted">{{ $order->location_address }}</p>
                    </div>
                    
                    <hr>
                    
                    <!-- Dokumen -->
                    <div class="mb-4">
                        <h6>Dokumen Terunggah</h6>
                        <ul class="list-unstyled">
                            @foreach($order->documents as $doc)
                            <li class="mb-2">
                                <i class="bi bi-file"></i> {{ $doc->original_name }}
                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Ringkasan Biaya -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Ringkasan Biaya</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-8">Subtotal:</div>
                        <div class="col-md-4 text-end">Rp {{ number_format($pricing['subtotal'], 0, ',', '.') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-8">PPN (10%):</div>
                        <div class="col-md-4 text-end">Rp {{ number_format($pricing['tax'], 0, ',', '.') }}</div>
                    </div>
                    @if($pricing['discount'] > 0)
                    <div class="row mb-3 text-success">
                        <div class="col-md-8">Diskon:</div>
                        <div class="col-md-4 text-end">-Rp {{ number_format($pricing['discount'], 0, ',', '.') }}</div>
                    </div>
                    @endif
                    <hr>
                    <div class="row">
                        <div class="col-md-8"><strong>Total:</strong></div>
                        <div class="col-md-4 text-end"><h4 class="mb-0 text-primary">Rp {{ number_format($pricing['total'], 0, ',', '.') }}</h4></div>
                    </div>
                </div>
            </div>
            
            <!-- Form Konfirmasi -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('order.confirm') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        
                        <div class="mb-4">
                            <label for="payment_method" class="form-label"><strong>Metode Pembayaran</strong></label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="cash">Tunai</option>
                                <option value="installment">Cicilan</option>
                            </select>
                            @error('payment_method')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="terms_agreed" id="terms_agreed" required>
                            <label class="form-check-label" for="terms_agreed">
                                Saya menyetujui <a href="#" target="_blank">syarat dan ketentuan</a> serta 
                                <a href="#" target="_blank">kebijakan privasi</a>
                            </label>
                            @error('terms_agreed')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg w-100">
                            Konfirmasi & Lanjut Pembayaran →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
