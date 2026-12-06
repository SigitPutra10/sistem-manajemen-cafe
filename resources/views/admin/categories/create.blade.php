@extends('layouts.app')

@section('title', 'Tambah Kategori — CaféNusa')
@section('header', 'Tambah Kategori Baru')
@section('subheader', 'Buat kelompok kategori baru untuk daftar menu CaféNusa.')

@section('header_action')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2 rounded-3">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-10 col-xl-8">
            <div class="card-cafe p-4">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small text-dark">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Signature Coffee, Non-Coffee, Pastry"
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold small text-dark">
                            Deskripsi Singkat
                        </label>
                        <textarea id="description"
                                  name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Keterangan singkat jenis produk dalam kategori ini (opsional)...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-cafe px-4">
                            <i class="bi bi-save me-1"></i> Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
tinymce.init({
    selector: '#description',
    license_key: 'gpl',
    height: 220,
    menubar: false,
    statusbar: false,
    plugins: 'lists link',
    toolbar: 'undo redo | bold italic underline | bullist numlist | removeformat',
    branding: false,
    promotion: false,
    setup: function (editor) {
        editor.on('change', function () {
            editor.save();
        });
    }
});
</script>
@endpush