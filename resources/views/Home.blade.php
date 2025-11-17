@extends('layouts.public')

@section('title','Lamtama Funeral Service - Dignified & Seamless Care')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home-testimonials.css') }}">
<style>
.hero{padding:4rem 0;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;text-align:center}
.hero h1{font-size:2.4rem;font-weight:700;margin-bottom:1rem}
.hero p{max-width:680px;margin:.5rem auto 1.5rem;font-size:1.05rem;line-height:1.55}
.cta-button{background:#fff;color:#4f46e5;padding:.85rem 1.4rem;border-radius:8px;font-weight:600;text-decoration:none;display:inline-block;box-shadow:0 4px 12px rgba(0,0,0,.15);transition:.25s}
.cta-button:hover{transform:translateY(-3px);box-shadow:0 10px 22px rgba(0,0,0,.25)}
.stats-section{padding:3rem 0;background:#f9fafb}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1.25rem;max-width:900px;margin:0 auto}
.stat-card{background:#fff;border-radius:12px;padding:1.25rem 1rem;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,.07)}
.stat-number{font-size:1.9rem;font-weight:700;color:#4f46e5}
.stat-label{font-size:.75rem;font-weight:600;color:#6b7280;letter-spacing:.5px;text-transform:uppercase}
.testi-section{padding:3.5rem 0;background:#fff}
.testi-header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.8rem}
.testi-title{font-size:1.9rem;font-weight:700;margin:0;color:#111827}
.testi-sub{color:#6b7280;font-size:.95rem}
.testi-wrapper{overflow-x:auto;padding-bottom:.5rem}
.testi-track{display:flex;gap:1rem;min-width:max-content}
.testi-card{flex:0 0 280px;background:#f9fafb;border-radius:12px;padding:1.1rem 1rem;box-shadow:0 3px 10px rgba(0,0,0,.06)}
.testi-name{font-size:1rem;font-weight:600;margin:0 0 .35rem}
.testi-rating{color:#f59e0b;font-size:.85rem;margin-bottom:.5rem}
.testi-message{font-size:.85rem;color:#4b5563;line-height:1.4}
@media (max-width:640px){.hero h1{font-size:1.9rem}.stats-grid{grid-template-columns:repeat(auto-fit,minmax(140px,1fr))}}
</style>
@endpush

@section('content')
<section class="hero">
    <h1>Ketenangan & Perencanaan Terorganisir</h1>
    <p>Kami memadukan empati layanan pemakaman Palembang dengan efisiensi sistem manajemen modern. Fokus pada keluarga, kami urus logistik.</p>
    <a href="/consultation" class="cta-button">Jadwalkan Konsultasi</a>
</section>

<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number">500+</div><div class="stat-label">KELUARGA</div></div>
        <div class="stat-card"><div class="stat-number">98%</div><div class="stat-label">KEPUASAN</div></div>
        <div class="stat-card"><div class="stat-number">15</div><div class="stat-label">TAHUN</div></div>
        <div class="stat-card"><div class="stat-number">24</div><div class="stat-label">JAM SIAGA</div></div>
    </div>
</section>

@if(isset($homeTestimonials) && $homeTestimonials->count())
<section class="testi-section">
    <div class="testi-header">
        <div>
            <h2 class="testi-title">Testimoni Keluarga</h2>
            <div class="testi-sub">Pengalaman mereka bersama Lamtama</div>
        </div>
        <a href="/testimonials" class="cta-button" style="background:#4f46e5;color:#fff">Lihat Semua</a>
    </div>
    <div class="testi-wrapper">
        <div class="testi-track" id="testiTrack">
            @foreach($homeTestimonials as $t)
            <article class="testi-card">
                <h3 class="testi-name">{{ $t->customer_name ?? 'Pelanggan' }}</h3>
                <div class="testi-rating" aria-label="Rating {{ $t->rating }} dari 5">
                    @for($i=1;$i<=5;$i++)
                        {!! $i <= (int)($t->rating ?? 0) ? '&#9733;' : '<span style="color:#d1d5db">&#9733;</span>' !!}
                    @endfor
                </div>
                <p class="testi-message">{{ Str::limit($t->message ?? '', 160) }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<div style="text-align:center;padding:2rem 0;color:#6b7280;font-size:.85rem">&copy; 2025 Lamtama Funeral Service</div>
@endsection