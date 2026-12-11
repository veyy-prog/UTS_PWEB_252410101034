@extends('layouts.app')

@section('title', 'Profil')

@section('content')
@include('partials.page-header', [
    'judul'     => 'Profil Mahasiswa',
    'deskripsi' => 'Data akun yang kamu pakai untuk masuk ke FASVOTE.',
])

<section class="section">
    <div class="container container--narrow">
        <article class="profile">
            <img class="profile__foto" src="{{ asset($mahasiswa['foto']) }}" alt="Foto {{ $mahasiswa['nama'] }}">

            <div class="profile__isi">
                <h2>{{ $mahasiswa['nama'] }}</h2>
                <p class="muted">{{ $mahasiswa['prodi'] }}, Universitas Jember</p>

                <dl class="profile__data">
                    <div><dt>Username</dt><dd>{{ $username }}</dd></div>
                    <div><dt>NIM</dt><dd>{{ $mahasiswa['nim'] }}</dd></div>
                    <div><dt>Fakultas</dt><dd>{{ $mahasiswa['fakultas'] }}</dd></div>
                    <div><dt>Program studi</dt><dd>{{ $mahasiswa['prodi'] }}</dd></div>
                    <div><dt>Angkatan</dt><dd>{{ $mahasiswa['angkatan'] }}</dd></div>
                </dl>

                <a class="btn btn--primary" href="{{ route('dashboard', ['username' => $username]) }}">Kembali ke dashboard</a>
            </div>
        </article>
    </div>
</section>
@endsection
