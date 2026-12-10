@extends('layouts.guest')

@section('title', 'Masuk - Markir.In')

@section('content')
    @php
        $jam  = now()->setTimezone('Asia/Jakarta')->hour;
        $sapa = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 19 ? 'sore' : 'malam'));
    @endphp

    <h1 class="text-center text-2xl font-bold">Halo! Selamat {{ $sapa }}!</h1>
    <p class="mt-1 text-center text-sm text-slate-600">Masuk untuk mulai cari parkir.</p>

    @if (session('status'))
        <div role="status" class="mt-5 rounded-xl border border-line bg-primary-soft px-4 py-3 text-center text-sm font-semibold text-primary">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4" novalidate>
        @csrf

        <x-auth.field name="email" type="email" icon="mail" label="Alamat email"
                      autocomplete="email" autofocus placeholder="nama@email.com" />

        <x-auth.field name="password" type="password" icon="lock" label="Password"
                      autocomplete="current-password" placeholder="Masukkan password" />

        <button type="submit"
                class="w-full rounded-xl bg-primary px-4 py-3 text-sm font-semibold text-on-primary shadow-md shadow-[var(--color-shadow)] hover:-translate-y-0.5 hover:bg-primary-hover hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus motion-reduce:hover:translate-y-0">
            Masuk
        </button>
    </form>

    @if (session('email_verifikasi'))
        <form method="POST" action="{{ route('verifikasi-email.kirim') }}" class="mt-4 text-center">
            @csrf
            <input type="hidden" name="email" value="{{ session('email_verifikasi') }}">
            <button type="submit" class="rounded-sm text-sm font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">Kirim ulang email verifikasi</button>
        </form>
    @endif

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="rounded-sm font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">Daftar</a>
    </p>
@endsection
