@extends('admin.template')
@section('title', 'Produk / Layanan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><div><h4 class="fw-bold mb-1">Produk / Layanan</h4><div class="text-muted">Kelola data produk / layanan.</div></div><a class="btn btn-primary" href="{{ route('admin.services.create') }}">+ Tambah Data</a></div>
<div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-dark"><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($services as $service)
<tr><td>{{ $services->firstItem()+$loop->index }}</td><td>{{ $service->name ?: '-' }}</td><td>{{ $service->category ?: '-' }}</td><td>{{ $service->price ?: '-' }}</td><td>{{ $service->status ?: '-' }}</td><td class="text-nowrap"><a class="btn btn-sm btn-warning" href="{{ route('admin.services.edit', $service->id) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.services.destroy', $service->id) }}" onsubmit="return confirm('Yakin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
@empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr> @endforelse
</tbody></table></div>{{ $services->links() }}
</div></div>
@endsection
