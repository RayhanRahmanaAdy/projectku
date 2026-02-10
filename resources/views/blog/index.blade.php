@extends('layouts.app')

@section('title','Blog & Insight Digital')

@section('content')
<section class="blog">
  <div class="container">

    {{-- Header --}}
    <div class="blog-header">
      <h1>Blog & Insight Digital</h1>
      <p>Tips, panduan, dan insight seputar website & bisnis digital</p>
    </div>

    {{-- Featured --}}
    @foreach($posts as $post)
      @if($post['featured'])
      <div class="blog-featured">
        <img src="{{ asset($post['image']) }}">
        <div class="featured-content">
          <span class="badge">{{ $post['category'] }}</span>
          <h2>{{ $post['title'] }}</h2>
          <p>{{ $post['excerpt'] }}</p>
          <a href="{{ route('blog.show',$post['slug']) }}" class="btn btn-outline-warning">Baca Artikel →</a>
        </div>
      </div>
      @endif
    @endforeach

    {{-- Blog Grid --}}
    <div class="blog-grid">
      @foreach($posts as $post)
        @if(!$post['featured'])
        <div class="blog-card">
          <img src="{{ asset($post['image']) }}">
          <div class="blog-content">
            <span class="badge">{{ $post['category'] }}</span>
            <h3>{{ $post['title'] }}</h3>
            <p>{{ $post['excerpt'] }}</p>
            <a href="{{ route('blog.show',$post['slug']) }}">Baca →</a>
          </div>
        </div>
        @endif
      @endforeach
    </div>

  </div>
</section>
@endsection
