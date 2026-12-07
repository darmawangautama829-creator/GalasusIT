@extends('admin.template')
@section('title', 'Artikel')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><div><h4 class="fw-bold mb-1">Artikel</h4><div class="text-muted">Kelola data artikel.</div></div><a class="btn btn-primary" href="{{ route('admin.articles.create') }}">+ Tambah Data</a></div>
<div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-dark"><tr><th>No</th><th>Judul</th><th>Slug</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
@forelse($articles as $article)
<tr><td>{{ $articles->firstItem()+$loop->index }}</td><td>{{ $article->title ?: '-' }}</td><td>{{ $article->slug ?: '-' }}</td><td>{{ $article->status ?: '-' }}</td><td>{{ $article->published_at ?: '-' }}</td><td class="text-nowrap"><a class="btn btn-sm btn-warning" href="{{ route('admin.articles.edit', $article->id) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.articles.destroy', $article->id) }}" onsubmit="return confirm('Yakin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
@empty <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr> @endforelse
</tbody></table></div>{{ $articles->links() }}
</div></div>
@endsection
