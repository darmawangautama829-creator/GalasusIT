@extends('layouts.app')

@section('title', 'Tentang Kami - Galasus')

@section('content')
@include('partials.header')
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                    url("{{ asset('images/IT.jpg') }}") no-repeat center center/cover;
        color: #ffffff;
        padding: 100px 20px 140px 20px;
        text-align: center;
    }

    .hero-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .hero-subtitle {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.4rem;
        max-width: 850px;
        margin: 0 auto;
        line-height: 1.4;
    }

    /* Top Cards Section */
    .cards-wrapper {
        margin-top: -70px;
        margin-bottom: 80px;
    }

    .info-card {
        background: #ffffff;
        border: none;
        border-radius: 0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 35px 30px;
        height: 100%;
    }

    .blue-line {
        width: 35px;
        height: 4px;
        background-color: #0073e6;
        margin-bottom: 25px;
    }

    .card-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    .card-desc {
        color: #555555;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .feature-list {
        list-style: none;
        padding-left: 0;
        color: #555555;
        font-size: 0.95rem;
    }

    .feature-list li {
        margin-bottom: 10px;
        position: relative;
        padding-left: 20px;
    }

    .feature-list li::before {
        content: "▶";
        position: absolute;
        left: 0;
        color: #0073e6;
        font-size: 0.7rem;
        top: 3px;
    }

    /* Section: Cara Kerja Kami */
    .section-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: #1a1a1a;
        text-align: center;
        margin-bottom: 50px;
    }

    .step-number {
        font-size: 3.5rem;
        font-weight: 800;
        color: #e9ecef;
        line-height: 1;
        margin-bottom: -15px;
        display: block;
    }

    .step-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 12px;
        position: relative;
    }

    .step-desc {
        color: #6c757d;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* Section: Mengapa Memilih Galasus? */
    .why-us-section {
        background-color: #f8f9fa;
        padding: 80px 0;
    }

    .accordion-button:not(.collapsed) {
        color: #0073e6;
        background-color: transparent;
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
    }

    /* Section: Call to Action (CTA) */
    .cta-section {
        padding: 60px 0;
        background-color: #ffffff;
    }

    .cta-btn {
        background-color: #0073e6;
        color: #ffffff;
        font-weight: 600;
        padding: 12px 28px;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
    }

    .cta-btn:hover {
        background-color: #005bb5;
        color: #ffffff;
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1 class="hero-title">Tentang Galasus</h1>
        <p class="hero-subtitle">
            Menghadirkan Keahlian IT Senior untuk Stabilitas Operasional Bisnis & Kebutuhan Profesional Anda
        </p>
    </div>
</div>

<!-- 3 Cards Section -->
<div class="container cards-wrapper">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="info-card">
                <div class="blue-line"></div>
                <h3 class="card-heading">Siapa Kami</h3>
                <p class="card-desc">
                    Galasus adalah mitra solusi IT yang berdedikasi pada kelangsungan bisnis melalui pengelolaan infrastruktur yang aman dan terencana.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="blue-line"></div>
                <h3 class="card-heading">Misi Kami</h3>
                <p class="card-desc">
                    Memberikan standar solusi IT korporat yang transparan, strategis, dan dapat dipertanggungjawabkan.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="blue-line"></div>
                <h3 class="card-heading">Apa yang Kami Kerjakan</h3>
                <ul class="feature-list">
                    <li>On-Demand Technical Support</li>
                    <li>Network Infrastructure & Managed Services</li>
                    <li>IT Security & System Integration</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Section: Cara Kerja Kami -->
<div class="container my-5 py-4">
    <h2 class="section-title">Cara Kerja Kami</h2>
    <div class="row g-5">
        <div class="col-md-4">
            <span class="step-number">01.</span>
            <h4 class="step-title">Analisa Kebutuhan</h4>
            <p class="step-desc">
                Melakukan audit mendalam untuk memetakan tantangan teknis dan tujuan jangka panjang infrastruktur IT Anda secara menyeluruh.
            </p>
        </div>
        <div class="col-md-4">
            <span class="step-number">02.</span>
            <h4 class="step-title">Perencanaan Solusi</h4>
            <p class="step-desc">
                Menyusun skema solusi yang efisien, tepat guna, dan dirancang untuk mendukung skalabilitas pertumbuhan bisnis Anda.
            </p>
        </div>
        <div class="col-md-4">
            <span class="step-number">03.</span>
            <h4 class="step-title">Persiapan Implementasi</h4>
            <p class="step-desc">
                Menyiapkan perangkat serta konfigurasi sistem dalam lingkungan simulasi untuk menjamin keamanan sebelum proses implementasi.
            </p>
        </div>
        <div class="col-md-4">
            <span class="step-number">04.</span>
            <h4 class="step-title">Implementasi</h4>
            <p class="step-desc">
                Eksekusi teknis dilakukan secara bertahap dan sistematis guna meminimalkan hambatan pada operasional yang sedang berjalan.
            </p>
        </div>
        <div class="col-md-4">
            <span class="step-number">05.</span>
            <h4 class="step-title">Testing & Dokumentasi</h4>
            <p class="step-desc">
                Pengujian menyeluruh disertai penyerahan dokumentasi teknis yang rapi agar sistem transparan dan mudah dikelola di masa depan.
            </p>
        </div>
        <div class="col-md-4">
            <span class="step-number">06.</span>
            <h4 class="step-title">Support & Pendampingan</h4>
            <p class="step-desc">
                Memberikan dukungan teknis berkelanjutan sebagai layer eskalasi ahli untuk menjaga stabilitas dan performa sistem Anda.
            </p>
        </div>
    </div>
</div>