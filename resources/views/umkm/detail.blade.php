@extends('layouts.main')

@section('content')
<style>
    .btn-custom {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        transform-origin: center;
    }

    .btn-custom i {
        font-size: 18px;
        transition: transform 0.3s ease;
    }

    .contact-seller {
        background: linear-gradient(135deg, #25D366, #1ebea5);
        color: white;
    }

    .contact-seller:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        color: white;
    }

    .contact-seller:hover i {
        transform: rotate(-10deg) scale(1.2);
    }
</style>

<section class="counts section-bg" style="padding-top: 100px;">
    <div class="container">
        <div class="section-title">
            <h2>Detail Produk</h2>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row p-4">
                        <div class="col-lg-4">
                            <img src="{{ asset('storage/' . $umkm->foto) }}" alt="Gambar produk" class="img-fluid">
                        </div>
                        <div class="col-lg-8">
                            <div class="card-body">
                                <h2 class="card-title"><b>{{ $umkm->produk }}</b></h2>
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td>Harga</td>
                                            <td>:</td>
                                            <td>Rp. {{ number_format($umkm->harga, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Deskripsi</td>
                                            <td>:</td>
                                            <td>{!! $umkm->deskripsi !!}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <a href="https://wa.me/{{ $umkm->no_hp }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $umkm->produk) }}"
                                    class="btn btn-custom contact-seller" target="_blank">
                                    <i class="fab fa-whatsapp"></i> Hubungi Penjual
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
