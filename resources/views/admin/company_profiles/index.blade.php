@extends('admin.template')
@section('title', 'Profil Perusahaan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><div><h4 class="fw-bold mb-1">Profil Perusahaan</h4><div class="text-muted">Kelola data profil perusahaan.</div></div><a class="btn btn-primary" href="{{ route('admin.company-profiles.create') }}">+ Tambah Data</a></div>
<div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-dark"><tr><th>No</th><th>Nama Perusahaan</th><th>Tagline</th><th>Email</th><th>Telepon</th><th>Aksi</th></tr></thead><tbody>
@forelse($profiles as $profile)
<tr><td>{{ $profiles->firstItem()+$loop->index }}</td><td>{{ $profile->name ?: '-' }}</td><td>{{ $profile->tagline ?: '-' }}</td><td>{{ $profile->email ?: '-' }}</td><td>{{ $profile->phone ?: '-' }}</td><td class="text-nowrap"><a class="btn btn-sm btn-warning" href="{{ route('admin.company-profiles.edit', $profile->id) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.company-profiles.destroy', $profile->id) }}" onsubmit="return confirm('Yakin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
@empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr> @endforelse
</tbody></table></div>{{ $profiles->links() }}
</div></div>
@endsection
