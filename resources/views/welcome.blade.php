@extends('layouts.app')

@section('title', $judul)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Selamat Datang!</div>
            <div class="card-body text-center">
                <h3>{{ $judul }}</h3>
                <p class="lead">Sekarang semua halaman pakai template yang sama.</p>
                <a href="/halo" class="btn btn-success">Coba Halaman Halo</a>
                <a href="/about" class="btn btn-outline-secondary">Halaman About</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h5>Daftar Menu Latihan:</h5>
    <ul class="list-group">
        @foreach($menu as $item)
            <li class="list-group-item">{{ $item }}</li>
        @endforeach
    </ul>
</div>
@endsection