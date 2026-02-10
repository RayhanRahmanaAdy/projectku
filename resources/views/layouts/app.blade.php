<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Jasa Joki Website')</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">
      <a href="{{ route('home') }}" class="logo-wrap">
        <img src="{{ asset('images/logo/logo.jpeg') }}" alt="JasaJoki Logo">
        <span>Joki Verse</span>
      </a>
    </div>
    <nav>
      <ul>
        <li>
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home*') ? 'active' : '' }}">
            Home
          </a>
        </li>
        <li class="nav-dropdown">
          <a href="{{ route('layanan') }}"
            class="{{ request()->routeIs('layanan*') ? 'active' : '' }}">
            Layanan
          </a>

          <ul class="dropdown">
            <li>
              <a href="{{ route('layanan.joki-website') }}"
                class="{{ request()->routeIs('layanan.joki-website') ? 'active' : '' }}">
                Joki Website
              </a>
            </li>
            <li>
              <a href="{{ route('layanan.desain-grafis') }}"
                class="{{ request()->routeIs('layanan.desain-grafis') ? 'active' : '' }}">
                Desain Grafis
              </a>
            </li>
            <li>
              <a href="{{ route('layanan.paket-bundling') }}"
                class="{{ request()->routeIs('layanan.paket-bundling') ? 'active' : '' }}">
                Paket Bundling
              </a>
            </li>
          </ul>
        </li>
        <li>
          <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio*') ? 'active' : '' }}">
            Portofolio
          </a>
        </li>
        <li>
          <a href="{{ route('testimoni') }}" class="{{ request()->routeIs('testimoni*') ? 'active' : '' }}">
            Testimoni
          </a>
        </li>
        <li>
          <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog*') ? 'active' : '' }}">
            Blog
          </a>
        </li>
        <li>
          <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak*') ? 'active' : '' }}">
            Kontak
          </a>
        </li>
      </ul>
    </nav>
    <a href="https://wa.me/6287826716487"  class="cta-btn">Konsultasi Gratis</a>
  </div>
</header>

{{-- 🔽 ISI HALAMAN AKAN MASUK DI SINI --}}
<main>
  @yield('content')
</main>

<footer class="footer">
  <div class="footer-container">

    <!-- BRAND -->
    <div class="footer-col">
      <h3 class="footer-logo">Joki Verse</h3>
      <p>
        Jasa joki website & desain grafis profesional untuk UMKM, personal
        branding, dan bisnis online.
      </p>
    </div>

    <!-- MENU -->
    <div class="footer-col">
      <h4>Layanan</h4>
      <ul>
        <li>
            <a href="{{ route('layanan.joki-website') }}">
                Joki Website
            </a>
        </li>
        <li>
            <a href="{{ route('layanan.desain-grafis') }}">
                Desain Grafis
            </a>
        </li>
        <li>
            <a href="{{ route('layanan.paket-bundling') }}">
                Paket Bundling
            </a>
        </li>
      </ul>
    </div>

    <!-- INFO -->
    <div class="footer-col">
      <h4>Perusahaan</h4>
      <ul>
        <li>
          <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak*') ? 'active' : '' }}">
            Tentang Kami
          </a>
        </li>
        <li>
          <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio*') ? 'active' : '' }}">
            Portofolio
          </a>
        </li>
        <li>
          <a href="{{ route('testimoni') }}" class="{{ request()->routeIs('testimoni*') ? 'active' : '' }}">
            Testimoni
          </a>
        </li>
        <li>
          <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog*') ? 'active' : '' }}">
            Blog
          </a>
        </li>
      </ul>
    </div>

    <!-- KONTAK -->
    <div class="footer-col">
      <h4>Kontak</h4>
      <p>WhatsApp: 087826716487</p>
      <p>Email: jokiverse28@gmail.com</p>
      <a href="https://wa.me/6287826716487" class="footer-cta">Konsultasi Gratis</a>
    </div>

  </div>

  <div class="footer-bottom">
    © 2026 JokiVerse. All rights reserved.
  </div>
</footer>

</body>
</html>
