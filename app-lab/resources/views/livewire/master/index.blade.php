<div class="space-y-5">
    <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-[18px] font-extrabold tracking-tight text-navy-900">Master Lab &amp; PC</h2>
            <p class="mt-1 text-[11.5px] text-slate-500">Kelola ruang lab, unit PC, dan kondisi aset. Kondisi rusak permanen hanya dapat diset Kepala Lab atau Super Admin.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" wire:click="openLabModal" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-[11.5px] font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"><x-ui.icon name="building" /> Tambah lab</button>
            <button type="button" wire:click="openPcModal" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700"><x-ui.icon name="plus" /> Tambah PC</button>
        </div>
    </section>

    {{-- Tab master data --}}
    <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-2 shadow-card sm:flex-row sm:items-center sm:justify-between">
        <div class="flex gap-1" role="tablist" aria-label="Tab master data">
            <button type="button" role="tab" aria-selected="{{ $tab === 'labs' ? 'true' : 'false' }}" wire:click="setTab('labs')" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-[11.5px] font-bold transition {{ $tab === 'labs' ? 'bg-white text-navy-900 shadow-sm ring-1 ring-slate-200' : 'text-slate-500 hover:text-navy-700' }}">
                <span class="text-[14px] {{ $tab === 'labs' ? 'text-slate-400' : '' }}"><x-ui.icon name="building" /></span> Ruang lab
                <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold text-slate-500">{{ count($labs) }}</span>
            </button>
            <button type="button" role="tab" aria-selected="{{ $tab === 'pcs' ? 'true' : 'false' }}" wire:click="setTab('pcs')" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-[11.5px] font-bold transition {{ $tab === 'pcs' ? 'bg-white text-navy-900 shadow-sm ring-1 ring-slate-200' : 'text-slate-500 hover:text-navy-700' }}">
                <span class="text-[14px] {{ $tab === 'pcs' ? 'text-slate-400' : '' }}"><x-ui.icon name="monitor" /></span> Unit PC
                <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold text-slate-500">{{ count($allComputers) }}</span>
            </button>
        </div>
        <p class="px-2 text-[10px] font-semibold text-slate-400">{{ count($labs) }} ruang lab · {{ count($allComputers) }} unit PC</p>
    </section>

    @if ($tab === 'labs')
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($labs as $lab)
                @php
                    $units = array_values(array_filter($allComputers, fn ($pc) => $pc['lab_id'] === $lab['id']));
                    $broken = count(array_filter($units, fn ($pc) => $pc['status'] === 'rusak'));
                    $permanent = count(array_filter($units, fn ($pc) => $pc['condition'] === 'rusak_permanen'));
                @endphp
                <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
                    <div class="flex items-start justify-between gap-2">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-navy-50 text-[18px] text-navy-600"><x-ui.icon name="building" /></span>
                        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 font-mono text-[9.5px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">{{ count($units) }} PC</span>
                    </div>
                    <h3 class="mt-2.5 text-[12.5px] font-bold text-navy-900">{{ $lab['name'] }}</h3>
                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $lab['location'] }}</p>

                    <div class="mt-3 flex flex-wrap gap-1">
                        @foreach (array_slice($units, 0, 12) as $unit)
                            <span class="code-chip rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[9px] font-semibold {{ $unit['condition'] === 'rusak_permanen' ? 'text-[#B91C1C] line-through' : ($unit['status'] === 'rusak' ? 'text-[#C2410C]' : 'text-slate-500') }}">{{ $unit['code'] }}</span>
                        @endforeach
                        @if (count($units) > 12)
                            <span class="rounded border border-dashed border-slate-200 px-1.5 py-0.5 text-[9px] font-semibold text-slate-400">+{{ count($units) - 12 }}</span>
                        @endif
                        @if (! count($units))
                            <span class="text-[10px] text-slate-400">Belum ada unit PC.</span>
                        @endif
                    </div>

                    <div class="mt-3 flex items-center gap-3 text-[10px]">
                        <span class="inline-flex items-center gap-1 font-semibold text-[#C2410C]"><span class="h-1.5 w-1.5 rounded-full bg-[#EA580C]"></span>{{ $broken }} bermasalah</span>
                        <span class="inline-flex items-center gap-1 font-semibold text-[#B91C1C]"><span class="h-1.5 w-1.5 rounded-full bg-[#DC2626]"></span>{{ $permanent }} permanen</span>
                    </div>

                    <div class="mt-2 flex items-center justify-between text-[10px]">
                        <span class="inline-flex items-center gap-1 font-semibold {{ $lab['is_active'] ? 'text-emerald-700' : 'text-slate-400' }}"><span class="h-1.5 w-1.5 rounded-full {{ $lab['is_active'] ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>{{ $lab['is_active'] ? 'Aktif' : 'Nonaktif' }}</span>
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="openLabModal('{{ $lab['id'] }}')" class="font-semibold text-slate-500 underline-offset-2 transition hover:text-navy-700 hover:underline">Ubah</button>
                            <button type="button" wire:click="toggleLab('{{ $lab['id'] }}')" class="font-semibold text-slate-500 underline-offset-2 transition hover:text-navy-700 hover:underline">{{ $lab['is_active'] ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </div>
                    </div>

                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="openLab('{{ $lab['id'] }}')" class="inline-flex items-center gap-1 text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Lihat unit PC <x-ui.icon name="arrow-right" /></button>
                        <button type="button" wire:click="openPcModal(null, '{{ $lab['id'] }}')" class="rounded-md border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-500 transition hover:bg-slate-50">+ PC</button>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-[12.5px] font-bold text-navy-900">Unit PC</h3>
                    <p class="mt-0.5 text-[10px] text-slate-400">Filter berdasarkan lab dan kondisi aset.</p>
                </div>
                <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_11rem_11rem]">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[14px] text-slate-400"><x-ui.icon name="search" /></span>
                        <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari kode atau spesifikasi…" aria-label="Cari unit PC" class="h-9 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-[11.5px] shadow-sm focus:border-navy-300 focus:outline-none sm:w-56">
                    </div>
                    <select wire:model.live="labFilter" aria-label="Filter lab" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11.5px] font-medium text-slate-600 shadow-sm focus:border-navy-300 focus:outline-none">
                        <option value="all">Semua lab</option>
                        @foreach ($labs as $lab)
                            <option value="{{ $lab['id'] }}">{{ $lab['name'] }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="conditionFilter" aria-label="Filter kondisi" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11.5px] font-medium text-slate-600 shadow-sm focus:border-navy-300 focus:outline-none">
                        <option value="all">Semua kondisi</option>
                        <option value="normal">Normal</option>
                        <option value="rusak_permanen">Rusak permanen</option>
                    </select>
                </div>
            </div>

            <div class="border-b border-slate-100 bg-slate-50/60 px-4 py-2 text-[10px] font-semibold text-slate-400">{{ count($computers) }} unit ditampilkan</div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[52rem] text-left text-[11.5px]">
                    <thead>
                        <tr class="border-b border-slate-100 text-[9.5px] uppercase tracking-wider text-slate-400">
                            <th class="px-4 py-2.5 font-bold">Unit PC</th>
                            <th class="px-4 py-2.5 font-bold">Laboratorium</th>
                            <th class="px-4 py-2.5 font-bold">Spesifikasi</th>
                            <th class="px-4 py-2.5 font-bold">Kondisi</th>
                            <th class="px-4 py-2.5 font-bold">Tiket aktif</th>
                            <th class="px-4 py-2.5 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($computers as $pc)
                            @php $ticket = $activeTicketMap[$pc['code']] ?? null; @endphp
                            <tr class="row-link border-b border-slate-100 last:border-0">
                                <td class="px-4 py-3"><span class="code-chip font-bold text-navy-900">{{ $pc['code'] }}</span></td>
                                <td class="px-4 py-3 text-slate-600">{{ $pc['lab'] }}</td>
                                <td class="px-4 py-3 text-[10.5px] text-slate-500">{{ $pc['spec'] }}</td>
                                <td class="px-4 py-3">
                                    @if ($pc['condition'] === 'rusak_permanen')
                                        <span class="rounded-full bg-red-50 px-2 py-0.5 text-[9.5px] font-bold text-[#B91C1C] ring-1 ring-inset ring-red-200">Rusak Permanen</span>
                                    @elseif ($pc['status'] === 'rusak')
                                        <span class="rounded-full bg-orange-50 px-2 py-0.5 text-[9.5px] font-bold text-[#C2410C] ring-1 ring-inset ring-orange-200">Bermasalah</span>
                                    @else
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[9.5px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">Normal</span>
                                    @endif
                                    @unless ($pc['is_active'])
                                        <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[9.5px] font-bold text-slate-500 ring-1 ring-inset ring-slate-200">Nonaktif</span>
                                    @endunless
                                </td>
                                <td class="px-4 py-3">
                                    @if ($ticket)
                                        <a href="{{ route('tickets.show', ['code' => $ticket['code']]) }}" class="inline-flex items-center gap-1 font-semibold text-navy-600 hover:text-navy-800">{{ $ticket['code'] }} <x-ui.icon name="arrow-right" /></a>
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="openPcModal('{{ $pc['code'] }}')" class="inline-flex items-center gap-1 rounded-md border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><x-ui.icon name="edit" /> Ubah</button>
                                        <button type="button" wire:click="toggleComputer('{{ $pc['code'] }}')" class="rounded-md border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-500 transition hover:border-amber-200 hover:text-amber-700">{{ $pc['is_active'] ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-ui.empty-state icon="search" title="Tidak ada unit ditemukan" body="Coba ubah filter lab, kondisi, atau kata kunci pencarian." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <div class="flex flex-col gap-3 rounded-xl border border-dashed border-red-200 bg-red-50/50 p-3.5 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 text-[15px] text-[#DC2626]"><x-ui.icon name="lock" /></span>
            <p class="text-[10px] leading-relaxed text-red-900/70"><b>Rusak permanen</b> menonaktifkan pelaporan untuk unit tersebut sampai kondisinya dikembalikan menjadi normal oleh Kepala Lab atau Super Admin.</p>
        </div>
        <a href="{{ route('tickets.index') }}" class="shrink-0 text-[10px] font-bold text-[#B91C1C] hover:underline">Lihat tiket terkait →</a>
    </div>

    {{-- Modal tambah/ubah lab --}}
    @if ($showLabModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-navy-950/50 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="lab-modal-title" wire:keydown.escape.window="closeModals" wire:click.self="closeModals">
            <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lift">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 id="lab-modal-title" class="text-[14px] font-extrabold text-navy-900">{{ $editingLab ? 'Ubah ruang lab' : 'Tambah ruang lab' }}</h2>
                    <button type="button" wire:click="closeModals" class="grid h-8 w-8 place-items-center rounded-lg text-[16px] text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup"><x-ui.icon name="x" /></button>
                </div>
                <form wire:submit="saveLab" class="space-y-4 p-5">
                    <label class="block">
                        <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Nama lab <span class="text-[#DC2626]">*</span></span>
                        <input wire:model="labForm.name" type="text" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none" placeholder="Lab Komputer 5">
                        @error('labForm.name') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Lokasi <span class="text-[#DC2626]">*</span></span>
                        <input wire:model="labForm.location" type="text" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none" placeholder="Gedung C · Lantai 2">
                        @error('labForm.location') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Kapasitas <span class="text-[#DC2626]">*</span></span>
                        <input wire:model="labForm.capacity" type="number" min="1" max="100" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none" placeholder="30">
                        @error('labForm.capacity') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                    </label>
                    <div class="flex flex-col gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="closeModals" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700"><x-ui.icon name="check" /> {{ $editingLab ? 'Simpan perubahan' : 'Simpan lab' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal tambah/ubah PC --}}
    @if ($showPcModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-navy-950/50 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="pc-modal-title" wire:keydown.escape.window="closeModals" wire:click.self="closeModals">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lift">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 id="pc-modal-title" class="text-[14px] font-extrabold text-navy-900">{{ $editingPc ? 'Ubah '.$editingPc : 'Tambah unit PC' }}</h2>
                        <p class="mt-0.5 text-[10.5px] text-slate-400">Kode PC harus unik dan mengikuti format PC-01.</p>
                    </div>
                    <button type="button" wire:click="closeModals" class="grid h-8 w-8 place-items-center rounded-lg text-[16px] text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup"><x-ui.icon name="x" /></button>
                </div>
                <form wire:submit="savePc" class="space-y-4 p-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Kode PC <span class="text-[#DC2626]">*</span></span>
                            <input wire:model="pcForm.code" type="text" @readonly($editingPc) class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-[12px] font-bold text-navy-900 focus:border-navy-300 focus:outline-none read-only:bg-slate-50 read-only:text-slate-400" placeholder="PC-31">
                            @error('pcForm.code') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Ruang lab <span class="text-[#DC2626]">*</span></span>
                            <select wire:model="pcForm.lab_id" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none">
                                <option value="">Pilih lab</option>
                                @foreach ($labs as $lab)
                                    <option value="{{ $lab['id'] }}">{{ $lab['name'] }}</option>
                                @endforeach
                            </select>
                            @error('pcForm.lab_id') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                        </label>
                    </div>
                    <label class="block">
                        <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Spesifikasi <span class="text-[#DC2626]">*</span></span>
                        <input wire:model="pcForm.spec" type="text" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none" placeholder="Intel Core i5 · RAM 16 GB · SSD 512 GB">
                        @error('pcForm.spec') <span class="mt-1 block text-[10px] text-[#B91C1C]">{{ $message }}</span> @enderror
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Kondisi aset</span>
                            <select wire:model="pcForm.condition" @disabled(! $canSetPermanent) class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                                <option value="normal">Normal</option>
                                <option value="rusak_permanen">Rusak permanen</option>
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Status operasional</span>
                            <select wire:model="pcForm.status" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none">
                                <option value="normal">Normal</option>
                                <option value="rusak">Bermasalah</option>
                            </select>
                        </label>
                    </div>
                    @if (! $canSetPermanent)
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-[10.5px] leading-relaxed text-amber-900/80">Hanya Kepala Lab dan Super Admin yang dapat menetapkan kondisi rusak permanen.</div>
                    @endif
                    <div class="flex flex-col gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="closeModals" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700"><x-ui.icon name="check" /> Simpan unit</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
