/*
 * Panel login & registrasi: SUV meluncur masuk, butiran naik bergelombang dari atap & kacanya
 * lalu merakit logo, pudar silang ke logo asli, kemudian tagline muncul.
 * Diputar setiap halaman dimuat, juga saat dipulihkan dari cache Back/Forward. Dilewati bila
 * panel ber-atribut data-lewati-animasi (error validasi) atau gerak dikurangi. Waktu dalam ms.
 *
 * Keadaan di atribut data-rakit pada panel (gaya di app.css):
 *   (kosong): keadaan akhir
 *   tunggu  : dipasang skrip inline di layouts/guest sebelum halaman digambar
 *   main    : SUV & butiran bergerak, logo dan tagline disembunyikan
 *   silang  : logo asli memudar masuk, butiran memudar keluar
 *   selesai : keadaan akhir, tagline memudar masuk
 */
const SUV_MASUK = 900;       // SUV selesai meluncur
const BUTIR_MULAI = 700;
const TERBANG = 2600;        // semua butiran sudah mendarat
const SILANG = 500;
const BATAS_MULAI = 3000;    // lewat dari ini elemen cadangan sudah tampil, tidak usah dianimasikan
const SASARAN = 380;         // jumlah butiran yang dituju
const MAKS = 450;
const ASAL = { x: 100, y: 50, l: 460, t: 100 }; // kotak atap & kaca pada viewBox SUV

const halus = (t) => (t < 0.5 ? 4 * t * t * t : 1 - ((-2 * t + 2) ** 3) / 2);

// Titik-titik pada piksel logo yang tidak transparan, sebagai posisi relatif (0..1).
function ambilTitik(gambar) {
    const lebar = gambar.naturalWidth;
    const tinggi = gambar.naturalHeight;
    const kanvas = document.createElement('canvas');
    kanvas.width = lebar;
    kanvas.height = tinggi;
    const ctx = kanvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(gambar, 0, 0);
    const data = ctx.getImageData(0, 0, lebar, tinggi).data; // melempar bila canvas tainted

    let titik = [];
    let jarak = 24;
    for (; jarak >= 4; jarak -= 1) {
        titik = [];
        for (let y = jarak / 2; y < tinggi; y += jarak) {
            for (let x = jarak / 2; x < lebar; x += jarak) {
                if (data[(Math.floor(y) * lebar + Math.floor(x)) * 4 + 3] > 128) {
                    titik.push({ u: x / lebar, v: y / tinggi });
                }
            }
        }
        if (titik.length >= SASARAN) break;
    }
    if (titik.length > MAKS) {
        const lompat = titik.length / MAKS;
        titik = Array.from({ length: MAKS }, (_, i) => titik[Math.floor(i * lompat)]);
    }
    return { titik };
}

