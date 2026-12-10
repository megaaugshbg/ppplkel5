@extends('layouts.akun')

@section('title', 'Verifikasi Woman - Markir.In')

@section('panel')
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-xl font-bold md:text-3xl">Verifikasi Woman</h1>
        @if ($user->simTerverifikasi())
            <span class="inline-flex items-center gap-1 rounded-full bg-primary-soft px-2.5 py-1 text-xs font-semibold text-primary md:text-sm">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                {{ $user->jenis_kelamin === \App\Models\User::JK_PEREMPUAN ? 'Terverifikasi sebagai wanita' : 'Terverifikasi' }}
            </span>
        @else
            <span class="rounded-full bg-surface-alt px-2.5 py-1 text-xs font-semibold text-slate-600 md:text-sm">Belum diverifikasi</span>
        @endif
    </div>

    <section aria-label="Status verifikasi" class="rounded-3xl border border-line bg-surface p-5 md:p-8 xl:p-10">
        <dl class="divide-y divide-line text-sm md:max-w-xl md:text-base">
            <div class="flex justify-between gap-4 py-2.5 md:py-4">
                <dt class="text-slate-500">Jenis kelamin</dt>
                <dd class="font-semibold">{{ $user->simTerverifikasi() ? (\App\Models\User::JENIS_KELAMIN[$user->jenis_kelamin] ?? '-') : '-' }}</dd>
            </div>
            <div class="flex justify-between gap-4 py-2.5 md:py-4">
                <dt class="text-slate-500">Status</dt>
                <dd class="text-right font-semibold">
                    @if ($user->simTerverifikasi())
                        Terverifikasi{{ $user->sim_diverifikasi_at ? ' · ' . $user->sim_diverifikasi_at->format('d/m/Y') : '' }}
                    @else
                        Belum diverifikasi
                    @endif
                </dd>
            </div>
        </dl>

        <a href="{{ route('verifikasi-sim') }}"
           class="mt-4 inline-block rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus md:px-6 md:py-3 md:text-base">
            {{ $user->simTerverifikasi() ? 'Verifikasi ulang' : 'Verifikasi Wanita' }}
        </a>

        <p class="mt-3 text-xs text-slate-500 md:text-sm">Jenis kelamin hanya diambil dari hasil baca SIM dan tidak bisa diubah manual.</p>
    </section>
@endsection
