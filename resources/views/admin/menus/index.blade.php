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
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary rounded-3 w-100">Reset</a>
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
                        <tr>
                            <td>{{ $menus->firstItem() + $index }}</td>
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
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($menu->description, 60) }}</div>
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
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $menus->links() }}
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const menuForm = document.getElementById('filterMenuForm');
    if (menuForm) {
        let typingTimer;
        const searchInput = menuForm.querySelector('input[name="search"]');
        const categorySelect = menuForm.querySelector('select[name="category_id"]');

        if (searchInput) {
            if (searchInput.value) {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }

            searchInput.addEventListener('input', () => {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => menuForm.submit(), 500);
            });
        }

        if (categorySelect) {
            categorySelect.addEventListener('change', () => menuForm.submit());
        }
    }
</script>
@endpush