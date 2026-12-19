@extends('layouts.app')
@section('title', 'Слика')
@section('content')
    <div class="page">
        <div class="album-head">
            <a href="{{ route('album') }}" class="back-link">Назад</a>
        </div>
        <h2 class="screen-title">Колку убава слика! ♡</h2>

        <img class="single-photo" src="{{ asset('storage/' . $photo->image_path) }}" alt="">
        <p class="meta">Сликано од: <strong>{{ $photo->guest->name }}</strong><br>
            {{ $photo->created_at->format('d M Y, H:i') }}</p>
        @if ($photo->caption)
            <p class="wish">{{ $photo->caption }}</p>
        @endif

        <a href="{{ route('photos.download', $photo) }}" class="btn" style="margin-top:auto">Превземи слика</a>
        <a href="{{ route('album') }}" class="btn btn-outline">Назад во албумот</a>
    </div>
@endsection
