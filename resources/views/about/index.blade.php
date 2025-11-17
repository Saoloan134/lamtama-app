<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Lamtama Funeral Service</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/advanced-effects.css') }}">
</head>
<body>
    <x-navbar />
    
    <section class="about-hero">
        <div class="container">
            <h1>Tentang Lamtama Funeral Service</h1>
            <p>Kami hadir untuk memberikan layanan pemakaman yang bermartabat dengan sentuhan teknologi modern. Memadukan tradisi, empati, dan profesionalisme untuk meringankan beban keluarga di saat yang paling sulit.</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="story-section">
                    <div class="story-text">
                        <h2>Cerita Kami</h2>
                        <p>
                            Lamtama Funeral Service didirikan dengan visi untuk menghadirkan layanan pemakaman yang lebih transparan, terorganisir, dan penuh empati di Palembang. Kami memahami bahwa kehilangan orang tercinta adalah momen yang sangat berat, dan beban administratif serta logistik seharusnya tidak menambah kesedihan keluarga.
                        </p>
                        <p>
                            Dengan pengalaman lebih dari 10 tahun melayani masyarakat Palembang dan sekitarnya, kami terus berinovasi dengan mengintegrasikan teknologi digital ke dalam layanan kami. Platform web kami memungkinkan keluarga untuk mengelola administrasi, memilih paket layanan, dan memantau proses dengan lebih mudah dan efisien.
                        </p>
                        <p>
                            Kami bangga telah melayani ribuan keluarga dengan standar tertinggi dalam profesionalisme dan kerahasiaan.
                        </p>
                    </div>
                    <div class="story-image">
                        🏢
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <h2>Nilai-Nilai Kami</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Empati & Kepedulian</h3>
                    <p>Kami memahami kesedihan keluarga dan memberikan dukungan penuh dengan empati dan hormat terhadap setiap tradisi dan keyakinan.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">⚡</div>
                    <h3>Efisiensi & Teknologi</h3>
                    <p>Menggunakan sistem manajemen digital untuk memastikan setiap detail terorganisir dengan sempurna dan tepat waktu.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💎</div>
                    <h3>Transparansi Penuh</h3>
                    <p>Tidak ada biaya tersembunyi. Semua informasi paket, harga, dan proses disampaikan dengan jelas dan terbuka.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🏆</div>
                    <h3>Profesionalisme</h3>
                    <p>Tim kami terlatih dan bersertifikat untuk memberikan layanan terbaik dengan standar internasional.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="container">
            <h2>Tim Profesional Kami</h2>
            <p class="subtitle">Didukung oleh tim yang berpengalaman dan berdedikasi</p>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-photo">👨‍💼</div>
                    <h3>Dr. Ahmad Sutanto</h3>
                    <p class="role">Founder & CEO</p>
                    <p>15+ tahun pengalaman dalam industri layanan pemakaman</p>
                </div>
                <div class="team-member">
                    <div class="team-photo">👩‍💼</div>
                    <h3>Siti Nurhaliza</h3>
                    <p class="role">Operations Director</p>
                    <p>Ahli dalam koordinasi logistik dan manajemen operasional</p>
                </div>
                <div class="team-member">
                    <div class="team-photo">👨‍💻</div>
                    <h3>Budi Santoso</h3>
                    <p class="role">Technology Manager</p>
                    <p>Spesialis sistem digital dan platform web</p>
                </div>
                <div class="team-member">
                    <div class="team-photo">👩‍⚕️</div>
                    <h3>Dr. Maya Indah</h3>
                    <p class="role">Customer Relations</p>
                    <p>Konsultan keluarga dengan pendekatan empatik</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Siap Membantu Anda</h2>
            <p>Tim kami tersedia 24/7 untuk memberikan dukungan dan konsultasi yang Anda butuhkan. Mari kita bantu Anda merencanakan layanan pemakaman yang bermartabat.</p>
            <a href="/consultation" class="btn-cta">Jadwalkan Konsultasi</a>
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
            const heroSection = document.querySelector('.about-hero');
            if (heroSection && typeof AdvancedParticles !== 'undefined') {
                const particles = new AdvancedParticles(heroSection, {
                    count: 15,
                    speed: 0.25,
                    maxDistance: 130
                });
                particles.start();
            }

            // Story section animation
            const storyText = document.querySelector('.story-text');
            if (storyText) {
                storyText.style.animation = 'slideInLeft 0.8s ease-out';
            }

            const storyImage = document.querySelector('.story-image');
            if (storyImage) {
                storyImage.style.animation = 'slideInRight 0.8s ease-out';
                storyImage.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1) rotate(-5deg)';
                });
                storyImage.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0)';
                });
            }

            // Value cards animation
            const valueCards = document.querySelectorAll('.value-card');
            valueCards.forEach((card, index) => {
                card.style.animation = 'cardSlideUp 0.6s ease-out both';
                card.style.animationDelay = (index * 0.1) + 's';
            });

            // Value card hover effect
            valueCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                    this.style.boxShadow = '0 12px 32px rgba(40, 66, 64, 0.2)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            });

            // Team members animation
            const teamMembers = document.querySelectorAll('.team-member');
            teamMembers.forEach((member, index) => {
                member.style.animation = 'cardSlideUp 0.6s ease-out both';
                member.style.animationDelay = (0.3 + index * 0.1) + 's';
            });

            // Team member photo rotation on hover
            document.querySelectorAll('.team-photo').forEach(photo => {
                photo.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.15) rotateY(10deg)';
                });
                photo.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotateY(0)';
                });
            });

            // CTA section animation
            const ctaSection = document.querySelector('.cta-section');
            if (ctaSection) {
                ctaSection.style.animation = 'sectionFadeIn 0.8s ease-out 0.5s both';
            }

            // CTA button animation
            const ctaBtn = document.querySelector('.btn-cta');
            if (ctaBtn) {
                ctaBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px) scale(1.05)';
                    this.style.boxShadow = '0 12px 28px rgba(40, 66, 64, 0.3)';
                });
                ctaBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            }

            // Paragraph animation
            const paragraphs = document.querySelectorAll('.story-text p, .values-section > p');
            paragraphs.forEach((p, index) => {
                p.style.animation = 'textFadeIn 0.6s ease-out both';
                p.style.animationDelay = (0.1 + index * 0.1) + 's';
            });

            // Icon animations
            document.querySelectorAll('.value-icon, .team-photo').forEach(icon => {
                icon.style.fontSize = '3rem';
                icon.style.transition = 'all 0.3s ease';
            });
        });
    </script>
</body>
</html>
