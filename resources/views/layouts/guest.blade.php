<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Markir.In')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700,800" rel="stylesheet" />
    <x-favicon />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page font-sans text-primary antialiased">
    {{--
        Mobile  : pita navy pendek (titik + logo), kartu form penuh lebar menumpang di bawahnya.
        Desktop : dua sisi. Kiri = panel navy: logo, tagline, ilustrasi SUV (menempel saat gulir),
                  kanan = kartu form di atas latar krem.
    --}}
    <div class="min-h-screen md:grid md:grid-cols-2 lg:grid-cols-[11fr_9fr]">

        {{-- Panel ilustrasi: SUV meluncur masuk, butiran dari atapnya merakit logo (resources/js/rakit-logo.js).
             Tanpa atribut data-rakit (JS mati) yang tampil langsung keadaan akhir. --}}
        <aside data-panel-rakit data-logo="{{ asset('images/logo-trim.png') }}"
               @if ($errors->any() || session()->hasOldInput()) data-lewati-animasi @endif
               class="relative isolate flex h-40 items-start justify-center overflow-hidden md:sticky md:top-0 md:h-screen md:justify-start">
            {{-- Latar navy memudar lewat mask (.pudar-panel di app.css) ke krem latar halaman:
                 ke bawah (HP) / ke kanan (md ke atas). SUV, logo, dan tagline di luar elemen bermask. --}}
            <div aria-hidden="true" class="pudar-panel absolute inset-0 -z-10 bg-primary"></div>

            {{-- Lebar 72% panel; di layar pendek mengecil (dibatasi sisa tinggi di bawah tagline). --}}
            <div data-suv class="absolute bottom-3 left-[1%] hidden w-[min(72%,calc((100vh_-_290px)*2.22))] md:block">
                <x-auth.ilustrasi-parkir class="block h-auto w-full" />
            </div>
            <canvas data-kanvas-rakit aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full"></canvas>

            {{-- Margin negatif logo membuang ruang kosong di dalam PNG, sehingga tulisannya sejajar dengan tagline. --}}
            <div class="relative text-on-primary md:p-8 lg:p-12">
                <div data-logo-rakit class="md:-mb-[44px] md:-ml-[26px] md:-mt-[38px]">
                    <x-logo :height="109" tone="on-primary" class="!h-[109px] !w-[218px] md:!h-[146px] md:!w-[292px]" />
                </div>
                <div data-tagline class="hidden md:block">
                    <p class="mt-4 max-w-[12rem] text-2xl font-semibold leading-snug lg:max-w-[15rem]">
                        Parkir mal jadi lebih mudah.
                    </p>
                    <p class="mt-2 max-w-[12rem] text-sm leading-relaxed text-on-primary/90 lg:max-w-[15rem]">
                        Pesan slot sebelum berangkat, datang tinggal scan.
                    </p>
                </div>
            </div>
        </aside>
        {{-- Sebelum halaman digambar: tandai "akan dianimasikan". Tidak ditandai (keadaan akhir langsung
             tampil) bila form kembali dengan error validasi atau gerak dikurangi. --}}
        <script>
            (function () {
                var panel = document.querySelector('[data-panel-rakit]');
                if (panel.hasAttribute('data-lewati-animasi') || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                panel.dataset.rakit = 'tunggu';
            })();
        </script>

        {{-- Konten form --}}
        <main class="relative z-10 -mt-6 md:mt-0 lg:-ml-16 md:flex md:min-h-screen md:items-center md:justify-center md:px-8 md:py-10">
            <div class="kartu-masuk w-full border border-line bg-surface px-6 pb-10 pt-8 shadow-xl shadow-[var(--color-shadow)] supports-[backdrop-filter]:bg-surface/80 supports-[backdrop-filter]:backdrop-blur-xl max-md:rounded-t-3xl max-md:border-x-0 md:max-w-lg md:rounded-3xl md:px-9 md:py-10">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
