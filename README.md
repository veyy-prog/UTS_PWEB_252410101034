# FASVOTE x KPUM - UTS Pemrograman Web 2026

Ini merupakan web informasi PEMIRA (Pemilihan Umum Raya) Universitas Jember untuk pemilihan ketua dan wakil ketua BEM Universitas Jember, yang diselenggarakan oleh KPUM (Komisi Pemilihan Umum Mahasiswa) Universitas Jember. Dibuat dengan Laravel (MVC + Blade, tanpa database dan tanpa starter kit).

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
<img width="286" height="263" alt="image" src="https://github.com/user-attachments/assets/b7ce583b-7b58-49fa-9943-d114ba67ad81" />
<img width="299" height="390" alt="image" src="https://github.com/user-attachments/assets/21f6bea8-e351-4d0a-a512-7445afae5313" />
<img width="297" height="439" alt="image" src="https://github.com/user-attachments/assets/e8319c48-0cfa-4d7f-bac7-5b4173500951" />
<img width="293" height="433" alt="image" src="https://github.com/user-attachments/assets/d002ac59-3784-463a-9079-b2ad083d95a6" />
<img width="474" height="131" alt="image" src="https://github.com/user-attachments/assets/e8d11186-9039-4e68-8f38-e4710bbfd339" />



