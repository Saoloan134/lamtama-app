<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Diterima - Lamtama Funeral Service</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/page-enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/advanced-effects.css') }}">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .submitted-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            margin-top: 2rem;
        }

        .submitted-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 3rem;
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: slideInUp 0.8s ease-out;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
            animation: scaleIn 0.6s ease-out;
        }

        .success-icon svg {
            width: 50px;
            height: 50px;
            color: white;
            stroke-width: 2;
        }

        .submitted-card h1 {
            color: #1f2937;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .submitted-card p {
            color: #6b7280;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .submission-details {
            background: #f9fafb;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
            border-left: 4px solid #10b981;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #6b7280;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .detail-value {
            color: #1f2937;
            font-weight: 500;
            text-align: right;
            word-break: break-word;
        }

        .next-steps {
            background: #ecfdf5;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }

        .next-steps h3 {
            color: #059669;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .next-steps ol {
            margin: 0;
            padding-left: 1.5rem;
            color: #047857;
        }

        .next-steps li {
            margin-bottom: 0.75rem;
            line-height: 1.6;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
            color: white;
        }

        .btn-secondary {
            background: white;
            border: 2px solid #10b981;
            color: #10b981;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: #ecfdf5;
            transform: translateY(-2px);
            color: #10b981;
        }

        .footer {
            background: rgba(31, 41, 55, 0.95);
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: auto;
        }

        .footer p {
            margin: 0.5rem 0;
        }

        .footer a {
            color: #10b981;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #059669;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 768px) {
            .submitted-card {
                padding: 2rem 1.5rem;
            }

            .submitted-card h1 {
                font-size: 1.8rem;
            }

            .success-icon {
                width: 70px;
                height: 70px;
            }

            .success-icon svg {
                width: 45px;
                height: 45px;
            }

            .detail-row {
                flex-direction: column;
            }

            .detail-value {
                text-align: left;
                margin-top: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-primary, .btn-secondary {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <x-navbar />

    <div class="submitted-container">
        <div class="submitted-card">
            <div class="success-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h1>Konsultasi Diterima!</h1>
            <p>Terima kasih telah menghubungi kami. Permintaan konsultasi Anda telah berhasil diterima dan akan diproses oleh tim kami.</p>

            <div class="submission-details">
                @if($consultation)
                    <div class="detail-row">
                        <span class="detail-label">👤 Nama</span>
                        <span class="detail-value">{{ $consultation->customer->name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">📧 Email</span>
                        <span class="detail-value">{{ $consultation->customer->email }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">📱 Nomor Telepon</span>
                        <span class="detail-value">{{ $consultation->customer->phone }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">📋 Topik</span>
                        <span class="detail-value">{{ $consultation->subject }}</span>
                    </div>
                    @if($consultation->preferred_date)
                    <div class="detail-row">
                        <span class="detail-label">📅 Tanggal yang Diinginkan</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($consultation->preferred_date)->format('d M Y') }}</span>
                    </div>
                    @endif
                @else
                    <div class="detail-row">
                        <span class="detail-label">📧 Email</span>
                        <span class="detail-value">{{ $email }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">📱 Nomor Telepon</span>
                        <span class="detail-value">{{ $phone }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">📋 Topik</span>
                        <span class="detail-value">{{ $subject }}</span>
                    </div>
                    @if($preferredDate)
                    <div class="detail-row">
                        <span class="detail-label">📅 Tanggal yang Diinginkan</span>
                        <span class="detail-value">{{ \Carbon\Carbon::parse($preferredDate)->format('d M Y') }}</span>
                    </div>
                    @endif
                @endif
            </div>

            <div class="next-steps">
                <h3>📌 Langkah Selanjutnya</h3>
                <ol>
                    <li><strong>Verifikasi Data:</strong> Tim kami akan memeriksa data dan kebutuhan Anda yang telah dikirimkan.</li>
                    <li><strong>Konfirmasi Jadwal:</strong> Kami akan menghubungi Anda melalui email atau telepon untuk mengkonfirmasi jadwal konsultasi terbaik.</li>
                    <li><strong>Pelaksanaan Konsultasi:</strong> Konsultasi dapat dilakukan secara online atau tatap muka sesuai kebutuhan Anda.</li>
                    <li><strong>Diskusi Solusi:</strong> Mari bersama-sama merencanakan layanan pemakaman yang terbaik untuk keluarga Anda.</li>
                </ol>
            </div>

            <p style="color: #4b5563; font-size: 0.95rem; margin-bottom: 1.5rem;">
                <strong>Estimasi waktu respons:</strong> Kami biasanya merespons dalam 24 jam pada hari kerja.
            </p>

            <div class="action-buttons">
                <a href="{{ route('home') }}" class="btn-primary">Kembali ke Beranda</a>
                <a href="{{ route('catalog') }}" class="btn-secondary">Lihat Paket Layanan</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Lamtama Funeral Service. Dignified & Seamless Care.</p>
        <p>
            <a href="#">Kebijakan Privasi</a> | 
            <a href="#">Syarat & Ketentuan</a> | 
            <a href="/login">Staff Portal</a>
        </p>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
