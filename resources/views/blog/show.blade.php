@extends('layouts.app')

@section('title', $post['title'].' - Blog')

@section('content')

<section class="blog-detail">
  <div class="container">

    <div class="blog-detail-header">
      <span class="blog-badge">{{ $post['category'] }}</span>
      <h1>{{ $post['title'] }}</h1>
      <p class="blog-meta">
        Diposting oleh <strong>JasaJoki</strong> · {{ $post['date'] }}
      </p>
    </div>

    <div class="blog-detail-image">
      <img src="{{ asset($post['image']) }}" alt="{{ $post['title'] }}">
    </div>

    <div class="blog-detail-content">
      {!! nl2br(e($post['content'])) !!}
    </div>

    <div class="blog-cta">
      <h3>Punya Project Serupa?</h3>
      <p>Konsultasikan kebutuhan website atau sistem kamu bersama tim profesional kami.</p>
      <a href="https://wa.me/6287826716487" class="cta-btn">
        Konsultasi via WhatsApp
      </a>
    </div>

  </div>
</section>

@endsection
