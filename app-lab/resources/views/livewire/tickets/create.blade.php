@php
    use App\Support\MockData;
@endphp
<div>
@if ($submitted)
    <section class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-emerald-200 bg-white p-6 text-center shadow-card sm:p-10">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-[28px] text-emerald-600 ring-1 ring-emerald-200"><x-ui.icon name="check-circle" /></span>
            <h2 class="mt-4 text-[20px] font-extrabold tracking-tight text-navy-900">Laporan berhasil dibuat</h2>
            <p class="mx-auto mt-1.5 max-w-md text-[12px] leading-relaxed text-slate-500">Tiket Anda sudah masuk antrean teknisi. Simpan kode tiket berikut untuk memantau progres perbaikan.</p>
            <div class="mx-auto mt-4 inline-flex items-center gap-2 rounded-xl border border-dashed border-navy-200 bg-navy-50/60 px-4 py-2.5">
                <span class="code-chip text-[15px] font-bold text-navy-900">{{ $createdCode }}</span>
            </div>
            <div class="mt-6 flex flex-col justify-center gap-2 sm:flex-row">
                <a href="{{ route('tickets.show', ['code' => $createdCode, 'as' => $role]) }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white transition hover:bg-navy-700">Lihat detail tiket <x-ui.icon name="arrow-right" /></a>
                <button type="button" wire:click="createAnother" class="rounded-lg border border-slate-200 px-4 py-2.5 text-[11.5px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700">Buat laporan lain</button>
            </div>
        </div>
    </section>
