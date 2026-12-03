/*
 * Tombol tampil/sembunyikan password di halaman login & registrasi.
 * Tombol: [data-tampil-sandi="<id input>"]. Mengganti type password <-> text,
 * serta memperbarui aria-pressed, aria-label, dan ikon mata.
 */
export function pasangTampilSandi() {
    document.querySelectorAll('[data-tampil-sandi]').forEach((tombol) => {
        const input = document.getElementById(tombol.dataset.tampilSandi);
        if (!input) return;

        const mata = tombol.querySelector('[data-ikon-mata]');
        const coret = tombol.querySelector('[data-ikon-mata-coret]');

        tombol.addEventListener('click', () => {
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-pressed', String(tampil));
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            mata?.classList.toggle('hidden', tampil);
            coret?.classList.toggle('hidden', !tampil);
        });
    });
}
