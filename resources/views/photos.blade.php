@extends('layouts.app')

@section('content')
<h1>Photos of the Android app</h1>

<p></p>

<div id="carouselExample" class="carousel slide" data-bs-ride="carousel" style="max-width: 600px;">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('images/login.png') }}" class="d-block w-100" alt="Login">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/principal.png') }}" class="d-block w-100" alt="Vista principal">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/menu2.png') }}" class="d-block w-100" alt="Menu">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/menu.png') }}" class="d-block w-100" alt="Menu">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/edit_series.png') }}" class="d-block w-100" alt="Edit de series">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/commentbox.png') }}" class="d-block w-100" alt="Caja de comentarios">
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
@endsection