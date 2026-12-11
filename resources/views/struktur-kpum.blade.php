
@extends('layouts.app')

@section('title', 'Struktur KPUM')

@section('content')

<div class="fv-page fv-structure">

    <section class="fv-page-hero fv-structure-hero">
        <span class="fv-section-label">MEET THE PEOPLE BEHIND IT</span>
        <h1>Behind every election,<br><span>there's a team!</span></h1>
        <p>
            Kenalan lebih dekat dengan orang-orang di balik
            penyelenggaraan pemilihan mahasiswa Universitas Jember.
        </p>
        <div class="fv-page-hero-decoration">♡</div>
        <div class="fv-page-hero-bottom">
            <span>KENALI STRUKTUR KPUM</span>
            <span>ONE TEAM, ONE PURPOSE ✳</span>
        </div>
    </section>


    {{-- BADAN PENGURUS HARIAN --}}
    <section class="fv-structure-section">

        <div class="fv-section-heading">
            <div>
                <span class="fv-section-label">THE CORE TEAM</span>
                <h2>Meet our BPH!</h2>
                <p>Empat posisi utama yang mengoordinasikan jalannya KPUM.</p>
            </div>
            <span class="fv-section-doodle">✳</span>
        </div>

        {{-- KETUA --}}
        <div class="fv-org-chart">

            <div class="fv-org-level">
                <article class="fv-org-person fv-org-leader">
                    <span class="fv-org-role">01 · KETUA</span>
                    <div class="fv-org-photo">
                        <img src="{{ asset($bph[0]['foto']) }}" alt="{{ $bph[0]['nama'] }}">
                    </div>
                    <h3>{{ $bph[0]['nama'] }}</h3>
                    <p>{{ $bph[0]['jabatan'] }}</p>
                </article>
            </div>

            <div class="fv-org-vertical-line"></div>

            {{-- WAKIL KETUA --}}
            <div class="fv-org-level">
                <article class="fv-org-person fv-org-leader">
                    <span class="fv-org-role">02 · WAKIL KETUA</span>
                    <div class="fv-org-photo">
                        <img src="{{ asset($bph[1]['foto']) }}" alt="{{ $bph[1]['nama'] }}">
                    </div>
                    <h3>{{ $bph[1]['nama'] }}</h3>
                    <p>{{ $bph[1]['jabatan'] }}</p>
                </article>
            </div>

            <div class="fv-org-vertical-line"></div>

            {{-- SEKRETARIS DAN BENDAHARA --}}
            <div class="fv-org-bph-row">
                @foreach (array_slice($bph, 2, 2) as $index => $person)
                    <article class="fv-org-person fv-org-staff">
                        <span class="fv-org-role">0{{ $index + 3 }} · BPH</span>
                        <div class="fv-org-photo">
                            <img src="{{ asset($person['foto']) }}" alt="{{ $person['nama'] }}">
                        </div>
                        <h3>{{ $person['nama'] }}</h3>
                        <p>{{ $person['jabatan'] }}</p>
                    </article>
                @endforeach
            </div>

        </div>
    </section>


    {{-- DIVISI --}}
    <section class="fv-division-section">

        <div class="fv-section-heading">
            <div>
                <span class="fv-section-label">THE WORKING TEAM</span>
                <h2>Meet the divisions!</h2>
                <p>Setiap divisi punya tugas dan peran dalam menyukseskan pemilihan.</p>
            </div>
            <span class="fv-section-doodle">♡</span>
        </div>

        <div class="fv-division-connector">
            <span>DIVISI KPUM</span>
        </div>

        <div class="fv-division-grid">

            @foreach ($divisi as $index => $bagian)
                <article class="fv-division-card">

                    <div class="fv-division-card-header">
                        <span>DIVISION 0{{ $index + 1 }}</span>
                        <span>✳</span>
                    </div>

                    <h3>Divisi {{ $bagian['nama'] }}</h3>

                    <div class="fv-division-person">
                        <span class="fv-org-role">KOORDINATOR</span>

                        <div class="fv-division-photo">
                            <img
                                src="{{ asset($bagian['koordinator']['foto']) }}"
                                alt="{{ $bagian['koordinator']['nama'] }}"
                            >
                        </div>

                        <strong>{{ $bagian['koordinator']['nama'] }}</strong>
                        <p>Koordinator Divisi {{ $bagian['nama'] }}</p>
                    </div>

                    <div class="fv-division-members">
                        <span class="fv-org-role">ANGGOTA DIVISI</span>

                        @foreach ($bagian['anggota'] as $anggota)
                            <div class="fv-member-name">
                                <span>♡</span>
                                {{ $anggota }}
                            </div>
                        @endforeach
                    </div>

                </article>
            @endforeach

        </div>
    </section>


    <section class="fv-structure-note">
        <span>✳</span>
        <div>
            <h3>Different roles, one goal.</h3>
            <p>
                Setiap pengurus memiliki tanggung jawab masing-masing
                untuk mendukung proses penyelenggaraan pemilihan.
            </p>
        </div>
    </section>

    <div class="fv-back-home">
        <a href="/dashboard?username={{ urlencode($username) }}">← Kembali ke Dashboard</a>
    </div>

</div>

@endsection
