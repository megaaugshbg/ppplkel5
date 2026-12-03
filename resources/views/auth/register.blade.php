@extends('layouts.guest')

@section('title', 'Daftar - Markir.In')

@section('content')
    <h1 class="text-center text-2xl font-bold">Buat akun baru</h1>
    <p class="mt-1 text-center text-sm text-slate-600">Isi data diri kamu dengan benar ya.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" novalidate>
        @csrf


        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-auth.field name="nama_depan" icon="user" label="Nama depan" autocomplete="given-name" />
            <x-auth.field name="nama_belakang" icon="user" label="Nama belakang" autocomplete="family-name" />
        </div>

        <x-auth.field name="alamat" icon="pin" label="Alamat" autocomplete="street-address" />

        <fieldset>
            <legend class="mb-1 block text-sm font-medium">Jenis kelamin</legend>
            <div class="grid grid-cols-2 gap-3">
                @foreach (\App\Models\User::JENIS_KELAMIN as $nilai => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_kelamin" value="{{ $nilai }}" class="peer sr-only" @checked(old('jenis_kelamin') === $nilai)
                               @error('jenis_kelamin') aria-invalid="true" aria-describedby="err-jk" @enderror>
                        <span class="flex items-center justify-center rounded-xl border bg-surface/90 px-4 py-3 text-sm font-medium transition hover:border-primary/40 peer-checked:border-primary peer-checked:bg-primary-soft peer-checked:text-primary peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus {{ $errors->has('jenis_kelamin') ? 'border-red-500' : 'border-line' }}">
                            {{ $label }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('jenis_kelamin') <p id="err-jk" class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-slate-600">Untuk Woman Parking, lakukan Verifikasi Wanita di Profil.</p>
        </fieldset>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-auth.field name="nik" icon="id" label="NIK" inputmode="numeric" maxlength="16" placeholder="16 digit" />
            <x-auth.field name="no_hp" icon="phone" label="Nomor HP" awalan="+62" inputmode="tel" autocomplete="tel-national" placeholder="81234567890" />
        </div>

        <x-auth.field name="email" type="email" icon="mail" label="Alamat email" autocomplete="email" />

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-auth.field name="password" type="password" icon="lock" label="Password" hint="(min. 8 karakter)" autocomplete="new-password" />
            <x-auth.field name="password_confirmation" type="password" icon="lock" label="Verifikasi password" autocomplete="new-password" />
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-primary px-4 py-3 text-sm font-semibold text-on-primary shadow-md shadow-[var(--color-shadow)] hover:-translate-y-0.5 hover:bg-primary-hover hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus motion-reduce:hover:translate-y-0">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="rounded-sm font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">Masuk</a>
    </p>
@endsection
