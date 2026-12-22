@php
    use App\Support\Ui;
    $statusMeta = Ui::statusMeta();
    $meta = $statusMeta[$status] ?? $statusMeta['open'];
    $lockedByMe = $isLockHolder;
    $isActive = in_array($status, ['open', 'in_progress', 'waiting_sparepart'], true);
@endphp
<div class="space-y-5">

{{-- Breadcrumb / back --}}
<div class="flex flex-wrap items-center justify-between gap-2">
    <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-500 transition hover:text-navy-700">
        <span class="text-[13px]"><x-ui.icon name="arrow-left" /></span> Kembali ke daftar tiket
    </a>
    <div class="flex items-center gap-2 text-[10px] text-slate-400">
        <span>Diperbarui {{ Ui::formatDateTime($ticket['updated_at']) }}</span>
    </div>
</div>

{{-- Header card --}}
<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="code-chip rounded-md bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">{{ $ticket['code'] }}</span>
                <x-ui.status-badge :status="$status" />
                <x-ui.priority-badge :priority="$ticket['priority']" />
                <x-ui.sla-chip :sla="$ticket['sla']" />
            </div>
            <h2 class="mt-2.5 text-[21px] font-extrabold tracking-tight text-navy-900">{{ $ticket['computer'] }} <span class="font-normal text-slate-300">·</span> {{ $ticket['lab'] }}</h2>
            <p class="mt-1 max-w-2xl text-[12px] leading-relaxed text-slate-500">{{ $ticket['description'] }}</p>
            <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-[10.5px] text-slate-500">
                <span class="inline-flex items-center gap-1.5"><x-ui.avatar :name="$ticket['reporter']" size="h-5 w-5 text-[8px]" /> Pelapor <b class="font-semibold text-slate-700">{{ $ticket['reporter'] }}</b></span>
                <span class="inline-flex items-center gap-1.5"><x-ui.icon name="calendar" /> {{ Ui::formatDateTime($ticket['created_at']) }}</span>
                <span class="inline-flex items-center gap-1.5"><x-ui.icon name="wrench" /> {{ $ticket['technician'] ?: 'Belum ditugaskan' }}</span>
            </div>
        </div>

    </div>
</section>

