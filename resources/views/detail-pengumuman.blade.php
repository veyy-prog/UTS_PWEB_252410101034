
@extends('layouts.app')

@section('title', 'Detail Pengumuman')

@section('content')

<div class="fv-page fv-detail-page">

    <section class="fv-detail-hero">
        <span class="fv-section-label">FASVOTE / PENGUMUMAN</span>

        <span class="fv-detail-category">{{ $pengumuman['kategori'] }}</span>

        <h1>{{ $pengumuman['judul'] }}</h1>

        <div class="fv-detail-date">
            {{ $pengumuman['tanggal'] }}
        </div>
    </section>

    <article class="fv-detail-content">

        <div class="fv-detail-content-label">
            <span>INFORMASI PEMILIHAN MAHASISWA</span>
        </div>

        <p>{{ $pengumuman['isi'] }}</p>

        <div class="fv-detail-reminder">
            <p>
                Informasi pada halaman ini merupakan bagian dari
                simulasi proyek UTS Pemrograman Web dan bukan
                informasi pemungutan suara sungguhan.
            </p>
        </div>

        <a href="/informasi-pemira?username={{ urlencode($username) }}#pengumuman" class="fv-detail-back">
            Kembali ke Informasi Pemira
        </a>

    </article>

</div>

@endsection
