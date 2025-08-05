@extends('admin.layouts.main')

@section('content')
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-header bg-primary">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <h5 class="card-title fw-semibold text-white">Edit Layanan</h5>
                        </div>
                        <div class="col-6 text-right">
                            <a href="/admin/layanan" class="btn btn-warning float-end">Kembali</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="/admin/layanan/{{ $layanan->id }}" enctype="multipart/form-data">
                        @method('put')
                        @csrf

                        {{-- Nama Layanan --}}
                        <div class="mb-3">
                            <label for="layanan" class="form-label">Nama Object Wisata <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="layanan" id="layanan"
                                value="{{ old('layanan', $layanan->layanan) }}">
                            @error('layanan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label for="persyaratan" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="editor" name="persyaratan" rows="10">{{ old('persyaratan', $layanan->persyaratan) }}</textarea>
                            @error('persyaratan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview Gambar Lama --}}
                        @if ($layanan->gambar)
                            <div class="mb-3">
                                <label class="form-label">Gambar Saat Ini</label><br>
                                <img id="gambarPreview" src="{{ asset('storage/' . $layanan->gambar) }}" class="img-thumbnail mb-2" style="max-height: 200px;">
                            </div>
                        @else
                            <div class="mb-3">
                                <img id="gambarPreview" class="img-thumbnail d-none mb-2" style="max-height: 200px;">
                            </div>
                        @endif

                        {{-- Upload Gambar Baru --}}
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Ganti Gambar</label>
                            <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*" onchange="previewImage(event)">
                            @error('gambar')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary m-1 float-end">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- CKEditor --}}
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });

        // Preview Gambar Baru
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function () {
                const img = document.getElementById('gambarPreview');
                img.src = reader.result;
                img.classList.remove('d-none');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
