@extends('admin.template')
@section('title', 'Tambah Profil Perusahaan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-header bg-white"><h4 class="fw-bold mb-0">Tambah Profil Perusahaan</h4></div><div class="card-body">
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('admin.company-profiles.store') }}" method="POST" enctype="multipart/form-data">@csrf 
<div class="mb-3"><label class="form-label">Nama Perusahaan</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div><div class="mb-3"><label class="form-label">Tagline</label><input type="text" name="tagline" class="form-control" value="{{ old('tagline') }}" ></div><div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea></div><div class="mb-3"><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="4" >{{ old('address') }}</textarea></div><div class="mb-3"><label class="form-label">Telepon</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}" ></div><div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" ></div><div class="mb-3"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control" accept="image/*" ></div>
<button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-secondary" href="{{ route('admin.company-profiles.index') }}">Kembali</a>
</form></div></div>
@endsection
