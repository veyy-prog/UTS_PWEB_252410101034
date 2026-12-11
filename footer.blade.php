@props(['username', 'kontak'])

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <div class="brand brand--light">
                <img class="brand__fasvote" src="{{ asset('images/logo-fasvote-putih.png') }}" alt="FASVOTE">
                <span class="brand__x">x</span>
                <img class="brand__kpum" src="{{ asset('images/logo-kpum.png') }}" alt="KPUM">
            </div>
            <p>Informasi pemilihan ketua dan wakil ketua BEM Universitas Jember</p>
        </div>

        <div class="footer__col">
            <h3>Halaman</h3>
            <a href="{{ route('dashboard', ['username' => $username]) }}">Dashboard</a>
            <a href="{{ route('pengelolaan', ['username' => $username]) }}">Informasi Pemira</a>
            <a href="{{ route('profile', ['username' => $username]) }}">Profil</a>
        </div>

        <div class="footer__col">
            <h3>Hubungi kami</h3>
            <a href="https://wa.me/{{ $kontak['wa'] }}" target="_blank" rel="noopener">{{ $kontak['telepon'] }} ({{ $kontak['nama'] }})</a>
        </div>
    </div>

    <div class="footer__copy">
        <div class="container">&copy; 2026 KPUM Universitas Jember. Hak cipta dilindungi.</div>
    </div>
</footer>
