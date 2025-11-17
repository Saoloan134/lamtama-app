<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beri Testimoni - Lamtama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
<x-navbar />

<div class="container py-5" style="max-width: 760px;">
  <div class="card shadow-sm">
    <div class="card-body p-4">
      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif
      <h1 class="h4 mb-3">Beri Testimoni</h1>
      <p class="text-muted mb-4">Untuk: <strong>{{ $invite->customer->name }}</strong></p>

      <form method="POST" action="{{ route('testimonial.invite.submit', $invite->token) }}" class="vstack gap-3">
        @csrf
        <div>
          <label class="form-label">Rating</label>
          <select name="rating" class="form-select @error('rating') is-invalid @enderror" required>
            <option value="" hidden>Pilih rating</option>
            @for ($i=5; $i>=1; $i--)
              <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
          </select>
          @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
          <label class="form-label">Testimoni</label>
          <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Ceritakan pengalaman Anda" required>{{ old('message') }}</textarea>
          @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
          <button class="btn btn-primary w-100" type="submit">Kirim</button>
          <small class="text-muted d-block mt-2">Terima Kasih Telah Mengirim Testimoni Untuk Kami</small>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
