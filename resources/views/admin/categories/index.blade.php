@extends('layouts.app')

@section('title', 'Kategori Menu — CaféNusa')
@section('header', 'Manajemen Kategori Menu')
@section('subheader', 'Kelola pengelompokan produk minuman, makanan, dan snack CaféNusa.')

@section('header_action')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-cafe d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Kategori</span>
    </a>
@endsection

@section('content')
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-4 shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Kartu Statistik Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card-cafe p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold small text-muted" style="letter-spacing: 0.5px;">Total Kategori</span>
                        <h3 class="fw-bold mt-1 mb-0 text-dark">{{ $totalCategories }}</h3>
                    </div>
                    <div class="icon-badge-amber">
                        <i class="bi bi-tags-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card-cafe p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold small text-muted" style="letter-spacing: 0.5px;">Kategori Terisi Menu</span>
                        <h3 class="fw-bold mt-1 mb-0 text-dark">{{ $activeCategories }}</h3>
                    </div>
                    <div class="icon-badge-green">
                        <i class="bi bi-cup-hot-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Tabel Data Kategori --}}
    <div class="card-cafe p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <h6 class="fw-bold mb-0 text-dark">Daftar Kategori Terdaftar</h6>
            <form id="filterCategoryForm" action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2" style="max-width: 320px; width: 100%;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="categorySearchInput" name="search" class="form-control border-start-0" placeholder="Cari nama kategori..." value="{{ $search ?? '' }}" autocomplete="off">
                    <button type="button" id="resetCategorySearch" class="btn btn-outline-secondary {{ empty($search) ? 'd-none' : '' }}" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-cafe table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Jumlah Menu</th>
                        <th class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        <tr class="category-row" data-search="{{ strtolower(trim($category->name . ' ' . strip_tags($category->description ?? ''))) }}">
                            <td class="fw-medium text-muted row-number">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $category->name }}</td>
                            <td class="text-muted">
                                @if($category->description)
                                    {!! strip_tags($category->description, '<p><br><b><strong><i><em><u><ul><ol><li>') !!}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-3 py-2 fw-medium" style="background-color: #FEF3C7; color: #92400E;">
                                    {{ $category->menus_count }} Menu
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="btn btn-sm btn-outline-warning text-dark me-1"
                                   title="Edit Kategori">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Kategori">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data kategori yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                    @if($categories->isNotEmpty())
                        <tr id="categoryEmptyRow" class="d-none">
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada data kategori yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const categoryForm = document.getElementById('filterCategoryForm');
    const searchInput = document.getElementById('categorySearchInput');
    const resetBtn = document.getElementById('resetCategorySearch');
    const categoryRows = document.querySelectorAll('tr.category-row');
    const categoryEmptyRow = document.getElementById('categoryEmptyRow');

    if (categoryForm) {
        categoryForm.addEventListener('submit', (e) => e.preventDefault());
    }

    function filterCategories() {
        const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        categoryRows.forEach((row) => {
            const searchValue = row.dataset.search || '';
            const match = !keyword || searchValue.includes(keyword);
            row.classList.toggle('d-none', !match);

            if (match) {
                visibleCount++;
                const numberCell = row.querySelector('.row-number');
                if (numberCell) {
                    numberCell.textContent = visibleCount;
                }
            }
        });

        if (categoryEmptyRow) {
            categoryEmptyRow.classList.toggle('d-none', visibleCount > 0);
        }

        if (resetBtn && searchInput) {
            resetBtn.classList.toggle('d-none', searchInput.value.trim() === '');
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterCategories);

        if (searchInput.value.trim() !== '') {
            filterCategories();
        }
    }

    if (resetBtn && searchInput) {
        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            filterCategories();
            searchInput.focus();
        });
    }
</script>
@endpush