{{-- Panel aksi sesuai peran dan status --}}
<section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
    @if ($status === 'open')
        @if ($isTechnician)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-200"><x-ui.icon name="lock" /></span>
                    <div>
                        <p class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Aksi teknisi</p>
                        <h3 class="mt-0.5 text-[13px] font-bold text-navy-900">Tiket belum diterima</h3>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Terima tiket untuk mengubah status menjadi Dikerjakan dan mengunci tiket ini untuk Anda.</p>
                    </div>
                </div>
                <div class="flex shrink-0 flex-col gap-1.5 sm:flex-row sm:items-end">
                    <label class="block">
                        <span class="mb-1 block text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Prioritas</span>
                        <select wire:model="acceptPriority" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-semibold text-slate-700 focus:border-navy-300 focus:outline-none sm:w-32">
                            @foreach ($priorities as $key => $meta)
                                <option value="{{ $key }}">{{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="button" wire:click="accept" class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700"><x-ui.icon name="lock" /> Terima & kunci tiket</button>
                </div>
            </div>
        @elseif ($isReporter)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-200"><x-ui.icon name="clock" /></span>
                    <div>
                        <h3 class="text-[13px] font-bold text-navy-900">Menunggu teknisi menerima tiket</h3>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Anda masih dapat membatalkan tiket selama statusnya Terbuka dan belum diterima teknisi.</p>
                    </div>
                </div>
                <button type="button" wire:click="cancel" wire:confirm="Batalkan tiket ini?" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-[11px] font-bold text-[#B91C1C] transition hover:bg-red-50"><x-ui.icon name="x-circle" /> Batalkan tiket</button>
            </div>
        @else
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-200"><x-ui.icon name="clock" /></span>
                <div><h3 class="text-[13px] font-bold text-navy-900">Menunggu teknisi</h3><p class="mt-0.5 text-[11px] text-slate-500">Tiket berada di antrean dan belum diterima teknisi.</p></div>
            </div>
        @endif
    @elseif (in_array($status, ['in_progress', 'waiting_sparepart'], true))
        @if ($isTechnician)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-[19px] ring-1 ring-inset {{ $lockedBy ? 'bg-orange-50 text-[#EA580C] ring-orange-200' : 'bg-slate-100 text-slate-400 ring-slate-200' }}"><x-ui.icon :name="$lockedBy ? 'lock' : 'unlock'" /></span>
                    <div>
                        <p class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">{{ $lockedBy ? 'Tiket dikunci' : 'Tiket tidak terkunci' }}</p>
                        <h3 class="mt-0.5 text-[13px] font-bold text-navy-900">{{ $lockedBy ? 'Dipegang oleh '.$lockedBy : 'Kunci tiket untuk melanjutkan' }}</h3>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">{{ $lockedBy ? 'Dikunci sejak '.Ui::formatDateTime($lockedAt).'. Lepas lock jika tiket akan dioper ke teknisi lain.' : 'Tiket ini belum dipegang teknisi. Kunci tiket agar perubahan tercatat atas nama Anda.' }}</p>
                    </div>
                </div>
                <div class="flex shrink-0 flex-wrap gap-2">
                    @if ($status === 'waiting_sparepart')
                        <button type="button" wire:click="continueRepair" class="rounded-lg bg-[#EA580C] px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-[#C2410C]">Lanjutkan perbaikan</button>
                    @endif
                    @if ($lockedBy)
                        <button type="button" wire:click="releaseLock" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Lepas lock</button>
                    @else
                        <button type="button" wire:click="resume" class="rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700">Kunci & lanjutkan</button>
                    @endif
                </div>
            </div>
        @elseif ($isSupervisor)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-orange-50 text-[19px] text-[#EA580C] ring-1 ring-inset ring-orange-200"><x-ui.icon name="lock" /></span>
                    <div>
                        <h3 class="text-[13px] font-bold text-navy-900">Sedang dikerjakan {{ $ticket['technician'] ?: 'Teknisi' }}</h3>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $lockedBy ? 'Lock dipegang sejak '.Ui::formatDateTime($lockedAt).'.' : 'Tiket sedang dalam proses perbaikan.' }}</p>
                    </div>
                </div>
                @if ($lockedBy)
                    <button type="button" wire:click="releaseLock" class="rounded-lg border border-red-200 bg-white px-3.5 py-2 text-[11px] font-bold text-[#B91C1C] transition hover:bg-red-50">Paksa lepas lock</button>
                @endif
            </div>
        @else
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-orange-50 text-[19px] text-[#EA580C] ring-1 ring-inset ring-orange-200"><x-ui.icon name="wrench" /></span>
                <div><h3 class="text-[13px] font-bold text-navy-900">Sedang dikerjakan {{ $ticket['technician'] ?: 'Teknisi' }}</h3><p class="mt-0.5 text-[11px] text-slate-500">Anda akan menerima notifikasi ketika status tiket berubah.</p></div>
            </div>
        @endif
    @elseif ($status === 'resolved')
        @if ($isReporter)
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-[19px] text-emerald-600 ring-1 ring-inset ring-emerald-200"><x-ui.icon name="check-circle" /></span>
                    <div>
                        <p class="text-[9.5px] font-bold uppercase tracking-wider text-emerald-600">Konfirmasi pelapor</p>
                        <h3 class="mt-0.5 text-[13px] font-bold text-navy-900">Perbaikan selesai — konfirmasi tiket?</h3>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Teknisi sudah mengisi catatan perbaikan. Konfirmasi akan menutup tiket. Jika masih bermasalah, buka kembali dalam 7 hari.</p>
                    </div>
                </div>
                <div class="flex shrink-0 flex-wrap gap-2">
                    <button type="button" wire:click="confirm" class="inline-flex items-center gap-1.5 rounded-lg bg-[#16A34A] px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-[#15803D]"><x-ui.icon name="check" /> Konfirmasi selesai</button>
                    <button type="button" wire:click="reopen" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Buka kembali</button>
                </div>
            </div>
        @else
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-[19px] text-emerald-600 ring-1 ring-inset ring-emerald-200"><x-ui.icon name="check-circle" /></span>
                    <div><h3 class="text-[13px] font-bold text-navy-900">Menunggu konfirmasi pelapor</h3><p class="mt-0.5 text-[11px] text-slate-500">Perbaikan sudah ditandai selesai. Tiket tetap Menunggu Konfirmasi sampai {{ $ticket['reporter'] }} mengonfirmasi.</p></div>
                </div>
                @if ($isSupervisor)
                    <button type="button" wire:click="reopen" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Buka kembali</button>
                @endif
            </div>
        @endif
    @elseif ($status === 'closed')
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-green-100 text-[19px] text-green-700 ring-1 ring-inset ring-green-200"><x-ui.icon name="check-circle" /></span>
                <div><h3 class="text-[13px] font-bold text-navy-900">Tiket selesai dan dikonfirmasi</h3><p class="mt-0.5 text-[11px] text-slate-500">Riwayat tiket tersimpan permanen. Reopen masih dapat dilakukan dalam 7 hari sejak tiket ditutup.</p></div>
            </div>
            @if ($isReporter || $isSupervisor)
                <button type="button" wire:click="reopen" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Buka kembali</button>
            @endif
        </div>
    @else
        <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-[19px] text-slate-400 ring-1 ring-inset ring-slate-200"><x-ui.icon name="x-circle" /></span>
            <div><h3 class="text-[13px] font-bold text-navy-900">Tiket dibatalkan</h3><p class="mt-0.5 text-[11px] text-slate-500">Tiket dibatalkan oleh pelapor. Buat tiket baru jika kendala masih terjadi.</p></div>
        </div>
    @endif
</section>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(17rem,1fr)]">
    <div class="min-w-0 space-y-4">
        {{-- Deskripsi --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
            <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="message-square" /></span> Deskripsi laporan</h2>
            <p class="mt-3 text-[12px] leading-relaxed text-slate-600">{{ $ticket['description'] }}</p>

            @if ($ticket['waiting_reason'] ?? false)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3">
                    <p class="text-[10.5px] font-bold text-amber-800">Menunggu suku cadang</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-amber-800/80">{{ $ticket['waiting_reason'] }}</p>
                    <p class="mt-1 text-[10.5px] font-semibold text-amber-800">Perkiraan: {{ $ticket['spare_estimate'] }}</p>
                </div>
            @endif
        </section>

        {{-- Catatan perbaikan --}}
        @if ($ticket['action_taken'] ?? false)
            <section class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5 shadow-card">
                <h2 class="flex items-center gap-2 text-[12px] font-bold text-emerald-800"><span class="text-[14px]"><x-ui.icon name="wrench" /></span> Catatan perbaikan</h2>
                <p class="mt-3 text-[12px] leading-relaxed text-emerald-900/80">{{ $ticket['action_taken'] }}</p>
                <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-[10.5px] text-emerald-800">
                    <span>Suku cadang: <b>{{ $ticket['spare_parts'] }}</b></span>
                    <span>Resolusi: <b>{{ ucfirst($ticket['resolution']) }}</b></span>
                </div>
            </section>
        @endif

        {{-- Form tindakan teknisi --}}
        @if ($isTechnician && $lockedByMe && in_array($status, ['in_progress', 'waiting_sparepart'], true))
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
                <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="sliders" /></span> Perbarui penanganan</h2>
                <div class="mt-3 space-y-3">
                    <div class="flex flex-wrap items-end gap-2 rounded-lg border border-slate-100 bg-slate-50/60 p-2.5">
                        <label class="block">
                            <span class="mb-1 block text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Prioritas tiket</span>
                            <select wire:model="priority" wire:change="changePriority" class="h-9 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-semibold text-slate-700 focus:border-navy-300 focus:outline-none">
                                @foreach ($priorities as $key => $meta)
                                    <option value="{{ $key }}">{{ $meta['label'] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <p class="pb-1 text-[10px] leading-relaxed text-slate-400">Teknisi dapat menyesuaikan prioritas usulan pelapor.</p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-[10.5px] font-bold text-slate-600">Catatan tindakan <span class="text-[#DC2626]">*</span></label>
                        <textarea wire:model="actionTaken" rows="3" placeholder="Jelaskan pemeriksaan dan perbaikan yang dilakukan…" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[11.5px] leading-relaxed focus:border-navy-300 focus:outline-none"></textarea>
                        @error('actionTaken') <p class="mt-1 text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-[10.5px] font-bold text-slate-600">Suku cadang (isi "Tidak ada" bila kosong) <span class="text-[#DC2626]">*</span></label>
                            <input type="text" wire:model="spareParts" placeholder="Contoh: RAM DDR4 8 GB (1 unit)" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-[11.5px] focus:border-navy-300 focus:outline-none">
                            @error('spareParts') <p class="mt-1 text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-[10.5px] font-bold text-slate-600">Resolusi</label>
                            <select wire:model.live="resolution" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11.5px] focus:border-navy-300 focus:outline-none">
                                <option value="diperbaiki">Diperbaiki</option>
                                <option value="tidak_dapat_diperbaiki">Tidak dapat diperbaiki</option>
                            </select>
                            @error('resolution') <p class="mt-1 text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    @if ($resolution === 'tidak_dapat_diperbaiki')
                        <div>
                            <label class="mb-1.5 block text-[10.5px] font-bold text-slate-600">Alasan tidak dapat diperbaiki <span class="text-[#DC2626]">*</span></label>
                            <textarea wire:model="resolutionReason" rows="2" placeholder="Jelaskan mengapa unit tidak dapat diperbaiki…" class="w-full rounded-lg border border-red-200 px-3 py-2 text-[11.5px] leading-relaxed focus:border-red-400 focus:outline-none"></textarea>
                            @error('resolutionReason') <p class="mt-1 text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>
                    @endif
                    @error('ticket') <p class="text-[10.5px] font-medium text-[#B91C1C]">{{ $message }}</p> @enderror
                    <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="resolve" wire:loading.attr="disabled" class="inline-flex items-center gap-1.5 rounded-lg bg-[#16A34A] px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-[#15803D] disabled:cursor-not-allowed disabled:opacity-60"><x-ui.icon name="check-circle" /> Simpan & tandai selesai</button>
                        <button type="button" class="rounded-lg border border-slate-200 px-3 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-amber-200 hover:text-amber-700" onclick="document.getElementById('waiting-form').classList.toggle('hidden')">Menunggu suku cadang</button>
                    </div>
                </div>

                <div id="waiting-form" class="mt-4 hidden rounded-xl border border-amber-200 bg-amber-50/60 p-3">
                    <p class="text-[10.5px] font-bold text-amber-800">Ajukan status menunggu suku cadang</p>
                    <div class="mt-2 grid gap-2">
                        <textarea wire:model="waitingReason" rows="2" placeholder="Alasan menunggu suku cadang…" class="w-full rounded-lg border border-amber-200 px-3 py-2 text-[11px] focus:border-amber-400 focus:outline-none"></textarea>
                        @error('waitingReason') <p class="text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        <input type="text" wire:model="spareEstimate" placeholder="Perkiraan kebutuhan suku cadang…" class="w-full rounded-lg border border-amber-200 px-3 py-2 text-[11px] focus:border-amber-400 focus:outline-none">
                        @error('spareEstimate') <p class="text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        <button type="button" wire:click="waitingSparepart" class="justify-self-start rounded-lg bg-amber-600 px-3 py-1.5 text-[10.5px] font-bold text-white transition hover:bg-amber-700">Simpan status</button>
                    </div>
                </div>
            </section>
        @endif

        {{-- Komentar --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="message-square" /></span> Diskusi <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold text-slate-500">{{ count($comments) }}</span></h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($comments as $comment)
                    @php $roleKey = Ui::roleKeyFromLabel($comment['role']); @endphp
                    <div class="flex gap-3 px-5 py-4">
                        <x-ui.avatar :name="$comment['author']" size="h-8 w-8 text-[10px]" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[11.5px] font-bold text-navy-900">{{ $comment['author'] }}</span>
                                <x-ui.role-chip :role="$roleKey" />
                                <span class="text-[9.5px] text-slate-400">{{ Ui::formatDateTime($comment['at']) }}</span>
                            </div>
                            <p class="mt-1 text-[11.5px] leading-relaxed text-slate-600">{{ $comment['body'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <form wire:submit="addComment" class="border-t border-slate-100 bg-slate-50/60 p-4">
                <div class="flex gap-3">
                    <x-ui.avatar :name="$user['name']" size="h-8 w-8 text-[10px]" />
                    <div class="min-w-0 flex-1">
                        <textarea wire:model="newComment" rows="2" placeholder="Tulis komentar atau informasi tambahan…" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11.5px] leading-relaxed focus:border-navy-300 focus:outline-none"></textarea>
                        @error('newComment') <p class="mt-1 text-[10px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        <div class="mt-2 flex justify-end">
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-1.5 text-[10.5px] font-bold text-white transition hover:bg-navy-700"><x-ui.icon name="message-square" /> Kirim komentar</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        {{-- Riwayat --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
            <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="history" /></span> Riwayat tiket</h2>
            <ol class="mt-4 space-y-4">
                @foreach ($history as $event)
                    @php $fromMeta = $event['from'] ? ($statusMeta[$event['from']] ?? null) : null; $toMeta = $statusMeta[$event['to']] ?? null; @endphp
                    <li class="relative flex gap-3 pl-1">
                        <span class="mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full text-[11px] text-white" style="background:{{ $toMeta['rail'] ?? '#94A3B8' }}"><x-ui.icon name="circle-dot" /></span>
                        <div class="min-w-0 flex-1 border-b border-slate-100 pb-4 last:border-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-[11.5px] font-bold text-navy-900">{{ $event['action'] }}</p>
                                @if ($fromMeta && $toMeta && $event['from'] !== $event['to'])
                                    <span class="text-[9.5px] text-slate-400">{{ $fromMeta['label'] }} → {{ $toMeta['label'] }}</span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-[10.5px] text-slate-500">{{ $event['actor'] }} · {{ Ui::formatDateTime($event['at']) }}</p>
                            @if ($event['note'] ?? false)
                                <p class="mt-1 text-[10.5px] italic text-slate-400">{{ $event['note'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>

    <aside class="space-y-4">
        {{-- Informasi aset --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <div class="flex items-center justify-between gap-2">
                <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="monitor" /></span> Informasi aset</h2>
                @if ($isSupervisor)
                    <a href="{{ route('master.index') }}" class="text-[10px] font-bold text-navy-600 hover:text-navy-800">Master →</a>
                @endif
            </div>
            @if ($computer)
                <div class="mt-3 rounded-xl bg-slate-50 p-3 ring-1 ring-inset ring-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="code-chip text-[13px] font-bold text-navy-900">{{ $computer['code'] }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[9.5px] font-bold ring-1 ring-inset {{ $computer['condition'] === 'rusak_permanen' ? 'bg-red-50 text-[#B91C1C] ring-red-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">{{ $computer['condition'] === 'rusak_permanen' ? 'Rusak Permanen' : 'Kondisi Normal' }}</span>
                    </div>
                    <p class="mt-1 text-[10px] text-slate-500">{{ $computer['lab'] }}</p>
                    <p class="mt-2 text-[10.5px] leading-relaxed text-slate-600">{{ $computer['spec'] }}</p>
                </div>
            @endif
        </section>

        {{-- SLA --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span class="text-[14px] text-slate-400"><x-ui.icon name="timer" /></span> Target SLA</h2>
            <div class="mt-3 space-y-2 text-[10.5px]">
                <div class="flex items-center justify-between"><span class="text-slate-500">Prioritas</span><x-ui.priority-badge :priority="$ticket['priority']" /></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Status SLA</span><x-ui.sla-chip :sla="$ticket['sla']" /></div>
                <div class="flex items-center justify-between"><span class="text-slate-500">Target</span><span class="font-semibold text-navy-900">{{ $slaTarget ?? '—' }} hari kerja</span></div>
            </div>
            <p class="mt-3 rounded-lg bg-slate-50 p-2 text-[9.5px] leading-relaxed text-slate-500">SLA berhenti sementara saat tiket berstatus menunggu suku cadang.</p>
        </section>

        {{-- Pelapor --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
            <h2 class="text-[11.5px] font-bold text-navy-900">Pelapor</h2>
            <div class="mt-3 flex items-center gap-3">
                <x-ui.avatar :name="$ticket['reporter']" size="h-9 w-9 text-[11px]" />
                <div class="min-w-0">
                    <p class="truncate text-[11.5px] font-bold text-navy-900">{{ $ticket['reporter'] }}</p>
                    <p class="text-[10px] text-slate-400">{{ $ticket['reporter_role'] }}</p>
                </div>
            </div>
            <div class="mt-3 space-y-1.5 border-t border-slate-100 pt-3 text-[10.5px]">
                <div class="flex justify-between"><span class="text-slate-400">Dibuat</span><span class="font-medium text-slate-600">{{ Ui::formatDate($ticket['created_at']) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Komentar</span><span class="font-medium text-slate-600">{{ count($comments) }}</span></div>
            </div>
        </section>

        @if ($isSupervisor)
            <div class="rounded-xl border border-dashed border-navy-200 bg-navy-50/60 p-3.5">
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 text-[15px] text-navy-600"><x-ui.icon name="shield" /></span>
                    <p class="text-[10px] leading-relaxed text-navy-800/75"><b>Akses pengawas:</b> Anda dapat melepas lock paksa dan membuka kembali tiket dalam 7 hari terakhir.</p>
                </div>
            </div>
        @endif
    </aside>
</div>
</div>
