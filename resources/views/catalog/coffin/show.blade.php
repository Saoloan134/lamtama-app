@extends('layouts.public')

@section('title', $coffin->name)

@section('content')
<div class="container">
    <div class="package-detail">
        <div class="package-header">
            <h1>{{ $coffin->name }}</h1>
            @php
                $raw = (string) ($coffin->description ?? '');
                $normalized = str_replace(["\r\n", "\r"], "\n", $raw);
                $lines = array_map('trim', explode("\n", $normalized));
                $features = collect($lines)
                    ->map(function ($l) {
                        return preg_replace('/^\s*([•\x{2022}\-\x{2013}\x{2014}]+)\s*/u', '', $l);
                    })
                    ->map(fn($l) => trim($l))
                    ->filter(fn($l) => $l !== '');
            @endphp
            @if($features->isNotEmpty())
                <ul class="package-features">
                    @foreach($features as $f)
                        <li>{{ $f }}</li>
                    @endforeach
                </ul>
            @else
                <p class="package-description">{{ $coffin->description }}</p>
            @endif
            <p class="package-price">Rp {{ number_format($coffin->price ?? 0, 0, ',', '.') }}</p>
        </div>
        
        <div class="order-form">
            <h2>Form Pemesanan Peti Jenazah</h2>
            <form action="{{ route('public.orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="coffin_id" value="{{ $coffin->id }}">
                
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Telepon</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                    @error('phone')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deceased_name">Nama Jenazah</label>
                    <input type="text" id="deceased_name" name="deceased_name" value="{{ old('deceased_name') }}" required>
                    @error('deceased_name')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_death">Tanggal Kematian</label>
                    <input type="date" id="date_of_death" name="date_of_death" value="{{ old('date_of_death') }}" required>
                    @error('date_of_death')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="scheduled_at">Tanggal Pelaksanaan Pemakaman</label>
                    <input type="date" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}" required>
                    @error('scheduled_at')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                    @error('notes')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="cta-button">Kirim Pesanan</button>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
.package-detail {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px;
}

.package-header {
    text-align: center;
    margin-bottom: 40px;
}

.package-header h1 {
    color: var(--primary-dark);
    margin-bottom: 20px;
}

.package-description {
    font-size: 1.1em;
    color: var(--text-light);
    margin-bottom: 20px;
}

.package-features {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
    text-align: left;
}

.package-features li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f2f5;
}

.package-features li:last-child {
    border-bottom: none;
}

.package-price {
    font-size: 1.5em;
    font-weight: bold;
    color: var(--primary-dark);
}

.order-form {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.order-form h2 {
    color: var(--primary-dark);
    margin-bottom: 30px;
    text-align: center;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--text-dark);
    font-weight: 500;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    font-size: 16px;
    font-family: inherit;
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.error-message {
    color: #dc3545;
    font-size: 0.875em;
    margin-top: 5px;
}

button.cta-button {
    width: 100%;
    padding: 15px;
    margin-top: 10px;
}

:root {
    --primary-dark: #284240;
    --text-dark: #333333;
    --text-light: #666666;
    --border-color: #e0e0e0;
}
</style>
@endpush
@endsection
