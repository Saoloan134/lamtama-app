<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lamtama Funeral Service')</title>
    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body>
    <x-navbar />

    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer start -->
    <footer class="footer">
        <div class="container">
            <div class="footer-tagline">
                <p>🕊️ Layanan pemakaman bermartabat dengan dukungan teknologi modern untuk memudahkan keluarga di saat sulit.</p>
            </div>

            <div class="footer-content">
                <div class="footer-column">
                    <ul>
                        <li><a href="/catalog">Paket Layanan</a></li>
                        <li><a href="/consultation">Konsultasi</a></li>
                        <li><a href="/testimonials">Testimonial</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <ul>
                        <li><a href="/about">Tentang Kami</a></li>
                        <li><a href="/contact">Hubungi Kami</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-divider"></div>

            <div class="footer-info">
                <p><strong>Jl. Sultan Mahmud Badaruddin II No. 2907 RT 36/11</strong></p>
                <p>Kel. Sukodadi, Kec. Sukarami KM.11 Palembang 30154</p>
                <p style="margin-top: 1rem;">Telepon: (0851) 565-3908 | (0812) 786-4100</p>
                <p>Email: showroompetijenazahlamtama@yahoo.com</p>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 Lamtama Funeral Service. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <!-- Footer end -->

    @stack('scripts')
</body>
</html>