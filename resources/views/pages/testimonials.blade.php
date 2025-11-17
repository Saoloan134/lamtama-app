<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Testimonials - Lamtama Funeral Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/app.css')
  <link rel="stylesheet" href="{{ asset('css/testimonials.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
    
</head>
<body>
<x-navbar />

<div class="container py-5">
  <div class="row g-4">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Apa kata mereka</h1>
      </div>
    </div>

    <!-- Approved Testimonials List -->
  <div class="col-12">
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($testimonials->count() === 0)
        <div class="card shadow-sm">
          <div class="card-body text-center text-muted py-5">
            Belum ada testimoni yang ditampilkan.
          </div>
        </div>
      @else
        <div class="vstack gap-3">
          @foreach ($testimonials as $t)
            <div class="card testimonial-card shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <strong class="me-3">{{ $t->customer_name ?? 'Pelanggan' }}</strong>
                  <div class="rating" aria-label="Rating {{ $t->rating }} dari 5">
                    @for ($i = 1; $i <= 5; $i++)
                      <i class="bi {{ $i <= (int) $t->rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                    @endfor
                  </div>
                </div>
                <p class="mb-0 text-secondary">{{ $t->message }}</p>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-3">
          {{ $testimonials->links() }}
        </div>
      @endif
    </div>

    <!-- Submission form removed intentionally -->
  </div>
</div>
  </div>
</div>

<footer class="footer py-4 bg-light mt-5">
  <div class="container text-center small text-muted">
    &copy; 2025 Lamtama Funeral Service. Dignified & Seamless Care.
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
