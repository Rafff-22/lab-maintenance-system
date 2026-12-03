@php
    use App\Support\MockData;
    $quick = [
        ['role' => 'asisten', 'initials' => 'RP', 'tone' => 'bg-blue-50 text-blue-700'],
        ['role' => 'teknisi', 'initials' => 'BS', 'tone' => 'bg-orange-50 text-[#C2410C]'],
        ['role' => 'kepala_lab', 'initials' => 'AF', 'tone' => 'bg-navy-50 text-navy-700'],
        ['role' => 'super_admin', 'initials' => 'SN', 'tone' => 'bg-slate-100 text-slate-600'],
    ];
@endphp
<div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
    <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-inset ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Prototipe aktif</span>
    </div>
    <h2 class="mt-4 text-[26px] font-extrabold tracking-tight text-navy-900">Masuk ke ruang kerja</h2>
    <p class="mt-1.5 text-[12px] leading-relaxed text-slate-500">Gunakan akun lab atau pilih salah satu peran demo di bawah.</p>

    <div class="mt-6">
        <p class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400">Masuk cepat sebagai</p>
        <div class="mt-2 grid grid-cols-2 gap-2">
            @foreach ($quick as $item)
                @php $role = $roles[$item['role']]; @endphp
                <a href="{{ route('dashboard.role', ['role' => $item['role']]) }}" class="group flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-2.5 transition hover:border-navy-200 hover:bg-navy-50/40">
                    <span class="grid h-8 w-8 place-items-center rounded-lg text-[14px] font-bold {{ $item['tone'] }}">{{ $item['initials'] }}</span>
                    <span class="min-w-0">
                        <span class="block truncate text-[10.5px] font-bold text-navy-900">{{ $role['label'] }}</span>
                        <span class="block truncate text-[9px] text-slate-400">{{ $role['name'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="my-6 flex items-center gap-3">
        <span class="h-px flex-1 bg-slate-200"></span>
        <span class="text-[9.5px] font-semibold uppercase tracking-wider text-slate-400">atau gunakan formulir</span>
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    <form wire:submit="login" class="space-y-4" novalidate>
        <label class="block">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Email atau username</span>
            <input wire:model="email" type="text" autocomplete="username" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="nama@lab.ac.id">
            @error('email') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
        </label>
        <label class="block">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Kata sandi</span>
            <input wire:model="password" type="password" autocomplete="current-password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 text-[12px] text-slate-700 shadow-sm transition placeholder:text-slate-300 focus:border-navy-300 focus:outline-none" placeholder="••••••••">
            @error('password') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
        </label>
        <div class="flex items-center justify-between">
            <label class="inline-flex cursor-pointer items-center gap-2 text-[10.5px] font-medium text-slate-500">
                <input type="checkbox" wire:model="remember" class="h-3.5 w-3.5 rounded border-slate-300">
                Ingat saya
            </label>
            <span class="text-[10.5px] font-bold text-navy-600">Lupa kata sandi?</span>
        </div>
        <button type="submit" class="inline-flex h-11 w-full items-center justify-center gap-1.5 rounded-lg bg-navy-600 text-[12px] font-bold text-white shadow-sm transition hover:bg-navy-700">
            Masuk <span class="text-[13px]"><x-ui.icon name="arrow-right" /></span>
        </button>
    </form>

    <p class="mt-5 text-center text-[11px] text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-navy-600 hover:text-navy-800">Daftar sekarang</a></p>

    <div class="mt-6 flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50/70 p-3">
        <span class="mt-0.5 text-[15px] text-amber-600"><x-ui.icon name="info" /></span>
        <p class="text-[10px] leading-relaxed text-amber-900/75">Akun hasil registrasi mandiri berstatus <b>menunggu persetujuan Super Admin</b>. Akses fitur baru terbuka setelah role ditetapkan.</p>
    </div>
</div>
