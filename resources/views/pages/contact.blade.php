<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Lamtama Funeral Service</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/advanced-effects.css') }}">
</head>
<body>
    <x-navbar />
    
    <section class="contact-hero">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Kami siap membantu Anda dengan penuh empati dan profesionalisme. Hubungi kami untuk informasi lebih lanjut atau konsultasi.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h2>Informasi Kontak</h2>
                    <div class="info-item">
                        <h3>Alamat</h3>
                        <p>Jl. Kapten A. Rivai No. 123<br>Palembang, Sumatera Selatan 30126</p>
                    </div>
                    <div class="info-item">
                        <h3>Telepon</h3>
                        <p>+62 711 123 4567<br>+62 812 3456 7890 (24/7)</p>
                    </div>
                    <div class="info-item">
                        <h3>Email</h3>
                        <p>info@lamtama.co.id<br>support@lamtama.co.id</p>
                    </div>
                    <div class="info-item">
                        <h3>Jam Operasional</h3>
                        <p>Senin - Jumat: 08.00 - 17.00 WIB<br>Sabtu: 08.00 - 14.00 WIB<br>Minggu & Tanggal Merah: Tutup<br><em>(Layanan darurat 24/7)</em></p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <h2>Kirim Pesan</h2>
                    
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap *</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                            @error('name')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            @error('email')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+62 812 3456 7890">
                            @error('phone')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek *</label>
                            <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" required>
                            @error('subject')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan *</label>
                            <textarea id="message" name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-submit">Kirim Pesan</button>
                    </form>
                </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particles on hero
            const heroSection = document.querySelector('.contact-hero');
            if (heroSection && typeof AdvancedParticles !== 'undefined') {
                const particles = new AdvancedParticles(heroSection, {
                    count: 12,
                    speed: 0.2,
                    maxDistance: 120
                });
                particles.start();
            }

            // Contact info items animation
            const infoItems = document.querySelectorAll('.info-item');
            infoItems.forEach((item, index) => {
                item.style.animation = 'slideInLeft 0.6s ease-out both';
                item.style.animationDelay = (index * 0.1) + 's';
            });

            // Add icon hover effect to info items
            infoItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(10px)';
                    this.style.boxShadow = '0 4px 16px rgba(40, 66, 64, 0.1)';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                    this.style.boxShadow = '';
                });
            });

            // Form elements animation
            const formElements = document.querySelectorAll('.form-control, textarea');
            formElements.forEach((el, index) => {
                el.style.animation = 'formElementFadeIn 0.6s ease-out both';
                el.style.animationDelay = (0.3 + index * 0.08) + 's';
            });

            // Form input focus effect
            formElements.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#284240';
                    this.style.boxShadow = '0 0 0 0.2rem rgba(40, 66, 64, 0.25)';
                });
            });

            // Submit button animation
            const submitBtn = document.querySelector('.btn-submit');
            if (submitBtn) {
                submitBtn.style.animation = 'bounceIn 0.8s ease-out 0.8s both';
                
                submitBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.05)';
                    this.style.boxShadow = '0 12px 24px rgba(40, 66, 64, 0.3)';
                });
                submitBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            }

            // Contact form wrapper animation
            const formWrapper = document.querySelector('.contact-form-wrapper');
            if (formWrapper) {
                formWrapper.style.animation = 'slideInRight 0.8s ease-out 0.1s both';
            }
        });
    </script>
</body>
</html>
