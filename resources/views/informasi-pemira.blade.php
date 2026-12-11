
@extends('layouts.app')

@section('title', 'Informasi Pemira')

@section('content')

<div class="fv-page fv-information">

    <section class="fv-page-hero">
        <span class="fv-section-label">ALL ABOUT THE ELECTION · 2027</span>
        <h1>Kenali prosesnya,<br><span>tentukan pilihanmu!</span></h1>
        <p>
            Mulai dari mengenal pasangan calon, memahami tahapan,
            sampai mengetahui informasi terbaru seputar pemilihan.
        </p>
        <div class="fv-page-hero-decoration">✳</div>
        <div class="fv-page-hero-bottom">
            <span>INFORMASI PEMILIHAN MAHASISWA</span>
            <span>SWIPE THROUGH THE INFORMATION ↓</span>
        </div>
    </section>


    {{-- PASANGAN CALON --}}
    <section class="fv-info-section" id="pasangan">
        <div class="fv-section-heading">
            <div>
                <span class="fv-section-label">MEET THE CANDIDATES</span>
                <h2>Ini dia pasangan calonnya!</h2>
                <p>Kenali orang-orang di balik gagasan yang ditawarkan.</p>
            </div>
            <span class="fv-section-doodle">♡</span>
        </div>

        <div class="fv-info-candidates">
            @foreach ($paslon as $calon)
                <article class="fv-info-candidate">
                    <div class="fv-info-candidate-header">
                        <span>PAIR NUMBER</span>
                        <strong>{{ str_pad($calon['nomor'], 2, '0', STR_PAD_LEFT) }}</strong>
                    </div>

                    <div class="fv-info-candidate-image">
                        <img src="{{ asset($calon['foto']) }}" alt="Pasangan calon nomor {{ $calon['nomor'] }}">
                    </div>

                    <div class="fv-info-candidate-names">
                        <span class="fv-candidate-tag">CALON KETUA BEM</span>
                        <h3>{{ $calon['ketua'] }}</h3>
                        <span class="fv-candidate-plus">+</span>
                        <span class="fv-candidate-tag">CALON WAKIL KETUA BEM</span>
                        <h3>{{ $calon['wakil'] }}</h3>
                    </div>

                    <div class="fv-candidate-vision">
                        <span class="fv-section-label">OUR VISION</span>
                        <p>{{ $calon['visi'] }}</p>

                        <span class="fv-section-label">OUR MISSION</span>
                        <ul>
                            @foreach ($calon['misi'] as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </section>


    {{-- TAHAPAN PEMILIHAN --}}
    <section class="fv-info-timeline" id="jadwal">
        <div class="fv-section-heading">
            <div>
                <span class="fv-section-label">MARK YOUR CALENDAR</span>
                <h2>Perjalanan menuju pemilihan.</h2>
                <p>Setiap tahapan punya perannya masing-masing.</p>
            </div>
            <span class="fv-section-doodle">✳</span>
        </div>

        <div class="fv-info-timeline-list">
            @foreach ($timeline as $index => $tahap)
                <article class="fv-info-timeline-item">
                    <div class="fv-info-timeline-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <div class="fv-info-timeline-text">
                        <span>{{ $tahap['tanggal'] }}</span>
                        <h3>{{ $tahap['tahap'] }}</h3>
                        <p>{{ $tahap['deskripsi'] }}</p>
                    </div>

                    <span class="fv-status">{{ $tahap['status'] }}</span>
                </article>
            @endforeach
        </div>
    </section>


    {{-- TATA CARA --}}
    <section class="fv-info-section" id="tata-cara">
        <div class="fv-section-heading">
            <div>
                <span class="fv-section-label">HOW DOES IT WORK?</span>
                <h2>Sebelum memilih, baca ini!</h2>
                <p>Beberapa hal yang perlu diperhatikan dalam proses pemilihan.</p>
            </div>
        </div>

        <div class="fv-howto-grid">
            @foreach ($tataCara as $cara)
                <article class="fv-howto-card">
                    <span class="fv-howto-number">{{ $cara['nomor'] }}</span>
                    <h3>{{ $cara['judul'] }}</h3>
                    <p>{{ $cara['deskripsi'] }}</p>
                    <span class="fv-howto-star">✳</span>
                </article>
            @endforeach
        </div>

        <div class="fv-info-reminder">
            <span>ⓘ</span>
            <p>
                Website ini merupakan simulasi akademik. FASVOTE tidak
                menyelenggarakan pemungutan suara sungguhan.
            </p>
        </div>
    </section>


    {{-- PENGUMUMAN --}}
    <section class="fv-info-announcements" id="pengumuman">
        <div class="fv-section-heading">
            <div>
                <span class="fv-section-label">NEWS & UPDATES</span>
                <h2>Jangan sampai ketinggalan!</h2>
                <p>Informasi dan pengumuman seputar rangkaian pemilihan.</p>
            </div>
            <span class="fv-section-doodle">!</span>
        </div>

        <div class="fv-announcement-list">
            @foreach ($pengumuman as $info)
                <a href="/pengumuman/{{ $info['slug'] }}?username={{ urlencode($username) }}" class="fv-announcement-card">
                    <div class="fv-announcement-symbol">✳</div>

                    <div class="fv-announcement-content">
                        <div class="fv-announcement-meta">
                            <span>{{ $info['kategori'] }}</span>
                            <span>{{ $info['tanggal'] }}</span>
                        </div>

                        <h3>{{ $info['judul'] }}</h3>
                        <p>{{ $info['ringkasan'] }}</p>
                    </div>

                    <span class="fv-announcement-arrow">↗</span>
                </a>
            @endforeach
        </div>
    </section>

    <div class="fv-back-home">
        <a href="/dashboard?username={{ urlencode($username) }}">← Kembali ke Dashboard</a>
    </div>

</div>

@endsection
