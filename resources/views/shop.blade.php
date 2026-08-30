@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Katalog Belanja</h1>
                    <p class="mb-4">Temukan berbagai koleksi perlengkapan sekolah berkualitas terlengkap di Bisnis Center.</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap" style="display:flex; justify-content:flex-end;">
                    <img src="{{ asset('assets/images/shop-cart.svg') }}" class="img-fluid" alt="Shop" style="max-width: 80%;">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section product-section before-footer-section">
    <div class="container">

        <div class="shop-filter-bar mb-5">
            <div class="row g-3 align-items-center justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <form action="{{ route('shop') }}" method="GET" class="input-group search-box-wrap">
                        <input type="text" name="search" value="{{ request('search') }}" id="inputCari" class="form-control search-input" placeholder="Cari nama produk...">
                        @if(request('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif
                        <button class="btn btn-primary search-btn" type="submit" id="tombolCari">
                            <i class="fa fa-search me-1"></i> Cari
                        </button>
                    </form>
                </div>
                <div class="col-12 text-center mt-3">
                    <div class="kategori-pills justify-content-center" id="wadahKategori">
                        <a href="{{ route('shop', array_merge(request()->except('kategori'))) }}" class="btn-kategori {{ !request('kategori') ? 'active' : '' }}">Semua</a>
                        @foreach($kategoriList as $kat)
                            <a href="{{ route('shop', array_merge(request()->except('kategori'), ['kategori' => $kat])) }}" class="btn-kategori {{ request('kategori') == $kat ? 'active' : '' }}">{{ $kat }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="wadahProduk">
            @forelse($produks as $produk)
                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <div class="product-item product-item-peek">
                        <div class="product-img-wrap">
                            <img src="{{ $produk->foto ? Storage::url($produk->foto) : asset('assets/images/placeholder-alattulis.png') }}" class="img-fluid product-thumbnail" alt="{{ $produk->nama }}">
                            <!-- Icon i -->
                            <button class="btn-info-peek" data-nama="{{ $produk->nama }}" data-stok="{{ $produk->stok }}" data-harga="Rp {{ number_format($produk->harga, 0, ',', '.') }}" data-kategori="{{ $produk->kategori }}">
                                <i class="fas fa-info"></i>
                            </button>
                        </div>
                        <h3 class="product-title">{{ $produk->nama }}</h3>
                        <strong class="product-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" id="pesanKosong">
                    <h4 class="text-muted">Produk tidak ditemukan</h4>
                    <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                </div>
            @endforelse
        </div>

        <!-- Overlay peek stok -->
        <div id="peekOverlay" class="peek-overlay" onclick="closePeek()">
            <div class="peek-card" onclick="event.stopPropagation()">
                <div class="peek-img-wrap">
                    <img id="peekImg" src="" alt="">
                    <div class="peek-img-blur"></div>
                </div>
                <div class="peek-info">
                    <h5 id="peekNama"></h5>
                    <p class="peek-kategori" id="peekKategori"></p>
                    <p class="peek-harga" id="peekHarga"></p>
                    <div class="peek-stok-wrap">
                        <span class="peek-stok-label">Stok tersedia</span>
                        <span class="peek-stok-value" id="peekStok"></span>
                    </div>
                </div>
                <button class="peek-close" onclick="closePeek()"><i class="fas fa-times"></i></button>
            </div>
        </div>

    </div>
</div>

<button id="btnToggleAiSidebar" class="btn-floating-ai shadow-lg" title="Tanya Asisten AI BC">
    <i class="fas fa-robot fa-lg"></i>
</button>

<div id="aiSidebarBackdrop" class="ai-sidebar-backdrop"></div>

<div id="aiSidebar" class="ai-sidebar-popup">
    <div class="ai-sidebar-header">
        <div class="d-flex align-items-center gap-2">
            <div class="ai-header-icon-box">
                <i class="fas fa-robot text-white"></i>
            </div>
            <div>
                <h6 class="fw-bold text-white mb-0">Asisten BC</h6>
                <small class="text-white-50" style="font-size: 0.72rem;">Rekomendasi Peralatan Sekolah AI</small>
            </div>
        </div>
        <button type="button" id="btnCloseAiSidebar" class="btn-close btn-close-white" aria-label="Close"></button>
    </div>

    <div id="aiChatArea" class="ai-sidebar-body">
    </div>

    <button id="btnBukaRekomendasi" class="btn-rekomendasi-floating d-none shadow">
        <i class="fas fa-shopping-bag me-1"></i> Rekomendasi (<span id="jumlahRekomendasiTeks">0</span>)
    </button>

    <div class="ai-sidebar-footer">
        <form id="formChatAi" class="d-flex gap-2 m-0">
            <input type="text" id="inputPesanAi" class="form-control form-control-sm" placeholder="Ketik kebutuhan sekolah Anda..." style="height: 38px; font-size: 0.85rem; border-radius: 8px;" required>
            <button type="submit" id="btnKirimAi" class="btn text-white px-3 d-inline-flex align-items-center justify-content-center" style="background-color: #3b5d50; height: 38px; border-radius: 8px;">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<div id="aiRecPanel" class="ai-rec-panel-popup">
    <div class="ai-rec-header">
        <div>
            <h6 class="fw-bold text-dark mb-0"><i class="fas fa-magic text-warning me-1"></i> Rekomendasi AI</h6>
            <small class="text-muted" style="font-size: 0.72rem;">Produk pilihan sesuai percakapan</small>
        </div>
        <button type="button" id="btnCloseRecPanel" class="btn-close" aria-label="Close"></button>
    </div>
    <div id="aiRecBody" class="ai-rec-body">
    </div>
</div>

<style>
.btn-floating-ai {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background-color: #3b5d50;
    color: #ffffff;
    border: none;
    cursor: pointer;
    z-index: 1050;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s ease, background-color 0.2s ease;
}

.btn-floating-ai:hover {
    transform: scale(1.08);
    background-color: #2f4a40;
}

.ai-sidebar-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 1055;
}

.ai-sidebar-backdrop.aktif {
    display: block;
}

.ai-sidebar-popup {
    position: fixed;
    top: 0;
    right: 0;
    width: 380px;
    max-width: 100vw;
    height: 100vh;
    background: #ffffff;
    z-index: 1060;
    box-shadow: -4px 0 25px rgba(0, 0, 0, 0.15);
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.ai-sidebar-popup.aktif {
    transform: translateX(0);
}

.ai-sidebar-header {
    background-color: #3b5d50;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ai-header-icon-box {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    justify-content: center;
}

.ai-sidebar-body {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background-color: #f8faf9;
    position: relative;
}

.ai-chat-bubble {
    max-width: 85%;
    padding: 10px 14px;
    border-radius: 12px;
    font-size: 0.86rem;
    line-height: 1.45;
    word-break: break-word;
}

.ai-chat-bubble.user {
    align-self: flex-end;
    background-color: #3b5d50;
    color: #ffffff;
    border-bottom-right-radius: 2px;
}

.ai-chat-bubble.ai {
    align-self: flex-start;
    background-color: #ffffff;
    color: #212529;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 2px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}

.btn-rekomendasi-floating {
    position: absolute;
    bottom: 65px;
    right: 16px;
    background-color: #3b5d50;
    color: #ffffff;
    border: none;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    z-index: 1065;
    transition: transform 0.2s ease, background-color 0.2s ease;
}

.btn-rekomendasi-floating:hover {
    background-color: #2f4a40;
    transform: translateY(-2px);
}

.ai-sidebar-footer {
    padding: 12px 16px;
    border-top: 1px solid #e2e8f0;
    background: #ffffff;
}

.ai-rec-panel-popup {
    position: fixed;
    top: 0;
    right: 0;
    width: 350px;
    max-width: 100vw;
    height: 100vh;
    background: #ffffff;
    z-index: 1058;
    box-shadow: -4px 0 20px rgba(0, 0, 0, 0.1);
    border-left: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.3s ease, right 0.3s ease, opacity 0.3s ease;
}

.ai-rec-panel-popup.aktif {
    transform: translateX(0);
    opacity: 1;
    pointer-events: auto;
}

.ai-rec-panel-popup.posisi-samping {
    right: 380px;
}

.ai-rec-header {
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ai-rec-body {
    flex: 1;
    overflow-y: auto;
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background-color: #f8faf9;
}

.rec-card-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px;
    display: flex;
    gap: 10px;
    align-items: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.rec-card-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.rec-card-img {
    width: 54px;
    height: 54px;
    object-fit: cover;
    border-radius: 6px;
    flex-shrink: 0;
}

@media (max-width: 767.98px) {
    .ai-sidebar-popup {
        width: 100vw;
    }
    .ai-rec-panel-popup {
        right: 0 !important;
        width: 100vw;
        z-index: 1075;
    }
}
</style>
@endsection

@section('scripts')
<script>
// Peek stok produk - trigger: long press / hold
let holdTimer = null;
let holdActive = false;

function openPeek(btn) {
    const card     = btn.closest('.product-item-peek');
    const imgSrc   = card.querySelector('.product-thumbnail').src;
    const nama     = btn.dataset.nama;
    const stok     = parseInt(btn.dataset.stok);
    const harga    = btn.dataset.harga;
    const kategori = btn.dataset.kategori;

    document.getElementById('peekImg').src                  = imgSrc;
    document.getElementById('peekNama').textContent         = nama;
    document.getElementById('peekKategori').textContent     = kategori;
    document.getElementById('peekHarga').textContent        = harga;

    const stokEl = document.getElementById('peekStok');
    stokEl.textContent = stok <= 0 ? 'Habis' : stok + ' pcs';
    stokEl.className = 'peek-stok-value ' + (stok <= 0 ? 'stok-habis' : stok <= 5 ? 'stok-menipis' : 'stok-ada');

    const overlay = document.getElementById('peekOverlay');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    holdActive = true;
}

document.querySelectorAll('.product-item-peek').forEach(card => {

    const btn = card.querySelector('.btn-info-peek');

    card.addEventListener('click', function() {
        openPeek(btn);
    });
});

function closePeek() {
    document.getElementById('peekOverlay').classList.remove('active');
    document.body.style.overflow = '';
    holdActive = false;
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closePeek();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnToggle = document.getElementById('btnToggleAiSidebar');
    const btnCloseSidebar = document.getElementById('btnCloseAiSidebar');
    const sidebar = document.getElementById('aiSidebar');
    const backdrop = document.getElementById('aiSidebarBackdrop');
    const chatArea = document.getElementById('aiChatArea');
    const formChat = document.getElementById('formChatAi');
    const inputPesan = document.getElementById('inputPesanAi');
    const btnKirim = document.getElementById('btnKirimAi');

    const btnBukaRekomendasi = document.getElementById('btnBukaRekomendasi');
    const jumlahRekomendasiTeks = document.getElementById('jumlahRekomendasiTeks');
    const recPanel = document.getElementById('aiRecPanel');
    const btnCloseRecPanel = document.getElementById('btnCloseRecPanel');
    const recBody = document.getElementById('aiRecBody');

    let sidebarChatOpen = false;
    let panelRekomendasiOpen = false;
    let currentRecommendedProducts = [];
    let isWelcomeSent = false;

    function updateStateUI() {
        if (sidebarChatOpen) {
            sidebar.classList.add('aktif');
            if (!isWelcomeSent) {
                tambahPesanAi("Halo! Saya Asisten BC. Ada yang bisa saya bantu untuk keperluan sekolah Anda hari ini?");
                isWelcomeSent = true;
            }
        } else {
            sidebar.classList.remove('aktif');
        }

        if (panelRekomendasiOpen) {
            recPanel.classList.add('aktif');
            if (sidebarChatOpen && window.innerWidth >= 768) {
                recPanel.classList.add('posisi-samping');
            } else {
                recPanel.classList.remove('posisi-samping');
            }
        } else {
            recPanel.classList.remove('aktif');
            recPanel.classList.remove('posisi-samping');
        }

        if (sidebarChatOpen || panelRekomendasiOpen) {
            backdrop.classList.add('aktif');
        } else {
            backdrop.classList.remove('aktif');
        }
    }

    if (btnToggle) {
        btnToggle.addEventListener('click', function() {
            sidebarChatOpen = !sidebarChatOpen;
            updateStateUI();
        });
    }

    if (btnCloseSidebar) {
        btnCloseSidebar.addEventListener('click', function() {
            sidebarChatOpen = false;
            updateStateUI();
        });
    }

    if (btnCloseRecPanel) {
        btnCloseRecPanel.addEventListener('click', function() {
            panelRekomendasiOpen = false;
            updateStateUI();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function() {
            sidebarChatOpen = false;
            panelRekomendasiOpen = false;
            updateStateUI();
        });
    }

    if (btnBukaRekomendasi) {
        btnBukaRekomendasi.addEventListener('click', function() {
            panelRekomendasiOpen = true;
            tampilkanPanelRekomendasi();
            updateStateUI();
        });
    }

    function tambahPesanUser(teks) {
        const div = document.createElement('div');
        div.className = 'ai-chat-bubble user';
        div.innerText = teks;
        chatArea.appendChild(div);
        scrollChatKeBawah();
    }

    function tambahPesanAi(teks) {
        const div = document.createElement('div');
        div.className = 'ai-chat-bubble ai';
        div.innerText = teks;
        chatArea.appendChild(div);
        scrollChatKeBawah();
    }

    function scrollChatKeBawah() {
        chatArea.scrollTop = chatArea.scrollHeight;
    }

    function tampilkanPanelRekomendasi() {
        recBody.innerHTML = '';
        if (currentRecommendedProducts.length === 0) {
            recBody.innerHTML = '<div class="text-center py-4 text-muted small">Belum ada rekomendasi produk.</div>';
        } else {
            currentRecommendedProducts.forEach((p, index) => {
                const isTop = index === 0;
                const badgeHtml = isTop
                    ? '<span class="badge bg-warning text-dark px-2 py-1 mb-1" style="font-size: 0.68rem;">TOP REKOMENDASI</span>'
                    : '<span class="badge bg-success-subtle text-success border px-2 py-1 mb-1" style="font-size: 0.68rem;">AI MATCH</span>';

                const card = document.createElement('div');
                card.className = 'rec-card-item';
                card.innerHTML = `
                    <img src="${p.foto_url}" class="rec-card-img" alt="${p.nama}">
                    <div class="flex-grow-1 min-width-0">
                        ${badgeHtml}
                        <div class="fw-bold text-dark small text-truncate" title="${p.nama}">${p.nama}</div>
                        <div class="text-success fw-bold small">${p.harga_formatted || ('Rp ' + p.harga)}</div>
                    </div>
                `;
                recBody.appendChild(card);
            });
        }
    }

    if (formChat) {
        formChat.addEventListener('submit', function(e) {
            e.preventDefault();
            const pesan = inputPesan.value.trim();
            if (!pesan) return;

            tambahPesanUser(pesan);
            inputPesan.value = '';
            btnKirim.disabled = true;

            fetch("{{ route('api.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: pesan
                })
            })
            .then(res => res.json())
            .then(data => {
                btnKirim.disabled = false;
                if (data.reply) {
                    tambahPesanAi(data.reply);
                } else {
                    tambahPesanAi("Maaf, Asisten BC tidak dapat memproses permintaan saat ini.");
                }

                if (data.recommended_products && data.recommended_products.length > 0) {
                    currentRecommendedProducts = data.recommended_products;
                    jumlahRekomendasiTeks.innerText = currentRecommendedProducts.length;
                    btnBukaRekomendasi.classList.remove('d-none');

                    if (panelRekomendasiOpen) {
                        tampilkanPanelRekomendasi();
                    }
                }
            })
            .catch(() => {
                btnKirim.disabled = false;
                tambahPesanAi("Maaf, terjadi kendala koneksi ke server AI.");
            });
        });
    }
});
</script>
@endsection
