/* Utilitas bersama dan registri halaman. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

  const STATUS_ORDER = ['open', 'in_progress', 'waiting_sparepart', 'resolved', 'closed', 'cancelled'];
  const PRIORITY_RANK = { kritis: 0, tinggi: 1, sedang: 2, rendah: 3 };
  const isActive = (ticket) => ['open', 'in_progress', 'waiting_sparepart'].includes(ticket.status);

  const stats = () => {
    const tickets = D.tickets;
    const active = tickets.filter(isActive);
    const mine = tickets.filter((ticket) => ticket.reporter === 'Rani Puspitasari');
    const users = D.users;
    const computers = D.computers;
    return {
      open: tickets.filter((ticket) => ticket.status === 'open').length,
      in_progress: tickets.filter((ticket) => ticket.status === 'in_progress').length,
      waiting: tickets.filter((ticket) => ticket.status === 'waiting_sparepart').length,
      resolved: tickets.filter((ticket) => ticket.status === 'resolved').length,
      closed: tickets.filter((ticket) => ticket.status === 'closed').length,
      cancelled: tickets.filter((ticket) => ticket.status === 'cancelled').length,
      active: active.length,
      overdue: tickets.filter((ticket) => ticket.sla && ticket.sla.state === 'overdue').length,
      risk: tickets.filter((ticket) => ticket.sla && ticket.sla.state === 'risk').length,
      mine_active: mine.filter(isActive).length,
      mine_resolved: mine.filter((ticket) => ticket.status === 'resolved').length,
      mine_total: mine.length,
      mine_done: mine.filter((ticket) => ['resolved', 'closed'].includes(ticket.status)).length,
      computers: computers.length,
      computers_broken: computers.filter((computer) => computer.status === 'rusak').length,
      permanent: computers.filter((computer) => computer.condition === 'rusak_permanen').length,
      labs: D.labs.length,
      users: users.length,
      users_active: users.filter((user) => user.status === 'active').length,
      users_pending: users.filter((user) => user.status === 'pending').length,
      users_inactive: users.filter((user) => user.status === 'inactive').length,
      queue: tickets.filter((ticket) => ticket.status === 'open').length
    };
  };

  const fillCounts = () => {
    const values = stats();
    $$('[data-count]').forEach((el) => {
      const key = el.dataset.count;
      if (Object.prototype.hasOwnProperty.call(values, key)) {
        el.textContent = values[key];
      }
    });
  };

  const sortByPriority = (list) =>
    [...list].sort((a, b) => {
      const priority = (PRIORITY_RANK[a.priority] ?? 9) - (PRIORITY_RANK[b.priority] ?? 9);
      if (priority !== 0) return priority;
      return new Date(b.createdAt) - new Date(a.createdAt);
    });

  const sortByUpdated = (list) => [...list].sort((a, b) => new Date(b.updatedAt) - new Date(a.updatedAt));

  const findTicket = (code) => D.tickets.find((ticket) => ticket.code === code);

  const activeTicketForPc = (code) =>
    D.tickets.find((ticket) => ticket.computer === code && isActive(ticket));

  const ticketCard = (ticket) => {
    const meta = LAB.statusMeta[ticket.status] || LAB.statusMeta.open;
    const technician = ticket.technician
      ? `<span class="inline-flex items-center gap-1.5">${LAB.avatar(ticket.technician, 'h-5 w-5 text-[8px]')}<span>${LAB.escape(ticket.technician)}</span></span>`
      : '<span class="text-slate-400">Belum ditugaskan</span>';
    return `<article class="ticket-rail group relative overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card transition hover:-translate-y-0.5 hover:shadow-lift" style="--rail:${meta.rail}">
      <div class="p-4 pl-5">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <span class="code-chip rounded-md bg-slate-50 px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">${ticket.code}</span>
              ${LAB.priorityBadge(ticket.priority)}
            </div>
            <h3 class="mt-2 text-[13px] font-bold text-navy-900">${ticket.computer} <span class="font-normal text-slate-400">·</span> ${ticket.lab}</h3>
            <p class="mt-1 line-clamp-2 text-[11.5px] leading-relaxed text-slate-500">${LAB.escape(ticket.description)}</p>
          </div>
          <div class="shrink-0">${LAB.statusBadge(ticket.status)}</div>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-[10.5px] text-slate-500">
          ${LAB.slaChip(ticket.sla)}
          <span class="inline-flex items-center gap-1"><span data-icon="user-check" class="text-[12px] text-slate-400"></span>${technician}</span>
        </div>
        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
          <span class="text-[10.5px] text-slate-400">${ticket.comments} komentar · diperbarui ${LAB.fmtRelative(ticket.updatedAt)}</span>
          <a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="inline-flex items-center gap-1 text-[11px] font-bold text-navy-600 transition group-hover:gap-2 hover:text-navy-800">Lihat detail <span data-icon="arrow-right" class="text-[13px]"></span></a>
        </div>
      </div>
    </article>`;
  };

  const ticketRow = (ticket) => {
    const meta = LAB.statusMeta[ticket.status] || LAB.statusMeta.open;
    return `<a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="row-link group grid grid-cols-1 gap-3 border-b border-slate-100 px-4 py-3.5 md:grid-cols-[minmax(0,2.6fr)_1fr_1.05fr_1.15fr_1.1fr_auto] md:items-center md:gap-4">
      <div class="flex min-w-0 items-start gap-3">
        <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-50 text-[16px] text-slate-400 ring-1 ring-inset ring-slate-200" data-icon="monitor"></span>
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="code-chip text-[10px] font-semibold text-slate-500">${ticket.code}</span>
            <span class="text-[9.5px] text-slate-400">${LAB.fmtRelative(ticket.createdAt)}</span>
          </div>
          <p class="mt-0.5 truncate text-[12.5px] font-bold text-navy-900">${ticket.computer} <span class="font-normal text-slate-400">·</span> ${ticket.lab}</p>
          <p class="truncate text-[10.5px] text-slate-500">${LAB.escape(ticket.reporter)}</p>
        </div>
      </div>
      <div class="flex items-center justify-between gap-2 md:block">
        <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Prioritas</span>
        <span>${LAB.priorityBadge(ticket.priority)}</span>
      </div>
      <div class="flex items-center justify-between gap-2 md:block">
        <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Status</span>
        <span>${LAB.statusBadge(ticket.status)}</span>
      </div>
      <div class="flex items-center justify-between gap-2 md:block">
        <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">Teknisi</span>
        <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-600">${ticket.technician ? `${LAB.avatar(ticket.technician, 'h-5 w-5 text-[8px]')}<span class="truncate">${LAB.escape(ticket.technician)}</span>` : '<span class="text-slate-400">Belum ditugaskan</span>'}</span>
      </div>
      <div class="flex items-center justify-between gap-2 md:block">
        <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 md:hidden">SLA</span>
        <span>${LAB.slaChip(ticket.sla)}</span>
      </div>
      <div class="hidden justify-end md:flex">
        <span class="grid h-7 w-7 place-items-center rounded-lg text-[13px] text-slate-300 transition group-hover:bg-navy-50 group-hover:text-navy-600" data-icon="chevron-right"></span>
      </div>
    </a>`;
  };

  const emptyState = ({ icon = 'search', title, body, action = '' }) => `
    <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
      <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-[22px] text-slate-400" data-icon="${icon}"></span>
      <h3 class="mt-3 text-[13px] font-bold text-navy-900">${title}</h3>
      <p class="mt-1 max-w-sm text-[11.5px] leading-relaxed text-slate-500">${body}</p>
      ${action ? `<div class="mt-4">${action}</div>` : ''}
    </div>`;

  const miniHistoryRow = (ticket) => `
    <a href="${LAB.withRole(`detail-tiket.html?ticket=${ticket.code}`)}" class="row-link flex items-center gap-3 border-b border-slate-100 px-4 py-3 last:border-0">
      <span class="code-chip shrink-0 text-[10px] font-semibold text-slate-400">${ticket.code}</span>
      <div class="min-w-0 flex-1">
        <p class="truncate text-[11.5px] font-semibold text-navy-900">${ticket.computer} <span class="font-normal text-slate-400">·</span> ${ticket.lab}</p>
        <p class="text-[10px] text-slate-400">${LAB.fmtRelative(ticket.updatedAt)} · ${ticket.comments} komentar</p>
      </div>
      <span class="shrink-0">${LAB.statusBadge(ticket.status)}</span>
    </a>`;

  const nowIso = '2026-12-03T14:15:00+07:00';

  LAB.ui = {
    $,
    $$,
    stats,
    fillCounts,
    isActive,
    STATUS_ORDER,
    PRIORITY_RANK,
    sortByPriority,
    sortByUpdated,
    findTicket,
    activeTicketForPc,
    ticketCard,
    ticketRow,
    emptyState,
    miniHistoryRow,
    nowIso
  };

  LAB.pages = LAB.pages || {};

  const dispatch = () => {
    const page = document.body.dataset.page;
    if (page && LAB.pages[page]) {
      LAB.pages[page]();
    }
    LAB.hydrateIcons();
  };

  document.addEventListener('DOMContentLoaded', dispatch);
})();
