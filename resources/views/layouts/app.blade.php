<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="@yield('body-class')">

    @isset($username)
        <x-navbar :username="$username" />
    @endisset

    <main>
        @yield('content')
    </main>

    @isset($username)
        <x-footer :username="$username" :kontak="$kontak" />
    @endisset

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
