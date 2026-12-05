@if ($submitted)
    <div class="mx-auto flex w-full max-w-lg flex-1 flex-col justify-center py-10">
        <div class="rounded-2xl border border-emerald-200 bg-white p-6 shadow-card">
            <div class="flex items-start gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-50 text-[21px] text-emerald-600 ring-1 ring-inset ring-emerald-200"><x-ui.icon name="check-circle" /></span>
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-700 ring-1 ring-inset ring-amber-200"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Menunggu persetujuan</span>
                    <h2 class="mt-2 text-[20px] font-extrabold tracking-tight text-navy-900">Pendaftaran diterima</h2>
                    <p class="mt-1 text-[11.5px] leading-relaxed text-slate-500">Akun Anda masuk ke antrean verifikasi Super Admin. Anda akan dapat masuk setelah role ditetapkan dan status akun diaktifkan.</p>
                </div>
            </div>
            <ol class="mt-6 space-y-4 border-t border-slate-100 pt-5">
                @foreach ([
                    ['check', 'Pendaftaran diterima', 'Data akun tersimpan dengan status pending.', 'bg-emerald-100 text-emerald-700'],
                    ['2', 'Verifikasi Super Admin', 'Role dan status akun ditetapkan pada tahap ini.', 'bg-amber-100 text-amber-700'],
                    ['3', 'Akses fitur', 'Dasbor sesuai peran terbuka setelah akun aktif.', 'bg-slate-100 text-slate-400'],
                ] as $step)
                    <li class="flex gap-3">
                        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full font-mono text-[9px] font-bold {{ $step[3] }}">
                            @if ($step[0] === 'check') <x-ui.icon name="check" /> @else {{ $step[0] }} @endif
                        </span>
                        <div><p class="text-[11px] font-bold text-navy-900">{{ $step[1] }}</p><p class="text-[10px] text-slate-400">{{ $step[2] }}</p></div>
                    </li>
                @endforeach
            </ol>
            <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('login') }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2.5 text-[11.5px] font-bold text-white transition hover:bg-navy-700">Kembali ke halaman masuk</a>
            </div>
        </div>
        <p class="mt-4 text-center text-[10px] leading-relaxed text-slate-400">Data pendaftaran tersimpan di basis data dan akan diverifikasi oleh Super Admin.</p>
    </div>
@else
    <div class="mx-auto flex w-full max-w-lg flex-1 flex-col justify-center py-10">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-navy-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider text-navy-700 ring-1 ring-inset ring-navy-200"><x-ui.icon name="user-plus" /> Registrasi mandiri</span>
        </div>
        <h2 class="mt-4 text-[26px] font-extrabold tracking-tight text-navy-900">Buat akun lab</h2>
        <p class="mt-1.5 text-[12px] leading-relaxed text-slate-500">Akun akan diverifikasi Super Admin sebelum dapat digunakan.</p>

        <form wire:submit="register" class="mt-5 space-y-4" novalidate>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Nama lengkap</span>
                    <input wire:model="name" type="text" autocomplete="name" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="Nama lengkap">
                    @error('name') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Username</span>
                    <input wire:model="username" type="text" autocomplete="username" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="nama.pengguna">
                    @error('username') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                </label>
            </div>
            <label class="block">
                <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Email kampus</span>
                <input wire:model="email" type="email" autocomplete="email" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="nama@lab.ac.id">
                @error('email') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
            </label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Kata sandi</span>
                    <input wire:model="password" type="password" autocomplete="new-password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="Minimal 8 karakter">
                    @error('password') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Konfirmasi kata sandi</span>
                    <input wire:model="password_confirmation" type="password" autocomplete="new-password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="Ulangi kata sandi">
                </label>
            </div>

            <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 bg-white p-3">
                <input type="checkbox" wire:model="terms" class="mt-0.5 h-3.5 w-3.5 rounded border-slate-300">
                <span class="text-[10px] leading-relaxed text-slate-500">Saya memahami bahwa akun baru berstatus <b class="text-slate-700">menunggu persetujuan Super Admin</b> dan belum dapat mengakses fitur sampai role ditetapkan.</span>
            </label>
            @error('terms') <span class="block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror

            <button type="submit" wire:loading.attr="disabled" class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-lg bg-navy-600 text-[12px] font-bold text-white shadow-sm transition hover:bg-navy-700 disabled:cursor-wait disabled:opacity-70">
                <span wire:loading.remove class="inline-flex items-center gap-1.5">Kirim pendaftaran <span class="text-[13px]"><x-ui.icon name="arrow-right" /></span></span>
                <span wire:loading>Mengirim pendaftaran…</span>
            </button>
        </form>

        <p class="mt-5 text-center text-[11px] text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-navy-600 hover:text-navy-800">Masuk di sini</a></p>
    </div>
@endif
