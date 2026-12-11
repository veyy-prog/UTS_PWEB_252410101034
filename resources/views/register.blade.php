
@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')

<div class="register-container">
    <div class="register-card">

        <div class="register-heading">
            <p class="register-organizer">KPUM <span>×</span> FASVOTE</p>
            <h1>Buat Akun</h1>
            <p>
                Daftarkan akunmu untuk mengakses informasi
                Pemilihan Ketua dan Wakil Ketua BEM Universitas Jember.
            </p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                <p>Pendaftaran belum berhasil. Periksa kembali data berikut:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <div class="register-form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}"
                    required
                >
            </div>

            <div class="register-form-group">
                <label for="nim">NIM</label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    placeholder="Masukkan NIM"
                    value="{{ old('nim') }}"
                    required
                >
            </div>

            <div class="register-form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Buat username"
                    value="{{ old('username') }}"
                    required
                >
            </div>

            <div class="register-form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Buat password"
                    required
                >
            </div>

            <div class="register-form-group">
                <label for="fakultas">Fakultas</label>
                <input
                    type="text"
                    id="fakultas"
                    name="fakultas"
                    placeholder="Masukkan nama fakultas"
                    value="{{ old('fakultas') }}"
                    required
                >
            </div>

            <div class="register-form-group">
                <label for="prodi">Program Studi</label>
                <input
                    type="text"
                    id="prodi"
                    name="prodi"
                    placeholder="Masukkan program studi"
                    value="{{ old('prodi') }}"
                    required
                >
            </div>

            <div class="register-form-group">
                <label for="angkatan">Angkatan</label>
                <input
                    type="text"
                    id="angkatan"
                    name="angkatan"
                    placeholder="Masukkan tahun angkatan"
                    value="{{ old('angkatan') }}"
                    required
                >
            </div>

            <button type="submit">Daftar Akun</button>
        </form>

        <p class="register-login">
            Sudah punya akun?
            <a href="/login">Masuk di sini</a>
        </p>

    </div>
</div>

@endsection
