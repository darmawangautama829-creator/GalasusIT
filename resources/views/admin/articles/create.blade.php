@extends('admin.template')
@section('title', 'Tambah Artikel')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-header bg-white"><h4 class="fw-bold mb-0">Tambah Artikel</h4></div><div class="card-body">
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">@csrf 
<div class="mb-3"><label class="form-label">Judul</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div><div class="mb-3"><label class="form-label">Slug (boleh kosong, otomatis dari judul)</label><input type="text" name="slug" class="form-control" value="{{ old('slug') }}" ></div><div class="mb-3"><label class="form-label">Isi Artikel</label><textarea name="content" class="form-control" rows="4" required>{{ old('content') }}</textarea></div><div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select" required><option value="">-- Pilih --</option><option value="Draft" {{ old("status", $article->status ?? "") === "Draft" ? "selected" : "" }}>Draft</option><option value="Published" {{ old("status", $article->status ?? "") === "Published" ? "selected" : "" }}>Published</option></select></div><div class="mb-3"><label class="form-label">Tanggal Publikasi</label><input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}" ></div><div class="mb-3"><label class="form-label">Gambar Artikel</label><input type="file" name="image" class="form-control" accept="image/*" ></div>
<button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('admin.articles.index') }}">Kembali</a>
</form></div></div>
@endsection
