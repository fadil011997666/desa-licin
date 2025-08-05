@extends('layouts.main')

@section('content')
<style>
.foto-perangkat-desa {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 8px;
}
</style>

    <div class="container">

      <div class="section-title">
        <h2>Aparat Desa Licin</h2>
      </div>

      <div class="row">
        @foreach ($perangkatDesa as $perangkat)
          <div class="col-xl-3 my-3" data-aos="fade-up">
              <div class="member">
                <div class="pic"><img src="{{ asset('storage/' . $perangkat->foto) }}" class="img-fluid foto-perangkat-desa" alt=""></div>
                <div class="member-info">
                  <h4>{{ $perangkat->nama }}</h4>
                  <span>{{ $perangkat->jabatan }}</span>
                </div>
              </div>
          </div>
        @endforeach
      </div>

    </div>
  </section>
@endsection
