@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-header bg-primary">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title fw-semibold text-white">Tambah Karang Taruna</h5>
                    </div>
                    <div class="col-6 text-right">
                        <a href="{{ route('admin.karang-taruna.index') }}" class="btn btn-warning float-end">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.karang-taruna.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama" id="nama" value="{{ old('nama') }}">
                        @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="jabatan" id="jabatan" value="{{ old('jabatan') }}">
                        @error('jabatan') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <img class="img-preview img-fluid mb-3 mt-2" id="preview" style="border-radius: 5px; max-height:300px;">
                        <label for="foto" class="form-label">Foto <span class="text-danger">*</span></label>
                        <input class="form-control" type="file" name="foto" id="foto" onchange="previewImage()">
                        @error('foto') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary float-end">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    function previewImage() {
        document.getElementById('preview').src = URL.createObjectURL(event.target.files[0]);
    }
</script>
@endsection
