<style>
    .justify-wilayah p {
        text-align: justify;
    }
</style>

@extends('layouts.main')

@section('content')

    <div class="container">
        <div class="section-title">
            <h2>{{ $wilayah->judul }}</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto justify-wilayah">
                {!! $wilayah->body !!}
            </div>
        </div>
    </div>
</section>
@endsection
