@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h1 class="card-title">{{ $package->name }}</h1>
                    <p class="card-text text-muted">{{ $package->summary }}</p>
                    
                    <div class="my-4">
                        <h2 class="text-primary mb-3">Rp {{ number_format($package->price, 0, ',', '.') }}</h2>
                        <p><strong>Durasi:</strong> {{ $package->duration_hours }} jam</p>
                        <p><strong>Status:</strong> <span class="badge bg-success">Tersedia</span></p>
                    </div>
                    
                    <hr>
                    
                    <h4>Deskripsi Paket</h4>
                    <p>{{ $package->description }}</p>
                </div>
            </div>
            
            @if($package->addons->isNotEmpty())
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Layanan Tambahan (Opsional)</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($package->addons as $addon)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $addon->name }}</h6>
                                <p class="mb-0 text-muted small">{{ $addon->description }}</p>
                            </div>
                            <span class="badge bg-primary">Rp {{ number_format($addon->price, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title">Mulai Pesanan</h5>
                    <p class="text-muted small">Pilih paket ini dan lanjutkan ke proses pemesanan</p>
                    
                    @auth
                        <form method="POST" action="{{ route('order.step1') }}">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package->id }}">
                            
                            <div class="mb-3">
                                <label class="form-label">Layanan Tambahan</label>
                                @foreach($package->addons as $addon)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="addons[]" value="{{ $addon->id }}" id="addon-{{ $addon->id }}">
                                    <label class="form-check-label" for="addon-{{ $addon->id }}">
                                        {{ $addon->name }} (+Rp {{ number_format($addon->price, 0, ',', '.') }})
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                Ajukan Layanan →
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">
                            Login untuk Melanjutkan
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
