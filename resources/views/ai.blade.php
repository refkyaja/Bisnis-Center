@extends('layouts.app')

@section('content')
<link href="{{ asset('assets/css/ai.css') }}" rel="stylesheet">

<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 85vh;">
    <div class="row h-100">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100 d-flex flex-column">
                <div class="card-header bg-dark text-white d-flex align-items-center justify-content-between py-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-robot text-warning fa-lg me-2"></i>
                        <h5 class="mb-0 text-white">AI Assistant — Bisnis Center</h5>
                    </div>
                    <span class="badge bg-warning text-dark">Gemini 1.5 Flash</span>
                </div>

                <div class="card-body overflow-auto flex-grow-1 p-3" id="chatContainer" style="max-height: 500px; min-height: 400px; background: #ffffff;">
                    <div class="d-flex flex-row justify-content-start mb-3" id="welcomeMessage">
                        <div class="bg-light rounded p-3 text-dark border" style="max-width: 80%;">
                            <strong class="text-success d-block mb-1"><i class="fas fa-robot me-1"></i> Asisten AI Bisnis Center:</strong>
                            Halo! Ada yang bisa saya bantu untuk kebutuhan peralatan sekolah Anda hari ini? Ketik saja kebutuhan Anda (contoh: "buku tulis dan pensil 2B").
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white border-top p-3">
                    <form id="formChatAi" class="d-flex gap-2">
                        <input type="text" id="inputPesanAi" class="form-control py-2" placeholder="Tanyakan rekomendasi peralatan sekolah..." required>
                        <button type="submit" class="btn btn-warning px-4 font-weight-bold" id="btnKirimAi">
                            <i class="fas fa-paper-plane me-1"></i> Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 text-white"><i class="fas fa-magic me-2"></i> Rekomendasi Produk</h5>
                </div>
                <div class="card-body p-3 overflow-auto" id="panelRekomendasi" style="max-height: 580px;">
                    <div class="text-center text-muted py-5" id="placeholderRekomendasi">
                        <i class="fas fa-lightbulb fa-3x mb-3 text-warning"></i>
                        <p>Rekomendasi produk berdasarkan percakapan Anda akan muncul di sini.</p>
                    </div>

                    <div id="daftarKartuRekomendasi"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formChatAi = document.getElementById('formChatAi');
    const inputPesanAi = document.getElementById('inputPesanAi');
    const chatContainer = document.getElementById('chatContainer');
    const daftarKartuRekomendasi = document.getElementById('daftarKartuRekomendasi');
    const placeholderRekomendasi = document.getElementById('placeholderRekomendasi');

    formChatAi.addEventListener('submit', function (e) {
        e.preventDefault();
        const pesan = inputPesanAi.value.trim();
        if (!pesan) return;

        tambahBubbleUser(pesan);
        inputPesanAi.value = '';

        const typingId = tambahBubbleTyping();

        fetch("{{ route('ai.chat') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: pesan })
        })
        .then(response => response.json())
        .then(data => {
            hapusBubbleTyping(typingId);
            tambahBubbleAi(data.reply || 'Maaf, terjadi kesalahan.');

            if (data.recommended_products && data.recommended_products.length > 0) {
                tampilkanRekomendasi(data.recommended_products);
            }
        })
        .catch(err => {
            hapusBubbleTyping(typingId);
            tambahBubbleAi('Maaf, koneksi server terganggu. Silakan coba lagi.');
        });
    });

    function tambahBubbleUser(teks) {
        const div = document.createElement('div');
        div.className = 'd-flex flex-row justify-content-end mb-3';
        div.innerHTML = `
            <div class="bg-warning text-dark rounded p-3" style="max-width: 80%;">
                <strong class="d-block mb-1 text-end"><i class="fas fa-user me-1"></i> Anda:</strong>
                ${escapeHtml(teks)}
            </div>
        `;
        chatContainer.appendChild(div);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function tambahBubbleAi(teks) {
        const div = document.createElement('div');
        div.className = 'd-flex flex-row justify-content-start mb-3';
        div.innerHTML = `
            <div class="bg-light rounded p-3 text-dark border" style="max-width: 80%;">
                <strong class="text-success d-block mb-1"><i class="fas fa-robot me-1"></i> AI Bisnis Center:</strong>
                ${escapeHtml(teks)}
            </div>
        `;
        chatContainer.appendChild(div);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function tambahBubbleTyping() {
        const id = 'typing_' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.className = 'd-flex flex-row justify-content-start mb-3';
        div.innerHTML = `
            <div class="bg-light rounded p-3 text-muted border">
                <i class="fas fa-spinner fa-spin me-1"></i> AI Bisnis Center sedang berpikir...
            </div>
        `;
        chatContainer.appendChild(div);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        return id;
    }

    function hapusBubbleTyping(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function tampilkanRekomendasi(produks) {
        if (placeholderRekomendasi) placeholderRekomendasi.style.display = 'none';
        daftarKartuRekomendasi.innerHTML = '';

        produks.forEach((p, idx) => {
            const card = document.createElement('div');
            card.className = 'card mb-3 border shadow-sm';
            const isTop = idx === 0 ? '<span class="badge bg-danger position-absolute top-0 end-0 m-2">TOP REKOMENDASI</span>' : '';
            const fotoUrl = p.foto ? '/storage/' + p.foto : '{{ asset("assets/images/placeholder-alattulis.png") }}';
            const hargaFmt = new Intl.NumberFormat('id-ID').format(p.harga);

            card.innerHTML = `
                <div class="row g-0 position-relative">
                    ${isTop}
                    <div class="col-4">
                        <img src="${fotoUrl}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="${escapeHtml(p.nama)}">
                    </div>
                    <div class="col-8">
                        <div class="card-body p-2">
                            <h6 class="card-title fw-bold mb-1">${escapeHtml(p.nama)}</h6>
                            <span class="badge bg-secondary mb-1">${escapeHtml(p.kategori)}</span>
                            <div class="text-success fw-bold">Rp ${hargaFmt}</div>
                            <small class="text-muted">Stok: ${p.stok}</small>
                        </div>
                    </div>
                </div>
            `;
            daftarKartuRekomendasi.appendChild(card);
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }
});
</script>
@endsection
