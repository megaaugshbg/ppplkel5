{{--
    Halaman akun: Profil, Verifikasi Woman, Verifikasi Priority.
    md ke atas: sidebar + panel. Di bawah md: tiga tab pil di atas panel.
    Anak mengisi @section('panel'); $user dan $inisial dari ProfilController.
--}}
@extends('layouts.app')

@section('content')
    @php
        // 'status' = null berarti menu tanpa lencana.
        $menu = [
            ['route' => 'profil',          'label' => 'Profil',              'pendek' => 'Profil',   'status' => null],
            ['route' => 'profil.woman',    'label' => 'Verifikasi Woman',    'pendek' => 'Woman',    'status' => $user->simTerverifikasi()],
            ['route' => 'profil.priority', 'label' => 'Verifikasi Priority', 'pendek' => 'Priority', 'status' => $user->kartuDisabilitasTerverifikasi()],
        ];
        $fokus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus';
    @endphp

    <div class="mx-auto w-full max-w-[96rem] space-y-5 px-4 pt-5 md:grid md:grid-cols-[15rem_minmax(0,1fr)] md:items-start md:gap-6 md:space-y-0 md:px-8 md:pt-8 lg:px-12 xl:grid-cols-[18rem_minmax(0,1fr)] xl:gap-8">

        {{-- Tab pil (HP) --}}
        <nav aria-label="Menu akun" class="grid grid-cols-3 gap-2 md:hidden">
            @foreach ($menu as $m)
                <a href="{{ route($m['route']) }}" @if (request()->routeIs($m['route'])) aria-current="page" @endif
                   class="rounded-full border px-3 py-1.5 text-center text-sm font-medium transition {{ $fokus }} {{ request()->routeIs($m['route']) ? 'border-primary bg-primary text-on-primary' : 'border-line bg-surface text-primary hover:bg-surface-alt' }}">
                    {{ $m['pendek'] }}
                </a>
            @endforeach
        </nav>

        {{-- Sidebar (desktop) --}}
        <aside class="hidden rounded-3xl border border-line bg-surface p-4 md:block">
            <div class="flex flex-col items-center border-b border-line pb-4 text-center">
                <span aria-hidden="true" class="grid h-20 w-20 place-items-center rounded-full bg-primary text-2xl font-bold text-on-primary">{{ $inisial }}</span>
                <p class="mt-2 w-full break-words text-lg font-semibold">{{ $user->name }}</p>
                <p class="w-full break-all text-sm text-slate-500">{{ $user->email }}</p>
            </div>

            <nav aria-label="Menu akun" class="mt-3 space-y-1">
                @foreach ($menu as $m)
                    <a href="{{ route($m['route']) }}" @if (request()->routeIs($m['route'])) aria-current="page" @endif
                       class="block rounded-xl px-4 py-3 text-base transition {{ $fokus }} {{ request()->routeIs($m['route']) ? 'bg-primary-soft font-semibold' : 'font-medium hover:bg-surface-alt' }}">
                        <span class="block">{{ $m['label'] }}</span>
                        @if ($m['status'] !== null)
                            <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-sm font-semibold {{ $m['status'] ? 'bg-emerald-50 text-emerald-700' : 'bg-surface-alt text-slate-600' }}">
                                {{ $m['status'] ? 'Terverifikasi' : 'Belum' }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="min-w-0 space-y-5">
            @if (session('sukses'))
                <div role="status" class="flex items-center gap-2 rounded-2xl border border-line bg-primary-soft px-4 py-3 text-sm font-semibold text-primary md:text-base">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                    {{ session('sukses') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 md:text-base">{{ session('error') }}</div>
            @endif

            @yield('panel')
        </div>
    </div>
@endsection
