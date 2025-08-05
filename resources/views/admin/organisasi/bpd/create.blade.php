@extends('admin.layouts.main')

@section('content')

<!-- Judul dan Tombol Kembali -->
<div class="d-flex justify-content-between align-items-center mb-3" style="background-color: #628EFF; padding: 20px; border-radius: 10px;">
    <h5 class="text-white m-0">Tambah BPD</h5>
    <a href="{{ route('admin.bpd.index') }}" class="btn text-white" style="background-color: #FFA726; border-radius: 8px; font-weight: 600;">
        Kembali
    </a>
</div>

<div class="row">
    <form method="POST" action="{{ route('admin.bpd.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                            @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}">
                            @error('jabatan') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <img class="img-preview img-fluid mb-3" id="preview" style="border-radius: 5px; max-height:300px;"><br>
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control" onchange="previewImage()">
                            @error('foto') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary float-end">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function previewImage(){
        preview.src = URL.createObjectURL(event.target.files[0]);
    }
</script>

@endsection
