@extends('layouts.app')

@section('title', 'Home - Jasa Joki Website')

@section('content')

{{-- HERO SLIDER --}}
<section class="hero">
  <div class="slides">
    <div class="slide">
      <div class="slide-content">
        <h1>Wujudkan Website Impianmu</h1>
        <p>Jasa joki website dan desain grafis profesional.</p>
        <a href="#" class="cta-btn">Mulai Sekarang</a>
      </div>
      <img src="{{ asset('images/slider/slide-1.png') }}" alt="Hero Slide">
    </div>

    <div class="slide">
      <div class="slide-content">
        <h1>Desain Profesional untuk Brandmu</h1>
        <p>Logo, sosial media, dan website.</p>
        <a href="#" class="cta-btn">Lihat Layanan</a>
      </div>
      <img src="{{ asset('images/slider/slide-1.png') }}" alt="Hero Slide">
    </div>

    <div class="slide">
      <div class="slide-content">
        <h1>Paket Bundling Lebih Hemat</h1>
        <p>Cocok untuk UMKM & bisnis online.</p>
        <a href="#" class="cta-btn">Pilih Paket</a>
      </div>
      <img src="{{ asset('images/slider/slide-1.png') }}" alt="Hero Slide">
    </div>
  </div>
</section>

<section class="trust">
  <div class="container trust-grid">
    <div class="trust-item">
      <h3>100+</h3>
      <p>Project Selesai</p>
    </div>
    <div class="trust-item">
      <h3>Revisi</h3>
      <p>Fleksibel & Aman</p>
    </div>
    <div class="trust-item">
      <h3>Privasi</h3>
      <p>Data Terjamin</p>
    </div>
    <div class="trust-item">
      <h3>Fast</h3>
      <p>Respon Cepat</p>
    </div>
  </div>
</section>

<section class="why-us">
  <div class="container">
    <h2>Kenapa Pilih JasaJoki?</h2>

    <div class="why-grid">
      <div class="why-card">💼 Profesional & Berpengalaman</div>
      <div class="why-card">⚡ Proses Cepat & Rapi</div>
      <div class="why-card">🔒 Aman & Tanpa Ribet</div>
      <div class="why-card">💬 Konsultasi Gratis</div>
    </div>
  </div>
</section>

<section class="home-portfolio">
  <div class="container">
    <h2>Project yang Pernah Kami Kerjakan</h2>

    <div class="portfolio-preview">
      <div class="preview-card">E-Commerce</div>
      <div class="preview-card">Chatbot</div>
      <div class="preview-card">SPK Beasiswa</div>
      <div class="preview-card">Landing Page</div>
    </div>
  </div>
</section>

@endsection
