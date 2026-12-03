{{--
    Kolom isian halaman login & registrasi: label terlihat, ikon di dalam, pesan error per field.
    type="password" otomatis diberi tombol tampil/sembunyikan (resources/js/tampil-sandi.js).
    Atribut lain (autocomplete, placeholder, inputmode, maxlength, autofocus, dst.) diteruskan ke <input>.
    Nilai lama (old) dipasang di sini; name dan id dari pemanggil, jadi validasi server tidak berubah.
--}}
@props([
    'name',
    'label',
    'type'  => 'text',
    'icon'  => 'user',
    'id'    => null,
    'hint'  => null,
    'awalan' => null,
    'tanpaOld' => false,
])

@php
    $id    = $id ?? $name;
    $sandi = $type === 'password';
    $galat = $errors->first($name);
    $nilai = ($sandi || $tanpaOld) ? null : old($name);
    $ikon  = [
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'lock'   => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'pin'    => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
        'id'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16a3 3 0 0 1 6 0M14 10h4M14 14h4"/>',
    ][$icon] ?? '';
@endphp

<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium">
        {{ $label }}
        @if ($hint) <span class="font-normal text-slate-600">{{ $hint }}</span> @endif
    </label>

    <div class="group/kolom flex items-center rounded-xl border bg-surface/90 transition focus-within:border-focus focus-within:ring-2 focus-within:ring-focus/30 {{ $galat ? 'border-red-500' : 'border-line' }}">
        <svg class="pointer-events-none ml-3.5 h-[18px] w-[18px] shrink-0 text-primary/70 transition group-focus-within/kolom:text-primary" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">{!! $ikon !!}</svg>
        @if ($awalan)
            <span class="ml-2 shrink-0 border-r border-line pr-2 text-sm text-slate-600">{{ $awalan }}</span>
        @endif
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}"
               @if ($nilai !== null) value="{{ $nilai }}" @endif
               @if ($galat) aria-invalid="true" aria-describedby="err-{{ $id }}" @endif
               {{ $attributes->except('class') }}
               class="min-w-0 flex-1 bg-transparent px-3 py-3 text-sm text-primary outline-none placeholder:text-slate-500">
        @if ($sandi)
            <button type="button" data-tampil-sandi="{{ $id }}" aria-label="Tampilkan password" aria-pressed="false"
                    class="mr-1.5 grid h-9 w-9 shrink-0 place-items-center rounded-lg text-primary/70 hover:bg-primary-soft hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-focus">
                <svg data-ikon-mata class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg data-ikon-mata-coret class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.2M6.6 6.6A17 17 0 0 0 2 12s3.6 7 10 7a9.7 9.7 0 0 0 4.4-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        @endif
    </div>

    @if ($galat) <p id="err-{{ $id }}" class="mt-1 text-xs font-medium text-red-600">{{ $galat }}</p> @endif
</div>
