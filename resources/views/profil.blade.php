@extends('layouts.akun')

@section('title', 'Profil - Markir.In')

@section('panel')
    @php
        // NIK disamarkan: hanya 4 digit awal dan 4 digit akhir; NIK pendek disamarkan seluruhnya.
        $nik = (string) $user->nik;
        $panjang = strlen($nik);
        $nikSamar = match (true) {
            $panjang === 0 => '-',
            $panjang <= 8  => str_repeat('•', $panjang),
            default        => substr($nik, 0, 4) . str_repeat('•', $panjang - 8) . substr($nik, -4),
        };

        // Jenis kelamin hanya dipercaya bila berasal dari verifikasi SIM.
        $jk = $user->simTerverifikasi() ? (\App\Models\User::JENIS_KELAMIN[$user->jenis_kelamin] ?? null) : null;

        $baris = [
            'Nama'          => $user->name ?: '-',
            'Email'         => $user->email ?: '-',
            'Nomor HP'      => $user->no_hp ?: '-',
            'Alamat'        => $user->alamat ?: '-',
            'NIK'           => $nikSamar,
            'Jenis kelamin' => $jk ? "$jk (dari SIM)" : '-',
        ];
    @endphp

    <div>
        <h1 class="text-xl font-bold md:text-3xl">Profil saya</h1>
        <p class="mt-1 text-sm text-slate-500 md:text-base">Data akun dan status verifikasi kamu</p>
    </div>

    <section aria-label="Data akun" class="rounded-3xl border border-line bg-surface p-5 md:flex md:flex-col-reverse md:gap-6 md:p-8 lg:flex-row xl:p-10">
        <dl class="min-w-0 flex-1 divide-y divide-line text-sm md:text-base xl:text-lg">
            @foreach ($baris as $label => $nilai)
                <div class="flex flex-col gap-0.5 py-2.5 sm:flex-row sm:justify-between sm:gap-4 md:grid md:grid-cols-[11rem_minmax(0,1fr)] md:py-4">
                    <dt class="shrink-0 text-slate-500">{{ $label }}</dt>
                    <dd class="min-w-0 break-words font-semibold sm:text-right md:text-left">{{ $nilai }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="hidden shrink-0 flex-col items-center gap-3 border-b border-line pb-6 text-center md:flex lg:w-44 lg:border-b-0 lg:border-l lg:pb-0 lg:pl-6">
            <span aria-hidden="true" class="grid h-32 w-32 place-items-center rounded-full bg-primary-soft text-4xl font-bold text-primary">{{ $inisial }}</span>
            <p class="text-sm text-slate-500">Bergabung {{ $user->created_at?->format('d/m/Y') ?? '-' }}</p>
        </div>
    </section>
@endsection
