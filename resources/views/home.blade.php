@extends('layouts.app')
@section('content')
    <div class="page">
        <div class="hero">
            <img src="{{ asset('images/bear.svg') }}" class="bear" alt="">
            <img src="{{ asset('images/crown.svg') }}" class="crown" alt="">
            <div class="one-big">1</div>
        </div>
        <div class="eyebrow">Winter Wonederland</div>
        <h1 class="script-title">Ханна е<br>една година!</h1>
        <p class="subtitle">Помогнете да го запаметиме нејзиниот прв роденден. Споделете ги моментите што ќе ги фатите!</p>

        <a href="{{ route('camera') }}" class="btn">
            <img src="{{ asset('images/camera-white.svg') }}" class="btn-icon" alt=""> Сликајте ♡
        </a>
        <a href="{{ route('camera', ['upload' => 1]) }}" class="btn btn-outline">
            <img src="{{ asset('images/upload.svg') }}" class="btn-icon" alt=""> Прикачете од телефон
        </a>
        <a href="{{ route('album') }}" class="btn-link">Погледнете ги сите фотографии ♡</a>
    </div>
@endsection
