@extends('layouts.app')

@section('title', 'POS Transaksi — CaféNusa.')
@section('header', 'POS Kasir')
@section('subheader', 'Pilih menu pesanan pelanggan dan proses pembayaran.')
@section('header_action')
    <a href="{{ route('kasir.antrean') }}" class="btn btn-outline-secondary rounded-3"><i class="bi bi-clock-history me-1"></i>Antrean Pesanan</a>
@endsection

@section('content')
<div class="row g-4">
    {{-- Kolom Kiri: Filter Kategori & Kartu Menu --}}
    <div class="col-lg-7 col-xl-8">
        <div class="card-cafe p-3 mb-4 d-flex flex-wrap gap-2" id="category-filters">
            <button type="button" class="btn btn-cafe btn-sm" onclick="filterMenu('all', this)">Semua Kategori</button>
            @foreach($categories as $category)
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" onclick="filterMenu('{{ $category->id }}', this)">{{ $category->name }}</button>
            @endforeach
        </div>

        <div class="row g-3">
            @forelse($menus as $menu)
                <div class="col-sm-6 col-md-4 menu-item" data-category="{{ $menu->category_id }}">
                    <div class="card-cafe p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-2 rounded-3 overflow-hidden bg-light d-flex align-items-center justify-content-center" style="height: 110px;">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="icon-badge-amber"><i class="bi bi-cup-hot-fill fs-4"></i></div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge rounded-pill" style="background: #FEF3C7; color: #92400E; font-size: 0.7rem;">{{ $menu->category->name ?? 'Menu' }}</span>
                                <small class="text-muted">Stok: {{ $menu->stock }}</small>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">{{ $menu->name }}</h6>
                            <div class="fw-bold mb-3" style="color: #D97706;">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                        </div>
                        <button type="button" class="btn btn-cafe btn-sm w-100" onclick="addToCart({{ $menu->id }}, @js($menu->name), {{ $menu->price }}, {{ $menu->stock }})">
                            <i class="bi bi-plus-lg me-1"></i>Tambah
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="card-cafe p-5 text-center text-muted">Belum ada menu tersedia saat ini.</div></div>
            @endforelse
        </div>
    </div>

    {{-- Kolom Kanan: Keranjang & Pembayaran --}}
    <div class="col-lg-5 col-xl-4">
        <div class="card-cafe p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-cart3 me-2 text-warning"></i>Keranjang Pesanan</h6>
            <form action="{{ route('kasir.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="customer_name" class="form-label small fw-semibold text-dark">Nama Pelanggan <span class="text-danger">*</span></label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                           value="{{ old('customer_name') }}" placeholder="Masukkan nama pelanggan..." required>
                    @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <table class="table table-cafe table-sm align-middle mb-3">
                    <thead><tr><th>Menu</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                    <tbody id="cart-body"><tr><td colspan="4" class="text-center text-muted py-4">Keranjang masih kosong.</td></tr></tbody>
                </table>
                <div id="cart-inputs"></div>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold text-muted">Total Belanja</span>
                        <h5 class="fw-bold text-dark mb-0" id="total-display">Rp 0</h5>
                    </div>
                    <div class="d-flex gap-2 mb-3">
                        @foreach(['tunai' => 'Tunai', 'qris' => 'QRIS'] as $val => $label)
                            <label class="form-check flex-fill border rounded-3 p-2 ps-4 m-0">
                                <input class="form-check-input" type="radio" name="payment_method" value="{{ $val }}" onchange="updateSummary()" {{ old('payment_method', 'tunai') === $val ? 'checked' : '' }}>
                                <span class="fw-medium">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label for="paid-amount" class="form-label small fw-semibold text-dark">Nominal Bayar (Rp)</label>
                        <input type="number" id="paid-amount" name="paid_amount" class="form-control" min="0" value="{{ old('paid_amount', 0) }}" oninput="updateSummary()" required>
                        <small id="payment-warning" class="text-danger d-none">Nominal bayar kurang dari total.</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-3 bg-light">
                        <span class="small fw-semibold text-muted">Kembalian</span>
                        <span class="fw-bold text-success" id="change-display">Rp 0</span>
                    </div>
                    <button type="submit" id="submit-btn" class="btn btn-cafe w-100" disabled><i class="bi bi-check-circle me-1"></i>Proses Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const cart = [];
const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

function filterMenu(categoryId, btn) {
    document.querySelectorAll('#category-filters button').forEach(b => b.className = 'btn btn-outline-secondary btn-sm rounded-3');
    btn.className = 'btn btn-cafe btn-sm';
    document.querySelectorAll('.menu-item').forEach(el => el.classList.toggle('d-none', categoryId !== 'all' && el.dataset.category !== categoryId));
}

function addToCart(id, name, price, stock) {
    const item = cart.find(i => i.id === id);
    if (item && item.quantity >= stock) return alert(`Stok ${name} hanya tersisa ${stock}.`);
    item ? item.quantity++ : cart.push({ id, name, price, stock, quantity: 1 });
    renderCart();
}

function changeQty(idx, delta) {
    const item = cart[idx];
    if (delta > 0 && item.quantity >= item.stock) return alert(`Stok ${item.name} hanya tersisa ${item.stock}.`);
    item.quantity += delta;
    if (item.quantity <= 0) cart.splice(idx, 1);
    renderCart();
}

function renderCart() {
    const body = document.getElementById('cart-body');
    const inputs = document.getElementById('cart-inputs');
    if (!cart.length) {
        body.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Keranjang masih kosong.</td></tr>';
        inputs.innerHTML = '';
        return updateSummary();
    }
    body.innerHTML = cart.map((item, i) => `
        <tr>
            <td><div class="fw-semibold text-dark small">${item.name}</div><small class="text-muted">${rp(item.price)}</small></td>
            <td class="text-center"><div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-secondary" onclick="changeQty(${i}, -1)">-</button>
                <span class="btn btn-light disabled text-dark fw-semibold">${item.quantity}</span>
                <button type="button" class="btn btn-outline-secondary" onclick="changeQty(${i}, 1)">+</button>
            </div></td>
            <td class="text-end fw-semibold small">${rp(item.price * item.quantity)}</td>
            <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="changeQty(${i}, -999)"><i class="bi bi-x"></i></button></td>
        </tr>`).join('');
    inputs.innerHTML = cart.map((item, i) =>
        `<input type="hidden" name="items[${i}][menu_id]" value="${item.id}"><input type="hidden" name="items[${i}][quantity]" value="${item.quantity}">`
    ).join('');
    updateSummary();
}

function updateSummary() {
    const total = cart.reduce((sum, i) => sum + i.price * i.quantity, 0);
    const isQris = document.querySelector('input[name="payment_method"]:checked').value === 'qris';
    const paidEl = document.getElementById('paid-amount');
    document.getElementById('total-display').textContent = rp(total);
    paidEl.readOnly = isQris;
    if (isQris) paidEl.value = total;
    const change = (Number(paidEl.value) || 0) - total;
    const kurang = !isQris && cart.length > 0 && change < 0;
    document.getElementById('change-display').textContent = rp(Math.max(0, change));
    document.getElementById('payment-warning').classList.toggle('d-none', !kurang);
    document.getElementById('submit-btn').disabled = cart.length === 0 || kurang;
}
</script>
@endpush