@extends('layouts.app')

@section('title', 'Paket Bundling')

@section('content')

<section class="service-detail">
  <div class="container">

    <span class="service-badge">Best Value</span>

    <h1>Paket Bundling Website + Desain</h1>
    <p class="subtitle">
      Solusi lengkap untuk branding dan digital presence.
      Lebih hemat, lebih praktis, dan siap dipakai.
    </p>

    <div class="service-cards">

      {{-- BASIC --}}
      <div class="service-item">
        <div class="icon">🚀</div>
        <h4>Paket Basic</h4>
        <p>
          Cocok untuk personal brand & UMKM yang baru mulai go digital.
        </p>
        <ul class="bundle-list">
          <li>✔ Landing Page Website</li>
          <li>✔ Desain Logo</li>
          <li>✔ Banner / Poster</li>
          <li>✔ Revisi Fleksibel</li>
        </ul>
      </div>

      {{-- BUSINESS --}}
      <div class="service-item featured">
        <div class="icon">🔥</div>
        <h4>Paket Business</h4>
        <p>
          Pilihan terbaik untuk bisnis yang ingin terlihat profesional.
        </p>
        <ul class="bundle-list">
          <li>✔ Company Profile Website</li>
          <li>✔ UI/UX Custom</li>
          <li>✔ Logo + Desain Sosmed</li>
          <li>✔ Banner Promosi</li>
        </ul>
      </div>

      {{-- PREMIUM --}}
      <div class="service-item">
        <div class="icon">💎</div>
        <h4>Paket Premium</h4>
        <p>
          Solusi all-in untuk bisnis yang siap scale.
        </p>
        <ul class="bundle-list">
          <li>✔ Website Custom / Toko Online</li>
          <li>✔ Authentication & Dashboard</li>
          <li>✔ Branding Visual Lengkap</li>
          <li>✔ Prioritas Support</li>
        </ul>
      </div>

    </div>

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
