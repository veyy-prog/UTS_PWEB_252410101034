// ===== Menu navigasi (layar kecil) =====
const tombolNav = document.querySelector('[data-nav-toggle]');
const menuNav = document.querySelector('[data-nav-menu]');

if (tombolNav && menuNav) {
    tombolNav.addEventListener('click', () => {
        const terbuka = menuNav.classList.toggle('is-open');
        tombolNav.setAttribute('aria-expanded', terbuka);
    });
}

// ===== Pop up (dialog) =====
document.querySelectorAll('[data-dialog-open]').forEach((tombol) => {
    tombol.addEventListener('click', () => {
        const dialog = document.getElementById(tombol.dataset.dialogOpen);
        if (dialog) dialog.showModal();
    });
});

document.querySelectorAll('dialog').forEach((dialog) => {
    // klik di luar kotak (latar gelap) menutup pop up
    dialog.addEventListener('click', (e) => {
        if (e.target === dialog) dialog.close();
    });
    dialog.querySelectorAll('[data-dialog-close]').forEach((tombol) => {
        tombol.addEventListener('click', () => dialog.close());
    });
});

// ===== Filter pengurus =====
const tombolFilter = document.querySelectorAll('[data-filter]');
const kartuPengurus = document.querySelectorAll('.pengurus');

tombolFilter.forEach((tombol) => {
    tombol.addEventListener('click', () => {
        const pilihan = tombol.dataset.filter;

        tombolFilter.forEach((t) => {
            const aktif = t === tombol;
            t.classList.toggle('is-active', aktif);
            t.setAttribute('aria-pressed', aktif);
        });

        kartuPengurus.forEach((kartu) => {
            kartu.hidden = !(pilihan === 'semua' || kartu.dataset.grup === pilihan);
        });
    });
});

// ===== Simulasi pemilihan =====
const dialogSimulasi = document.getElementById('dialog-simulasi');

if (dialogSimulasi) {
    const bagianPilih = dialogSimulasi.querySelector('[data-sim-pilih]');
    const bagianHasil = dialogSimulasi.querySelector('[data-sim-hasil]');
    const pesanError = dialogSimulasi.querySelector('[data-sim-error]');
    const namaHasil = dialogSimulasi.querySelector('[data-sim-nama]');

    const reset = () => {
        dialogSimulasi.querySelectorAll('input[name="simulasi"]').forEach((r) => (r.checked = false));
        pesanError.hidden = true;
        bagianPilih.hidden = false;
        bagianHasil.hidden = true;
    };

    dialogSimulasi.querySelector('[data-sim-coblos]').addEventListener('click', () => {
        const dipilih = dialogSimulasi.querySelector('input[name="simulasi"]:checked');
        if (!dipilih) {
            pesanError.hidden = false;
            return;
        }
        namaHasil.textContent = 'Nomor urut ' + dipilih.value + ': ' + dipilih.dataset.nama;
        pesanError.hidden = true;
        bagianPilih.hidden = true;
        bagianHasil.hidden = false;
    });

    dialogSimulasi.querySelector('[data-sim-ulang]').addEventListener('click', reset);
    dialogSimulasi.addEventListener('close', reset);
}

// ===== Form kontak: kirim pesan lewat WhatsApp =====
const formWa = document.querySelector('[data-wa-form]');

if (formWa) {
    formWa.addEventListener('submit', (e) => {
        e.preventDefault();

        const nama = formWa.elements.nama.value.trim();
        const nim = formWa.elements.nim.value.trim();
        const tujuan = formWa.elements.tujuan.value.trim();
        const pesan = formWa.elements.pesan.value.trim();
        const error = formWa.querySelector('[data-wa-error]');

        if (!nama || !nim || !tujuan || !pesan) {
            error.hidden = false;
            return;
        }
        error.hidden = true;

        const teks =
            'Halo KPUM Universitas Jember, saya ' + nama + ' (NIM ' + nim + ').\n' +
            'Tujuan: ' + tujuan + '\n\n' + pesan;

        window.open('https://wa.me/' + formWa.dataset.wa + '?text=' + encodeURIComponent(teks), '_blank');
    });
}