export function pasangRakitLogo() {
    const panel = document.querySelector('[data-panel-rakit]');
    if (!panel) return;

    const logo = panel.querySelector('[data-logo-rakit]');
    const kanvas = panel.querySelector('[data-kanvas-rakit]');
    const suv = panel.querySelector('[data-suv]');
    let hentikan = () => {};   // menghentikan putaran yang sedang berjalan

    const bolehAnimasi = () => Boolean(logo && kanvas)
        && !panel.hasAttribute('data-lewati-animasi')
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const bersihkan = () => {
        if (suv) suv.style.translate = '';
        kanvas?.getContext('2d')?.clearRect(0, 0, kanvas.width, kanvas.height);
    };

    const selesai = () => {
        if (panel.dataset.rakit) panel.dataset.rakit = 'selesai';
        bersihkan();
        if (kanvas) kanvas.hidden = true;
    };

    // Satu putaran animasi dari awal.
    function putar() {
        hentikan();
        panel.dataset.rakit = 'tunggu';
        bersihkan();
        kanvas.hidden = false;

        let batal = false;
        let bingkai = 0;
        let lepasPendengar = () => {};
        const gambar = new Image();
        const tenggat = setTimeout(() => akhiri(), 1500);

        hentikan = () => {
            batal = true;
            clearTimeout(tenggat);
            cancelAnimationFrame(bingkai);
            lepasPendengar();
        };
        const akhiri = () => {
            hentikan();
            selesai();
        };

        gambar.onerror = () => { if (!batal) akhiri(); };
        gambar.onload = () => {
            if (batal) return;
            clearTimeout(tenggat);
            try {
                mulai(gambar);
            } catch {
                akhiri();
            }
        };
        gambar.src = panel.dataset.logo;

        function mulai(img) {
            const { titik } = ambilTitik(img);
            const ctx = kanvas.getContext('2d');
            if (!ctx || !titik.length) throw new Error('canvas tidak tersedia');
            const warna = getComputedStyle(panel).getPropertyValue('--color-on-primary').trim();
            const gambarSuv = suv?.querySelector('svg');

            const butir = titik.map((p) => {
                const gelombang = Math.floor(Math.random() * 5);
                const tunda = BUTIR_MULAI + gelombang * 230 + Math.random() * 90;
                return {
                    ...p,
                    au: Math.random(),                     // posisi asal di dalam kotak atap & kaca
                    av: Math.random(),
                    tunda,
                    lama: Math.min(850 + Math.random() * 300, TERBANG - tunda),
                    ayun: (Math.random() - 0.5) * 56,
                    sisi: 2 + Math.random() * 2,           // petak 2-4px
                    pekat: 0.55 + Math.random() * 0.45,
                };
            });

            // Ukuran panel & kotak asal diukur di awal dan setiap resize.
            let p, asal;
            const ukur = () => {
                p = panel.getBoundingClientRect();
                const rasio = Math.min(window.devicePixelRatio || 1, 2);
                kanvas.width = Math.round(p.width * rasio);
                kanvas.height = Math.round(p.height * rasio);
                ctx.setTransform(rasio, 0, 0, rasio, 0, 0);

                const s = gambarSuv?.getBoundingClientRect();
                if (s && s.width) {
                    const geser = parseFloat(suv.style.translate) || 0; // kembalikan ke posisi parkir
                    const skala = s.width / 800;
                    asal = {
                        x: s.left - geser - p.left + ASAL.x * skala,
                        y: s.top - p.top + ASAL.y * skala,
                        l: ASAL.l * skala,
                        t: ASAL.t * skala,
                        suv: true,
                        jauh: s.right - geser - p.left,      // jarak luncur sampai habis di luar tepi kiri
                    };
                } else {                                     // HP: tanpa mobil, butiran naik dari bawah pita
                    asal = { x: p.width * 0.1, y: p.height * 0.6, l: p.width * 0.8, t: p.height * 0.25, suv: false };
                }
            };

            let berjalan = 0;     // waktu animasi; tidak bertambah selama tab tersembunyi
            let terakhir = null;

            const gambarBingkai = (kini) => {
                if (terakhir !== null) berjalan += Math.min(kini - terakhir, 50);
                terakhir = kini;

                // SUV meluncur dari kiri (ease-out kubik).
                const sisaLuncur = (1 - Math.min(1, berjalan / SUV_MASUK)) ** 3;
                const geser = asal.suv ? -asal.jauh * sisaLuncur : 0;
                if (suv) suv.style.translate = `${geser}px 0`;

                const l = logo.getBoundingClientRect();
                const panelKini = panel.getBoundingClientRect();
                const pudar = Math.max(0, 1 - Math.max(0, berjalan - TERBANG) / SILANG);

                ctx.clearRect(0, 0, p.width, p.height);
                ctx.fillStyle = warna;
                for (const b of butir) {
                    const t = Math.min(1, (berjalan - b.tunda) / b.lama);
                    if (t <= 0) continue;
                    const e = halus(t);
                    const x0 = asal.x + b.au * asal.l + geser;
                    const y0 = asal.y + b.av * asal.t;
                    const x1 = l.left - panelKini.left + b.u * l.width;
                    const y1 = l.top - panelKini.top + b.v * l.height;
                    const x = x0 + (x1 - x0) * e + Math.sin(e * Math.PI * 1.5) * b.ayun * (1 - e);
                    const y = y0 + (y1 - y0) * e;
                    ctx.globalAlpha = Math.min(1, t * 5) * (b.pekat + (1 - b.pekat) * e) * pudar;
                    ctx.fillRect(x - b.sisi / 2, y - b.sisi / 2, b.sisi, b.sisi);
                }

                if (berjalan >= TERBANG) panel.dataset.rakit = 'silang';
                if (berjalan >= TERBANG + SILANG) {
                    akhiri();
                    return;
                }
                bingkai = requestAnimationFrame(gambarBingkai);
            };

            function saatTerlihatBerubah() {
                cancelAnimationFrame(bingkai);
                terakhir = null;
                if (!document.hidden) bingkai = requestAnimationFrame(gambarBingkai);
            }

            ukur();
            if (suv && asal.suv) suv.style.translate = `${-asal.jauh}px 0`;
            panel.dataset.rakit = 'main';
            document.addEventListener('visibilitychange', saatTerlihatBerubah);
            window.addEventListener('resize', ukur, { passive: true });
            lepasPendengar = () => {
                document.removeEventListener('visibilitychange', saatTerlihatBerubah);
                window.removeEventListener('resize', ukur);
            };
            if (!document.hidden) bingkai = requestAnimationFrame(gambarBingkai);
        }
    }

    // Cache Back/Forward: saat ditinggalkan, kembalikan panel ke keadaan awal supaya halaman yang
    // dipulihkan tidak menampilkan butiran menggantung atau berkedip dari keadaan akhir.
    window.addEventListener('pagehide', (e) => {
        if (!e.persisted || !bolehAnimasi()) return;
        hentikan();
        panel.dataset.rakit = 'tunggu';
        bersihkan();
    });
    window.addEventListener('pageshow', (e) => {
        if (e.persisted && bolehAnimasi()) putar();
    });

    // Muat biasa. Bila skrip datang terlambat, elemen cadangan sudah tampil: biarkan keadaan akhir.
    if (panel.dataset.rakit === 'tunggu' && bolehAnimasi() && performance.now() <= BATAS_MULAI) {
        putar();
    } else {
        selesai();
    }
}
