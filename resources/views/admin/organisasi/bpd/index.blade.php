@extends('admin.layouts.main')

@section('content')

<div class="row">
  <div class="col-lg-12 d-flex align-items-stretch">
    <div class="card w-100">
      <div class="card-header bg-primary">
        <div class="row align-items-center">
          <div class="col-6">
            <h5 class="card-title fw-semibold text-white">BPD</h5>
          </div>
          <div class="col-6 text-right">
            <a href="/bpd" target="_blank" class="btn btn-warning float-end">Live Preview</a>
          </div>
        </div>
      </div>

      <div class="card-body">
        @if (session()->has('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        <div class="row">
          <div class="button">
            <a href="{{ route('admin.bpd.create') }}" class="btn btn-success my-3">Tambah Anggota BPD</a>
          </div>

          @foreach ($bpds as $bpd)
          <div class="col-xl-3 my-3" data-aos="fade-up">
            <div class="member">
              <div class="pic">
                <img src="{{ asset('storage/' . $bpd->foto) }}" class="img-fluid" alt="{{ $bpd->nama }}">
              </div>
              <div class="member-info text-center my-2">
                <h4>{{ $bpd->nama }}</h4>
                <p>{{ $bpd->jabatan }}</p>
                <a href="{{ route('admin.bpd.edit', $bpd->id) }}" class="btn btn-warning">Edit</a>

                {{-- Form dengan ID unik --}}
                <form id="delete-bpd-{{ $bpd->id }}" action="{{ route('admin.bpd.destroy', $bpd->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="button" class="btn btn-danger swal-confirm" data-form="delete-bpd-{{ $bpd->id }}">Hapus</button>
                </form>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

    </div>
  </div>
</div>

@endsection
