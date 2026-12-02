/*
 * Navbar transparan di atas hero (hanya beranda, header[data-transparan]).
 * Navbar tetap transparan selama tulisan sapaan hero ([data-sapaan-hero]) masih terlihat di
 * bawah navbar. Begitu tepi bawah sapaan naik melewati tepi bawah navbar, atribut data-solid
 * menjadi "true" sehingga navbar berubah putih solid (gaya ada di components/navbar.blade.php).
 * Halaman pendek: bila ambang tak mungkin tercapai, ambang dianggap tercapai di posisi gulir
 * paling bawah, asalkan ruang gulir minimal RUANG_MIN px (kurang dari itu tetap transparan).
 * Tanpa elemen sapaan, dipakai cadangan: solid setelah digulir lebih dari BATAS px.
 * Navbar juga dibuat solid selama ada elemen di dalamnya yang difokus keyboard,
 * supaya kotak cari dan tautan tetap terbaca.
 */
const BATAS = 40;
const RUANG_MIN = 24; // ruang gulir minimum agar pengaman halaman pendek berlaku
const TOLERANSI = 2;  // selisih px dari posisi paling bawah yang masih dianggap "di bawah"

export function pasangNavbarTransparan() {
    const header = document.querySelector('header[data-transparan]');
    if (!header) return;

    let menunggu = false;

    // Menu desktop digeser ke tengah navbar saat transparan. Jarak geser dihitung dari posisi
    // alaminya (offsetLeft tidak terpengaruh transform) ke titik tengah lebar navbar.
    const menu = header.querySelector('[data-menu-utama]');
    const ukurGeser = () => {
        if (!menu || menu.offsetParent === null) return; // tersembunyi di HP
        const geser = header.clientWidth / 2 - (menu.offsetLeft + menu.offsetWidth / 2);
        header.style.setProperty('--geser', Math.round(geser) + 'px');
    };

    // Hanya fokus keyboard (bukan klik mouse) yang membuat navbar solid.
    const fokusKeyboard = () => {
        try {
            return header.matches(':has(:focus-visible)');
        } catch {
            return header.matches(':focus-within'); // browser tanpa dukungan :has()
        }
    };

    const perbarui = () => {
        menunggu = false;
        const fokusDiDalam = fokusKeyboard();
        const sapaan = document.querySelector('[data-sapaan-hero]');
        let lewat;
        if (sapaan) {
            const jarak = sapaan.getBoundingClientRect().bottom - header.offsetHeight; // gulir yang masih dibutuhkan
            const maks = document.documentElement.scrollHeight - window.innerHeight;
            lewat = jarak <= 0;
            if (!lewat && maks >= RUANG_MIN && jarak > maks - window.scrollY) {
                lewat = window.scrollY >= maks - TOLERANSI; // ambang mustahil tercapai: cukup sampai paling bawah
            }
        } else {
            lewat = window.scrollY > BATAS;
        }
        header.dataset.solid = (lewat || fokusDiDalam) ? 'true' : 'false';
    };

    const jadwalkan = () => {
        if (!menunggu) {
            menunggu = true;
            requestAnimationFrame(perbarui);
        }
    };

    window.addEventListener('scroll', jadwalkan, { passive: true });
    header.addEventListener('focusin', jadwalkan);
    header.addEventListener('focusout', () => setTimeout(jadwalkan, 0));
    window.addEventListener('pageshow', jadwalkan); // kembali lewat tombol Back (bfcache)
    window.addEventListener('resize', ukurGeser, { passive: true });
    window.addEventListener('resize', jadwalkan, { passive: true }); // tinggi navbar & posisi kartu ikut berubah
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(ukurGeser); // lebar teks berubah setelah font termuat

    ukurGeser();
    perbarui();
}
