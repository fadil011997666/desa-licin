@extends('layouts.main')

@section('content')
    
        <div class="section-title text-center mb-5">
            <h2 data-aos="zoom-in" data-aos-duration="1000">Object Wisata</h2>
        </div>
        <div class="container">
            <div class="row">
                @foreach ($layanans as $layanan)
                    <div class="col-lg-4 mb-4" data-aos="zoom-in-up" data-aos-delay="{{ $loop->index * 150 }}" data-aos-duration="800">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden" style="transition: transform 0.4s ease, box-shadow 0.4s ease;" onmouseover="this.style.transform='scale(1.03)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">
                            {{-- Gambar --}}
                            @if ($layanan->gambar)
                                <div style="width: 100%; height: 230px; overflow: hidden; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ asset('storage/' . $layanan->gambar) }}"
                                         alt="{{ $layanan->layanan }}"
                                         class="img-fluid"
                                         style="object-fit: contain; max-height: 100%; width: 100%; transition: transform 0.5s ease;"
                                         onmouseover="this.style.transform='scale(1.05)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                </div>
                            @endif

                            {{-- Accordion --}}
                            <div class="card-body">
                                <div class="accordion" id="accordionExample{{ $layanan->id }}">
                                    <div class="accordion-item border-0">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed fw-semibold" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $layanan->id }}"
                                                aria-expanded="false"
                                                aria-controls="collapse{{ $layanan->id }}"
                                                style="transition: background 0.3s ease;">
                                                {{ $layanan->layanan }}
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $layanan->id }}" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionExample{{ $layanan->id }}">
                                            <div class="accordion-body">
                                                {!! $layanan->persyaratan !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
