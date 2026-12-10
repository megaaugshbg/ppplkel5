@extends('layouts.akun')

@section('title', 'Verifikasi Priority - Markir.In')

@section('panel')
    @php
        $kartu = 'rounded-3xl border border-line bg-surface p-5 md:p-8 xl:p-10';
        $field = 'w-full rounded-lg border px-4 py-3 text-sm outline-none transition focus:border-focus focus:ring-2 focus:ring-focus/20 md:text-base';
        $tombol = 'rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus md:px-6 md:py-3 md:text-base';
        $terverifikasi = $user->kartuDisabilitasTerverifikasi();
    @endphp

    <h1 class="text-xl font-bold md:text-3xl">Verifikasi Priority</h1>

    {{-- Kartu disabilitas --}}
    <section aria-labelledby="judul-kartu" class="{{ $kartu }}">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 id="judul-kartu" class="text-base font-semibold md:text-xl">Kartu disabilitas</h2>
            @if ($terverifikasi)
                <span class="inline-flex items-center gap-1 rounded-full bg-primary-soft px-2.5 py-1 text-xs font-semibold text-primary md:text-sm">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                    Terverifikasi
                </span>
            @else
                <span class="rounded-full bg-surface-alt px-2.5 py-1 text-xs font-semibold text-slate-600 md:text-sm">Belum ada</span>
            @endif
        </div>
        <p class="mt-1 text-sm text-slate-500 md:text-base">Dipakai untuk verifikasi Priority Parking (penyandang disabilitas).</p>

        @if ($user->nomor_kartu_disabilitas)
            <p class="mt-3 text-sm md:text-base">Nomor kartu: <strong class="tracking-wide">{{ $user->nomor_kartu_disabilitas }}</strong></p>
        @endif

        <form method="POST" action="{{ route('profil.kartu') }}" class="mt-4 space-y-2 md:max-w-xl">
            @csrf
            <label for="nomor_kartu_disabilitas" class="block text-sm font-medium md:text-base">
                {{ $user->nomor_kartu_disabilitas ? 'Ubah nomor kartu' : 'Nomor kartu disabilitas' }}
            </label>
            <div class="flex flex-col gap-2 sm:flex-row md:flex-col md:items-start lg:flex-row lg:items-stretch">
                <input id="nomor_kartu_disabilitas" name="nomor_kartu_disabilitas" maxlength="20" autocomplete="off"
                       value="{{ old('nomor_kartu_disabilitas') }}" placeholder="Contoh: KPD-12345678"
                       @error('nomor_kartu_disabilitas') aria-invalid="true" aria-describedby="err-kartu" @enderror
                       class="{{ $field }} uppercase sm:max-w-xs {{ $errors->has('nomor_kartu_disabilitas') ? 'border-red-400' : 'border-line' }}">
                <button type="submit" class="{{ $tombol }} shrink-0">Simpan kartu</button>
            </div>
            @error('nomor_kartu_disabilitas') <p id="err-kartu" class="text-xs text-red-600 md:text-sm">{{ $message }}</p> @enderror
            <p class="text-xs text-slate-500 md:text-sm">8–20 huruf, angka, atau tanda hubung. <strong>Simulasi:</strong> belum ada petugas verifikasi, nomor dengan format valid langsung terverifikasi.</p>
        </form>

        @if ($user->nomor_kartu_disabilitas)
            <form method="POST" action="{{ route('profil.kartu.hapus') }}" class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm font-semibold text-red-700 underline md:text-base underline-offset-4 hover:opacity-80">Hapus kartu</button>
            </form>
        @endif
    </section>
@endsection
