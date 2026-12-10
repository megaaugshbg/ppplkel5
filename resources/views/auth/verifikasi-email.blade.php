@extends('layouts.guest')

@section('title', 'Cek email kamu - Markir.In')

@section('content')
    {{-- Harus sama persis dengan pesan di AuthController::register. --}}
    @php($belumTerkirim = session('error') === 'Email verifikasi belum terkirim. Coba kirim ulang.')

    <h1 class="text-center text-2xl font-bold">Cek email kamu</h1>
    <p class="mt-2 text-center text-sm text-slate-600">
        @if ($belumTerkirim && $email)
            Email verifikasi untuk <strong class="break-words text-primary">{{ $email }}</strong> belum terkirim.
        @elseif ($belumTerkirim)
            Email verifikasi belum terkirim. Kirim ulang di bawah.
        @elseif ($email)
            Kami mengirim link verifikasi ke <strong class="break-words text-primary">{{ $email }}</strong>
        @else
            Buka link verifikasi di email yang kamu pakai untuk mendaftar. Belum menerima? Kirim ulang di bawah.
        @endif
    </p>

    @if (session('status'))
        <div role="status" class="mt-5 rounded-xl border border-line bg-primary-soft px-4 py-3 text-center text-sm font-semibold text-primary">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-sm font-medium text-red-800">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('verifikasi-email.kirim') }}" class="mt-6 space-y-4" novalidate>
        @csrf

        @if ($email)
            <input type="hidden" name="email" value="{{ $email }}">
            @error('email') <p class="text-center text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        @else
            <x-auth.field name="email" type="email" icon="mail" label="Alamat email"
                          autocomplete="email" placeholder="nama@email.com" />
        @endif

        {{-- data-jeda: email baru saja dikirim, tombol ditahan sebentar. --}}
        <button type="submit" id="kirim-ulang" @if ($email && ! $belumTerkirim) data-jeda="60" @endif
                class="w-full rounded-xl bg-primary px-4 py-3 text-sm font-semibold text-on-primary shadow-md shadow-[var(--color-shadow)] hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:bg-primary">
            Kirim ulang email
        </button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="rounded-sm font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">Kembali ke halaman masuk</a>
    </p>

    <script>
        (function () {
            var tombol = document.getElementById('kirim-ulang');
            var sisa = Number(tombol.dataset.jeda || 0);
            if (!sisa) return;

            var label = tombol.textContent.trim();
            var selesai = Date.now() + sisa * 1000;
            function hitung() {
                sisa = Math.ceil((selesai - Date.now()) / 1000);
                if (sisa <= 0) {
                    tombol.disabled = false;
                    tombol.textContent = label;
                    return;
                }
                tombol.disabled = true;
                tombol.textContent = label + ' (' + sisa + ' detik)';
                setTimeout(hitung, 1000);
            }
            hitung();
        })();
    </script>
@endsection
