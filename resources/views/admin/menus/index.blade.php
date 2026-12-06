@extends('layouts.app')

@section('title', 'Manajemen Menu — CaféNusa.')
@section('header', 'Manajemen Menu')
@section('subheader', 'Kelola daftar menu, stok, status ketersediaan, dan foto produk.')

@section('header_action')
    <a href="{{ route('admin.menus.create') }}" class="btn btn-cafe shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu Baru
    </a>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card-cafe p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem;">Total Menu Terdaftar</small>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ $totalMenus }}</div>
                    </div>
                    <div class="icon-badge-amber">
                        <i class="bi bi-cup-straw fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-cafe p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem;">Menu Aktif / Tersedia</small>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ $activeMenus }}</div>
                    </div>
                    <div class="icon-badge-green">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-cafe p-4 mb-4">
        <form id="filterMenuForm" action="{{ route('admin.menus.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-7">
                <label for="search" class="form-label small fw-semibold text-muted">Cari Menu</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control rounded-3"
                    placeholder="Cari nama menu..."
                    autocomplete="off"
                >
            </div>
            <div class="col-md-4">
                <label for="category_id" class="form-label small fw-semibold text-muted">Kategori</label>
                <select id="category_id" name="category_id" class="form-select rounded-3">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="button" id="resetMenuFilter" class="btn btn-outline-secondary rounded-3 w-100">Reset</button>
            </div>
        </form>
    </div>

    <div class="card-cafe p-4">
        <div class="table-responsive">
            <table class="table table-cafe align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $index => $menu)
                        <tr class="menu-row"
                            data-search="{{ strtolower(trim($menu->name . ' ' . strip_tags($menu->description ?? ''))) }}"
                            data-category="{{ $menu->category_id }}">
                            <td class="row-number">{{ $index + 1 }}</td>
                            <td>
                                @if ($menu->image)
                                    <img
                                        src="{{ asset('storage/' . $menu->image) }}"
                                        alt="{{ $menu->name }}"
                                        class="rounded-3 border"
                                        style="width: 56px; height: 56px; object-fit: cover;"
                                    >
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $menu->name }}</div>
                                @if ($menu->description)
                                    <div class="text-muted small mt-1">
                                        {!! strip_tags($menu->description, '<p><br><b><strong><i><em><u><ul><ol><li>') !!}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="background-color: #FEF3C7; color: #92400E;">
                                    {{ $menu->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-semibold">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td>{{ $menu->stock }}</td>
                            <td>
                                <form action="{{ route('admin.menus.toggle-availability', $menu) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn btn-sm rounded-pill px-3 {{ $menu->is_available ? 'btn-success' : 'btn-secondary' }}"
                                    >
                                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-warning rounded-3" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form
                                    action="{{ route('admin.menus.destroy', $menu) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus menu ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                    @if ($menus->isNotEmpty())
                        <tr id="menuEmptyRow" class="d-none">
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data menu yang sesuai dengan filter.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const menuForm = document.getElementById('filterMenuForm');
    const searchInput = document.getElementById('search');
    const categorySelect = document.getElementById('category_id');
    const resetMenuBtn = document.getElementById('resetMenuFilter');
    const menuRows = document.querySelectorAll('tr.menu-row');
    const menuEmptyRow = document.getElementById('menuEmptyRow');

    if (menuForm) {
        menuForm.addEventListener('submit', (e) => e.preventDefault());
    }

    function filterMenus() {
        const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const categoryId = categorySelect ? categorySelect.value : '';
        let visibleCount = 0;

        menuRows.forEach((row) => {
            const searchValue = row.dataset.search || '';
            const rowCategory = row.dataset.category || '';
            const matchSearch = !keyword || searchValue.includes(keyword);
            const matchCategory = !categoryId || rowCategory === categoryId;
            const match = matchSearch && matchCategory;

            row.classList.toggle('d-none', !match);

            if (match) {
                visibleCount++;
                const numberCell = row.querySelector('.row-number');
                if (numberCell) {
                    numberCell.textContent = visibleCount;
                }
            }
        });

        if (menuEmptyRow) {
            menuEmptyRow.classList.toggle('d-none', visibleCount > 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterMenus);
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', filterMenus);
    }

    if (resetMenuBtn) {
        resetMenuBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = '';
            filterMenus();
            if (searchInput) searchInput.focus();
        });
    }

    if ((searchInput && searchInput.value.trim() !== '') || (categorySelect && categorySelect.value !== '')) {
        filterMenus();
    }
</script>
@endpush