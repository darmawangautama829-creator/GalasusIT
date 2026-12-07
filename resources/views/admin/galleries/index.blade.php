@extends('admin.template')
@section('title', 'Galeri')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><div><h4 class="fw-bold mb-1">Galeri</h4><div class="text-muted">Kelola data galeri.</div></div><a class="btn btn-primary" href="{{ route('admin.galleries.create') }}">+ Tambah Data</a></div>
<div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-dark"><tr><th>No</th><th>Judul</th><th>Deskripsi</th><th>Aksi</th></tr></thead><tbody>
@forelse($galleries as $gallery)
<tr><td>{{ $galleries->firstItem()+$loop->index }}</td><td>{{ $gallery->title ?: '-' }}</td><td>{{ $gallery->description ?: '-' }}</td><td class="text-nowrap"><a class="btn btn-sm btn-warning" href="{{ route('admin.galleries.edit', $gallery->id) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.galleries.destroy', $gallery->id) }}" onsubmit="return confirm('Yakin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
@empty <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr> @endforelse
</tbody></table></div>{{ $galleries->links() }}
</div></div>
@endsection
