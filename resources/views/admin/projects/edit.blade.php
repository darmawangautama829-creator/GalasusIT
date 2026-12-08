@extends('admin.template')

@section('title', 'Edit Produk / Layanan')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white">
        <h4 class="fw-bold mb-0">Edit Produk / Layanan</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.services.update', $service->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Produk/Layanan</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $service->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text"
                       name="category"
                       class="form-control"
                       value="{{ old('category', $service->category) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"
                          required>{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price', $service->price) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Aktif"
                        {{ old('status', $service->status) == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Tidak Aktif"
                        {{ old('status', $service->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar</label>

                @if ($service->image)
                    <div class="mb-2">
                        <img src="{{ asset('images/services/' . $service->image) }}"
                             alt="{{ $service->name }}"
                             style="width:150px; height:100px; object-fit:cover;"
                             class="img-thumbnail">
                    </div>
                @endif

                <input type="file"
                       name="image"
                       class="form-control"
                       accept="image/*">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.services.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection