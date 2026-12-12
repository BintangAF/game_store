{{--
  Notifikasi pop-up polos: jatuh dari atas tengah layar, hanya berisi pesan. Tanpa garis tepi, ikon, atau tombol.
  Satu-satunya warna adalah garis tipis di bawah yang menyusut sebagai penanda sisa waktu:
  hijau = sukses/info (4 detik), pink = kesalahan form (8 detik). Klik di mana saja pada notifikasi untuk menutup.
  - session('status')  -> pesan sukses/info
  - $errors            -> daftar kesalahan form
  Animasi: css/components/toast.css, perilaku: js/modules/toast.js (data-js="toast").
--}}
@if (session('status') || $errors->any())
    <div class="pointer-events-none fixed inset-x-0 top-4 z-[80] flex flex-col items-center gap-2 px-4" aria-live="polite">
        @if (session('status'))
            <div data-js="toast" data-duration="4000" role="status"
                 class="toast pointer-events-auto relative w-fit min-w-64 max-w-md cursor-pointer overflow-hidden rounded-md bg-deep/95 px-5 py-3.5 text-center text-sm shadow-elev backdrop-blur-md">
                <p class="break-words">{{ session('status') }}</p>
                <span class="toast-bar absolute inset-x-0 bottom-0 h-0.5 bg-buy" style="animation-duration: 4000ms" aria-hidden="true"></span>
            </div>
        @endif

        @if ($errors->any())
            <div data-js="toast" data-duration="8000" role="alert"
                 class="toast pointer-events-auto relative w-fit min-w-64 max-w-md cursor-pointer overflow-hidden rounded-md bg-deep/95 px-5 py-3.5 text-center text-sm shadow-elev backdrop-blur-md">
                <div class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="break-words">{{ $error }}</p>
                    @endforeach
                </div>
                <span class="toast-bar absolute inset-x-0 bottom-0 h-0.5 bg-accent" style="animation-duration: 8000ms" aria-hidden="true"></span>
            </div>
        @endif
    </div>
@endif
