@extends('layouts.kasir')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-3 mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-boxes me-2 text-primary"></i> Pilih Produk Peralatan</h5>
                <input type="text" id="cariProdukKasir" class="form-control form-control-sm w-50" placeholder="Cari nama produk...">
            </div>

            <div class="row g-3 overflow-auto p-1" style="max-height: 520px;" id="gridProdukKasir">
                @forelse($produks as $p)
                    <div class="col-6 col-md-4 item-produk-kasir" data-nama="{{ strtolower($p->nama) }}">
                        <div class="card h-100 border shadow-sm p-2 text-center">
                            <img src="{{ $p->foto ? Storage::url($p->foto) : asset('assets/images/product-1.png') }}" class="img-fluid rounded mb-2" style="height: 100px; object-fit: cover;" alt="{{ $p->nama }}">
                            <h6 class="fw-bold small mb-1">{{ $p->nama }}</h6>
                            <span class="badge bg-secondary mb-1" style="font-size: 0.7rem;">{{ $p->kategori }}</span>
                            <div class="text-success fw-bold small">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                            <small class="text-muted d-block mb-2" style="font-size: 0.75rem;">Stok: {{ $p->stok }}</small>
                            <button type="button" class="btn btn-sm btn-primary w-100 mt-auto" onclick="tambahKeKeranjang({{ $p->id }}, '{{ addslashes($p->nama) }}', {{ $p->harga }}, {{ $p->stok }})">
                                <i class="fas fa-plus me-1"></i> Pilih
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        Tidak ada produk yang memiliki stok tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-3">
            <h5 class="fw-bold mb-3"><i class="fas fa-shopping-cart me-2 text-success"></i> Keranjang Transaksi</h5>

            <div class="table-responsive mb-3" style="max-height: 350px;">
                <table class="table table-sm align-middle" id="tabelKeranjangKasir">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th style="width: 80px;">Harga</th>
                            <th style="width: 70px;">Qty</th>
                            <th style="width: 80px;">Total</th>
                            <th style="width: 35px;"></th>
                        </tr>
                    </thead>
                    <tbody id="bodyKeranjangKasir">
                        <tr id="rowKosong">
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada item dipilih.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-top pt-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold">Total Pembayaran:</span>
                    <h3 class="fw-bold text-success mb-0" id="textTotalBayar">Rp 0</h3>
                </div>
                <button type="button" class="btn btn-success btn-lg w-100 fw-bold mt-3" id="btnProsesTransaksi" onclick="prosesTransaksi()" disabled>
                    <i class="fas fa-check-circle me-1"></i> Simpan & Print Struk
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalStrukSimpan" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow rounded-3 overflow-hidden">
            <div class="modal-header text-white border-0 py-2 px-3" style="background-color: #3b5d50;">
                <h6 class="modal-title fw-bold mb-0"><i class="fas fa-check-circle me-1 text-warning"></i> Transaksi Berhasil</h6>
            </div>
            <div class="modal-body text-center py-3 px-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 48px; height: 48px; background-color: #eef7f5; color: #3b5d50;">
                    <i class="fas fa-check fa-lg"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Transaksi Telah Disimpan</h6>
                <p class="small text-muted mb-0">Klik tombol di bawah untuk mencetak struk belanja.</p>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-3 px-3 d-flex justify-content-center gap-2">
                <a href="#" id="linkCetakStruk" target="_blank" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;">
                    <i class="fas fa-print me-1"></i> Cetak Struk Sekarang
                </a>
                <button type="button" class="btn btn-outline-secondary fw-semibold text-decoration-none d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="height: 40px; font-size: 0.875rem; border-radius: 8px;" onclick="location.reload()">
                    Selesai & Reset
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let keranjang = [];

function tambahKeKeranjang(id, nama, harga, stokMaks) {
    let index = keranjang.findIndex(item => item.id === id);
    if (index !== -1) {
        if (keranjang[index].qty + 1 > stokMaks) {
            alert('Jumlah melebih stok produk tersedia (' + stokMaks + ')');
            return;
        }
        keranjang[index].qty += 1;
        keranjang[index].subtotal = keranjang[index].qty * harga;
    } else {
        keranjang.push({
            id: id,
            nama: nama,
            harga: harga,
            qty: 1,
            subtotal: harga,
            stokMaks: stokMaks
        });
    }
    updateTampilanKeranjang();
}

function ubahQty(id, delta) {
    let index = keranjang.findIndex(item => item.id === id);
    if (index !== -1) {
        let newQty = keranjang[index].qty + delta;
        if (newQty > keranjang[index].stokMaks) {
            alert('Jumlah melebihi stok tersedia');
            return;
        }
        if (newQty <= 0) {
            keranjang.splice(index, 1);
        } else {
            keranjang[index].qty = newQty;
            keranjang[index].subtotal = newQty * keranjang[index].harga;
        }
    }
    updateTampilanKeranjang();
}

function hapusItem(id) {
    keranjang = keranjang.filter(item => item.id !== id);
    updateTampilanKeranjang();
}

function updateTampilanKeranjang() {
    const body = document.getElementById('bodyKeranjangKasir');
    const textTotal = document.getElementById('textTotalBayar');
    const btnProses = document.getElementById('btnProsesTransaksi');

    if (keranjang.length === 0) {
        body.innerHTML = '<tr id="rowKosong"><td colspan="5" class="text-center py-4 text-muted">Belum ada item dipilih.</td></tr>';
        textTotal.innerText = 'Rp 0';
        btnProses.disabled = true;
        return;
    }

    let html = '';
    let total = 0;

    keranjang.forEach(item => {
        total += item.subtotal;
        html += `
            <tr>
                <td class="small fw-bold">${item.nama}</td>
                <td class="small">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</td>
                <td>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-light border p-0 px-2" style="background-color: #f8f9fa; color: #212529;" onclick="ubahQty(${item.id}, -1)">-</button>
                        <span class="small font-weight-bold px-1">${item.qty}</span>
                        <button type="button" class="btn btn-sm btn-light border p-0 px-2" style="background-color: #f8f9fa; color: #212529;" onclick="ubahQty(${item.id}, 1)">+</button>
                    </div>
                </td>
                <td class="small fw-bold text-success">Rp ${new Intl.NumberFormat('id-ID').format(item.subtotal)}</td>
                <td>
                    <button type="button" class="btn btn-sm text-danger border-0 rounded-2 d-inline-flex align-items-center justify-content-center" style="background-color: #fee2e2; color: #dc3545; width: 28px; height: 28px; padding: 0;" onclick="hapusItem(${item.id})" title="Hapus Item">
                        <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    body.innerHTML = html;
    textTotal.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    btnProses.disabled = false;
}

function prosesTransaksi() {
    if (keranjang.length === 0) return;

    fetch("{{ route('kasir.transaksi.store') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            items: keranjang
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('linkCetakStruk').href = "{{ url('/kasir/struk') }}/" + data.transaksi_id;
            let modal = new bootstrap.Modal(document.getElementById('modalStrukSimpan'));
            modal.show();
        } else {
            alert(data.message || 'Gagal menyimpan transaksi.');
        }
    })
    .catch(err => {
        alert('Terjadi kesalahan jaringan.');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const cariInput = document.getElementById('cariProdukKasir');
    cariInput.addEventListener('input', function() {
        let val = cariInput.value.toLowerCase();
        document.querySelectorAll('.item-produk-kasir').forEach(el => {
            let nama = el.getAttribute('data-nama');
            if (nama.includes(val)) {
                el.style.display = 'block';
            } else {
                el.style.display = 'none';
            }
        });
    });
});
</script>
@endsection
