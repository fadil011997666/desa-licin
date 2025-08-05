@extends('layouts.main')

@section('content')

    <div class="section-title">
        <h2>Gallery</h2>
    </div>
    <div class="container">
        <div class="row">
            @foreach ($galerrys as $index => $gallery)
                <div class="col-lg-3">
                    <picture>
                        <img src="{{ asset('storage/' . $gallery->gambar) }}"
                            class="img-fluid img-thumbnail gallery-img zoomable-image"
                            alt="Gallery" data-index="{{ $index }}"
                            style="width: 300px; height: 200px; object-fit: cover; cursor: pointer;">
                        <p>{{ $gallery->keterangan }}</p>
                    </picture>
                </div>
            @endforeach
        </div>
        <div class="paginate my-3" style="text-align: center">
            {{ $galerrys->links() }}
        </div>
    </div>
</section>

<!-- Modal dengan Carousel -->
<div class="modal fade" id="zoomImageModal" tabindex="-1" aria-labelledby="zoomImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0">
                <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($galerrys as $index => $gallery)
                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $gallery->gambar) }}" class="d-block w-100 rounded"
                                    style="max-height: 80vh; object-fit: contain; margin: auto;" alt="...">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Selanjutnya</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const images = document.querySelectorAll('.zoomable-image');
        const carousel = new bootstrap.Carousel(document.getElementById('galleryCarousel'));

        images.forEach((img, index) => {
            img.addEventListener('click', function () {
                const carouselElement = document.getElementById('galleryCarousel');
                const modal = new bootstrap.Modal(document.getElementById('zoomImageModal'));

                // Aktifkan slide yang sesuai dengan gambar yang diklik
                const items = carouselElement.querySelectorAll('.carousel-item');
                items.forEach((item, i) => {
                    item.classList.remove('active');
                    if (i === index) {
                        item.classList.add('active');
                    }
                });

                modal.show();
            });
        });
    });
</script>