@else
    <div class="grid gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(17rem,1fr)]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-[16px] font-extrabold tracking-tight text-navy-900">Lapor kerusakan baru</h2>
                <p class="mt-0.5 text-[11px] text-slate-500">Isi data unit dan jelaskan gejala kerusakan secara spesifik.</p>
            </div>
            <form wire:submit="submit" class="space-y-4 p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="report-lab" class="mb-1.5 block text-[11px] font-bold text-slate-700">Laboratorium</label>
                        <select id="report-lab" wire:model.live="lab" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[12px] shadow-sm focus:border-navy-300 focus:outline-none">
                            @foreach ($labs as $item)
                                <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="report-pc" class="mb-1.5 block text-[11px] font-bold text-slate-700">Unit PC</label>
                        <select id="report-pc" wire:model.live="computer" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[12px] shadow-sm focus:border-navy-300 focus:outline-none">
                            <option value="">Pilih unit PC</option>
                            @foreach ($computers as $item)
                                @php
                                    $suffix = $item['condition'] === 'rusak_permanen' ? ' — Rusak Permanen' : ($item['status'] === 'rusak' ? ' — Bermasalah' : '');
                                @endphp
                                <option value="{{ $item['code'] }}">{{ $item['code'] }}{{ $suffix }}</option>
                            @endforeach
                        </select>
                        @error('computer') <p class="mt-1 text-[10.5px] font-medium text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                </div>

                @if ($selected)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center justify-between">
                            <span class="code-chip text-[12px] font-bold text-navy-900">{{ $selected['code'] }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[9.5px] font-bold ring-1 ring-inset {{ $selected['condition'] === 'rusak_permanen' ? 'bg-red-50 text-[#B91C1C] ring-red-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">{{ $selected['condition'] === 'rusak_permanen' ? 'Rusak Permanen' : 'Kondisi Normal' }}</span>
                        </div>
                        <p class="mt-1 text-[10px] text-slate-500">{{ $selected['lab'] }} · {{ $selected['spec'] }}</p>
                    </div>
                @endif

                @if ($selected && $selected['condition'] === 'rusak_permanen')
                    <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3">
                        <span class="mt-0.5 text-[16px] text-[#DC2626]"><x-ui.icon name="alert-triangle" /></span>
                        <div class="text-[11px] leading-relaxed text-[#991B1B]">
                            <b>Unit ini berstatus Rusak Permanen.</b>
                            Laporan baru tidak dapat dibuat sampai kondisi unit dikembalikan oleh Kepala Lab atau Super Admin.
                        </div>
                    </div>
                @endif

                @if ($activeTicket)
                    <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3">
                        <span class="mt-0.5 text-[16px] text-amber-600"><x-ui.icon name="alert-triangle" /></span>
                        <div class="text-[11px] leading-relaxed text-amber-800">
                            <b>PC ini sudah memiliki tiket aktif ({{ $activeTicket['code'] }}).</b>
                            Laporan baru akan ditolak. Tambahkan komentar pada tiket tersebut untuk informasi tambahan.
                            <a href="{{ route('tickets.show', ['code' => $activeTicket['code'], 'as' => $role]) }}" class="mt-1 block font-bold text-amber-900 underline">Buka tiket {{ $activeTicket['code'] }} →</a>
                        </div>
                    </div>
                @endif

                <div>
                    <label for="report-description" class="mb-1.5 flex items-center justify-between text-[11px] font-bold text-slate-700">
                        <span>Deskripsi kerusakan</span>
                        <span class="font-mono text-[10px] font-medium text-slate-400">{{ strlen($description) }}/1000</span>
                    </label>
                    <textarea id="report-description" wire:model.live.debounce.300ms="description" rows="5" placeholder="Contoh: PC tidak menyala, lampu indikator mati, dan terdengar bunyi klik saat tombol power ditekan." class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[12px] leading-relaxed shadow-sm placeholder:text-slate-400 focus:border-navy-300 focus:outline-none"></textarea>
                    @error('description') <p class="mt-1 text-[10.5px] font-medium text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Usulan prioritas</label>
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($priorities as $key => $meta)
                            <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border p-3 transition {{ $priority === $key ? 'border-navy-300 bg-navy-50/50 ring-1 ring-navy-200' : 'border-slate-200 hover:border-slate-300' }}">
                                <input type="radio" wire:model.live="priority" value="{{ $key }}" class="mt-0.5">
                                <span>
                                    <span class="block text-[11.5px] font-bold text-navy-900">{{ $meta['label'] }}</span>
                                    <span class="mt-0.5 block text-[10px] leading-snug text-slate-500">{{ $meta['description'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                    <a href="{{ route('dashboard.role', ['role' => $role, 'as' => $role]) }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-center text-[11.5px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700">Batal</a>
                    <button type="submit" @disabled($activeTicket || ($selected && $selected['condition'] === 'rusak_permanen')) class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                        <span class="text-[13px]"><x-ui.icon name="plus" /></span> Kirim laporan
                    </button>
                </div>
            </form>
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
                <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="info" /></span> Panduan pelaporan</h2>
                <ol class="mt-3 space-y-2.5">
                    @foreach ([
                        'Pilih laboratorium lalu unit PC sesuai label fisik.',
                        'Tuliskan gejala secara spesifik dan langkah yang sudah dicoba.',
                        'Usulkan prioritas sesuai dampak terhadap praktikum.',
                        'Pantau tiket dan balas komentar teknisi bila diperlukan.',
                    ] as $i => $tip)
                        <li class="flex gap-2.5">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-navy-50 font-mono text-[9px] font-bold text-navy-600">{{ $i + 1 }}</span>
                            <p class="text-[10.5px] leading-relaxed text-slate-500">{{ $tip }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <div class="rounded-xl border border-dashed border-navy-200 bg-navy-50/60 p-3.5">
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 text-[15px] text-navy-600"><x-ui.icon name="shield" /></span>
                    <p class="text-[10px] leading-relaxed text-navy-800/75"><b>Aturan satu tiket aktif:</b> laporan baru pada PC yang sama akan ditolak sampai tiket sebelumnya Selesai atau Dibatalkan.</p>
                </div>
            </div>

            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
                <h2 class="text-[11.5px] font-bold text-navy-900">Estimasi SLA</h2>
                <div class="mt-2.5 space-y-2">
                    @foreach (MockData::slaPolicies() as $policy)
                        <div class="flex items-center justify-between text-[10.5px]">
                            <span class="flex items-center gap-1.5 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full {{ MockData::priorityMeta()[$policy['priority']]['bar'] }}"></span>{{ $policy['label'] }}</span>
                            <span class="font-bold text-navy-900">{{ $policy['days'] }} hari kerja</span>
                        </div>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>
@endif
</div>
