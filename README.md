# FASVOTE x KPUM - UTS Pemrograman Web 2026

Aplikasi web informasi PEMIRA (Pemilihan Umum Raya) Universitas Jember untuk pemilihan ketua dan wakil ketua BEM Universitas Jember, diselenggarakan oleh KPUM (Komisi Pemilihan Umum Mahasiswa) Universitas Jember. Dibuat dengan Laravel murni (MVC + Blade, tanpa database dan tanpa starter kit).

## Fitur
- Login simulasi, username diteruskan ke Dashboard, Informasi Pemira, dan Profil lewat request parameter
- Dashboard: pengumuman paslon sah dan simulasi pemilihan
- Informasi Pemira: pasangan calon, timeline, struktur KPUM (pop up bagan dan filter pengurus), kontak lewat WhatsApp
- Profil mahasiswa dengan foto

## Struktur utama
- `routes/web.php`
- `app/Http/Controllers/PageController.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/login|dashboard|pengelolaan|profile.blade.php`
- `resources/views/components/navbar|footer.blade.php`
- `resources/views/partials/head|page-header.blade.php`

## Cara menjalankan
```
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Screenshot
(tambahkan screenshot login, dashboard, informasi pemira, dan profil di sini)
