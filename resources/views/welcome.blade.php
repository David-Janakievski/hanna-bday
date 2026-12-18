@extends('layouts.app')
@section('content')
    <div class="page">
        <img src="{{ asset('images/bow.svg') }}" class="bow-top" alt="">
        <div class="badge-wrap">
            <div class="one-badge">1</div>
            <img src="{{ asset('images/bow.svg') }}" class="badge-bow" alt="">
        </div>
        <div class="eyebrow" style="margin-top:30px">Winter Wonederland</div>

        <h1 class="script-title">Добредојдовте на<br>роденденот на Ханна!</h1>
        <p class="subtitle">Внесете го вашето име за да знаеме од кого се сликите.</p>

        <form action="{{ route('join') }}" method="POST" style="margin-top:auto">
            @csrf
            <div class="field welcome-field">
                <img src="{{ asset('images/bear.svg') }}" class="bear bear-welcome" alt="">
                <label class="field-label" for="name">Вашето име ♡</label>
                <input type="text" id="name" name="name" maxlength="40" required
                    placeholder="Внесете го вашето име">
            </div>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
            <button class="btn" type="submit">Придружете се на забавата ♡</button>
        </form>
    </div>
@endsection
