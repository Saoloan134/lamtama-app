@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Progress Bar -->
    <div class="row mb-5">
        <div class="col-md-8 offset-md-2">
            <div class="progress" style="height: 25px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100">
                    Langkah 2/5
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Upload Dokumen</h2>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('order.step2.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        
                        <p class="text-muted mb-4">Silakan upload dokumen yang diperlukan untuk proses verifikasi. File dapat berupa PDF, JPG, atau PNG dengan ukuran maksimal 5MB.</p>
                        
                        <div id="document-container">
                            <div class="document-group mb-4 p-3" style="background: #f8f9fa; border-radius: 8px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label"><strong>Tipe Dokumen</strong></label>
                                        <select name="document_types[]" class="form-select" required>
                                            <option value="">-- Pilih Tipe --</option>
                                            <option value="akta_kematian">Akta Kematian</option>
                                            <option value="ktp">KTP Pewaris/Keluarga</option>
                                            <option value="surat_kuasa">Surat Kuasa</option>
                                            <option value="surat_keterangan">Surat Keterangan</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><strong>File</strong></label>
                                        <input type="file" name="documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-outline-secondary btn-sm mb-4" onclick="addDocumentField()">
                            + Tambah Dokumen Lain
                        </button>
                        
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                Lanjut ke Langkah 3 →
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function addDocumentField() {
    const container = document.getElementById('document-container');
    const html = `
        <div class="document-group mb-4 p-3" style="background: #f8f9fa; border-radius: 8px;">
            <div class="row">
                <div class="col-md-5">
                    <label class="form-label"><strong>Tipe Dokumen</strong></label>
                    <select name="document_types[]" class="form-select" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="akta_kematian">Akta Kematian</option>
                        <option value="ktp">KTP Pewaris/Keluarga</option>
                        <option value="surat_kuasa">Surat Kuasa</option>
                        <option value="surat_keterangan">Surat Keterangan</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label"><strong>File</strong></label>
                    <input type="file" name="documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="this.parentElement.parentElement.parentElement.remove();">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}
</script>
@endsection
