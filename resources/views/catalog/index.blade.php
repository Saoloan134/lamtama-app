<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Layanan - Lamtama Funeral Service</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/advanced-effects.css') }}">
</head>
<body>
    <x-navbar />
    
    <section class="catalog-hero">
        <div class="container">
            <h1>Katalog Layanan Pemakaman</h1>
            <p>Paket layanan pemakaman yang komprehensif dan transparan, disesuaikan dengan kebutuhan dan anggaran keluarga Anda.</p>
        </div>
    </section>

    <section class="catalog-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0" style="color:#284240; font-weight:700;">Paket Pemakaman</h2>
                <a href="{{ route('catalog.pdf') }}" class="btn btn-outline-dark" target="_blank" rel="noopener">
                    Download Katalog (PDF)
                </a>
            </div>
            <div class="packages-grid">
                @foreach($packages as $pkg)
                    <div class="package-card {{ $pkg->price === null ? 'featured' : '' }}">
                        <div class="package-header">
                            <h2 class="package-name">{{ $pkg->name }}</h2>
                            <div class="package-price">
                                @if($pkg->price)
                                    Rp {{ number_format($pkg->price, 0, ',', '.') }}
                                    <span>/ paket</span>
                                @else
                                    Custom
                                @endif
                            </div>
                        </div>
                        @php
                            $raw = (string) ($pkg->description ?? '');
                            // Normalize newlines then split into lines
                            $normalized = str_replace(["\r\n", "\r"], "\n", $raw);
                            $lines = array_map('trim', explode("\n", $normalized));
                            // Trim common bullet prefixes (•, U+2022, -, – U+2013, — U+2014) at start of line
                            $features = collect($lines)
                                ->map(function ($l) {
                                    return preg_replace('/^\s*([•\x{2022}\-\x{2013}\x{2014}]+)\s*/u', '', $l);
                                })
                                ->map(fn($l) => trim($l))
                                ->filter(fn($l) => $l !== '')
                                ->take(8);
                        @endphp
                        @if($features->isNotEmpty())
                            <ul class="package-features">
                                @foreach($features as $f)
                                    <li>{{ $f }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="package-description">{{ \Illuminate\Support\Str::limit($pkg->description, 200) }}</p>
                        @endif
                        <a href="{{ route('catalog.show', $pkg->id) }}" class="btn-catalog">Pilih Paket</a>
                    </div>
                @endforeach
            </div>

            @isset($coffins)
            <hr class="my-5" />
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0" style="color:#284240; font-weight:700;">Peti Jenazah</h2>
            </div>
            <div class="packages-grid">
                @forelse($coffins as $coffin)
                    <div class="package-card">
                        <div class="package-header">
                            <h3 class="package-name">{{ $coffin->name }}</h3>
                            <div class="package-price">
                                @if(!is_null($coffin->price))
                                    Rp {{ number_format($coffin->price, 0, ',', '.') }}
                                @else
                                    Hubungi Kami
                                @endif
                            </div>
                        </div>
                        <p class="package-description">{{ \Illuminate\Support\Str::limit($coffin->description, 180) }}</p>
                        <a href="{{ route('catalog.coffin.show', $coffin->id) }}" class="btn-catalog">Lihat Detail & Pesan</a>
                    </div>
                @empty
                    <p>Tidak ada data peti tersedia saat ini.</p>
                @endforelse
            </div>
            @endisset

            <!-- Additional Services -->
            <div class="additional-services">
                <h2>Layanan Tambahan</h2>
                <div class="services-grid">
                    <div class="service-item">
                        <div class="service-icon">🚑</div>
                        <h3>Layanan Ambulans</h3>
                        <p>Ambulans modern 24/7 untuk transportasi jenazah dalam dan luar kota.</p>
                    </div>
                    <div class="service-item">
                        <div class="service-icon">📋</div>
                        <h3>Administrasi Lengkap</h3>
                        <p>Pengurusan semua dokumen pemakaman dan perizinan secara digital.</p>
                    </div>
                    <div class="service-item">
                        <div class="service-icon">💐</div>
                        <h3>Dekorasi & Bunga</h3>
                        <p>Rangkaian bunga dan dekorasi sesuai tema dan preferensi keluarga.</p>
                    </div>
                    <div class="service-item">
                        <div class="service-icon">🍽️</div>
                        <h3>Katering</h3>
                        <p>Menu katering lengkap untuk tamu dengan berbagai pilihan paket.</p>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: #f0f9ff; border-radius: 12px;">
                <h3 style="color: #284240; margin-bottom: 1rem;">Butuh Bantuan Memilih Paket?</h3>
                <p style="color: #6b7280; margin-bottom: 1.5rem;">Tim konsultan kami siap membantu Anda menemukan solusi terbaik.</p>
                <a href="/consultation" class="btn-catalog" style="max-width: 300px; margin: 0 auto; display: block;">Jadwalkan Konsultasi Gratis</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Lamtama Funeral Service. Dignified & Seamless Care.</p>
            <p>
                <a href="#">Kebijakan Privasi</a> | 
                <a href="#">Syarat & Ketentuan</a> | 
                <a href="/login">Staff Portal</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Animation Scripts -->
    <script src="{{ asset('js/advanced-particles.js') }}"></script>
    <script>
        // Initialize animations on catalog page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particle system for hero section
            const heroSection = document.querySelector('.catalog-hero');
            if (heroSection && typeof AdvancedParticles !== 'undefined') {
                const particles = new AdvancedParticles(heroSection, {
                    count: 15,
                    speed: 0.3,
                    maxDistance: 150
                });
                particles.start();
            }

            // Add scroll animations to cards
            const cards = document.querySelectorAll('.package-card, .service-item');
            cards.forEach((card, index) => {
                card.setAttribute('data-scroll-animate', 'true');
                card.style.animationDelay = (index * 0.1) + 's';
            });

            // Add glow effect on hover
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 0 20px rgba(40, 66, 64, 0.3), inset 0 0 20px rgba(255, 255, 255, 0.1)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.boxShadow = '';
                });
            });

            // Counter animation for pricing
            const priceElements = document.querySelectorAll('.package-price');
            priceElements.forEach(el => {
                el.setAttribute('data-counter', 'true');
            });

            // Initialize scroll spy for smooth section reveal
            if (typeof ScrollSpy !== 'undefined') {
                new ScrollSpy(document.body);
            }
        });

        // Morph shapes on hover
        document.querySelectorAll('.service-item').forEach(item => {
            item.setAttribute('data-morph-shape', 'true');
        });
    </script>
</body>
</html>
