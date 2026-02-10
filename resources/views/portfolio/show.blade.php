@extends('layouts.app')

@section('title', $portfolio['title'].' - Portofolio')

@section('content')

<section class="portfolio-detail">
  <div class="container">

    {{-- HEADER --}}
    <div class="detail-header">
      <span class="badge">{{ $portfolio['category'] }}</span>

      <h1>{{ $portfolio['title'] }}</h1>

      <p>{{ $portfolio['description'] }}</p>

      <a href="https://wa.me/6287826716487" class="cta-btn">
        Konsultasi Project Serupa
      </a>
    </div>

    {{-- IMAGE --}}
    <div class="detail-image">
      <img src="{{ asset($portfolio['image']) }}" alt="{{ $portfolio['title'] }}">
    </div>

    {{-- INFO --}}
    <div class="detail-info">

      <h3>Fitur Utama</h3>
      <ul>
        @foreach ($portfolio['features'] as $feature)
          <li>✔ {{ $feature }}</li>
        @endforeach
      </ul>

      <h3>Teknologi yang Digunakan</h3>
      <p>{{ $portfolio['tech'] }}</p>

    </div>

  </div>
</section>

@endsection
