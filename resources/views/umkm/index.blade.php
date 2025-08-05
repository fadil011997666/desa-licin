@extends('layouts.main')

@section('content')
<style>
    .btn-custom {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        justify-content: center;
    }

    .btn-wa {
        background: linear-gradient(135deg, #25D366, #1ebea5);
        color: white;
    }

    .btn-wa:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        color: white;
    }

    .btn-wa:hover i {
        transform: rotate(-10deg) scale(1.2);
        transition: transform 0.3s ease;
    }

    .btn-detail {
        background: linear-gradient(135deg, #facc15, #fbbf24);
        color: #000;
    }

    .btn-detail:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 8px 20px rgba(251, 191, 36, 0.4);
        color: #000;
    }

    .button-group {
        text-align: center;
    }
</style>


    <div class="container">
        <div class="section-title">
            <h2>UMKM Desa</h2>
        </div>
        <div class="row">
            @foreach ($umkms as $umkm)
            @php
                $noWa = '62' . ltrim($umkm->no_hp, '0');
            @endphp
            <div class="col-lg-4 col-md-6 mb-3" data-aos="fade-up">
                <div class="count-box news-card">
                    <div class="card h-100 d-flex flex-column justify-content-between">
                        <img src="{{ asset('storage/' . $umkm->foto) }}" alt="Foto UMKM" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title text-center"><b>{{ $umkm->produk }}</b></h5>
                            <p class="card-text text-center"><i class="bi bi-tag"></i>&nbsp; Rp {{ number_format($umkm->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="px-3 pb-4 button-group">
                            <a class="btn-custom btn-wa d-inline-block mb-2" href="https://wa.me/{{ $umkm->no_hp }}?text=Halo%20saya%20tertarik%20dengan%20produk%20{{ urlencode($umkm->produk) }}" target="_blank">
                                <i class="bi bi-whatsapp"></i> Hubungi Penjual
                            </a>
                            <br>
                            <a class="btn-custom btn-detail d-inline-block" href="/umkm/{{ $umkm->slug }}">
                                <i class="bi bi-eye"></i> Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="paginate my-3 text-center">
            {{ $umkms->links() }}
        </div>
    </div>
</section>
@endsection
