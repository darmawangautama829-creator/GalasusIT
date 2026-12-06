@extends('layouts.app')
@include('partials.header')
@section('title', 'About')

@section('content')
<br>
<div class="why-us-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <img src="{{ asset('images/GALASUS.jpg') }}" alt="Mengapa Memilih Galasus" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-6">
                <h2 class="font-serif mb-3" style="font-family: 'Playfair Display', serif; font-size: 2.2rem;">Mengapa Memilih Galasus?</h2>
                <p class="text-muted mb-4" style="font-size: 0.95rem;">
                    Kami percaya teknologi harus menjadi akselerator bisnis, bukan penghambat. Fokus kami adalah menghadirkan sistem yang terencana matang, diimplementasikan dengan presisi, dan mudah dikelola untuk pertumbuhan jangka panjang Anda.
                </p>
                <div class="accordion accordion-flush" id="whyGalasusAccordion">
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button px-0 font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Standar Ahli & Terencana
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#whyGalasusAccordion">
                            <div class="accordion-body px-0 text-muted" style="font-size: 0.9rem;">
                                Bekerja dengan standar pengerjaan yang teliti dan terorganisir, memastikan hasil akhir sistem Anda stabil serta mudah dikelola dalam jangka panjang.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed px-0 font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Transparansi & Edukasi Solusi
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#whyGalasusAccordion">
                            <div class="accordion-body px-0 text-muted" style="font-size: 0.9rem;">
                                Selalu memberikan penjelasan teknis yang terbuka dan pendampingan solusi secara jelas.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed px-0 font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                Efisiensi Investasi Teknologi
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#whyGalasusAccordion">
                            <div class="accordion-body px-0 text-muted" style="font-size: 0.9rem;">
                                Optimalisasi perancangan anggaran IT yang berfokus pada kebutuhan utama bisnis.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed px-0 font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                Kemitraan Jangka Panjang
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#whyGalasusAccordion">
                            <div class="accordion-body px-0 text-muted" style="font-size: 0.9rem;">
                                Menjadi mitra terpercaya yang siap mendukung perkembangan infrastruktur IT Anda secara konsisten.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
