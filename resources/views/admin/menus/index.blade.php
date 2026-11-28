<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-cafe {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #ececec;
        }
        .btn-cafe {
            background-color: #6f4e37;
            color: #fff;
            border: none;
        }
        .btn-cafe:hover {
            background-color: #573c28;
            color: #fff;
        }
        .table-cafe th {
            background-color: #f8f5f2;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Manajemen Menu</h4>
            <small class="text-muted">Kelola daftar menu, stok, status ketersediaan, dan foto produk.</small>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-cafe">
            + Tambah Menu Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-cafe p-3">
                <div class="text-muted small">Total Menu Terdaftar</div>
                <div class="fs-3 fw-bold">{{ $totalMenus }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-cafe p-3">
                <div class="text-muted small">Menu Aktif / Tersedia</div>
                <div class="fs-3 fw-bold">{{ $activeMenus }}</div>
            </div>
        </div>
    </div>

    <div class="card card-cafe p-3 mb-4">
        <form action="{{ route('admin.menus.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label">Cari Menu</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Cari nama atau deskripsi menu..."
                >
            </div>
            <div class="col-md-4">
                <label for="category_id" class="form-label">Kategori</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-cafe w-100">Filter</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="card card-cafe p-3">
        <div class="table-responsive">
            <table class="table table-cafe align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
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
                                        class="rounded"
                                        style="width: 56px; height: 56px; object-fit: cover;"
                                    >
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $menu->name }}</div>
                                @if ($menu->description)
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($menu->description, 60) }}</div>
                                @endif
                            </td>
                            <td>{{ $menu->category->name ?? '-' }}</td>
                            <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td>{{ $menu->stock }}</td>
                            <td>
                                <form action="{{ route('admin.menus.toggle-availability', $menu) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn btn-sm {{ $menu->is_available ? 'btn-success' : 'btn-secondary' }}"
                                    >
                                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form
                                    action="{{ route('admin.menus.destroy', $menu) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus menu ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>