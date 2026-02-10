@extends('layouts.app')

@section('title', 'Testimoni Klien')

@section('content')

<section class="testimonials">
  <div class="container">

    {{-- HEADER --}}
    <div class="testimonial-header">
      <h1>Apa Kata Klien Kami?</h1>
      <p>
        Kepuasan klien adalah prioritas utama kami.
        Berikut pengalaman mereka setelah menggunakan jasa kami.
      </p>
    </div>

    {{-- GRID --}}
    <div class="testimonial-grid">
      @foreach ($testimonials as $item)
        <div class="testimonial-card">

          <div class="testimonial-rating">
            @for ($i = 0; $i < $item['rating']; $i++)
              ⭐
            @endfor
          </div>

          <p class="testimonial-text">
            “{{ $item['text'] }}”
          </p>

          <div class="testimonial-user">
            <img src="{{ asset($item['avatar']) }}" alt="{{ $item['name'] }}">
            <div>
              <h4>{{ $item['name'] }}</h4>
              <span>{{ $item['role'] }}</span>
            </div>
          </div>

        </div>
      @endforeach
    </div>

    {{-- CTA --}}
    <div class="testimonial-cta">
      <h2>Siap Jadi Klien Selanjutnya?</h2>
      <p>Konsultasi gratis dan mulai project kamu hari ini.</p>
      <a href="https://wa.me/6287826716487" class="cta-btn">
        Konsultasi Sekarang
      </a>
    </div>

  </div>
</section>

@endsection
