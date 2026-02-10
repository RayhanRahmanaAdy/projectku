@extends('layouts.app')

@section('title', 'Layanan - Jasa Joki Website')

@section('content')

<section class="services">
  <div class="container">

    {{-- HEADER --}}
    <div class="services-header">
      <h1>Layanan Kami</h1>
      <p>
        Solusi profesional untuk website, desain, dan sistem digital.
        Dikerjakan rapi, cepat, dan sesuai kebutuhan kamu.
      </p>
    </div>

    {{-- GRID --}}
    <div class="services-grid">

      {{-- JOKI WEBSITE --}}
      <div class="service-card">
        <div class="service-icon">💻</div>
        <h3>Joki Website</h3>
        <p>
          Pembuatan website custom mulai dari landing page, company profile,
          sistem informasi, hingga website bisnis.
        </p>
        <a href="{{ route('layanan.joki-website') }}" class="service-btn">
          Lihat Detail →
        </a>
      </div>

      {{-- DESAIN GRAFIS --}}
      <div class="service-card">
        <div class="service-icon">🎨</div>
        <h3>Desain Grafis</h3>
        <p>
          Desain logo, feed Instagram, banner promosi, hingga kebutuhan visual
          brand agar terlihat profesional.
        </p>
        <a href="{{ route('layanan.desain-grafis') }}" class="service-btn">
          Lihat Detail →
        </a>
      </div>

      {{-- PAKET BUNDLING --}}
      <div class="service-card">
        <div class="service-icon">📦</div>
        <h3>Paket Bundling</h3>
        <p>
          Solusi hemat website + desain grafis sekaligus.
          Cocok untuk UMKM, startup, dan bisnis online.
        </p>
        <a href="{{ route('layanan.paket-bundling') }}" class="service-btn">
          Lihat Detail →
        </a>
      </div>

    </div>

    {{-- CTA --}}
    <div class="services-cta">
      <h2>Bingung Pilih Layanan?</h2>
      <p>Konsultasi gratis dan dapatkan solusi terbaik untuk project kamu.</p>
      <a href="https://wa.me/6287826716487" class="cta-btn">
        Konsultasi Sekarang
      </a>
    </div>

  </div>
</section>

@endsection
