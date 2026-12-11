@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="hero">
    <div class="container hero__inner">
        <div class="brand brand--light brand--large">
            <img class="brand__fasvote" src="{{ asset('images/logo-fasvote-putih.png') }}" alt="FASVOTE">
            <span class="brand__x">x</span>
            <img class="brand__kpum" src="{{ asset('images/logo-kpum.png') }}" alt="KPUM">
        </div>

        <p class="hero__hello">Selamat datang kembali,</p>
        <h1>{{ $username }}</h1>
        <p class="hero__desc">
            Di sini kamu dapat melihat informasi pemilihan ketua dan wakil ketua BEM Universitas Jember:
            pasangan calon, jadwal Pemira, susunan pengurus KPUM, serta simulasi pemilihan.
        </p>

        <div class="hero__actions">
            <a class="btn btn--accent" href="{{ route('pengelolaan', ['username' => $username]) }}">Lihat informasi Pemira</a>
            <button class="btn btn--ghost" type="button" data-dialog-open="dialog-simulasi">Coba simulasi pemilihan</button>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section__title">Pengumuman Paslon Sah</h2>
        <p class="section__lead">
            Berikut pasangan calon ketua dan wakil ketua BEM Universitas Jember yang dinyatakan sah oleh KPUM.
        </p>

        <div class="sah-grid">
            @foreach ($paslon as $p)
                <figure class="sah">
                    <img src="{{ asset($p['foto']) }}" alt="Pasangan calon nomor urut {{ $p['nomor'] }}">
                    <figcaption>
                        <span>Nomor urut {{ $p['nomor'] }}</span>
                        <strong>{{ $p['ketua'] }} &amp; {{ $p['wakil'] }}</strong>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- Simulasi pemilihan --}}
<dialog class="dialog dialog--small" id="dialog-simulasi">
    <div class="dialog__head">
        <h2>Simulasi pemilihan</h2>
        <button class="dialog__close" type="button" data-dialog-close aria-label="Tutup">&times;</button>
    </div>

    <div class="dialog__body">
        <div data-sim-pilih>
            <p class="muted">Pilih satu pasangan calon. Ini hanya simulasi, suaramu tidak disimpan.</p>

            <div class="sim-list">
                @foreach ($paslon as $p)
                    <label class="sim-opt">
                        <input type="radio" name="simulasi" value="{{ $p['nomor'] }}"
                               data-nama="{{ $p['ketua'] }} &amp; {{ $p['wakil'] }}">
                        <img src="{{ asset($p['foto']) }}" alt="">
                        <span>
                            <small>Nomor urut {{ $p['nomor'] }}</small>
                            <strong>{{ $p['ketua'] }} &amp; {{ $p['wakil'] }}</strong>
                        </span>
                    </label>
                @endforeach
            </div>

            <p class="field__error" data-sim-error hidden>Pilih salah satu pasangan calon dulu.</p>
            <button class="btn btn--primary" type="button" data-sim-coblos>Coblos</button>
        </div>

        <div data-sim-hasil hidden>
            <p>Dalam simulasi ini kamu memilih</p>
            <p class="sim-hasil" data-sim-nama></p>
            <p class="muted">Terima kasih sudah mencoba. Pada pemungutan suara sebenarnya, ikuti arahan KPUM.</p>
            <button class="btn btn--primary" type="button" data-sim-ulang>Ulangi simulasi</button>
        </div>
    </div>
</dialog>
@endsection
