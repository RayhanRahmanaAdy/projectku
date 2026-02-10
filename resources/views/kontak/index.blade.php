@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')

<section class="contact">
  <div class="container">

    {{-- HEADER --}}
    <div class="contact-header">
      <h1>Hubungi Kami</h1>
      <p>
        Punya project? Konsultasikan sekarang dan dapatkan solusi terbaik
        untuk kebutuhan website dan desain kamu.
      </p>
    </div>

    {{-- GRID --}}
    <div class="contact-grid">

      {{-- INFO --}}
      <div class="contact-info">
        <h3>Informasi Kontak</h3>
        <p>Kami siap membantu berbagai kebutuhan digital kamu.</p>

        <ul class="contact-list">
          <li>📧 Email: jokiverse28@gmail.com</li>
          <li>📱 WhatsApp: +62 878-2671-6487</li>
          <li>⏰ Jam Kerja: Senin – Sabtu (09.00 – 21.00)</li>
        </ul>

        <a href="https://wa.me/6287826716487" class="cta-btn">
          Chat via WhatsApp
        </a>
      </div>

      {{-- FORM --}}
      <div class="contact-form">
        <h3>Kirim Pesan</h3>

        <form>
          <div class="form-group">
            <input type="text" placeholder="Nama Lengkap">
          </div>

          <div class="form-group">
            <input type="email" placeholder="Email">
          </div>

          <div class="form-group">
            <textarea rows="5" placeholder="Ceritakan kebutuhan project kamu"></textarea>
          </div>

          <button type="submit" class="form-btn">
            Kirim Pesan
          </button>
        </form>
      </div>

    </div>

  </div>
</section>

@endsection
