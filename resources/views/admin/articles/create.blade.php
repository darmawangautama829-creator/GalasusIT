```blade
@extends('admin.template')

@section('title', 'Tambah Produk / Layanan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h4>Tambah Produk / Layanan</h4>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.services.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Produk / Layanan</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description"
                          class="form-control"
                          rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price"
                       class="form-control"
                       value="{{ old('price') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Produk / Layanan</label>
                <input type="file" name="image"
                       class="form-control"
                       accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.services.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>
@endsection
```