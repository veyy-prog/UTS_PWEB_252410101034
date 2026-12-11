@extends('layouts.app')

@section('title', 'Masuk')
@section('body-class', 'page-login')

@section('content')
<section class="login">
    <aside class="login__side">
        <div class="brand brand--light brand--large">
            <img class="brand__fasvote" src="{{ asset('images/logo-fasvote-putih.png') }}" alt="FASVOTE">
            <span class="brand__x">x</span>
            <img class="brand__kpum" src="{{ asset('images/logo-kpum.png') }}" alt="KPUM">
        </div>
        <h2>Pemira Universitas Jember</h2>
        <p>Informasi pemilihan ketua dan wakil ketua BEM Universitas Jember yang diselenggarakan oleh Komisi Pemilihan Umum Mahasiswa (KPUM).</p>
    </aside>

    <div class="login__panel">
        <form class="login__form" action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf
            <h1>Masuk</h1>
            <p class="muted">Masukkan username untuk melihat informasi Pemira.</p>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}"
                       placeholder="contoh: yaya1" autocomplete="username" autofocus>
                @error('username')
                    <small class="field__error">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password">
                @error('password')
                    <small class="field__error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn--primary btn--block">Masuk</button>
        </form>
    </div>
</section>
@endsection
