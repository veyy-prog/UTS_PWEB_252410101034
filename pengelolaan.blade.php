@extends('layouts.app')

@section('title', 'Informasi Pemira')

@section('content')
@include('partials.page-header', [
    'judul'     => 'Informasi Pemira',
    'deskripsi' => 'Pemilihan Umum Raya (Pemira) Universitas Jember: pasangan calon, timeline kegiatan, dan susunan pengurus KPUM.',
])

<nav class="subnav">
    <div class="container subnav__inner">
        <a href="#paslon">Pasangan calon</a>
        <a href="#timeline">Timeline</a>
        <a href="#struktur">Struktur KPUM</a>
        <a href="#kontak">Kontak</a>
    </div>
</nav>

{{-- Pasangan calon --}}
<section class="section" id="paslon">
    <div class="container">
        <h2 class="section__title">Pasangan calon</h2>

        <div class="paslon-list">
            @foreach ($paslon as $p)
                <article class="paslon">
                    <img src="{{ asset($p['foto']) }}" alt="Pasangan calon nomor urut {{ $p['nomor'] }}" loading="lazy">
                    <div class="paslon__body">
                        <span class="paslon__nomor">Nomor urut {{ $p['nomor'] }}</span>
                        <h3>{{ $p['ketua'] }} &amp; {{ $p['wakil'] }}</h3>

                        <h4>Visi</h4>
                        <p>{{ $p['visi'] }}</p>

                        <h4>Misi</h4>
                        <ul>
                            @foreach ($p['misi'] as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Timeline --}}
<section class="section section--alt" id="timeline">
    <div class="container">
        <h2 class="section__title">Timeline Pemira</h2>

        <ol class="agenda">
            @foreach ($timeline as $t)
                <li class="agenda__item">
                    <span class="agenda__tgl">{{ $t['tanggal'] }}</span>
                    <span class="agenda__ket">{{ $t['kegiatan'] }}</span>
                    @if ($t['selesai'])
                        <span class="agenda__status">Selesai</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Struktur KPUM --}}
<section class="section" id="struktur">
    <div class="container">
        <h2 class="section__title">Struktur KPUM Universitas Jember</h2>
        <p class="section__lead">Susunan pengurus Komisi Pemilihan Umum Mahasiswa (KPUM) Universitas Jember.</p>

        <div class="struktur-aksi">
            <button class="struktur-btn" type="button" data-dialog-open="dialog-struktur">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="9" y="2" width="6" height="5" rx="1"/>
                    <rect x="2" y="17" width="6" height="5" rx="1"/>
                    <rect x="9" y="17" width="6" height="5" rx="1"/>
                    <rect x="16" y="17" width="6" height="5" rx="1"/>
                    <path d="M12 7v5M5 17v-5h14v5M12 12v5"/>
                </svg>
                <span>Lihat bagan struktur</span>
            </button>
        </div>

        <div class="filter" role="group" aria-label="Filter pengurus">
            <button type="button" class="filter__btn is-active" data-filter="semua" aria-pressed="true">Tampilkan semua</button>
            @foreach ($divisi as $kunci => $nama)
                <button type="button" class="filter__btn" data-filter="{{ $kunci }}" aria-pressed="false">{{ $nama }}</button>
            @endforeach
        </div>

        <div class="pengurus-grid">
            @foreach ($pengurus as $orang)
                <figure class="pengurus" data-grup="{{ $orang['grup'] }}">
                    <img src="{{ asset($orang['foto']) }}" alt="{{ $orang['nama'] }}" loading="lazy">
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- Kontak --}}
<section class="section section--alt" id="kontak">
    <div class="container">
        <h2 class="section__title">Hubungi KPUM</h2>
        <p class="section__lead">Ada pertanyaan seputar Pemira? Kirim pesan ke KPUM Universitas Jember.</p>

        <div class="kontak">
            <div class="kontak__info">
                <div class="kontak__item">
                    <span class="ikon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
                    </span>
                    <div>
                        <h3>Telepon / WhatsApp</h3>
                        <a href="https://wa.me/{{ $kontak['wa'] }}" target="_blank" rel="noopener">{{ $kontak['telepon'] }} ({{ $kontak['nama'] }})</a>
                    </div>
                </div>
            </div>

            <form class="kontak__form" data-wa-form data-wa="{{ $kontak['wa'] }}" novalidate>
                <div class="kontak__baris">
                    <div class="field">
                        <label for="k-nama">Nama lengkap</label>
                        <input id="k-nama" name="nama" type="text" placeholder="Nama lengkap">
                    </div>
                    <div class="field">
                        <label for="k-nim">NIM</label>
                        <input id="k-nim" name="nim" type="text" placeholder="NIM">
                    </div>
                </div>
                <div class="field">
                    <label for="k-tujuan">Tujuan</label>
                    <input id="k-tujuan" name="tujuan" type="text" placeholder="Contoh: menanyakan jadwal debat">
                </div>
                <div class="field">
                    <label for="k-pesan">Pesan</label>
                    <textarea id="k-pesan" name="pesan" rows="5" placeholder="Tulis pesanmu di sini"></textarea>
                </div>
                <p class="field__error" data-wa-error hidden>Lengkapi semua kolom dulu sebelum mengirim.</p>
                <button class="btn btn--primary" type="submit">Kirim lewat WhatsApp</button>
            </form>
        </div>
    </div>
</section>

{{-- Pop up bagan struktur --}}
<dialog class="dialog" id="dialog-struktur">
    <div class="dialog__head">
        <h2>Struktur Kepengurusan KPUM</h2>
        <button class="dialog__close" type="button" data-dialog-close aria-label="Tutup">&times;</button>
    </div>
    <div class="dialog__body dialog__body--image">
        <img src="{{ asset('images/struktur-kpum.jpg') }}" alt="Bagan struktur kepengurusan KPUM Universitas Jember">
    </div>
</dialog>
@endsection
