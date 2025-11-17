<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwalkan Konsultasi - Lamtama Funeral Service</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/consultation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/advanced-effects.css') }}">
</head>
<body>
    <x-navbar />
    
    <section class="consultation-hero">
        <div class="container">
            <h1>Jadwalkan Konsultasi Rahasia</h1>
            <p>Kami memahami betapa pentingnya momen ini bagi Anda dan keluarga. Tim konsultan kami siap memberikan panduan penuh empati dan profesional untuk merencanakan layanan pemakaman yang bermartabat.</p>
        </div>
    </section>

    <section class="consultation-section">
        <div class="container">
            <div class="consultation-container">
                <div class="consultation-form">
                    <h2>Form Permintaan Konsultasi</h2>
                    <p class="subtitle">Isi formulir di bawah ini dan tim kami akan menghubungi Anda dalam 24 jam.</p>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="info-box">
                        <h3>Yang Akan Kami Diskusikan:</h3>
                        <ul>
                            <li>Pilihan paket layanan yang sesuai dengan kebutuhan dan anggaran</li>
                            <li>Prosedur administrasi dan dokumentasi</li>
                            <li>Koordinasi logistik (transportasi, venue, katering)</li>
                            <li>Jadwal dan timeline pelaksanaan</li>
                            <li>Transparansi biaya dan metode pembayaran</li>
                        </ul>
                    </div>

                    <form action="{{ route('consultation.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap *</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name')
                                    <p class="error-message">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                @error('email')
                                    <p class="error-message">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Nomor Telepon *</label>
                                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+62 812 3456 7890" required>
                                @error('phone')
                                    <p class="error-message">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="preferred_date" class="form-label">Tanggal Konsultasi yang Diinginkan</label>
                                <input type="date" id="preferred_date" name="preferred_date" class="form-control" value="{{ old('preferred_date') }}">
                                @error('preferred_date')
                                    <p class="error-message">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Topik Konsultasi *</label>
                            <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="Contoh: Paket Pemakaman Komprehensif" required>
                            @error('subject')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="details" class="form-label">Detail Kebutuhan atau Pertanyaan *</label>
                            <textarea id="details" name="details" class="form-control" rows="5" required placeholder="Ceritakan kebutuhan Anda atau pertanyaan yang ingin didiskusikan...">{{ old('details') }}</textarea>
                            @error('details')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-submit">Kirim Permintaan Konsultasi</button>
                        <p style="text-align: center; margin-top: 1rem; color: #6b7280; font-size: 0.9rem;">
                            Semua informasi Anda dijaga kerahasiaannya.
                        </p>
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

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Animation Scripts -->
    <script src="{{ asset('js/advanced-particles.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize particles on hero
            const heroSection = document.querySelector('.consultation-hero');
            if (heroSection && typeof AdvancedParticles !== 'undefined') {
                const particles = new AdvancedParticles(heroSection, {
                    count: 12,
                    speed: 0.2,
                    maxDistance: 120
                });
                particles.start();
            }

            // Add animation to form elements
            const formElements = document.querySelectorAll('.form-group, .form-control, textarea, select');
            formElements.forEach((el, index) => {
                el.style.animation = 'formElementFadeIn 0.6s ease-out both';
                el.style.animationDelay = (index * 0.1) + 's';
            });

            // Form focus animation
            document.querySelectorAll('.form-control, textarea, select').forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.transform = 'scale(1.02)';
                    this.style.boxShadow = '0 0 15px rgba(40, 66, 64, 0.3)';
                });
                input.addEventListener('blur', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = '';
                });
            });

            // Info box animation
            const infoBox = document.querySelector('.info-box');
            if (infoBox) {
                infoBox.style.animation = 'slideInLeft 0.8s ease-out 0.2s both';
            }

            // List items animation
            document.querySelectorAll('.info-box ul li').forEach((li, index) => {
                li.style.animation = 'listItemSlideIn 0.5s ease-out both';
                li.style.animationDelay = (0.3 + index * 0.1) + 's';
            });

            // Button hover animation
            const submitBtn = document.querySelector('.btn-submit');
            if (submitBtn) {
                submitBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.02)';
                    this.style.boxShadow = '0 8px 24px rgba(40, 66, 64, 0.3)';
                });
                submitBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            }
        });
    </script>
</body>
</html>
