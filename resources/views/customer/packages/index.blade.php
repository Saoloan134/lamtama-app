@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Paket Layanan Pemakaman</h1>
    
    <div class="row g-4">
        @foreach($packages as $package)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm package-card">
                <div class="card-body">
                    <h5 class="card-title">{{ $package->name }}</h5>
                    <p class="card-text text-muted small">{{ $package->summary }}</p>
                    
                    <div class="my-3">
                        <h3 class="text-primary">Rp {{ number_format($package->price, 0, ',', '.') }}</h3>
                        <p class="text-muted small">Durasi: {{ $package->duration_hours }} jam</p>
                    </div>
                    
                    <p class="card-text">{{ Str::limit($package->description, 100) }}</p>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-sm btn-outline-primary w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    @if($packages->isEmpty())
    <div class="alert alert-info">
        Belum ada paket layanan tersedia saat ini.
    </div>
    @endif
</div>
@endsection
