@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Progress Bar -->
    <div class="row mb-5">
        <div class="col-md-8 offset-md-2">
            <div class="progress" style="height: 25px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
                    Langkah 3/5
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Jadwal & Lokasi Layanan</h2>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('order.step3.store') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        
                        <!-- Tanggal -->
                        <div class="mb-4">
                            <label for="scheduled_date" class="form-label"><strong>Tanggal Jadwal</strong></label>
                            <select name="scheduled_date" id="scheduled_date" class="form-select" required>
                                <option value="">-- Pilih Tanggal --</option>
                                @foreach($availableDates as $date)
                                <option value="{{ $date['date'] }}">
                                    {{ $date['day_name'] }}, {{ \Carbon\Carbon::parse($date['date'])->format('d M Y') }}
                                    ({{ $date['slots_count'] }} slot tersedia)
                                </option>
                                @endforeach
                            </select>
                            @error('scheduled_date')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Waktu -->
                        <div class="mb-4">
                            <label for="scheduled_time" class="form-label"><strong>Waktu</strong></label>
                            <input type="time" name="scheduled_time" id="scheduled_time" class="form-control" required>
                            @error('scheduled_time')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Alamat -->
                        <div class="mb-4">
                            <label for="location_address" class="form-label"><strong>Alamat Lokasi</strong></label>
                            <textarea name="location_address" id="location_address" class="form-control" rows="3" required placeholder="Masukkan alamat lengkap lokasi layanan">{{ old('location_address') }}</textarea>
                            @error('location_address')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Koordinat (optional) -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="latitude" class="form-label"><strong>Latitude</strong></label>
                                <input type="number" step="0.00000001" name="latitude" id="latitude" class="form-control" placeholder="-7.123456">
                            </div>
                            <div class="col-md-6">
                                <label for="longitude" class="form-label"><strong>Longitude</strong></label>
                                <input type="number" step="0.00000001" name="longitude" id="longitude" class="form-control" placeholder="110.123456">
                            </div>
                        </div>
                        
                        <!-- Permintaan Khusus -->
                        <div class="mb-4">
                            <label for="special_requests" class="form-label"><strong>Permintaan Khusus (Opsional)</strong></label>
                            <textarea name="special_requests" id="special_requests" class="form-control" rows="3" placeholder="Catatan atau permintaan khusus lainnya">{{ old('special_requests') }}</textarea>
                        </div>
                        
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                Lanjut ke Langkah 4 →
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
