/* Halaman detail tiket: komentar, riwayat, form perbaikan, aksi per peran. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;
  const ui = LAB.ui;

  const ROLE_KEY = {
    'Asisten Lab': 'asisten',
    Teknisi: 'teknisi',
    'Kepala Lab': 'kepala_lab',
    'Super Admin': 'super_admin'
  };

  const params = new URLSearchParams(window.location.search);
  const initialCode = params.get('ticket') || 'TK-2026-007';
  const ticket = ui.findTicket(initialCode) || ui.findTicket('TK-2026-007');
  const validViews = ['open', 'in_progress', 'waiting_sparepart', 'resolved', 'closed', 'cancelled'];
  let view = validViews.includes(params.get('state')) ? params.get('state') : ticket.status;

  const isReporter = () => LAB.currentUser.name === ticket.reporter;
  const isTechnician = () => LAB.role === 'teknisi';
  const isSupervisor = () => ['kepala_lab', 'super_admin'].includes(LAB.role);

  /* Nilai tampilan mengikuti skenario status, bukan hanya data awal tiket. */
  const effectiveSla = () => {
    if (view === 'resolved' || view === 'closed') return { state: 'done', label: 'Selesai hari ini' };
    if (view === 'cancelled') return { state: 'none', label: 'Dibatalkan' };
    if (view === 'waiting_sparepart') return { state: 'paused', label: 'SLA berhenti · menunggu suku cadang' };
    return ticket.sla;
  };
  const effectiveLock = () =>
    ['in_progress', 'waiting_sparepart'].includes(view) ? ticket.lockedBy : null;
  const effectiveTechnician = () => (view === 'open' ? null : ticket.technician);

  const metaItem = (icon, label, value) => `
    <div class="min-w-0">
      <p class="flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.1em] text-slate-400"><span data-icon="${icon}" class="text-[11px]"></span>${label}</p>
      <div class="mt-1 truncate text-[11.5px] font-semibold text-slate-700">${value}</div>
    </div>`;

  const scenarioBar = () => {
    if (ticket.code !== 'TK-2026-007') return '';
    const links = [
      { key: 'open', label: 'Terbuka', as: 'teknisi' },
      { key: 'in_progress', label: 'Dikerjakan', as: 'teknisi' },
      { key: 'resolved', label: 'Menunggu Konfirmasi', as: 'asisten' },
      { key: 'closed', label: 'Selesai', as: 'asisten' }
    ];
    return `<div class="rounded-xl border border-dashed border-navy-200 bg-navy-50/60 p-3">
      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1 rounded-md bg-white px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-navy-600 ring-1 ring-inset ring-navy-200"><span data-icon="flask" class="text-[11px]"></span> Skenario demo</span>
          <span class="text-[10.5px] text-slate-500">TK-2026-007</span>
        </div>
        <div class="flex flex-wrap gap-1">
          ${links
            .map(
              (link) => `<a href="?ticket=${ticket.code}&state=${link.key}&as=${link.as}" class="rounded-md px-2.5 py-1 text-[10.5px] font-bold transition ${view === link.key ? 'bg-navy-600 text-white shadow-sm' : 'bg-white text-slate-500 ring-1 ring-inset ring-slate-200 hover:text-navy-700'}">${link.label}</a>`
            )
            .join('')}
        </div>
      </div>
      <p class="mt-2 text-[10px] leading-relaxed text-slate-400">Ganti skenario untuk menguji tombol terima, form perbaikan, dan konfirmasi pelapor. Peran demo ikut menyesuaikan.</p>
    </div>`;
  };

  const commentsFor = () => {
    if (Array.isArray(ticket.commentsData)) {
      return view === 'open' ? ticket.commentsData.slice(0, 1) : ticket.commentsData;
    }
    const base = [
      {
        author: ticket.reporter,
        role: ticket.reporterRole || 'Asisten Lab',
        at: ticket.createdAt,
        body: 'Mohon dicek saat ada waktu. Unit ini dipakai untuk praktikum berikutnya.'
      }
    ];
    if (ticket.technician) {
      base.push({
        author: ticket.technician,
        role: 'Teknisi',
        at: ticket.updatedAt,
        body:
          view === 'waiting_sparepart'
            ? `Perbaikan tertunda. ${ticket.waitingReason || 'Menunggu ketersediaan suku cadang.'}`
            : 'Tiket sudah dicek. Saya informasikan kembali setelah tindakan perbaikan selesai.'
      });
    }
    return base;
  };

  const historyFor = () => {
    const label = (status) => (status ? LAB.statusMeta[status].label : '—');
    const entry = (at, actor, action, from, to, note) => ({ at, actor, action, from, to, note });

    if (ticket.code === 'TK-2026-007') {
      const base = (ticket.historyData || []).map((item) => ({ ...item }));
      if (view === 'open') return base.slice(0, 1);
      if (view === 'waiting_sparepart') {
        return [
          ...base,
          entry('2026-12-03T14:20:00+07:00', ticket.technician || 'Teknisi', 'Status diubah ke menunggu suku cadang', 'in_progress', 'waiting_sparepart', ticket.waitingReason || 'Menunggu suku cadang.')
        ];
      }
      if (view === 'resolved' || view === 'closed') {
        const resolved = entry('2026-12-03T15:40:00+07:00', ticket.technician || 'Teknisi', 'Perbaikan diselesaikan', 'in_progress', 'resolved', 'Menunggu konfirmasi pelapor.');
        if (view === 'resolved') return [...base, resolved];
        return [
          ...base,
          resolved,
          entry('2026-12-03T16:05:00+07:00', ticket.reporter, 'Tiket dikonfirmasi selesai', 'resolved', 'closed', 'Pelapor mengonfirmasi perbaikan.')
        ];
      }
      return base;
    }

    const items = [
      entry(ticket.createdAt, ticket.reporter, 'Tiket dibuat', null, 'open', 'Laporan diterima sistem.')
    ];
    if (['in_progress', 'waiting_sparepart', 'resolved', 'closed'].includes(view) && ticket.technician) {
      items.push(
        entry(ticket.lockedAt || ticket.createdAt, ticket.technician, 'Tiket diterima dan dikunci', 'open', 'in_progress', `Lock dipegang oleh ${ticket.technician}.`)
      );
    }
    if (view === 'waiting_sparepart') {
      items.push(
        entry(ticket.updatedAt, ticket.technician || 'Teknisi', 'Status diubah ke menunggu suku cadang', 'in_progress', 'waiting_sparepart', ticket.waitingReason || 'Menunggu ketersediaan suku cadang.')
      );
    }
    if (view === 'resolved' || view === 'closed') {
      items.push(
        entry(ticket.updatedAt, ticket.technician || 'Teknisi', 'Perbaikan diselesaikan', 'in_progress', 'resolved', 'Menunggu konfirmasi pelapor.')
      );
    }
    if (view === 'closed') {
      items.push(entry('2026-12-03T16:05:00+07:00', ticket.reporter, 'Tiket dikonfirmasi selesai', 'resolved', 'closed', 'Pelapor mengonfirmasi perbaikan.'));
    }
    if (view === 'cancelled') {
      items.push(entry(ticket.updatedAt, ticket.reporter, 'Tiket dibatalkan', 'open', 'cancelled', 'Dibatalkan oleh pelapor.'));
    }
    return items.map((item) => ({ ...item, toLabel: label(item.to), fromLabel: label(item.from) }));
  };

  const actionPanel = () => {
    const tech = ticket.technician || 'Teknisi';
    const wrap = (inner) => `<section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">${inner}</section>`;

    if (view === 'open') {
      if (isTechnician()) {
        return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-200" data-icon="lock"></span>
            <div>
              <p class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Aksi teknisi</p>
              <h3 class="mt-0.5 text-[13px] font-bold text-navy-900">Tiket belum diterima</h3>
              <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Terima tiket untuk mengubah status menjadi Dikerjakan dan mengunci tiket ini untuk Anda.</p>
            </div>
          </div>
          <button id="accept-ticket" type="button" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700"><span data-icon="lock" class="text-[13px]"></span> Terima & kunci tiket</button>
        </div>`);
      }
      if (isReporter()) {
        return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-200" data-icon="clock"></span>
            <div>
              <h3 class="text-[13px] font-bold text-navy-900">Menunggu teknisi menerima tiket</h3>
              <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Anda masih dapat membatalkan tiket selama statusnya Terbuka dan belum diterima teknisi.</p>
            </div>
          </div>
          <button id="cancel-ticket" type="button" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-[11px] font-bold text-[#B91C1C] transition hover:bg-red-50">Batalkan tiket</button>
        </div>`);
      }
      return wrap(`<div class="flex items-start gap-3">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-200" data-icon="clock"></span>
        <div><h3 class="text-[13px] font-bold text-navy-900">Menunggu teknisi</h3><p class="mt-0.5 text-[11px] text-slate-500">Tiket berada di antrean dan belum diterima teknisi.</p></div>
      </div>`);
    }

    if (view === 'in_progress' || view === 'waiting_sparepart') {
      const locked = ticket.lockedBy;
      if (isTechnician()) {
        return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl ${locked ? 'bg-orange-50 text-[#EA580C] ring-orange-200' : 'bg-slate-100 text-slate-400 ring-slate-200'} text-[19px] ring-1 ring-inset" data-icon="${locked ? 'lock' : 'unlock'}"></span>
            <div>
              <p class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">${locked ? 'Tiket dikunci' : 'Tiket tidak terkunci'}</p>
              <h3 class="mt-0.5 text-[13px] font-bold text-navy-900">${locked ? `Dipegang oleh ${LAB.escape(locked)}` : 'Kunci tiket untuk melanjutkan'}</h3>
              <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">${locked ? `Dikunci sejak ${LAB.fmtDateTime(ticket.lockedAt)}. Lepas lock jika tiket akan dioper ke teknisi lain.` : 'Tiket ini belum dipegang teknisi. Kunci tiket agar perubahan tercatat atas nama Anda.'}</p>
            </div>
          </div>
          <div class="flex shrink-0 flex-wrap gap-2">
            ${locked ? '<button id="release-lock" type="button" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Lepas lock</button>' : '<button id="resume-ticket" type="button" class="rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700">Kunci & lanjutkan</button>'}
            ${view === 'waiting_sparepart' ? '<button id="resume-ticket" type="button" class="rounded-lg bg-[#EA580C] px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-[#C2410C]">Lanjutkan perbaikan</button>' : ''}
          </div>
        </div>`);
      }
      if (isSupervisor()) {
        return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-orange-50 text-[19px] text-[#EA580C] ring-1 ring-inset ring-orange-200" data-icon="lock"></span>
            <div><h3 class="text-[13px] font-bold text-navy-900">Sedang dikerjakan ${LAB.escape(tech)}</h3><p class="mt-0.5 text-[11px] text-slate-500">${locked ? `Lock dipegang sejak ${LAB.fmtDateTime(ticket.lockedAt)}.` : 'Tiket sedang dalam proses perbaikan.'}</p></div>
          </div>
          ${locked ? '<button id="force-release" type="button" class="rounded-lg border border-red-200 bg-white px-3.5 py-2 text-[11px] font-bold text-[#B91C1C] transition hover:bg-red-50">Paksa lepas lock</button>' : ''}
        </div>`);
      }
      return wrap(`<div class="flex items-start gap-3">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-orange-50 text-[19px] text-[#EA580C] ring-1 ring-inset ring-orange-200" data-icon="wrench"></span>
        <div><h3 class="text-[13px] font-bold text-navy-900">Sedang dikerjakan ${LAB.escape(tech)}</h3><p class="mt-0.5 text-[11px] text-slate-500">Anda akan menerima notifikasi ketika status tiket berubah.</p></div>
      </div>`);
    }

    if (view === 'resolved') {
      if (isReporter()) {
        return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-start gap-3">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-[19px] text-emerald-600 ring-1 ring-inset ring-emerald-200" data-icon="check-circle"></span>
            <div>
              <p class="text-[9.5px] font-bold uppercase tracking-wider text-emerald-600">Konfirmasi pelapor</p>
              <h3 class="mt-0.5 text-[13px] font-bold text-navy-900">Perbaikan selesai — konfirmasi tiket?</h3>
              <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">Teknisi sudah mengisi catatan perbaikan. Konfirmasi akan menutup tiket. Jika masih bermasalah, buka kembali dalam 7 hari.</p>
            </div>
          </div>
          <div class="flex shrink-0 flex-wrap gap-2">
            <button id="confirm-ticket" type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[#16A34A] px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-[#15803D]"><span data-icon="check" class="text-[13px]"></span> Konfirmasi selesai</button>
            <button id="reopen-ticket" type="button" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Buka kembali</button>
          </div>
        </div>`);
      }
      return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-[19px] text-emerald-600 ring-1 ring-inset ring-emerald-200" data-icon="check-circle"></span>
          <div><h3 class="text-[13px] font-bold text-navy-900">Menunggu konfirmasi pelapor</h3><p class="mt-0.5 text-[11px] text-slate-500">Perbaikan sudah ditandai selesai. Tiket tetap Resolved sampai ${LAB.escape(ticket.reporter)} mengonfirmasi.</p></div>
        </div>
        ${isSupervisor() ? '<button id="reopen-ticket" type="button" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Buka kembali</button>' : ''}
      </div>`);
    }

    if (view === 'closed') {
      return wrap(`<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-green-100 text-[19px] text-green-700 ring-1 ring-inset ring-green-200" data-icon="check-circle"></span>
          <div><h3 class="text-[13px] font-bold text-navy-900">Tiket selesai dan dikonfirmasi</h3><p class="mt-0.5 text-[11px] text-slate-500">Riwayat tiket tersimpan permanen. Reopen masih dapat dilakukan dalam 7 hari sejak tiket ditutup.</p></div>
        </div>
        ${isReporter() || isSupervisor() ? '<button id="reopen-ticket" type="button" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50">Buka kembali</button>' : ''}
      </div>`);
    }

    return wrap(`<div class="flex items-start gap-3">
      <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-[19px] text-slate-400 ring-1 ring-inset ring-slate-200" data-icon="x-circle"></span>
      <div><h3 class="text-[13px] font-bold text-navy-900">Tiket dibatalkan</h3><p class="mt-0.5 text-[11px] text-slate-500">Tiket dibatalkan oleh pelapor. Buat tiket baru jika kendala masih terjadi.</p></div>
    </div>`);
  };

  const descriptionCard = () => `
    <section class="rounded-2xl border border-slate-200 bg-white shadow-card">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span data-icon="message-square" class="text-[14px] text-slate-400"></span> Deskripsi kendala</h2>
        ${LAB.priorityBadge(ticket.priority)}
      </div>
      <div class="px-5 py-4">
        <p class="text-[12.5px] leading-relaxed text-slate-600">${LAB.escape(ticket.description)}</p>
        <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
          ${LAB.avatar(ticket.reporter, 'h-6 w-6 text-[9px]')}
          <span class="text-[10.5px] text-slate-500">Dilaporkan oleh <b class="text-slate-700">${LAB.escape(ticket.reporter)}</b></span>
          <span class="text-slate-300">·</span>
          <span class="text-[10.5px] text-slate-400">${LAB.fmtDateTime(ticket.createdAt)}</span>
          <span class="ml-auto inline-flex items-center gap-1 rounded-md border border-dashed border-slate-200 px-2 py-1 text-[9.5px] font-semibold text-slate-400"><span data-icon="paperclip" class="text-[11px]"></span> foto-kendala.jpg</span>
        </div>
      </div>
    </section>`;

  const waitingBanner = () => {
    if (view !== 'waiting_sparepart') return '';
    return `<section class="rounded-2xl border border-amber-200 bg-amber-50/70 p-4">
      <div class="flex items-start gap-3">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-[17px] text-amber-600 ring-1 ring-amber-200" data-icon="clock"></span>
        <div>
          <p class="text-[9.5px] font-bold uppercase tracking-wider text-amber-600">SLA dijeda</p>
          <h3 class="mt-0.5 text-[12.5px] font-bold text-amber-900">Menunggu suku cadang</h3>
          <p class="mt-1 text-[11px] leading-relaxed text-amber-900/75">${LAB.escape(ticket.waitingReason || 'Menunggu ketersediaan suku cadang.')}</p>
          <p class="mt-1.5 text-[10.5px] font-semibold text-amber-800">Perkiraan kebutuhan: ${LAB.escape(ticket.spareEstimate || 'Belum diisi')}</p>
        </div>
      </div>
    </section>`;
  };

  const repairForm = () => {
    if (!isTechnician() || !['in_progress', 'waiting_sparepart'].includes(view)) return '';
    const spare = ticket.spareParts || '';
    const noParts = spare === 'Tidak ada';
    return `<section class="rounded-2xl border border-slate-200 bg-white shadow-card">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span data-icon="wrench" class="text-[14px] text-slate-400"></span> Form perbaikan</h2>
        <span class="rounded-full bg-orange-50 px-2 py-0.5 text-[9.5px] font-bold text-[#C2410C] ring-1 ring-inset ring-orange-200">Khusus teknisi</span>
      </div>
      <form id="repair-form" class="space-y-4 p-5" novalidate>
        <div id="repair-errors" class="hidden rounded-lg border border-red-200 bg-red-50 p-3 text-[11px] text-red-800"></div>
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Status setelah disimpan</span>
            <select id="repair-status" name="status" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none">
              <option value="in_progress">Dikerjakan</option>
              <option value="waiting_sparepart">Menunggu suku cadang</option>
              <option value="resolved">Tandai selesai (menunggu konfirmasi)</option>
            </select>
          </label>
          <label id="resolution-wrap" class="hidden">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Resolusi</span>
            <select id="repair-resolution" name="resolution" class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none">
              <option value="diperbaiki">Diperbaiki</option>
              <option value="tidak_dapat_diperbaiki">Tidak dapat diperbaiki</option>
            </select>
          </label>
        </div>
        <div id="waiting-fields" class="hidden grid gap-4 rounded-xl border border-amber-200 bg-amber-50/60 p-4 sm:grid-cols-2">
          <label class="block sm:col-span-2">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-amber-700">Alasan menunggu <span class="text-[#DC2626]">*</span></span>
            <textarea id="waiting_reason" name="waiting_reason" rows="2" class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-[12px] text-slate-700 focus:border-amber-400 focus:outline-none" placeholder="Contoh: PSU tidak menyala, menunggu stok pengganti.">${LAB.escape(ticket.waitingReason || '')}</textarea>
          </label>
          <label class="block">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-amber-700">Perkiraan suku cadang <span class="text-[#DC2626]">*</span></span>
            <input id="spare_estimate" name="spare_estimate" value="${LAB.escape(ticket.spareEstimate || '')}" class="h-10 w-full rounded-lg border border-amber-200 bg-white px-3 text-[12px] text-slate-700 focus:border-amber-400 focus:outline-none" placeholder="Contoh: PSU 500W (1 unit)">
          </label>
          <div class="flex items-end"><p class="text-[10.5px] leading-relaxed text-amber-800/70">SLA akan dijeda sampai status kembali Dikerjakan.</p></div>
        </div>
        <label class="block">
          <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Catatan tindakan <span class="text-[#DC2626]">*</span></span>
          <textarea id="action_taken" name="action_taken" rows="3" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none" placeholder="Tindakan yang sudah dilakukan teknisi...">${LAB.escape(ticket.actionTaken || '')}</textarea>
        </label>
        <div>
          <label class="block">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Suku cadang</span>
            <input id="spare_parts" name="spare_parts" value="${LAB.escape(noParts ? 'Tidak ada' : spare)}" ${noParts ? 'disabled' : ''} class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400" placeholder="Contoh: RAM DDR4 8 GB (1 unit)">
          </label>
          <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-[10.5px] font-medium text-slate-500">
            <input id="no-parts" type="checkbox" ${noParts ? 'checked' : ''} class="h-3.5 w-3.5 rounded border-slate-300">
            Tidak ada suku cadang yang diganti
          </label>
        </div>
        <div id="resolution-reason-wrap" class="hidden">
          <label class="block">
            <span class="mb-1.5 block text-[10.5px] font-bold uppercase tracking-wider text-[#B91C1C]">Alasan tidak dapat diperbaiki <span class="text-[#DC2626]">*</span></span>
            <textarea id="resolution_reason" name="resolution_reason" rows="2" class="w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-[12px] text-slate-700 focus:border-red-400 focus:outline-none" placeholder="Jelaskan alasan unit tidak dapat diperbaiki...">${LAB.escape(ticket.resolutionReason || '')}</textarea>
          </label>
        </div>
        <div class="flex flex-col gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
          <p class="text-[10px] text-slate-400">Riwayat perubahan akan tercatat otomatis dan tidak dapat diubah.</p>
          <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-4 py-2.5 text-[11.5px] font-bold text-white shadow-sm transition hover:bg-navy-700"><span data-icon="check" class="text-[13px]"></span> Simpan catatan perbaikan</button>
        </div>
      </form>
    </section>`;
  };

  const repairSummary = () => {
    if (!['resolved', 'closed'].includes(view)) return '';
    const action = ticket.actionTaken || 'Pembersihan RAM dan uji stabilitas sistem.';
    const parts = ticket.spareParts || 'Tidak ada';
    const resolution = ticket.resolution === 'tidak_dapat_diperbaiki' ? 'Tidak dapat diperbaiki' : 'Diperbaiki';
    return `<section class="rounded-2xl border border-emerald-200 bg-white shadow-card">
      <div class="flex items-center justify-between gap-3 border-b border-emerald-100 bg-emerald-50/60 px-5 py-3.5">
        <h2 class="flex items-center gap-2 text-[12px] font-bold text-emerald-800"><span data-icon="check-circle" class="text-[14px]"></span> Ringkasan perbaikan</h2>
        <span class="rounded-full bg-white px-2 py-0.5 text-[9.5px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">${resolution}</span>
      </div>
      <dl class="grid gap-4 px-5 py-4 sm:grid-cols-2">
        <div><dt class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Ditangani oleh</dt><dd class="mt-1 flex items-center gap-2 text-[11.5px] font-semibold text-slate-700">${LAB.avatar(ticket.technician || 'Budi Santoso', 'h-6 w-6 text-[9px]')}${LAB.escape(ticket.technician || 'Budi Santoso')}</dd></div>
        <div><dt class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Suku cadang</dt><dd class="mt-1 text-[11.5px] font-semibold text-slate-700">${LAB.escape(parts)}</dd></div>
        <div class="sm:col-span-2"><dt class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Catatan tindakan</dt><dd class="mt-1 text-[11.5px] leading-relaxed text-slate-600">${LAB.escape(action)}</dd></div>
        ${ticket.resolutionReason ? `<div class="sm:col-span-2"><dt class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Alasan tidak dapat diperbaiki</dt><dd class="mt-1 text-[11.5px] leading-relaxed text-red-700">${LAB.escape(ticket.resolutionReason)}</dd></div>` : ''}
      </dl>
    </section>`;
  };

  const commentsCard = () => {
    const comments = commentsFor();
    return `<section id="komentar" class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white shadow-card">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span data-icon="message-square" class="text-[14px] text-slate-400"></span> Diskusi <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[9.5px] font-bold text-slate-500">${comments.length}</span></h2>
        <span class="text-[9.5px] text-slate-400">Komentar tidak dapat dihapus</span>
      </div>
      <div class="divide-y divide-slate-100">
        ${comments
          .map(
            (comment) => `<div class="flex gap-3 px-5 py-4">
              ${LAB.avatar(comment.author, 'h-8 w-8 text-[10px]')}
              <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                  <p class="text-[11.5px] font-bold text-navy-900">${LAB.escape(comment.author)}</p>
                  ${LAB.roleChip(ROLE_KEY[comment.role] || 'asisten')}
                  <span class="text-[9.5px] text-slate-400">${LAB.fmtDateTime(comment.at)}</span>
                </div>
                <p class="mt-1.5 text-[11.5px] leading-relaxed text-slate-600">${LAB.escape(comment.body)}</p>
              </div>
            </div>`
          )
          .join('')}
      </div>
      <form id="comment-form" class="border-t border-slate-100 p-4">
        <label for="comment-body" class="sr-only">Tulis komentar</label>
        <textarea id="comment-body" name="body" rows="3" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[12px] text-slate-700 focus:border-navy-300 focus:outline-none" placeholder="Tulis informasi tambahan untuk teknisi atau pelapor..."></textarea>
        <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
          <p class="text-[10px] text-slate-400">Komentar akan dikirim sebagai <b class="text-slate-500">${LAB.escape(LAB.current.name)}</b>.</p>
          <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700"><span data-icon="arrow-right" class="text-[12px]"></span> Kirim komentar</button>
        </div>
      </form>
    </section>`;
  };

  const historyCard = () => {
    const items = historyFor();
    return `<section class="rounded-2xl border border-slate-200 bg-white shadow-card">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5">
        <h2 class="flex items-center gap-2 text-[12px] font-bold text-navy-900"><span data-icon="history" class="text-[14px] text-slate-400"></span> Riwayat tiket</h2>
        <span class="text-[9.5px] text-slate-400">Tidak dapat diubah</span>
      </div>
      <ol class="relative space-y-0 px-5 py-4">
        ${items
          .map((item, index) => {
            const meta = LAB.statusMeta[item.to] || LAB.statusMeta.open;
            const last = index === items.length - 1;
            return `<li class="relative flex gap-3 pb-4 ${last ? 'pb-0' : ''}">
              <div class="relative flex flex-col items-center">
                <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full ring-4 ring-white" style="background:${meta.rail}"><span class="h-1.5 w-1.5 rounded-full bg-white"></span></span>
                ${last ? '' : '<span class="mt-1 w-px flex-1 bg-slate-200"></span>'}
              </div>
              <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                  <p class="text-[11.5px] font-bold text-navy-900">${LAB.escape(item.action)}</p>
                  ${item.from || item.to ? `<span class="inline-flex items-center gap-1 rounded-md bg-slate-50 px-1.5 py-0.5 text-[9px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">${item.fromLabel || (item.from ? LAB.statusMeta[item.from].label : '—')} → ${item.toLabel || LAB.statusMeta[item.to].label}</span>` : ''}
                </div>
                <p class="mt-0.5 text-[10px] text-slate-400">${LAB.escape(item.actor)} · ${LAB.fmtDateTime(item.at)}</p>
                ${item.note ? `<p class="mt-1 text-[10.5px] leading-relaxed text-slate-500">${LAB.escape(item.note)}</p>` : ''}
              </div>
            </li>`;
          })
          .join('')}
      </ol>
    </section>`;
  };

  const assetCard = () => {
    const computer = D.computers.find((item) => item.code === ticket.computer) || {
      code: ticket.computer,
      lab: ticket.lab,
      spec: 'Spesifikasi belum tersedia',
      condition: 'normal',
      status: 'normal'
    };
    const permanent = computer.condition === 'rusak_permanen';
    return `<section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
      <div class="flex items-center justify-between gap-2">
        <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span data-icon="monitor" class="text-[14px] text-slate-400"></span> Informasi aset</h2>
        <a href="${LAB.withRole('master-lab-pc.html')}" class="text-[10px] font-bold text-navy-600 hover:text-navy-800">Master →</a>
      </div>
      <div class="mt-3 rounded-xl bg-slate-50 p-3 ring-1 ring-inset ring-slate-100">
        <div class="flex items-center justify-between">
          <span class="code-chip text-[13px] font-bold text-navy-900">${computer.code}</span>
          <span class="rounded-full px-2 py-0.5 text-[9.5px] font-bold ring-1 ring-inset ${permanent ? 'bg-red-50 text-[#B91C1C] ring-red-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200'}">${permanent ? 'Rusak Permanen' : 'Kondisi Normal'}</span>
        </div>
        <p class="mt-1 text-[10px] text-slate-500">${computer.lab}</p>
        <p class="mt-2 text-[10.5px] leading-relaxed text-slate-500">${computer.spec}</p>
      </div>
      <div class="mt-3 flex items-center justify-between text-[10.5px]">
        <span class="text-slate-400">Status operasional</span>
        <span class="font-bold ${computer.status === 'rusak' ? 'text-[#C2410C]' : 'text-emerald-600'}">${computer.status === 'rusak' ? 'Bermasalah' : 'Normal'}</span>
      </div>
      <a href="${LAB.withRole(`daftar-tiket.html?q=${computer.code}`)}" class="mt-3 flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 py-2 text-[10.5px] font-bold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><span data-icon="history" class="text-[12px]"></span> Riwayat perbaikan ${computer.code}</a>
    </section>`;
  };

  const slaCard = () => {
    const policy = D.sla.find((item) => item.priority === ticket.priority) || D.sla[2];
    const currentSla = effectiveSla() || { state: 'none', label: '—' };
    const state = currentSla.state || 'safe';
    const percent = { overdue: 100, risk: 78, safe: 35, paused: 50, done: 100, none: 0 }[state] || 35;
    const color = { overdue: 'bg-[#DC2626]', risk: 'bg-[#EA580C]', safe: 'bg-[#16A34A]', paused: 'bg-slate-400', done: 'bg-[#16A34A]', none: 'bg-slate-300' }[state] || 'bg-[#16A34A]';
    return `<section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
      <div class="flex items-center justify-between gap-2">
        <h2 class="flex items-center gap-2 text-[11.5px] font-bold text-navy-900"><span data-icon="timer" class="text-[14px] text-slate-400"></span> Target SLA</h2>
        <span class="rounded-md bg-slate-50 px-1.5 py-0.5 text-[9.5px] font-bold text-slate-500 ring-1 ring-inset ring-slate-200">${policy.days} hari kerja</span>
      </div>
      <div class="mt-3">
        <div class="flex items-center justify-between text-[10.5px]">
          <span class="font-semibold text-slate-600">Prioritas ${policy.label}</span>
          <span>${LAB.slaChip(currentSla)}</span>
        </div>
        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full ${color}" style="width:${percent}%"></div></div>
        <p class="mt-2 text-[10px] leading-relaxed text-slate-400">${state === 'paused' ? 'SLA dijeda selama menunggu suku cadang dan berlanjut saat status kembali Dikerjakan.' : 'Perhitungan mengikuti hari kerja Senin–Jumat, 08.00–16.00 WIB.'}</p>
      </div>
      <a href="${LAB.withRole('pengaturan-sla.html')}" class="mt-3 flex items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-[10.5px] font-bold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><span>Lihat kebijakan SLA</span><span data-icon="chevron-right" class="text-[12px]"></span></a>
    </section>`;
  };

  const headerCard = () => `
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
      <div class="h-1.5 w-full" style="background:${LAB.statusMeta[view].rail}"></div>
      <div class="p-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <span class="code-chip rounded-md bg-slate-50 px-2 py-1 text-[11px] font-bold text-slate-600 ring-1 ring-inset ring-slate-200">${ticket.code}</span>
              ${LAB.statusBadge(view)}
              ${LAB.priorityBadge(ticket.priority)}
            </div>
            <h2 class="mt-2 text-[20px] font-extrabold tracking-tight text-navy-900">${ticket.computer} <span class="font-normal text-slate-300">·</span> ${ticket.lab}</h2>
            <p class="mt-1 text-[11.5px] text-slate-500">Dilaporkan oleh ${LAB.escape(ticket.reporter)} pada ${LAB.fmtDateTime(ticket.createdAt)}</p>
          </div>
          <div class="flex shrink-0 flex-wrap gap-2">
            <a href="${LAB.withRole('daftar-tiket.html')}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50"><span data-icon="arrow-left" class="text-[12px]"></span> Kembali</a>
            <a href="#komentar" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white shadow-sm transition hover:bg-navy-700"><span data-icon="message-square" class="text-[12px]"></span> Tambah komentar</a>
          </div>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-3 lg:grid-cols-6">
          ${metaItem('user-check', 'Pelapor', LAB.escape(ticket.reporter))}
          ${metaItem('wrench', 'Teknisi', LAB.escape(effectiveTechnician() || 'Belum ditugaskan'))}
          ${metaItem('calendar', 'Dibuat', LAB.fmtDate(ticket.createdAt))}
          ${metaItem('history', 'Diperbarui', LAB.fmtRelative(ticket.updatedAt))}
          ${metaItem('timer', 'SLA', LAB.slaChip(effectiveSla()))}
          ${metaItem('lock', 'Lock', effectiveLock() ? LAB.escape(effectiveLock()) : 'Tidak dikunci')}
        </div>
      </div>
    </section>`;

  const renderDetail = () => {
    const root = document.getElementById('detail-root');
    if (!root) return;
    root.innerHTML = `<div class="space-y-4">
      ${scenarioBar()}
      ${headerCard()}
      ${actionPanel()}
      <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="space-y-5">
          ${descriptionCard()}
          ${waitingBanner()}
          ${repairForm()}
          ${repairSummary()}
          ${commentsCard()}
          ${historyCard()}
        </div>
        <aside class="space-y-4">
          ${assetCard()}
          ${slaCard()}
        </aside>
      </div>
    </div>`;
    LAB.hydrateIcons(root);
    bindDetail();
  };

  const setView = (status) => {
    view = status;
    ticket.status = status;
    ticket.updatedAt = ui.nowIso;
    if (status === 'in_progress') {
      ticket.technician = ticket.technician || LAB.current.name;
      ticket.lockedBy = LAB.current.name;
      ticket.lockedAt = ui.nowIso;
      ticket.sla = { state: 'safe', label: 'Sisa 2 hari kerja' };
    }
    if (status === 'open') {
      ticket.technician = null;
      ticket.lockedBy = null;
      ticket.lockedAt = null;
      ticket.sla = { state: 'safe', label: 'Sisa 4 hari kerja' };
    }
    if (status === 'resolved') {
      ticket.lockedBy = null;
      ticket.lockedAt = null;
      ticket.sla = { state: 'done', label: 'Selesai hari ini' };
    }
    if (status === 'closed') {
      ticket.lockedBy = null;
      ticket.lockedAt = null;
      ticket.sla = { state: 'done', label: 'Selesai hari ini' };
    }
    if (status === 'cancelled') {
      ticket.lockedBy = null;
      ticket.lockedAt = null;
      ticket.sla = { state: 'none', label: 'Dibatalkan' };
    }
    window.history.replaceState(null, '', `?ticket=${ticket.code}&state=${status}&as=${LAB.role}`);
    renderDetail();
  };

  const showRepairErrors = (errors) => {
    const box = document.getElementById('repair-errors');
    if (!box) return;
    box.innerHTML = `<p class="font-bold">Periksa kembali isian berikut:</p><ul class="mt-1 list-disc space-y-0.5 pl-4">${errors.map((error) => `<li>${LAB.escape(error)}</li>`).join('')}</ul>`;
    box.classList.remove('hidden');
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  };

  const bindDetail = () => {
    const accept = document.getElementById('accept-ticket');
    if (accept) {
      accept.addEventListener('click', () => {
        ticket.technician = LAB.current.name;
        setView('in_progress');
        LAB.toast(`${ticket.code} diterima dan dikunci atas nama ${LAB.current.name}.`, 'success');
      });
    }

    const release = document.getElementById('release-lock');
    if (release) {
      release.addEventListener('click', () => {
        ticket.lockedBy = null;
        ticket.lockedAt = null;
        renderDetail();
        LAB.toast('Lock tiket dilepas. Teknisi lain dapat menerima tiket ini.', 'info');
      });
    }

    const forceRelease = document.getElementById('force-release');
    if (forceRelease) {
      forceRelease.addEventListener('click', () => {
        ticket.lockedBy = null;
        ticket.lockedAt = null;
        renderDetail();
        LAB.toast('Lock tiket dipaksa lepas oleh ' + LAB.current.name + '.', 'info');
      });
    }

    const confirm = document.getElementById('confirm-ticket');
    if (confirm) {
      confirm.addEventListener('click', () => {
        ticket.confirmedAt = ui.nowIso;
        setView('closed');
        LAB.toast('Tiket dikonfirmasi selesai dan ditutup.', 'success');
      });
    }

    const reopen = document.getElementById('reopen-ticket');
    if (reopen) {
      reopen.addEventListener('click', () => {
        setView('open');
        LAB.toast('Tiket dibuka kembali dan masuk antrean teknisi.', 'info');
      });
    }

    const cancel = document.getElementById('cancel-ticket');
    if (cancel) {
      cancel.addEventListener('click', () => {
        setView('cancelled');
        LAB.toast('Tiket dibatalkan.', 'info');
      });
    }

    const resume = document.getElementById('resume-ticket');
    if (resume) {
      resume.addEventListener('click', () => {
        ticket.technician = ticket.technician || LAB.current.name;
        setView('in_progress');
        LAB.toast('Tiket dikunci dan perbaikan dilanjutkan.', 'success');
      });
    }

    const repairFormEl = document.getElementById('repair-form');
    if (repairFormEl) {
      const statusSelect = document.getElementById('repair-status');
      const resolutionSelect = document.getElementById('repair-resolution');
      const waitingFields = document.getElementById('waiting-fields');
      const resolutionWrap = document.getElementById('resolution-wrap');
      const resolutionReasonWrap = document.getElementById('resolution-reason-wrap');
      const noParts = document.getElementById('no-parts');
      const spareInput = document.getElementById('spare_parts');

      const toggleRepairFields = () => {
        const status = statusSelect ? statusSelect.value : 'in_progress';
        const resolution = resolutionSelect ? resolutionSelect.value : 'diperbaiki';
        if (waitingFields) waitingFields.classList.toggle('hidden', status !== 'waiting_sparepart');
        if (waitingFields) waitingFields.classList.toggle('grid', status === 'waiting_sparepart');
        if (resolutionWrap) resolutionWrap.classList.toggle('hidden', status !== 'resolved');
        if (resolutionReasonWrap) resolutionReasonWrap.classList.toggle('hidden', !(status === 'resolved' && resolution === 'tidak_dapat_diperbaiki'));
      };

      if (statusSelect) statusSelect.addEventListener('change', toggleRepairFields);
      if (resolutionSelect) resolutionSelect.addEventListener('change', toggleRepairFields);

      if (noParts && spareInput) {
        noParts.addEventListener('change', () => {
          spareInput.disabled = noParts.checked;
          if (noParts.checked) {
            spareInput.value = 'Tidak ada';
          } else if (spareInput.value === 'Tidak ada') {
            spareInput.value = '';
          }
        });
      }

      toggleRepairFields();

      repairFormEl.addEventListener('submit', (event) => {
        event.preventDefault();
        const status = statusSelect ? statusSelect.value : 'in_progress';
        const action = document.getElementById('action_taken') ? document.getElementById('action_taken').value.trim() : '';
        const spare = spareInput ? spareInput.value.trim() : '';
        const resolution = resolutionSelect ? resolutionSelect.value : 'diperbaiki';
        const waitingReason = document.getElementById('waiting_reason') ? document.getElementById('waiting_reason').value.trim() : '';
        const spareEstimate = document.getElementById('spare_estimate') ? document.getElementById('spare_estimate').value.trim() : '';
        const resolutionReason = document.getElementById('resolution_reason') ? document.getElementById('resolution_reason').value.trim() : '';
        const errors = [];

        if (status === 'waiting_sparepart') {
          if (!waitingReason) errors.push('Alasan menunggu wajib diisi.');
          if (!spareEstimate) errors.push('Perkiraan kebutuhan suku cadang wajib diisi.');
        }
        if (status === 'resolved') {
          if (!action) errors.push('Catatan tindakan wajib diisi sebelum menandai selesai.');
          if (!spare) errors.push('Isi suku cadang atau centang "Tidak ada suku cadang yang diganti".');
          if (resolution === 'tidak_dapat_diperbaiki' && !resolutionReason) errors.push('Alasan tidak dapat diperbaiki wajib diisi.');
        }
        if (status === 'in_progress' && !action) {
          errors.push('Catatan tindakan wajib diisi.');
        }

        if (errors.length) {
          showRepairErrors(errors);
          return;
        }

        ticket.actionTaken = action;
        ticket.spareParts = spare;
        ticket.resolution = resolution;
        ticket.resolutionReason = resolutionReason;
        ticket.technician = ticket.technician || LAB.current.name;

        if (status === 'waiting_sparepart') {
          ticket.waitingReason = waitingReason;
          ticket.spareEstimate = spareEstimate;
          ticket.lockedBy = null;
          ticket.lockedAt = null;
          setView('waiting_sparepart');
          ticket.sla = { state: 'paused', label: 'SLA berhenti · menunggu suku cadang' };
          LAB.toast('Status diubah ke menunggu suku cadang. SLA dijeda.', 'info');
        } else if (status === 'resolved') {
          setView('resolved');
          LAB.toast('Perbaikan disimpan. Tiket menunggu konfirmasi pelapor.', 'success');
        } else {
          setView('in_progress');
          LAB.toast('Catatan perbaikan tersimpan.', 'success');
        }
      });
    }

    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
      commentForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const textarea = document.getElementById('comment-body');
        const body = textarea ? textarea.value.trim() : '';
        if (!body) {
          LAB.toast('Komentar tidak boleh kosong.', 'error');
          if (textarea) textarea.focus();
          return;
        }
        if (!Array.isArray(ticket.commentsData)) {
          ticket.commentsData = commentsFor().map((comment) => ({ ...comment }));
        }
        ticket.commentsData.push({
          author: LAB.current.name,
          role: LAB.roleMeta[LAB.role] ? LAB.roleMeta[LAB.role].label : 'Asisten Lab',
          at: ui.nowIso,
          body
        });
        ticket.comments = ticket.commentsData.length;
        renderDetail();
        LAB.toast('Komentar berhasil ditambahkan.', 'success');
      });
    }
  };

  LAB.pages['detail-tiket'] = () => {
    if (!ticket) return;
    renderDetail();
  };
})();
