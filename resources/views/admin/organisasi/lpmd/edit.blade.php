@extends('admin.layouts.main')

@section('content')

<div class="row">
    <form method="POST" action="{{ route('admin.lpmd.update', $lpmd->id) }}" enctype="multipart/form-data">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $lpmd->nama) }}">
                            @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $lpmd->jabatan) }}">
                            @error('jabatan') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <img class="img-preview img-fluid mb-3" id="preview" src="{{ asset('storage/' . $lpmd->foto) }}" style="border-radius: 5px; max-height:300px;"><br>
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
        let preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(event.target.files[0]);
    }
</script>

@endsection
