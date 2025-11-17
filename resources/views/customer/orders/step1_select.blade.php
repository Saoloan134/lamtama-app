@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Progress Bar -->
    <div class="row mb-5">
        <div class="col-md-8 offset-md-2">
            <div class="progress" style="height: 25px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                    Langkah 1/5
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Pilih Paket Layanan</h2>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('order.step1') }}">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                        
                        <div class="alert alert-info">
                            <h5>{{ $package->name }}</h5>
                            <p class="mb-0">{{ $package->summary }}</p>
                            <p class="mb-0 mt-2"><strong>Harga:</strong> Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                        </div>
                        
                        @if($package->addons->isNotEmpty())
                        <h5 class="mt-4 mb-3">Layanan Tambahan (Opsional)</h5>
                        
                        @foreach($package->addons as $addon)
                        <div class="form-check mb-3 p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <input class="form-check-input addon-checkbox" type="checkbox" name="addons[]" value="{{ $addon->id }}" id="addon-{{ $addon->id }}" data-price="{{ $addon->price }}">
                            <label class="form-check-label flex-grow-1" for="addon-{{ $addon->id }}">
                                <strong>{{ $addon->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $addon->description }}</small>
                                <br>
                                <span class="text-primary">+Rp {{ number_format($addon->price, 0, ',', '.') }}</span>
                            </label>
                        </div>
                        @endforeach
                        @endif
                        
                        <div class="alert alert-info mt-4">
                            <strong>Total (Sementara):</strong> Rp <span id="total-price">{{ number_format($package->price, 0, ',', '.') }}</span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Lanjut ke Langkah 2 →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.addon-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateTotal);
});

function updateTotal() {
    let total = {{ $package->price }};
    document.querySelectorAll('.addon-checkbox:checked').forEach(checkbox => {
        total += parseInt(checkbox.dataset.price);
    });
    document.getElementById('total-price').textContent = new Intl.NumberFormat('id-ID').format(total);
}
</script>
@endsection
