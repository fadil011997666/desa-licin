<style>
    .justify-sejarah p {
        text-align: justify;
    }
</style>

@extends('layouts.main')

@section('content')

    <div class="container">

        <div class="section-title">
            <h2>{{ $sejarah->judul }}</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto p-3 justify-sejarah">
                {!! $sejarah->body !!}
            </div>
        </div>

    </div>
</section>
@endsection
