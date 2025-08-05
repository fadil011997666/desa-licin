@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-header bg-primary">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title fw-semibold text-white">Edit Sarana & Prasarana</h5>
                    </div>
                    <div class="col-6 text-right">
                        <a href="/admin/sarana-prasarana" class="btn btn-warning float-end">Kembali</a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" action="/admin/sarana-prasarana/{{ $sarana->id }}">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Sarana/Prasarana <span style="color: red">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $sarana->nama) }}">
                        @error('nama')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span style="color: red">*</span></label>
                        <input type="text" class="form-control" id="kategori" name="kategori" value="{{ old('kategori', $sarana->kategori) }}">
                        @error('kategori')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah <span style="color: red">*</span></label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" value="{{ old('jumlah', $sarana->jumlah) }}">
                        @error('jumlah')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary float-end">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
