@props(['variant' => 'login'])
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $variant === 'register' ? 'Registrasi' : 'Masuk' }} — LabCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
{{-- Indikator muat global saat Livewire memproses permintaan. --}}
<div wire:loading.delay class="fixed inset-x-0 top-0 z-[999] h-0.5 overflow-hidden bg-navy-100" aria-hidden="true">
    <div class="h-full w-full animate-pulse bg-navy-600"></div>
</div>
<div class="grid min-h-screen {{ $variant === 'register' ? 'lg:grid-cols-[0.95fr_1.05fr]' : 'lg:grid-cols-[1.05fr_0.95fr]' }}">
    {{-- Panel kiri --}}
    <section class="relative hidden overflow-hidden bg-navy-900 p-10 text-white blueprint lg:flex lg:flex-col">
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-28 -left-16 h-80 w-80 rounded-full border border-white/10"></div>

        <a href="{{ route('login') }}" class="relative flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-[21px] text-emerald-300 ring-1 ring-inset ring-white/15"><x-ui.icon name="monitor" /></span>
            <span>
                <span class="block text-[18px] font-extrabold leading-tight tracking-tight">LabCare</span>
                <span class="block text-[9px] font-bold uppercase tracking-[0.2em] text-white/45">Pemeliharaan Lab</span>
            </span>
        </a>

        <div class="relative my-auto max-w-lg py-12">
            @if ($variant === 'register')
                <p class="text-[9.5px] font-bold uppercase tracking-[0.2em] text-emerald-300">Registrasi akun</p>
                <h1 class="mt-4 text-[2.05rem] font-extrabold leading-[1.15] tracking-tight">Mulai dari satu laporan.<br><span class="text-white/45">Akses dibuka setelah verifikasi.</span></h1>
                <p class="mt-4 max-w-md text-[12.5px] leading-relaxed text-white/55">Pendaftaran mandiri tidak langsung memberi akses. Super Admin memverifikasi akun dan menetapkan peran yang sesuai.</p>
                <ol class="mt-8 space-y-5">
                    @foreach ([
                        ['01', 'Daftar akun', 'Isi identitas dan kata sandi. Akun dibuat dengan status pending tanpa role.'],
                        ['02', 'Verifikasi Super Admin', 'Super Admin memeriksa akun, menetapkan role, dan mengaktifkan status.'],
                        ['03', 'Akses dasbor', 'Setelah aktif, pengguna diarahkan ke dasbor sesuai perannya.'],
                    ] as $i => $step)
                        <li class="flex gap-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full font-mono text-[10px] font-bold ring-1 ring-inset {{ $i === 0 ? 'bg-emerald-400/15 text-emerald-300 ring-emerald-400/25' : 'bg-white/10 text-white/50 ring-white/10' }}">{{ $step[0] }}</span>
                            <div><p class="text-[11.5px] font-bold text-white/90">{{ $step[1] }}</p><p class="mt-0.5 text-[10.5px] leading-relaxed text-white/40">{{ $step[2] }}</p></div>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-8 flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] p-3">
                    <span class="mt-0.5 text-[15px] text-amber-300"><x-ui.icon name="alert-triangle" /></span>
                    <p class="text-[10px] leading-relaxed text-white/50">Akun pending tidak dapat mengakses fitur apa pun sampai Super Admin menetapkan role.</p>
                </div>
            @else
                <p class="text-[9.5px] font-bold uppercase tracking-[0.2em] text-emerald-300">Sistem Pemeliharaan Perangkat Keras</p>
                <h1 class="mt-4 text-[2.15rem] font-extrabold leading-[1.15] tracking-tight">Setiap kerusakan punya jejak.<br><span class="text-white/45">Setiap perbaikan punya bukti.</span></h1>
                <p class="mt-4 max-w-md text-[12.5px] leading-relaxed text-white/55">Laporan praktikum tidak lagi tenggelam di pesan pribadi. Pantau antrean, kunci pengerjaan, dan simpan riwayat per unit dalam satu alur.</p>
                <div class="mt-8 space-y-4">
                    @foreach ([
                        ['ticket', 'Satu tiket aktif per PC', 'Laporan ganda dicegah, riwayat tetap rapi per unit.'],
                        ['lock', 'Locking dan SLA terukur', 'Teknisi mengunci tiket; SLA berhenti saat menunggu suku cadang.'],
                        ['history', 'Riwayat tidak dapat diubah', 'Semua perubahan status dan lock tercatat permanen.'],
                    ] as $item)
                        <div class="flex items-start gap-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/10 text-[15px] text-emerald-300 ring-1 ring-inset ring-white/10"><x-ui.icon :name="$item[0]" /></span>
                            <div><p class="text-[11.5px] font-bold text-white/90">{{ $item[1] }}</p><p class="mt-0.5 text-[10.5px] leading-relaxed text-white/40">{{ $item[2] }}</p></div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="relative flex items-center justify-between border-t border-white/10 pt-5 text-[9.5px] text-white/35">
            <span>Sistem Pemeliharaan Lab</span>
            <span class="font-mono tracking-wider">LAB / 2026</span>
        </div>
    </section>

    {{-- Panel kanan --}}
    <section class="flex flex-col px-5 py-8 sm:px-8 lg:px-12">
        <div class="flex items-center justify-between lg:hidden">
            <a href="{{ route('login') }}" class="flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-navy-600 text-[18px] text-white"><x-ui.icon name="monitor" /></span>
                <span class="text-[15px] font-extrabold tracking-tight text-navy-900">LabCare</span>
            </a>
            <a href="{{ route('login') }}" class="text-[10.5px] font-bold text-slate-500 hover:text-navy-700">{{ $variant === 'register' ? 'Sudah punya akun?' : 'Masuk' }}</a>
        </div>

        {{ $slot }}

        <div class="mx-auto flex w-full max-w-md items-center justify-between border-t border-slate-200 pt-4 text-[9.5px] text-slate-400">
            <span>© 2026 LabCare</span>
            <span>Data tersimpan di basis data</span>
        </div>
    </section>
</div>
@livewireScripts
</body>
</html>
