/* Interaksi dasbor per peran. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;
  const ui = LAB.ui;

  const renderConfirmList = (tickets) => {
    if (!tickets.length) {
      return ui.emptyState({
        icon: 'check-circle',
        title: 'Tidak ada tiket menunggu konfirmasi',
        body: 'Tiket yang sudah diperbaiki teknisi akan muncul di sini untuk Anda konfirmasi.'
      });
    }
    return tickets
      .map(
        (ticket) => `<article class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
          <div class="flex items-start gap-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white text-[17px] text-emerald-600 ring-1 ring-emerald-200" data-icon="check-circle"></span>
            <div class="min-w-0 flex-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="code-chip text-[10px] font-semibold text-emerald-700">${ticket.code}</span>
                <span class="text-[10px] text-emerald-700/60">${LAB.fmtRelative(ticket.updatedAt)}</span>
              </div>
              <h3 class="mt-1 text-[12.5px] font-bold text-navy-900">${ticket.computer} · ${ticket.lab}</h3>
              <p class="mt-1 line-clamp-2 text-[11px] leading-relaxed text-emerald-900/70">${LAB.escape(ticket.description)}</p>
              <div class="mt-3 flex flex-wrap items-center gap-2">
                <a href="detail-tiket.html?ticket=${ticket.code}&state=resolved&as=asisten" class="inline-flex items-center gap-1.5 rounded-lg bg-[#16A34A] px-3 py-1.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#15803D]">Tinjau & konfirmasi <span data-icon="arrow-right" class="text-[12px]"></span></a>
                <a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="rounded-lg border border-emerald-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-emerald-700 transition hover:bg-emerald-50">Lihat detail</a>
              </div>
            </div>
          </div>
        </article>`
      )
      .join('');
  };

  LAB.pages['dashboard-asisten'] = () => {
    ui.fillCounts();
    const mine = D.tickets.filter((ticket) => ticket.reporter === 'Rani Puspitasari');
    const active = ui.sortByPriority(mine.filter(ui.isActive));
    const resolved = mine.filter((ticket) => ticket.status === 'resolved');
    const recent = ui.sortByUpdated(mine).slice(0, 5);

    const activeEl = document.getElementById('my-active-tickets');
    if (activeEl) {
      activeEl.innerHTML =
        active.map(ui.ticketCard).join('') ||
        ui.emptyState({
          icon: 'sparkles',
          title: 'Tidak ada tiket aktif',
          body: 'Semua laporan Anda sudah selesai. Buat laporan baru jika menemukan kendala.',
          action:
            `<a href="${LAB.withRole('laporan-baru.html')}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3.5 py-2 text-[11.5px] font-bold text-white transition hover:bg-navy-700">Lapor kerusakan <span data-icon="plus" class="text-[13px]"></span></a>`
        });
    }

    const confirmEl = document.getElementById('confirm-list');
    if (confirmEl) confirmEl.innerHTML = renderConfirmList(resolved);

    const historyEl = document.getElementById('my-history');
    if (historyEl) {
      historyEl.innerHTML =
        recent.map(ui.miniHistoryRow).join('') ||
        ui.emptyState({ icon: 'history', title: 'Belum ada riwayat', body: 'Riwayat laporan Anda akan tampil di sini.' });
    }

    LAB.hydrateIcons();
  };

  LAB.pages['dashboard-teknisi'] = () => {
    const renderQueue = () => {
      const el = document.getElementById('queue-list');
      if (!el) return;
      const queue = ui.sortByPriority(D.tickets.filter(ui.isActive));
      el.innerHTML =
        queue
          .map(
            (ticket) => `<div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center">
              <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="code-chip text-[10px] font-semibold text-slate-500">${ticket.code}</span>
                  ${LAB.priorityBadge(ticket.priority)}
                  ${LAB.statusBadge(ticket.status)}
                  ${LAB.slaChip(ticket.sla)}
                </div>
                <p class="mt-1.5 text-[12.5px] font-bold text-navy-900">${ticket.computer} <span class="font-normal text-slate-400">·</span> ${ticket.lab}</p>
                <p class="mt-0.5 line-clamp-1 text-[11px] text-slate-500">${LAB.escape(ticket.description)}</p>
                <p class="mt-1 text-[10px] text-slate-400">Pelapor ${LAB.escape(ticket.reporter)} · ${LAB.fmtRelative(ticket.createdAt)}</p>
              </div>
              <div class="flex shrink-0 items-center gap-2">
                ${
                  ticket.status === 'open'
                    ? `<button type="button" data-accept="${ticket.code}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-2 text-[11px] font-bold text-white shadow-sm transition hover:bg-navy-700"><span data-icon="lock" class="text-[12px]"></span> Terima & kunci</button>`
                    : ''
                }
                <a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700">Detail</a>
              </div>
            </div>`
          )
          .join('') ||
        ui.emptyState({
          icon: 'check-circle',
          title: 'Antrean bersih',
          body: 'Tidak ada tiket aktif yang menunggu dikerjakan saat ini.'
        });
      LAB.hydrateIcons(el);
    };

    const renderLocked = () => {
      const el = document.getElementById('locked-list');
      if (!el) return;
      const locked = D.tickets.filter((ticket) => ticket.lockedBy === LAB.current.name);
      el.innerHTML =
        locked
          .map(
            (ticket) => `<a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="row-link flex items-center gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
              <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-orange-50 text-[15px] text-[#EA580C] ring-1 ring-orange-200" data-icon="lock"></span>
              <div class="min-w-0 flex-1">
                <p class="truncate text-[11.5px] font-bold text-navy-900">${ticket.computer} <span class="font-normal text-slate-400">·</span> ${ticket.code}</p>
                <p class="text-[10px] text-slate-400">Dikunci ${LAB.fmtRelative(ticket.lockedAt)} · ${LAB.slaChip(ticket.sla)}</p>
              </div>
              <span data-icon="chevron-right" class="text-[13px] text-slate-300"></span>
            </a>`
          )
          .join('') ||
        ui.emptyState({
          icon: 'unlock',
          title: 'Tidak ada tiket terkunci',
          body: 'Tiket yang Anda terima dan kunci akan tampil di sini.'
        });
      LAB.hydrateIcons(el);
    };

    const renderAlerts = () => {
      const el = document.getElementById('sla-alerts');
      if (!el) return;
      const alerts = D.tickets.filter((ticket) => ticket.sla && ticket.sla.state === 'overdue');
      el.innerHTML =
        alerts
          .map(
            (ticket) => `<a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/70 p-3 transition hover:bg-red-50">
              <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-[15px] text-[#DC2626] ring-1 ring-red-200" data-icon="alert-triangle"></span>
              <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold text-[#991B1B]">${ticket.code} · ${ticket.computer}</p>
                <p class="mt-0.5 text-[10.5px] leading-snug text-red-800/80">${ticket.sla.label} · ${ticket.priority === 'kritis' ? 'Kritis' : 'Prioritas ' + LAB.priorityMeta[ticket.priority].label}</p>
              </div>
            </a>`
          )
          .join('') ||
        ui.emptyState({ icon: 'check-circle', title: 'Semua SLA aman', body: 'Tidak ada tiket yang melewati target SLA.' });
      LAB.hydrateIcons(el);
    };

    const renderLabLoad = () => {
      const el = document.getElementById('lab-load');
      if (!el) return;
      const rows = D.labs.map((lab) => ({
        name: lab.name,
        count: D.tickets.filter((ticket) => ticket.lab === lab.name && ui.isActive(ticket)).length
      }));
      const max = Math.max(1, ...rows.map((row) => row.count));
      el.innerHTML = rows
        .map(
          (row) => `<div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="font-semibold text-slate-600">${row.name}</span>
              <span class="font-bold text-navy-900">${row.count} tiket</span>
            </div>
            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
              <div class="h-full rounded-full bg-navy-600" style="width:${Math.round((row.count / max) * 100)}%"></div>
            </div>
          </div>`
        )
        .join('');
    };

    const refresh = () => {
      ui.fillCounts();
      renderQueue();
      renderLocked();
      renderAlerts();
      renderLabLoad();
    };

    const queueEl = document.getElementById('queue-list');
    if (queueEl) {
      queueEl.addEventListener('click', (event) => {
        const button = event.target.closest('[data-accept]');
        if (!button) return;
        const ticket = ui.findTicket(button.dataset.accept);
        if (!ticket) return;
        ticket.status = 'in_progress';
        ticket.technician = LAB.current.name;
        ticket.lockedBy = LAB.current.name;
        ticket.lockedAt = ui.nowIso;
        ticket.updatedAt = ui.nowIso;
        ticket.sla = { state: 'safe', label: 'Sisa 2 hari kerja' };
        LAB.toast(`${ticket.code} diterima dan dikunci atas nama ${LAB.current.name}.`, 'success');
        refresh();
      });
    }

    refresh();
  };

  LAB.pages['dashboard-kepala-lab'] = () => {
    ui.fillCounts();

    const attentionEl = document.getElementById('attention-list');
    if (attentionEl) {
      const attention = ui
        .sortByPriority(D.tickets.filter((ticket) => ui.isActive(ticket) && ticket.sla && ['overdue', 'risk'].includes(ticket.sla.state)))
        .slice(0, 5);
      attentionEl.innerHTML =
        attention
          .map(
            (ticket) => `<a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="row-link flex items-center gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
              <span class="code-chip w-[6.5rem] shrink-0 text-[10px] font-semibold text-slate-400">${ticket.code}</span>
              <div class="min-w-0 flex-1">
                <p class="truncate text-[11.5px] font-bold text-navy-900">${ticket.computer} · ${ticket.lab}</p>
                <p class="truncate text-[10px] text-slate-400">${LAB.escape(ticket.technician || 'Belum ditugaskan')} · ${LAB.priorityMeta[ticket.priority].label}</p>
              </div>
              <span class="shrink-0">${LAB.slaChip(ticket.sla)}</span>
            </a>`
          )
          .join('') ||
        ui.emptyState({ icon: 'check-circle', title: 'Tidak ada tiket berisiko', body: 'Semua tiket aktif masih dalam target SLA.' });
      LAB.hydrateIcons(attentionEl);
    }

    const conditionEl = document.getElementById('lab-condition');
    if (conditionEl) {
      conditionEl.innerHTML = D.labs
        .map((lab) => {
          const computers = D.computers.filter((computer) => computer.labId === lab.id);
          const broken = computers.filter((computer) => computer.status === 'rusak').length;
          const permanent = computers.filter((computer) => computer.condition === 'rusak_permanen').length;
          const percent = Math.round((broken / Math.max(1, computers.length)) * 100);
          return `<article class="rounded-xl border border-slate-200 bg-white p-4 shadow-card">
            <div class="flex items-start justify-between gap-2">
              <div>
                <h3 class="text-[12px] font-bold text-navy-900">${lab.name}</h3>
                <p class="mt-0.5 text-[10px] text-slate-400">${lab.location}</p>
              </div>
              <span class="rounded-md bg-slate-50 px-1.5 py-0.5 font-mono text-[9.5px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">${computers.length} PC</span>
            </div>
            <div class="mt-3 flex items-end justify-between">
              <div><p class="text-[20px] font-extrabold leading-none text-navy-900">${broken}</p><p class="mt-0.5 text-[10px] text-slate-400">unit bermasalah</p></div>
              <p class="text-[10px] font-semibold ${permanent ? 'text-[#DC2626]' : 'text-slate-400'}">${permanent} rusak permanen</p>
            </div>
            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
              <div class="h-full rounded-full ${percent > 40 ? 'bg-[#DC2626]' : percent > 20 ? 'bg-[#EA580C]' : 'bg-[#16A34A]'}" style="width:${percent}%"></div>
            </div>
            <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5">
              <span class="text-[10px] text-slate-400">${percent}% unit bermasalah</span>
              <a href="${LAB.withRole('master-lab-pc.html')}" class="text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Kelola →</a>
            </div>
          </article>`;
        })
        .join('');
    }

    const priorityEl = document.getElementById('priority-bars');
    if (priorityEl) {
      const active = D.tickets.filter(ui.isActive);
      const max = Math.max(1, ...['kritis', 'tinggi', 'sedang', 'rendah'].map((priority) => active.filter((ticket) => ticket.priority === priority).length));
      priorityEl.innerHTML = ['kritis', 'tinggi', 'sedang', 'rendah']
        .map((priority) => {
          const count = active.filter((ticket) => ticket.priority === priority).length;
          return `<div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="flex items-center gap-1.5 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full ${LAB.priorityMeta[priority].bar}"></span>${LAB.priorityMeta[priority].label}</span>
              <span class="font-bold text-navy-900">${count}</span>
            </div>
            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
              <div class="h-full rounded-full ${LAB.priorityMeta[priority].bar}" style="width:${Math.round((count / max) * 100)}%"></div>
            </div>
          </div>`;
        })
        .join('');
    }

    const recentEl = document.getElementById('recent-tickets');
    if (recentEl) {
      recentEl.innerHTML = ui
        .sortByUpdated(D.tickets)
        .slice(0, 6)
        .map(ui.miniHistoryRow)
        .join('');
      LAB.hydrateIcons(recentEl);
    }
  };

  LAB.pages['dashboard-super-admin'] = () => {
    ui.fillCounts();

    const pendingEl = document.getElementById('pending-users');
    if (pendingEl) {
      const pending = D.users.filter((user) => user.status === 'pending');
      pendingEl.innerHTML =
        pending
          .map(
            (user) => `<div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center">
              <div class="flex min-w-0 flex-1 items-center gap-3">
                ${LAB.avatar(user.name, 'h-9 w-9 text-[11px]')}
                <div class="min-w-0">
                  <p class="truncate text-[12px] font-bold text-navy-900">${user.name}</p>
                  <p class="truncate text-[10.5px] text-slate-500">${user.email} · ${user.lab}</p>
                </div>
              </div>
              <div class="flex items-center gap-2">
                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-inset ring-amber-200">Menunggu persetujuan</span>
                <a href="manajemen-user.html?user=${user.id}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-1.5 text-[10.5px] font-bold text-white transition hover:bg-navy-700"><span data-icon="user-check" class="text-[12px]"></span> Tetapkan role</a>
              </div>
            </div>`
          )
          .join('') ||
        ui.emptyState({ icon: 'user-check', title: 'Tidak ada akun pending', body: 'Semua pendaftar sudah diverifikasi.' });
      LAB.hydrateIcons(pendingEl);
    }

    const activityEl = document.getElementById('activity-list');
    if (activityEl) {
      activityEl.innerHTML = ui
        .sortByUpdated(D.tickets)
        .slice(0, 6)
        .map((ticket) => {
          const meta = LAB.statusMeta[ticket.status];
          return `<a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="row-link flex items-start gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
            <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full text-[12px] text-white" style="background:${meta.rail}" data-icon="${ticket.status === 'resolved' || ticket.status === 'closed' ? 'check-circle' : ticket.status === 'waiting_sparepart' ? 'clock' : 'ticket'}"></span>
            <div class="min-w-0 flex-1">
              <p class="text-[11px] font-semibold text-navy-900">${ticket.code} · ${meta.label}</p>
              <p class="mt-0.5 truncate text-[10.5px] text-slate-500">${ticket.computer} · ${ticket.lab} · ${LAB.escape(ticket.technician || 'belum ditugaskan')}</p>
            </div>
            <span class="shrink-0 text-[9.5px] text-slate-400">${LAB.fmtRelative(ticket.updatedAt)}</span>
          </a>`;
        })
        .join('');
      LAB.hydrateIcons(activityEl);
    }
  };
})();
