<!-- ======= Header ======= -->
<header id="header" class="d-flex align-items-center">
  <div class="container d-flex align-items-center">

    <div class="logo me-auto">
      <h1><a href="/">
          <img src="{{ asset('storage/' . $logo->logo) }}" alt="Logo">
        </a></h1>
    </div>

    <nav id="navbar" class="navbar">
      <ul>
        <li><a class="nav-link scrollto {{ Request::is('/') ? 'active' : '' }}" href="/">Beranda</a></li>

        <li class="dropdown {{ Request::is('wilayah*', 'sejarah*', 'visi-misi*', 'perangkat-desa*', 'organisasi*', 'peta-desa*', 'data-desa*') ? 'active' : '' }}">
          <a href="#"><span>Profil Desa</span> <i class="bi bi-chevron-down"></i></a>
          <ul class="dropdown-menu">
            <li><a href="/wilayah" class="{{ Request::is('wilayah*') ? 'active' : '' }}">Wilayah</a></li>
            <li><a href="/sejarah" class="{{ Request::is('sejarah*') ? 'active' : '' }}">Sejarah</a></li>
            <li><a href="/visi-misi" class="{{ Request::is('visi-misi*') ? 'active' : '' }}">Visi & Misi</a></li>
            <li><a href="/perangkat-desa" class="{{ Request::is('perangkat-desa*') ? 'active' : '' }}">Aparat Desa</a></li>
            <li><a href="/organisasi" class="{{ Request::is('organisasi*') ? 'active' : '' }}">Organisasi Desa</a></li>
            <li><a href="/peta-desa" class="{{ Request::is('peta-desa*') ? 'active' : '' }}">Peta Desa</a></li>
            <li><a href="/data-desa" class="{{ Request::is('data-desa*') ? 'active' : '' }}">Data Desa</a></li>
          </ul>
        </li>

        <li class="dropdown {{ Request::is('pengumuman*', 'berita*', 'gallery*', 'apbdesa*') ? 'active' : '' }}">
          <a href="#"><span>Informasi</span> <i class="bi bi-chevron-down"></i></a>
          <ul class="dropdown-menu">
            <li><a href="/pengumuman" class="{{ Request::is('pengumuman*') ? 'active' : '' }}">Pengumuman</a></li>
            <li><a href="/berita" class="{{ Request::is('berita*') ? 'active' : '' }}">Berita</a></li>
            <li><a href="/gallery" class="{{ Request::is('gallery*') ? 'active' : '' }}">Gallery</a></li>
            <li><a href="/apbdesa" class="{{ Request::is('apbdesa*') ? 'active' : '' }}">APBDesa</a></li>
          </ul>
        </li>

        <li><a class="nav-link scrollto {{ Request::is('umkm*') ? 'active' : '' }}" href="/umkm">Umkm</a></li>
        <li><a class="nav-link scrollto {{ Request::is('layanan*') ? 'active' : '' }}" href="/layanan">Objek Wisata</a></li>
        <li><a class="nav-link scrollto {{ Request::is('kontak*') ? 'active' : '' }}" href="/kontak">Pengaduan</a></li>
        <li><a class="nav-link scrollto {{ Request::is('login') ? 'active' : '' }}" href="/login">Masuk</a></li>
      </ul>
      <i class="bi bi-list mobile-nav-toggle"></i>
    </nav><!-- .navbar -->

  </div>
</header><!-- End Header -->

