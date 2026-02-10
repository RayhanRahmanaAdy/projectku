@extends('layouts.app')

@section('title', 'Portofolio - Jasa Joki Website')

@section('content')

<section class="portfolio">
  <div class="container">

    <div class="portfolio-header">
      <h1>Portofolio Kami</h1>
      <p>Beberapa project website & sistem yang pernah kami kerjakan</p>
    </div>

    <div class="portfolio-grid">
  @foreach ($portfolios as $item)
    <div class="portfolio-card">

      <div class="portfolio-image">
        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">

        <div class="portfolio-overlay">
          <a href="{{ url('/portofolio/'.$item['slug']) }}">
            Lihat Studi Kasus
          </a>
        </div>
      </div>

      <div class="portfolio-content">
        <span class="portfolio-category">{{ $item['category'] }}</span>

        <h3>{{ $item['title'] }}</h3>

        <p>{{ $item['tech'] }}</p>

        {{-- OPTIONAL STORY --}}
        @if (!empty($item['value']))
          <div class="portfolio-value">
            {{ $item['value'] }}
          </div>
        @endif
      </div>

    </div>
  @endforeach
</div>


  </div>
</section>

@endsection 
