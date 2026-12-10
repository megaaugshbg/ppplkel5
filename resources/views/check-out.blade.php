{{-- Halaman Booking Aktif (use case Lakukan Check-out, langkah 1). --}}
@extends('layouts.app')

@section('title', 'Booking Aktif - Markir.In')

@section('content')
<div class="mx-auto w-full max-w-xl space-y-5 px-4 pt-5 md:max-w-[96rem] md:px-8 md:pt-8 lg:px-12">

    <div class="md:max-w-sm">
        <x-tab-booking aktif="aktif" />
    </div>

    <div>
        <h1 class="text-xl font-bold md:text-3xl">Booking Aktif</h1>
        <p class="text-sm text-slate-500 md:text-base">Booking yang sedang berjalan.</p>
    </div>

    @if (session('error'))
        <div role="alert" class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800 md:text-base">{{ session('error') }}</div>
    @endif

    @if (! $pesanan)
        {{-- Tidak ada booking aktif --}}
        <div class="rounded-3xl border-2 border-dashed border-line bg-surface px-6 py-10 text-center md:mx-auto md:max-w-2xl md:py-16">
            <p class="text-base font-semibold md:text-xl">Tidak ada booking aktif</p>
            <p class="mt-1 text-sm text-slate-500 md:text-base">Pesan slot parkir dari beranda untuk memulai.</p>
            <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row">
                <a href="{{ route('home') }}"
                   class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus md:px-6 md:py-3 md:text-base">
                    Cari parkir
                </a>
                @if ($struk)
                    <a href="{{ route('check-out.struk') }}"
                       class="rounded-xl border border-line px-5 py-2.5 text-sm font-medium text-primary hover:bg-surface-alt focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus md:px-6 md:py-3 md:text-base">
                        Lihat struk terakhir ({{ $struk['kode'] }})
                    </a>
                @endif
            </div>
        </div>
    @else
        {{-- Di bawah lg bertumpuk seperti di HP; mulai lg: kiri rincian, kanan panel check-out. --}}
        <div class="space-y-5 lg:grid lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)] lg:items-start lg:gap-8 lg:space-y-0">
            <div class="min-w-0 space-y-5">
                {{-- Kartu booking yang sedang parkir --}}
                <section class="flex items-center gap-4 rounded-2xl border border-line bg-surface p-4 md:gap-5 md:p-6">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-primary text-lg font-bold text-on-primary md:h-20 md:w-20 md:text-2xl">{{ $pesanan['slot'] }}</span>
                    {{-- Label status sebaris dengan kode, supaya nama lokasi mendapat lebar penuh di HP. --}}
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs text-slate-500 md:text-sm">{{ $pesanan['kode'] }}</p>
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 md:text-sm">Sedang parkir</span>
                        </div>
                        <p class="truncate text-base font-semibold md:overflow-visible md:whitespace-normal md:break-words md:text-xl">{{ $pesanan['lokasi'] }}</p>
                        <p class="text-xs text-slate-500 md:text-sm">{{ $pesanan['tipe'] }}</p>
                    </div>
                </section>

                {{-- Ukuran teks rincian dinaikkan dari sini; komponennya dipakai halaman lain. --}}
                <div class="md:[&_dd>span]:text-sm md:[&_dl>div]:p-4 md:[&_dl]:text-base">
                    <x-rincian-pesanan :pesanan="$pesanan">
                        <div class="flex justify-between gap-4 p-3">
                            <dt class="text-slate-500">Dibayar</dt>
                            <dd class="text-right">Rp {{ number_format($pesanan['total'] ?? 0, 0, ',', '.') }}</dd>
                        </div>
                    </x-rincian-pesanan>
                </div>
            </div>

            <div class="space-y-5 lg:rounded-3xl lg:border lg:border-line lg:bg-surface lg:p-6">
                <a href="{{ route('check-out.scan') }}"
                   class="block w-full rounded-xl bg-primary px-4 py-3 text-center text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus md:py-4 md:text-base">
                    Parkir Berlangsung
                </a>
                <p class="text-center text-xs text-slate-500 md:text-sm">Pilih saat kamu akan keluar dari lokasi parkir untuk melakukan check-out.</p>
            </div>
        </div>
    @endif
</div>
@endsection
