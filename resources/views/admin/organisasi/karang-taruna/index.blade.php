@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-header bg-primary">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title fw-semibold text-white">Karang Taruna</h5>
                    </div>
                    <div class="col-6 text-right">
                        <a href="/organisasi" class="btn btn-warning float-end me-2" target="_blank">Live Preview</a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="mb-3">
                    <a href="{{ route('admin.karang-taruna.create') }}" class="btn btn-success">Tambah Karang Taruna</a>
                </div>

                <div class="row">
                    @foreach ($karangTarunas as $item)
                    <div class="col-xl-3 my-3" data-aos="fade-up">
                        <div class="member">
                            <div class="pic">
                                <img src="{{ asset('storage/' . $item->foto) }}" class="img-fluid" alt="{{ $item->nama }}">
                            </div>
                            <div class="member-info my-2 text-center">
                                <h4>{{ $item->nama }}</h4>
                                <p>{{ $item->jabatan }}</p>
                                <a href="{{ route('admin.karang-taruna.edit', $item->id) }}" class="btn btn-warning">Edit</a>

                                <form id="delete-karangtaruna-{{ $item->id }}" action="{{ route('admin.karang-taruna.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('delete')
                                    <button type="button" class="btn btn-danger swal-confirm" data-form="delete-karangtaruna-{{ $item->id }}">Hapus</button>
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
