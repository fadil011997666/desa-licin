@extends('layouts.main')

@section('content')
<style>
.foto-organisasi {
    width: 100%;
    height: 380px;
    object-fit: cover;
    border-radius: 8px;
}
</style>


    <div class="container">

        {{-- Karang Taruna --}}
        <div class="section-title">
            <h2>Karang Taruna Desa Licin</h2>
        </div>

        <div class="row">
            @foreach ($karangTaruna as $item)
            <div class="col-xl-3 my-3" data-aos="fade-up">
                <div class="member">
                    <div class="pic">
                        <img src="{{ asset('storage/' . $item->foto) }}" class="img-fluid foto-organisasi" alt="{{ $item->nama }}">
                    </div>
                    <div class="member-info text-center mt-2">
                        <h4>{{ $item->nama }}</h4>
                        <span>{{ $item->jabatan }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- BPD --}}
        <div class="section-title mt-5">
            <h2>BPD (Badan Permusyawaratan Desa)</h2>
        </div>

        <div class="row">
            @foreach ($bpds as $bpd)
            <div class="col-xl-3 my-3" data-aos="fade-up">
                <div class="member">
                    <div class="pic">
                        <img src="{{ asset('storage/' . $bpd->foto) }}" class="img-fluid foto-organisasi" alt="{{ $bpd->nama }}">
                    </div>
                    <div class="member-info text-center mt-2">
                        <h4>{{ $bpd->nama }}</h4>
                        <span>{{ $bpd->jabatan }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- LPMD --}}
        <div class="section-title mt-5">
            <h2>LPMD (Lembaga Pemberdayaan Masyarakat Desa)</h2>
        </div>

        <div class="row">
            @foreach ($lpmds as $lpmd)
            <div class="col-xl-3 my-3" data-aos="fade-up">
                <div class="member">
                    <div class="pic">
                        <img src="{{ asset('storage/' . $lpmd->foto) }}" class="img-fluid foto-organisasi" alt="{{ $lpmd->nama }}">
                    </div>
                    <div class="member-info text-center mt-2">
                        <h4>{{ $lpmd->nama }}</h4>
                        <span>{{ $lpmd->jabatan }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
@endsection
