@extends('layouts.app')
@section('title', 'Албумот на Ханна')
@section('content')
    <div class="page">
        <div class="top-row">
            <a href="{{ route('home') }}" class="back-link">Назад</a>
            <img src="{{ asset('images/snowflake.svg') }}" class="snow" alt="">
        </div>
        <h1 class="album-title">Албумот на Ханна ♡</h1>

        <nav class="segmented">
            <a href="{{ route('album', ['sort' => 'newest']) }}"
                class="{{ $sort !== 'person' ? 'active' : '' }}">По датум</a>
            <a href="{{ route('album', ['sort' => 'person']) }}"
                class="{{ $sort === 'person' ? 'active' : '' }}">По човек</a>
        </nav>

        <p class="sort-line">
            @if ($sort === 'person')
                Групирано по гостин
            @elseif ($sort === 'oldest')
                Најстарите први · <a href="{{ route('album', ['sort' => 'newest']) }}">најнови</a>
            @else
                Најновите први · <a href="{{ route('album', ['sort' => 'oldest']) }}">најстари</a>
            @endif
        </p>

        @if (session('success'))
            <p class="flash">{{ session('success') }}</p>
        @endif

        <div class="album-grid">
            @forelse ($photos as $photo)
                <a href="{{ route('photos.show', $photo) }}" class="photo-card">
                    <img src="{{ asset('images/bow.svg') }}" class="bow-small" alt="">
                    <img class="shot" src="{{ asset('storage/' . $photo->image_path) }}" alt="Слика">
                    <div class="photo-info">
                        {{ $photo->guest_name ?? $photo->guest?->name }} · {{ $photo->created_at->format('H:i') }}
                    </div>
                </a>
            @empty
                <p class="empty">Сеуште нема слики.</p>
            @endforelse
        </div>

        <div class="pagination-wrap">{{ $photos->links() }}</div>

        <a href="{{ route('camera') }}" class="btn" style="margin-top:auto">
            <img src="{{ asset('images/camera-white.svg') }}" class="btn-icon" alt=""> Сликајте ♡
        </a>
    </div>
@endsection
