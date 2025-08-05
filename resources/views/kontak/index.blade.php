@extends('layouts.main')

@section('content')
<!-- ======= Contact Us Section ======= -->
<section id="contact" class="contact" style="padding-top: 50px;">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Pengaduan</h2>
    </div>

    <div class="row gy-4">
      <!-- Lokasi Desa -->
      <div class="col-lg-6 d-flex" data-aos="fade-up">
        <div class="info-box w-100">
          <i class="bx bx-map"></i>
          <h3>Lokasi Desa</h3>
          <div class="card-body p-2">
            <iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" id="gmap_canvas" src="https://maps.google.com/maps?width=520&amp;height=402&amp;hl=en&amp;q={{ urlencode($kontak->lokasi) }}&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
          </div>
        </div>
      </div>

      <!-- Kontak Email dan WhatsApp -->
      <div class="col-lg-6 d-flex flex-column gap-4" data-aos="fade-up">
        <!-- Email -->
        <div class="info-box flex-fill d-flex flex-column justify-content-center align-items-center text-center py-4">
          <i class="bx bx-envelope mb-2"></i>
          <h3>Email Desa</h3>
          <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $kontak->email }}"
             class="email-button mt-2" target="_blank" rel="noopener noreferrer">
             <i class="bx bxl-gmail"></i> {{ $kontak->email }}
          </a>
        </div>

        <!-- WhatsApp -->
        @php
          $nomorWa = '62' . ltrim($kontak->no_hp, '0');
          $pesan = rawurlencode("Halo desa Licin\nSaya Nama : \nrt/rw : \nKatagori : \nSaya ingin menyampaikan : ");
        @endphp

        <div class="info-box flex-fill d-flex flex-column justify-content-center align-items-center text-center py-4">
          <i class="bx bx-phone-call mb-2"></i>
          <h3>Nomor HP Desa</h3>
          <a href="https://wa.me/{{ $nomorWa }}?text={{ $pesan }}"
             class="whatsapp-button mt-2" target="_blank">
             <i class="bx bxl-whatsapp"></i> {{ $kontak->no_hp }}
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Custom Button Styling -->
<style>
  .whatsapp-button, .email-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    transform-origin: center;
    text-decoration: none;
    color: white;
  }

  .whatsapp-button {
    background: linear-gradient(135deg, #25D366, #1ebea5);
  }

  .email-button {
    background: linear-gradient(135deg, #d44638, #c23321);
  }

  .whatsapp-button:hover, .email-button:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    text-decoration: none;
  }

  .whatsapp-button i, .email-button i {
    font-size: 22px;
    transition: transform 0.3s ease;
  }

  .whatsapp-button:hover i, .email-button:hover i {
    transform: rotate(-10deg) scale(1.2);
  }
</style>
@endsection
