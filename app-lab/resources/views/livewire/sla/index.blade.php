@php
    use App\Support\MockData;
@endphp
<div class="space-y-5">
<section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-[18px] font-extrabold tracking-tight text-navy-900">Pengaturan SLA</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">Atur target waktu perbaikan per prioritas dan ambang peringatan.</p>
    </div>
    <span class="inline-flex items-center gap-1.5 rounded-lg bg-navy-50 px-2.5 py-1.5 text-[10.5px] font-semibold text-navy-700 ring-1 ring-inset ring-navy-200"><x-ui.icon name="timer" /> Hari kerja · Senin–Jumat</span>
</section>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(16rem,1fr)]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="hidden grid-cols-[minmax(0,1fr)_7.5rem_8rem_minmax(0,1fr)] gap-4 border-b border-slate-100 bg-slate-50/60 px-4 py-2.5 text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:grid">
            <span>Prioritas</span>
            <span>Target</span>
            <span>Ambang</span>
            <span>Contoh perhitungan</span>
        </div>
        <form wire:submit="save">
            @foreach ($policies as $index => $policy)
                @php $meta = $priorityMeta[$policy['priority']]; @endphp
                <div class="grid gap-4 border-b border-slate-100 p-4 last:border-0 md:grid-cols-[minmax(0,1fr)_7.5rem_8rem_minmax(0,1fr)] md:items-center" wire:key="sla-{{ $policy['priority'] }}">
                    <div class="flex items-center gap-3">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[10px] font-extrabold text-white {{ $meta['bar'] }}">{{ mb_substr($policy['label'], 0, 1) }}</span>
                        <div>
                            <div class="flex items-center gap-2"><x-ui.priority-badge :priority="$policy['priority']" /><span class="text-[10px] text-slate-400">prioritas</span></div>
                            <p class="mt-0.5 text-[10px] text-slate-500">{{ $meta['description'] }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Target</label>
                        <div class="flex items-center gap-1.5">
                            <input type="number" wire:model="policies.{{ $index }}.days" min="1" max="30" class="h-9 w-16 rounded-lg border border-slate-200 px-2 text-center text-[12px] font-bold text-navy-900 focus:border-navy-300 focus:outline-none">
                            <span class="text-[10.5px] text-slate-500">hari</span>
                        </div>
                        @error('policies.'.$index.'.days') <p class="mt-0.5 text-[9.5px] text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Ambang</label>
                        <div class="flex items-center gap-1.5">
                            <input type="number" wire:model="policies.{{ $index }}.warning" min="10" max="100" class="h-9 w-16 rounded-lg border border-slate-200 px-2 text-center text-[12px] font-bold text-navy-900 focus:border-navy-300 focus:outline-none">
                            <span class="text-[10.5px] text-slate-500">%</span>
                        </div>
                        @error('policies.'.$index.'.warning') <p class="mt-0.5 text-[9.5px] text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                    <p class="text-[10px] leading-relaxed text-slate-500">{{ $policy['example'] }}</p>
                </div>
            @endforeach

            <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-[10px] text-slate-400">SLA berhenti sementara saat tiket menunggu suku cadang.</p>
                <div class="flex gap-2">
                    <button type="button" wire:click="resetDefaults" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><x-ui.icon name="refresh" /> Reset</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700"><x-ui.icon name="check" /> Simpan kebijakan</button>
                </div>
            </div>
        </form>
    </section>

    <aside class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="info" /></span> Cara kerja SLA</h2>
            <ul class="mt-3 space-y-2.5 text-[10.5px] leading-relaxed text-slate-500">
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-navy-600"></span> Jam berjalan hanya pada hari dan jam kerja lab.</li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span> Ambang peringatan memicu penanda oranye sebelum SLA habis.</li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-slate-400"></span> Status menunggu suku cadang menghentikan hitungan sementara.</li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[#16A34A]"></span> SLA dianggap selesai saat tiket resolved atau closed.</li>
            </ul>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="text-[11.5px] font-bold text-navy-900">Ringkasan saat ini</h2>
            <div class="mt-3 space-y-2">
                @foreach ($policies as $policy)
                    <div class="flex items-center justify-between text-[10.5px]">
                        <span class="flex items-center gap-1.5 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full {{ $priorityMeta[$policy['priority']]['bar'] }}"></span>{{ $policy['label'] }}</span>
                        <span class="font-bold text-navy-900">{{ $policy['days'] }} hari · {{ $policy['warning'] }}%</span>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="rounded-xl border border-dashed border-navy-200 bg-navy-50/60 p-3.5">
            <div class="flex items-start gap-2.5">
                <span class="mt-0.5 text-[15px] text-navy-600"><x-ui.icon name="shield" /></span>
                <p class="text-[10px] leading-relaxed text-navy-800/75">Perubahan kebijakan hanya memengaruhi tiket baru. Tiket berjalan tetap memakai target saat dibuat.</p>
            </div>
        </div>
    </aside>
</div>
</div>
