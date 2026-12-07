@extends('admin.template')
@section('title', 'Edit User')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h5 class="fw-bold mb-0">Edit User</h5></div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required maxlength="255">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }} minlength="8" autocomplete="new-password">
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" {{ isset($user) ? '' : 'required' }} minlength="8" autocomplete="new-password">
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" maxlength="20">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="user" {{ old('role', $user->role ?? 'user') === 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <button class="btn btn-primary" type="submit">{{ isset($user) ? 'Simpan Perubahan' : 'Tambah User' }}</button>
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
