@extends('admin.template')
@section('title', 'Tambah Produk / Layanan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-header bg-white"><h4 class="fw-bold mb-0">Tambah Produk / Layanan</h4></div><div class="card-body">
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">@csrf 
<div class="mb-3"><label class="form-label">Nama Produk/Layanan</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div><div class="mb-3"><label class="form-label">Kategori</label><input type="text" name="category" class="form-control" value="{{ old('category') }}" ></div><div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea></div><div class="mb-3"><label class="form-label">Harga</label><input type="number" name="price" class="form-control" value="{{ old('price') }}" ></div><div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select" required><option value="">-- Pilih --</option><option value="Aktif" {{ old("status", $service->status ?? "") === "Aktif" ? "selected" : "" }}>Aktif</option><option value="Nonaktif" {{ old("status", $service->status ?? "") === "Nonaktif" ? "selected" : "" }}>Nonaktif</option></select></div><div class="mb-3"><label class="form-label">Gambar</label><input type="file" name="image" class="form-control" accept="image/*" ></div>
<button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('admin.services.index') }}">Kembali</a>
</form></div></div>
@endsection
