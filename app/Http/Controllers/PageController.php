<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /* ---------- Halaman ---------- */

    public function login()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3|max:30',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 3 karakter.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Simulasi login: tidak ada database, username diteruskan lewat parameter URL.
        return redirect()->route('dashboard', ['username' => $request->input('username')]);
    }

    public function dashboard(Request $request)
    {
        $username = $this->ambilUsername($request);
        if (! $username) {
            return redirect()->route('login');
        }

        $paslon = $this->dataPaslon();

        $kontak = $this->dataKontak();

        return view('dashboard', compact('username', 'paslon', 'kontak'));
    }

    // Halaman "Informasi Pemira" (view: pengelolaan.blade.php)
    public function pengelolaan(Request $request)
    {
        $username = $this->ambilUsername($request);
        if (! $username) {
            return redirect()->route('login');
        }

        return view('pengelolaan', [
            'username' => $username,
            'paslon'   => $this->dataPaslon(),
            'timeline' => $this->dataTimeline(),
            'divisi'   => $this->daftarDivisi(),
            'pengurus' => $this->dataPengurus(),
            'kontak'   => $this->dataKontak(),
        ]);
    }

    public function profile(Request $request)
    {
        $username = $this->ambilUsername($request);
        if (! $username) {
            return redirect()->route('login');
        }

        $mahasiswa = [
            'foto'     => 'images/profil.jpg', // ganti file ini dengan fotomu (nama file sama)
            'nama'     => 'Revietha Nur Hidayah',
            'nim'      => '252410101034', // GANTI dengan NIM asli
            'fakultas' => 'Fakultas Ilmu Komputer',
            'prodi'    => 'Teknologi Informasi',
            'angkatan' => '2025',
        ];

        $kontak = $this->dataKontak();

        return view('profile', compact('username', 'mahasiswa', 'kontak'));
    }

    /* ---------- Data (tanpa database, sesuai ketentuan UTS) ---------- */

    private function ambilUsername(Request $request): ?string
    {
        return $request->filled('username') ? $request->query('username') : null;
    }

    // Kontak KPUM. Nomor WhatsApp ditulis tanpa tanda + dan spasi (format 62...).
    private function dataKontak(): array
    {
        return [
            'nama'    => 'Zulkifli',
            'telepon' => '0897 6534 2457',
            'wa'      => '6289765342457',
        ];
    }

    // GANTI nama, visi, dan misi dengan data paslon yang kamu pakai.
    private function dataPaslon(): array
    {
        return [
            [
                'nomor' => 1,
                'foto'  => 'images/paslon-1.jpg',
                'ketua' => 'Raka Pratama',
                'wakil' => 'Salsabila Nur',
                'visi'  => 'Mewujudkan BEM Universitas Jember yang terbuka, kolaboratif, dan dekat dengan mahasiswa.',
                'misi'  => [
                    'Membuka kanal aspirasi yang mudah diakses mahasiswa dari semua fakultas.',
                    'Memperbanyak kegiatan belajar dan kolaborasi lintas fakultas.',
                    'Mempublikasikan laporan kegiatan BEM secara berkala.',
                ],
            ],
            [
                'nomor' => 2,
                'foto'  => 'images/paslon-2.jpg',
                'ketua' => 'Dimas Aditya',
                'wakil' => 'Nayla Safira',
                'visi'  => 'Menjadikan BEM Universitas Jember lebih aktif, terarah, dan bermanfaat bagi mahasiswa.',
                'misi'  => [
                    'Menyusun program kerja yang berpihak pada kebutuhan mahasiswa.',
                    'Memperkuat kerja sama dengan BEM fakultas dan unit kegiatan mahasiswa.',
                    'Mengembangkan media informasi kampus yang rutin diperbarui.',
                ],
            ],
        ];
    }

    // 'selesai' => true menampilkan tanda "Selesai" di halaman.
    private function dataTimeline(): array
    {
        return [
            ['tanggal' => '10 Mei',            'kegiatan' => 'Sosialisasi Pemira',                                   'selesai' => true],
            ['tanggal' => '12 - 20 Mei',       'kegiatan' => 'Pendaftaran pasangan calon',                           'selesai' => true],
            ['tanggal' => '21 - 25 Mei',       'kegiatan' => 'Verifikasi berkas',                                    'selesai' => true],
            ['tanggal' => '26 Mei',            'kegiatan' => 'Pengumuman pasangan calon sah',                        'selesai' => true],
            ['tanggal' => '29 Mei',            'kegiatan' => 'Pengambilan nomor urut kandidat peserta Pemira',       'selesai' => true],
            ['tanggal' => '5 Juni',            'kegiatan' => 'Kampanye wajib',                                       'selesai' => false],
            ['tanggal' => '1 minggu',          'kegiatan' => 'Masa kampanye pribadi (setelah kampanye wajib)',       'selesai' => false],
            ['tanggal' => '12 Juni',           'kegiatan' => 'Debat pasangan calon',                                 'selesai' => false],
            ['tanggal' => '13 - 19 Juni',      'kegiatan' => 'Hari tenang',                                          'selesai' => false],
            ['tanggal' => '26 Juni',           'kegiatan' => 'Pemungutan suara',                                     'selesai' => false],
            ['tanggal' => '27 Juni',           'kegiatan' => 'Rekapitulasi dan pengumuman hasil',                    'selesai' => false],
            ['tanggal' => '3 Juli',            'kegiatan' => 'Serah terima jabatan (sertijab)',                      'selesai' => false],
        ];
    }

    // Daftar tombol filter pengurus. Kunci dipakai sebagai nilai 'grup' pada data pengurus.
    private function daftarDivisi(): array
    {
        return [
            'bph'    => 'BPH',
            'acara'  => 'Acara',
            'hukum'  => 'Hukum',
            'humas'  => 'Humas',
            'pdd'    => 'PDD',
            'perkap' => 'Perkap',
        ];
    }

    // Foto pengurus berupa poster berukuran 50 mm x 85 mm (rasio 10:17).
    private function dataPengurus(): array
    {
        $daftar = [
            ['bph',    'Jonathan Jarjit',     'jonathan-jarjit'],
            ['bph',    'Ahmad Upin',          'ahmad-upin'],
            ['bph',    'Susanti',             'susanti'],
            ['bph',    'Melani Depi',         'melani-depi'],
            ['acara',  'Musdalifa',           'musdalifa'],
            ['acara',  'Jeanne Roselia',      'jeanne-roselia'],
            ['acara',  'Aruffin Abdul Salam', 'aruffin-abdul-salam'],
            ['hukum',  'M. Dzul Karnain',     'dzul-karnain'],
            ['hukum',  'Ehsan Azaruddin',     'ehsan-azaruddin'],
            ['hukum',  'Muhammad Alhafizi',   'muhammad-alhafizi'],
            ['humas',  'Musdiana',            'musdiana'],
            ['humas',  'Xiao Mei Mei',        'xiao-mei-mei'],
            ['humas',  'Zulkifli',            'zulkifli'],
            ['pdd',    'Izham',               'izham'],
            ['pdd',    'Rajoo',               'rajoo'],
            ['pdd',    'Jasmin',              'jasmin'],
            ['perkap', 'Abdul Mail',          'abdul-mail'],
            ['perkap', 'Muthu Almutusami',    'muthu-almutusami'],
            ['perkap', 'Melati',              'melati'],
        ];

        $hasil = [];
        foreach ($daftar as [$grup, $nama, $berkas]) {
            $hasil[] = [
                'grup' => $grup,
                'nama' => $nama,
                'foto' => 'images/pengurus/' . $berkas . '.jpg',
            ];
        }
        return $hasil;
    }
}
