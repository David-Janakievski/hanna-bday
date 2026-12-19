@extends('layouts.app')
@section('title', 'Сликајте - Ханна')
@section('content')
    <div class="page page-camera" id="cameraPage">

        <div class="camera-screen">
            <div class="camera-header">
                <a href="{{ route('home') }}">Назад</a>
                <span class="camera-title">Насмевнете се! ♡</span>
                <button type="button" id="flip">Сврти</button>
            </div>

            <div class="frame-wrap">
                <div class="camera-frame">
                    <div class="camera-placeholder">
                        <img src="{{ asset('images/camera.svg') }}" alt="">
                        Камера
                    </div>
                    <video autoplay playsinline muted id="camera"></video>
                </div>
                <img src="{{ asset('images/bow.svg') }}" class="cam-bow" alt="">
                <img src="{{ asset('images/bear.svg') }}" class="bear cam-bear" alt="">
                <span class="camera-pill">Баш сте убави ♡</span>
            </div>

            <button type="button" class="shutter" id="capture" aria-label="Сликај"></button>
            <label for="photoInput" class="upload-link">Прикачете од телефон</label>
        </div>

        <div class="preview-screen">
            <div class="top-row">
                <button type="button" class="back-link" id="retake">Назад</button>
                <img src="{{ asset('images/snowflake.svg') }}" class="snow" alt="">
            </div>
            <h2 class="screen-title" style="margin-top:34px">Колку убава слика!</h2>

            <div class="polaroid">
                <img src="{{ asset('images/bow.svg') }}" class="bow-small" alt="">
                <img alt="Преглед на слика" class="shot" id="preview">
                <button type="button" class="delete-photo" id="deletePhoto" aria-label="Избриши ја сликата">
                    <img src="{{ asset('images/trash.svg') }}" alt="">
                </button>
            </div>
            <div class="thumbs" id="thumbs"></div>
            <img src="{{ asset('images/bear.svg') }}" class="bear preview-bear" alt="">

            <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <input type="file" name="photos[]" id="photoInput" accept="image/*" multiple hidden>
                <label class="wish-label" for="caption">Мала желба (опционално)</label>
                <input type="text" id="caption" name="caption" class="wish-input" maxlength="200"
                    placeholder="Среќен прв роденден… ♡">
                <button class="btn" type="submit">Додадете во албумот ♡</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/camera.js') }}"></script>
@endpush
