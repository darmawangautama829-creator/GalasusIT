@extends('layouts.app')
@include('partials.header')

@section('title', 'Project')

@section('content')
<style>
    .project {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 2.8rem;
        font-weight: 700;
    }
    .idk {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 2.8rem;
        font-weight: 700;
    }
    </style>
<div class="container mt-5">
    <div class="project">
    <div class="mb-4 text-center"></div>
    <h2 class="fw-bold text-center">Apa Yang Galasus Sediakan ?</h2>
    </div>
    <p class="text-muted text-center">Dari pendampingan operasional hingga perencanaan sistem yang strategis, kami hadirkan<br> solusi IT terstruktur yang disesuaikan dengan skala bisnis Anda.</p>
    <div class="row justify-content-center g-4">
        @foreach ($projects as $project)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}" class="card-img-top"
                    style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <span class="badge {{ $project->status === 'READY' ? 'bg-success' : 'bg-warning' }}">{{ $project->status }}</span>
                    <div class="idk">
                    <h5 class="card-title">{{ $project->title }}</h5>
                    </div>
                    <p class="card-text">{{ Str::limit($project->description, 50) }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <div class="mb-2">
                        <small class="text-muted">Tech: {{ $project->teknologi }}</small>
                    </div>
                    <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary w-100">
                        Lihat Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div clas="d-flex justify-content-center mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection