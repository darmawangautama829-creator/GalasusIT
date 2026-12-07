@extends('admin.template')
@section('title', 'Tambah Galeri')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-header bg-white"><h4 class="fw-bold mb-0">Tambah Galeri</h4></div><div class="card-body">
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">@csrf 
<div class="mb-3"><label class="form-label">Judul Foto</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div><div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4" >{{ old('description') }}</textarea></div><div class="mb-3"><label class="form-label">Foto</label><input type="file" name="image" class="form-control" accept="image/*" required></div>
<button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('admin.galleries.index') }}">Kembali</a>
</form></div></div>
@endsection
