@extends('layouts.main')

@section('content')
    <style>
        .btn-readmore {
            padding: 4px 10px;
            font-size: 0.8rem;
            border-radius: 4px;
            background-color: #0d9488;
            color: white;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-readmore:hover {
            background-color: #0f766e;
        }

        .card-title {
            font-size: 1.1rem;
            color: #1e293b;
        }

        .card-body span {
            font-size: 0.8rem;
            color: #64748b;
        }

        .card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .readmore-container {
            margin-top: auto;
            text-align: right;
        }
    </style>

        <div class="section-title">
            <h2>Pengumuman</h2>
        </div>
        <div class="container">
            <div class="row">
                @foreach ($pengumumans as $pengumuman)
                    <div class="col-md-4">
                        <div class="card mb-4 shadow-sm border-0 h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title"><b>{{ $pengumuman->judul }}</b></h5>
                                <span><i class="bi bi-clock-fill"></i> {{ $pengumuman->created_at->diffForHumans() }}</span>
                                <p class="mt-3">{!! $pengumuman->excerpt !!}</p>
                                <div class="readmore-container">
                                    <a href="/pengumuman/{{ $pengumuman->slug }}" class="btn-readmore">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="paginate my-3 text-center">
                {{ $pengumumans->links() }}
            </div>
        </div>
    </section>
@endsection
