@extends('layouts.app')
@include('partials.header')

@section('title', 'Home - Galasus')

@section('content')
<style>
    /* Section Hero khusus halaman Home dengan Background Gambar */
    .home-hero-section {
        background: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0)), 
                    url("{{ asset('images/IT.jpg') }}") no-repeat center center/cover;
        min-height: 450px;
        display: flex;
        align-items: center;
        padding: 80px 0;
    }

    .home-hero-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 2.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    .home-hero-desc {
        font-size: 1.1rem;
        font-wieght: 500;
        color: #010101;
        line-height: 1.6;
        margin-bottom: 30px;
    }
</style>

<div class="home-hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 text-center">
                <h2 class="home-hero-title">Solusi IT<br> Andal & Profesional</h2>
                <p class="home-hero-desc">
                    Dukungan sistem kantor dan perangkat kerja dengan standar pengerjaan yang rapi serta terencana.
                </p>
                <a href="{{ url('/profile') }}" class="btn btn-success px-4 py-2" style="background-color: #194a87; border: none; font-weight: 600;">
                    Lihat Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection