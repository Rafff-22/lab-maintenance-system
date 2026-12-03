@php
    use App\Support\MockData;
    $statusMeta = [
        'active' => ['label' => 'Aktif', 'cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
        'pending' => ['label' => 'Menunggu', 'cls' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500'],
        'inactive' => ['label' => 'Nonaktif', 'cls' => 'bg-slate-100 text-slate-500 ring-slate-200', 'dot' => 'bg-slate-400'],
    ];
@endphp
<div class="space-y-5">
<section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-[18px] font-extrabold tracking-tight text-navy-900">Manajemen Pengguna</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">Kelola akun, status, dan penetapan role pengguna sistem.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-[10.5px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> {{ $stats['users_active'] }} aktif</span>
        <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1.5 text-[10.5px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> {{ $stats['users_pending'] }} pending</span>
    </div>
</section>

{{-- Pending accounts --}}
@if (count($pending))
    <section class="overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-card">
        <div class="flex items-center gap-2 border-b border-amber-100 bg-amber-50/60 px-5 py-3.5">
            <span class="text-[15px] text-amber-600"><x-ui.icon name="user-plus" /></span>
            <h2 class="text-[12px] font-bold text-amber-800">Akun menunggu persetujuan</h2>
            <span class="rounded-full bg-white px-1.5 py-0.5 text-[9px] font-bold text-amber-700 ring-1 ring-amber-200">{{ count($pending) }}</span>
        </div>
        <div>
            @foreach ($pending as $user)
                <div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <x-ui.avatar :name="$user['name']" size="h-9 w-9 text-[11px]" />
                        <div class="min-w-0">
                            <p class="truncate text-[12px] font-bold text-navy-900">{{ $user['name'] }}</p>
                            <p class="truncate text-[10.5px] text-slate-500">{{ $user['email'] }} · {{ $user['lab'] }}</p>
                        </div>
                    </div>
                    <button type="button" wire:click="openEditor('{{ $user['id'] }}')" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-1.5 text-[10.5px] font-bold text-white transition hover:bg-navy-700"><x-ui.icon name="user-check" /> Tetapkan role</button>
                </div>
            @endforeach
        </div>
    </section>
@endif

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
    <div class="grid gap-2 border-b border-slate-100 p-3 md:grid-cols-[minmax(0,1fr)_11rem_11rem]">
        <div class="relative">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[14px] text-slate-400"><x-ui.icon name="search" /></span>
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari nama, email, atau username…" class="h-9 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-[11.5px] shadow-sm focus:border-navy-300 focus:outline-none">
        </div>
        <select wire:model.live="roleFilter" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11.5px] text-slate-600 shadow-sm focus:border-navy-300 focus:outline-none">
            <option value="all">Semua role</option>
            @foreach ($roles as $key => $meta)
                <option value="{{ $key }}">{{ $meta['label'] }}</option>
            @endforeach
        </select>
        <select wire:model.live="statusFilter" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11.5px] text-slate-600 shadow-sm focus:border-navy-300 focus:outline-none">
            <option value="all">Semua status</option>
            <option value="active">Aktif</option>
            <option value="pending">Menunggu</option>
            <option value="inactive">Nonaktif</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-[11.5px]">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/60 text-[9.5px] uppercase tracking-wider text-slate-400">
                    <th class="px-4 py-2.5 font-bold">Pengguna</th>
                    <th class="px-4 py-2.5 font-bold">Role</th>
                    <th class="px-4 py-2.5 font-bold">Lab / Unit</th>
                    <th class="px-4 py-2.5 font-bold">Status</th>
                    <th class="px-4 py-2.5 font-bold">Login terakhir</th>
                    <th class="px-4 py-2.5 text-right font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    @php $st = $statusMeta[$user['status']] ?? $statusMeta['inactive']; @endphp
                    <tr class="row-link border-b border-slate-100 last:border-0">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-ui.avatar :name="$user['name']" size="h-8 w-8 text-[10px]" />
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-navy-900">{{ $user['name'] }}</p>
                                    <p class="truncate text-[10px] text-slate-400">{{ $user['email'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse ($user['roles'] as $r)
                                    <x-ui.role-chip :role="$r" />
                                @empty
                                    <span class="text-[10px] text-slate-400">Belum ada role</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $user['lab'] }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[9.5px] font-bold ring-1 ring-inset {{ $st['cls'] }}"><span class="h-1.5 w-1.5 rounded-full {{ $st['dot'] }}"></span>{{ $st['label'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-[10.5px] text-slate-500">{{ $user['last_login'] ? MockData::formatRelative($user['last_login']) : '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <button type="button" wire:click="openEditor('{{ $user['id'] }}')" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><x-ui.icon name="edit" /> Atur role</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-ui.empty-state icon="users" title="Tidak ada pengguna ditemukan" body="Coba ubah kata kunci atau filter role/status." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- Modal penetapan role --}}
@if ($editing)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Tetapkan role pengguna">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lift">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-[14px] font-extrabold text-navy-900">Tetapkan role</h3>
                    <p class="mt-0.5 text-[10.5px] text-slate-500">{{ $editing['name'] }} · {{ $editing['email'] }}</p>
                </div>
                <button type="button" wire:click="closeEditor" class="grid h-7 w-7 place-items-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup"><x-ui.icon name="x" /></button>
            </div>
            <div class="space-y-2 p-5">
                <p class="text-[10.5px] font-semibold text-slate-500">Satu pengguna boleh memiliki lebih dari satu role.</p>
                @foreach ($roles as $key => $meta)
                    <label class="flex cursor-pointer items-center justify-between rounded-xl border px-3 py-2.5 transition {{ in_array($key, $pendingRoles, true) ? 'border-navy-300 bg-navy-50/50 ring-1 ring-navy-200' : 'border-slate-200 hover:border-slate-300' }}">
                        <span class="flex items-center gap-2.5">
                            <input type="checkbox" wire:click="toggleRole('{{ $key }}')" @checked(in_array($key, $pendingRoles, true)) class="rounded">
                            <span class="text-[11.5px] font-semibold text-navy-900">{{ $meta['label'] }}</span>
                        </span>
                        <x-ui.role-chip :role="$key" />
                    </label>
                @endforeach
                @error('pendingRoles') <p class="text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-3">
                <button type="button" wire:click="closeEditor" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700">Batal</button>
                <button type="button" wire:click="saveRoles" class="rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700">Simpan role</button>
            </div>
        </div>
    </div>
@endif
</div>
