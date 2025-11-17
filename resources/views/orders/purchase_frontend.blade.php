@extends('layouts.app')

@section('title', 'Pembelian Paket')

@section('content')
<div class="page">
    <h1>Pemesanan (Frontend only)</h1>

    <p>Anda sedang memesan paket: <strong>{{ $package->name }}</strong></p>
    <p>Harga: <strong>{{ $package->price ? 'Rp ' . number_format($package->price,0,',','.') : 'Custom' }}</strong></p>

    <form id="purchaseForm">
        <input type="hidden" id="package_id" value="{{ $package->id }}">
        <div style="margin-bottom:12px;">
            <label for="buyer_name">Nama Lengkap</label><br>
            <input id="buyer_name" type="text" placeholder="Nama Anda" style="width:100%; padding:8px;" required>
        </div>

        <div style="margin-bottom:12px;">
            <label for="buyer_email">Email</label><br>
            <input id="buyer_email" type="email" placeholder="email@contoh.com" style="width:100%; padding:8px;" required>
        </div>

        <div style="margin-bottom:12px;">
            <label for="buyer_phone">Telepon</label><br>
            <input id="buyer_phone" type="text" placeholder="08xxxxxxxxxx" style="width:100%; padding:8px;" required>
        </div>

        <div style="margin-bottom:12px;">
            <label for="scheduled_at">Tanggal Pelaksanaan</label><br>
            <input id="scheduled_at" type="date" style="padding:8px;" required>
        </div>

        <div style="margin-bottom:12px;">
            <label for="notes">Catatan (opsional)</label><br>
            <textarea id="notes" rows="4" style="width:100%; padding:8px;" placeholder="Mis. kebutuhan khusus atau alamat"></textarea>
        </div>

        <div>
            <button id="btnSubmit" type="button" class="btn btn-primary">Simpan (local)</button>
            <button id="btnClear" type="button" class="btn btn-secondary" style="margin-left:8px;">Bersihkan</button>
        </div>
    </form>

    <div id="result" style="margin-top:18px; display:none; padding:12px; border-radius:8px; background:#f0f9ff;">
        <strong>Pesanan tersimpan secara lokal.</strong>
        <p id="resultText"></p>
        <p>Catatan: ini adalah simulasi frontend-only. Data tidak dikirim ke server.</p>
    </div>
</div>

@push('scripts')
<script>
    (function(){
        const form = document.getElementById('purchaseForm');
        const btn = document.getElementById('btnSubmit');
        const btnClear = document.getElementById('btnClear');
        const result = document.getElementById('result');
        const resultText = document.getElementById('resultText');

        function generateOrderId() {
            // simple random id for front-end demo
            return 'P-' + Date.now().toString().slice(-6) + '-' + Math.floor(Math.random()*900+100);
        }

        btn.addEventListener('click', function(){
            const packageId = document.getElementById('package_id').value;
            const name = document.getElementById('buyer_name').value.trim();
            const email = document.getElementById('buyer_email').value.trim();
            const phone = document.getElementById('buyer_phone').value.trim();
            const scheduled_at = document.getElementById('scheduled_at').value;
            const notes = document.getElementById('notes').value.trim();

            if(!name || !email || !phone || !scheduled_at) {
                alert('Mohon isi semua field yang wajib.');
                return;
            }

            const order = {
                id: generateOrderId(),
                package_id: packageId,
                name, email, phone, scheduled_at, notes,
                created_at: new Date().toISOString()
            };

            // save to localStorage under 'localOrders'
            let local = [];
            try{ local = JSON.parse(localStorage.getItem('localOrders') || '[]'); } catch(e){ local = []; }
            local.push(order);
            localStorage.setItem('localOrders', JSON.stringify(local));

            resultText.innerText = 'ID Pemesanan: ' + order.id + '\nNama: ' + order.name + '\nTanggal: ' + order.scheduled_at;
            result.style.display = 'block';

            // scroll to result
            result.scrollIntoView({behavior:'smooth'});
        });

        btnClear.addEventListener('click', function(){
            if(confirm('Hapus semua pesanan lokal yang tersimpan?')){
                localStorage.removeItem('localOrders');
                alert('Pesanan lokal dihapus.');
                result.style.display = 'none';
            }
        });
    })();
</script>
@endpush

@endsection
