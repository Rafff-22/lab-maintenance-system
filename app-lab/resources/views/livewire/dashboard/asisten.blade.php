@php
    use App\Support\MockData;
    $user = MockData::currentUser($role);
@endphp
<div class="space-y-5">
{{-- Hero --}}
<section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:flex-row sm:items-center sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-[10px] font-semibold text-slate-400">
            <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> {{ MockData::todayLabel() }}</span>
            <span>·</span>
            <span>Lab Komputer 1</span>
        </div>
        <h2 class="mt-1.5 text-[21px] font-extrabold tracking-tight text-navy-900">Halo, {{ $user['name'] }}</h2>
        <p class="mt-1 text-[11.5px] text-slate-500">Ada {{ $stats['mine_active'] }} tiket aktif dan {{ $stats['mine_resolved'] }} tiket yang menunggu konfirmasi Anda.</p>
    </div>
    <a href="{{ route('tickets.create', ['as' => $role]) }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700">
        <span class="text-[13px]"><x-ui.icon name="plus" /></span> Lapor kerusakan
    </a>
</section>

{{-- Stats --}}
<section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <x-ui.stat-card label="Tiket aktif saya" :value="$stats['mine_active']" icon="ticket" tone="navy" tag="Aktif" hint="Terbuka, dikerjakan, atau menunggu suku cadang" />
    <x-ui.stat-card label="Menunggu konfirmasi" :value="$stats['mine_resolved']" icon="check-circle" tone="green" tag="Perlu tindakan" hint="Konfirmasi agar tiket dapat ditutup" />
    <x-ui.stat-card label="Total laporan saya" :value="$stats['mine_total']" icon="history" tone="slate" tag="Nov–Des" hint="Termasuk tiket selesai dan dibatalkan" />
    <x-ui.stat-card label="Rata-rata respons teknisi" value="4,2" unit="jam" icon="timer" tone="orange" tag="SLA" hint="Dihitung dari tiket selesai bulan ini" />
</section>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(18rem,1fr)]">
    <section class="min-w-0">
        <div class="mb-3 flex items-end justify-between gap-3">
            <div>
                <h2 class="text-[14px] font-extrabold tracking-tight text-navy-900">Tiket aktif saya</h2>
                <p class="mt-0.5 text-[10.5px] text-slate-400">Tiket yang masih dalam antrean atau sedang dikerjakan.</p>
            </div>
            <a href="{{ route('tickets.index', ['scope' => 'mine', 'as' => $role]) }}" class="shrink-0 text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Lihat semua →</a>
        </div>
        <div class="stagger space-y-3">
            @forelse ($active as $ticket)
                <x-ui.ticket-card :ticket="$ticket" :role="$role" />
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white shadow-card">
                    <x-ui.empty-state icon="sparkles" title="Tidak ada tiket aktif" body="Semua laporan Anda sudah selesai. Buat laporan baru jika menemukan kendala.">
                        <a href="{{ route('tickets.create', ['as' => $role]) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2 text-[11.5px] font-bold text-white transition hover:bg-navy-700">Lapor kerusakan <span class="text-[13px]"><x-ui.icon name="plus" /></span></a>
                    </x-ui.empty-state>
                </div>
            @endforelse
        </div>
    </section>

    <aside class="space-y-4">
        <section class="rounded-2xl border border-emerald-200 bg-white shadow-card">
            <div class="flex items-center justify-between gap-2 border-b border-emerald-100 bg-emerald-50/60 px-4 py-3">
                <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-emerald-800"><span class="text-[14px]"><x-ui.icon name="check-circle" /></span> Perlu konfirmasi Anda</h2>
                <span class="rounded-full bg-white px-1.5 py-0.5 text-[9px] font-bold text-emerald-700 ring-1 ring-emerald-200">{{ $stats['mine_resolved'] }}</span>
            </div>
            <div class="p-3">
                @forelse ($resolved as $ticket)
                    <article class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                        <div class="flex items-start gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-[17px] text-emerald-600 ring-1 ring-emerald-200"><x-ui.icon name="check-circle" /></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="code-chip text-[10px] font-semibold text-emerald-700">{{ $ticket['code'] }}</span>
                                    <span class="text-[10px] text-emerald-700/60">{{ MockData::formatRelative($ticket['updated_at']) }}</span>
                                </div>
                                <h3 class="mt-1 text-[12.5px] font-bold text-navy-900">{{ $ticket['computer'] }} · {{ $ticket['lab'] }}</h3>
                                <p class="mt-1 line-clamp-2 text-[11px] leading-relaxed text-emerald-900/70">{{ $ticket['description'] }}</p>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role, 'state' => 'resolved']) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#16A34A] px-3 py-1.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#15803D]">Tinjau & konfirmasi <span class="text-[12px]"><x-ui.icon name="arrow-right" /></span></a>
                                    <a href="{{ route('tickets.show', ['code' => $ticket['code'], 'as' => $role]) }}" class="rounded-lg border border-emerald-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-emerald-700 transition hover:bg-emerald-50">Lihat detail</a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <x-ui.empty-state icon="check-circle" title="Tidak ada tiket menunggu konfirmasi" body="Tiket yang sudah diperbaiki teknisi akan muncul di sini untuk Anda konfirmasi." />
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="info" /></span> Sebelum melapor</h2>
            <ol class="mt-3 space-y-2.5">
                @foreach ([
                    'Cek label PC dan pastikan unit yang dipilih sudah benar.',
                    'Tuliskan gejala secara spesifik, bukan hanya "rusak".',
                    'Jika PC sudah punya tiket aktif, tambahkan komentar pada tiket tersebut.',
                ] as $i => $tip)
                    <li class="flex gap-2.5">
                        <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-navy-50 font-mono text-[9px] font-bold text-navy-600">{{ $i + 1 }}</span>
                        <p class="text-[10.5px] leading-relaxed text-slate-500">{{ $tip }}</p>
                    </li>
                @endforeach
            </ol>
            <a href="{{ route('tickets.create', ['as' => $role]) }}" class="mt-3 flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 py-2 text-[10.5px] font-bold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><span class="text-[12px]"><x-ui.icon name="plus" /></span> Buat laporan baru</a>
        </section>

        <div class="rounded-xl border border-dashed border-navy-200 bg-navy-50/60 p-3.5">
            <div class="flex items-start gap-2.5">
                <span class="mt-0.5 text-[15px] text-navy-600"><x-ui.icon name="shield" /></span>
                <p class="text-[10px] leading-relaxed text-navy-800/75"><b>Aturan satu tiket aktif:</b> laporan baru pada PC yang sama akan ditolak sampai tiket sebelumnya Selesai atau Dibatalkan.</p>
            </div>
        </div>
    </aside>
</div>

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <div>
            <h2 class="text-[13px] font-bold text-navy-900">Riwayat laporan terbaru</h2>
            <p class="mt-0.5 text-[10px] text-slate-400">5 tiket terakhir yang Anda laporkan.</p>
        </div>
        <a href="{{ route('tickets.index', ['scope' => 'mine', 'as' => $role]) }}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Lihat semua →</a>
    </div>
    <div>
        @forelse ($recent as $ticket)
            <x-ui.mini-history-row :ticket="$ticket" :role="$role" />
        @empty
            <x-ui.empty-state icon="history" title="Belum ada riwayat" body="Riwayat laporan Anda akan tampil di sini." />
        @endforelse
    </div>
</section>
</div>
