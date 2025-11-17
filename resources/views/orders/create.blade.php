@extends('layouts.app')

@section('title', 'Pesan Paket')

@section('content')
    <div class="page">
        <h1>Pesan: {{ $package->name }}</h1>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <input type="hidden" name="package_id" value="{{ $package->id }}">

            <div style="margin-bottom:12px;">
                <label for="name">Nama</label><br>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required style="width:100%; padding:8px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="email">Email</label><br>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required style="width:100%; padding:8px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="phone">Telepon</label><br>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required style="width:100%; padding:8px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="scheduled_at">Tanggal Pelaksanaan</label><br>
                <input type="date" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}" required style="padding:8px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="notes">Catatan (opsional)</label><br>
                <textarea name="notes" id="notes" rows="4" style="width:100%; padding:8px;">{{ old('notes') }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
            </div>
        </form>
    </div>
@endsection
