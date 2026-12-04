{{-- Hitung mundur batas bayar 5 menit (dipakai di Pembayaran dan QRIS).
     Saat habis, tombol bertanda data-tombol-bayar dimatikan lalu halaman dimuat ulang;
     server yang membatalkan pesanan dan mengarahkan ke beranda. --}}
@props(['pesanan'])

@isset($pesanan['sisa_detik'])
    <div role="timer" aria-live="polite"
         class="flex items-center justify-between gap-4 rounded-2xl border border-primary bg-primary-soft px-4 py-3">
        <div>
            <p data-teks-batas class="text-sm font-semibold text-primary">Selesaikan pembayaran dalam</p>
            <p class="text-xs text-slate-600">Bayar sebelum pukul {{ $pesanan['batas_bayar'] }} WIB, lewat dari itu pesanan dibatalkan otomatis.</p>
        </div>
        <strong data-hitung-mundur="{{ (int) $pesanan['sisa_detik'] }}" class="shrink-0 font-mono text-2xl tabular-nums text-primary">
            {{ sprintf('%02d:%02d', intdiv($pesanan['sisa_detik'], 60), $pesanan['sisa_detik'] % 60) }}
        </strong>
    </div>

    @once
        @push('scripts')
        <script>
            (function () {
                const el = document.querySelector('[data-hitung-mundur]');
                if (!el) return;
                let sisa = parseInt(el.dataset.hitungMundur, 10);

                const tampilkan = () => {
                    el.textContent = String(Math.floor(sisa / 60)).padStart(2, '0') + ':' + String(sisa % 60).padStart(2, '0');
                    if (sisa <= 60) el.classList.add('text-red-600');
                };

                const habis = () => {
                    document.querySelectorAll('[data-tombol-bayar]').forEach(t => {
                        t.disabled = true;
                        t.classList.add('opacity-50', 'cursor-not-allowed');
                    });
                    document.querySelector('[data-teks-batas]').textContent = 'Waktu pembayaran habis';
                    setTimeout(() => location.reload(), 1500);
                };

                tampilkan();
                if (sisa <= 0) return habis();
                const timer = setInterval(() => {
                    sisa--;
                    tampilkan();
                    if (sisa <= 0) { clearInterval(timer); habis(); }
                }, 1000);
            })();
        </script>
        @endpush
    @endonce
@endisset
