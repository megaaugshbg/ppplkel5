{{-- Halaman bayar pakai QR Code QRIS (simulasi). --}}
@extends('layouts.app')

@section('title', 'Bayar QRIS - Markir.In')

@section('content')
@php
    $svg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
        ->size(300)->margin(0)->errorCorrection('M')->generate($isiQr);
    $svg = substr($svg, (int) strpos($svg, '<svg'));
@endphp

<div class="mx-auto max-w-md space-y-5 px-4 pt-5 md:px-6 md:pt-8">

    <a href="{{ route('pembayaran') }}" class="inline-flex items-center gap-1 text-sm font-semibold hover:opacity-80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        Kembali ke rincian tagihan
    </a>

    <x-batas-bayar :pesanan="$pesanan" />

    @if (session('error'))
        <div role="alert" class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Kartu QRIS --}}
    <section aria-labelledby="judul-qris" class="overflow-hidden rounded-3xl border border-line bg-surface text-center shadow-sm">
        <div class="flex items-center justify-between bg-primary px-5 py-3 text-on-primary">
            <h1 id="judul-qris" class="text-lg font-extrabold tracking-widest">QRIS</h1>
            <span class="text-xs font-medium opacity-90">Scan untuk membayar</span>
        </div>

        <div class="px-6 pb-6 pt-5">
            <p class="text-base font-bold">MARKIR.IN</p>
            <p class="text-xs text-slate-500">{{ $pesanan['lokasi'] }} &middot; Slot {{ $pesanan['slot'] }}</p>

            <div class="mx-auto mt-4 w-fit rounded-2xl border border-line bg-white p-3">
                <div class="h-56 w-56 [&>svg]:h-full [&>svg]:w-full" role="img" aria-label="QR Code QRIS pembayaran {{ $pesanan['no_transaksi'] }}">
                    {!! $svg !!}
                </div>
            </div>

            <p class="mt-4 text-xs text-slate-500">Total bayar</p>
            <p class="text-3xl font-bold">Rp {{ number_format($pesanan['total'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">No. transaksi <strong class="text-primary">{{ $pesanan['no_transaksi'] }}</strong></p>
        </div>
    </section>

    {{-- Cara bayar --}}
    <ol class="space-y-1.5 rounded-2xl bg-surface-alt p-4 text-sm text-slate-700">
        <li>1. Buka aplikasi e-wallet atau m-banking (GoPay, OVO, DANA, BCA, dll).</li>
        <li>2. Pilih menu <strong>Scan / Bayar</strong>, lalu arahkan ke QR Code di atas.</li>
        <li>3. Pastikan nominalnya sesuai, lalu selesaikan pembayaran.</li>
        <li>4. Tekan <strong>Saya sudah bayar</strong> di bawah.</li>
    </ol>

    <form method="POST" action="{{ route('pembayaran.konfirmasi') }}" class="space-y-4">
        @csrf
        <label class="flex items-center gap-2 text-xs text-slate-500">
            <input type="checkbox" name="gagal" value="1" class="accent-[var(--color-primary)]">
            Simulasikan pembayaran gagal
        </label>

        <button type="submit" data-tombol-bayar
                class="w-full rounded-xl bg-primary px-4 py-3 text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
            Saya sudah bayar
        </button>
    </form>

    <form method="POST" action="{{ route('pembayaran.batal') }}">
        @csrf
        <button type="submit"
                class="w-full rounded-xl border border-line px-4 py-3 text-sm font-medium text-primary hover:bg-surface-alt focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
            Batalkan Pembayaran
        </button>
    </form>
</div>
@endsection
