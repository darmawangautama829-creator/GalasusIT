@extends('admin.template')
@section('title', 'Dashboard')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2"><i class="bi bi-people"></i> Total User</div>
            <h2 class="fw-bold text-primary">{{ $totalUsers ?? 0 }}</h2>
            <a href="{{ route('admin.user.index') }}" class="small">Kelola pengguna &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2">Total Project</div>
            <h2 class="fw-bold text-success">{{ $totalProjects ?? 0 }}</h2>
            <a href="{{ route('admin.projects.index') }}" class="small">Kelola project &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted mb-2">Project Berstatus Aktif</div>
            <h2 class="fw-bold text-info">{{ $projectsActive ?? 0 }}</h2>
        </div></div>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold">Selamat Datang di Admin GalasusIT</h5>
        <p class="text-muted mb-0">Gunakan menu di samping untuk mengelola data project dan akun pengguna. Pastikan data yang dimasukkan valid sebelum disimpan.</p>
    </div>
</div>
@endsection
