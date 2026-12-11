@props(['username'])

<header class="navbar">
    <div class="container navbar__inner">
        <a class="brand" href="{{ route('dashboard', ['username' => $username]) }}" aria-label="FASVOTE x KPUM">
            <img class="brand__fasvote" src="{{ asset('images/logo-fasvote.png') }}" alt="FASVOTE">
            <span class="brand__x">x</span>
            <img class="brand__kpum" src="{{ asset('images/logo-kpum.png') }}" alt="KPUM">
        </a>

        <button class="navbar__toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-nav-toggle>
            <span></span><span></span><span></span>
        </button>

        <nav class="navbar__menu" data-nav-menu>
            <a href="{{ route('dashboard', ['username' => $username]) }}"
               class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
            <a href="{{ route('pengelolaan', ['username' => $username]) }}"
               class="{{ request()->routeIs('pengelolaan') ? 'is-active' : '' }}">Informasi Pemira</a>
            <a href="{{ route('profile', ['username' => $username]) }}"
               class="{{ request()->routeIs('profile') ? 'is-active' : '' }}">Profil</a>
            <a href="{{ route('login') }}" class="navbar__logout">Keluar</a>
        </nav>
    </div>
</header>
