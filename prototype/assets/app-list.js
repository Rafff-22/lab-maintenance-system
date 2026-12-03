/* Daftar tiket dengan filter status, prioritas, lab, dan pencarian. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;
  const ui = LAB.ui;

  LAB.pages['daftar-tiket'] = () => {
    const params = new URLSearchParams(window.location.search);
    const validStatus = ['all', ...ui.STATUS_ORDER];

    const state = {
      status: validStatus.includes(params.get('status')) ? params.get('status') : 'all',
      priority: ['kritis', 'tinggi', 'sedang', 'rendah'].includes(params.get('priority')) ? params.get('priority') : 'all',
      lab: params.get('lab') || 'all',
      q: params.get('q') || '',
      scope: ['mine', 'queue'].includes(params.get('scope')) ? params.get('scope') : 'all'
    };

    const listEl = document.getElementById('ticket-list');
    const tabsEl = document.getElementById('status-tabs');
    const resultEl = document.getElementById('result-count');
    const searchEl = document.getElementById('filter-search');
    const priorityEl = document.getElementById('filter-priority');
    const labEl = document.getElementById('filter-lab');
    const resetEl = document.getElementById('reset-filters');
    const scopeBanner = document.getElementById('scope-banner');
    const scopeText = document.getElementById('scope-banner-text');
    const clearScope = document.getElementById('clear-scope');

    const scopeFiltered = () => {
      if (state.scope === 'mine') {
        return D.tickets.filter((ticket) => ticket.reporter === LAB.current.name);
      }
      if (state.scope === 'queue') {
        return D.tickets.filter(ui.isActive);
      }
      return D.tickets;
    };

    const filtered = () => {
      const q = state.q.trim().toLowerCase();
      return scopeFiltered().filter((ticket) => {
        if (state.status !== 'all' && ticket.status !== state.status) return false;
        if (state.priority !== 'all' && ticket.priority !== state.priority) return false;
        if (state.lab !== 'all' && ticket.labId !== state.lab && ticket.lab !== state.lab) return false;
        if (!q) return true;
        return [ticket.code, ticket.computer, ticket.lab, ticket.reporter, ticket.technician || '', ticket.description]
          .join(' ')
          .toLowerCase()
          .includes(q);
      });
    };

    const syncUrl = () => {
      const next = new URLSearchParams();
      if (state.status !== 'all') next.set('status', state.status);
      if (state.priority !== 'all') next.set('priority', state.priority);
      if (state.lab !== 'all') next.set('lab', state.lab);
      if (state.q.trim()) next.set('q', state.q.trim());
      if (state.scope !== 'all') next.set('scope', state.scope);
      if (LAB.role !== 'kepala_lab') next.set('as', LAB.role);
      const query = next.toString();
      window.history.replaceState(null, '', query ? `?${query}` : window.location.pathname);
    };

    const renderTabs = () => {
      if (!tabsEl) return;
      const base = scopeFiltered();
      const tabs = [
        { key: 'all', label: 'Semua', count: base.length },
        ...ui.STATUS_ORDER.map((status) => ({
          key: status,
          label: LAB.statusMeta[status].label,
          count: base.filter((ticket) => ticket.status === status).length
        }))
      ];
      tabsEl.innerHTML = tabs
        .map((tab) => {
          const active = state.status === tab.key;
          return `<button type="button" data-status-tab="${tab.key}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg px-3 py-1.5 text-[11px] font-bold transition ${active ? 'bg-navy-600 text-white shadow-sm' : 'text-slate-500 hover:bg-white hover:text-navy-700'}">
            ${tab.label}
            <span class="rounded-full px-1.5 py-0.5 text-[9px] font-bold ${active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'}">${tab.count}</span>
          </button>`;
        })
        .join('');
    };

    const renderList = () => {
      if (!listEl) return;
      const rows = filtered();
      if (resultEl) {
        resultEl.textContent = `Menampilkan ${rows.length} dari ${scopeFiltered().length} tiket`;
      }
      listEl.innerHTML =
        rows.map(ui.ticketRow).join('') ||
        ui.emptyState({
          icon: 'search',
          title: 'Tidak ada tiket yang cocok',
          body: 'Coba ubah kata kunci atau filter status, prioritas, dan lab.',
          action:
            '<button type="button" id="empty-reset" class="rounded-lg bg-navy-600 px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-navy-700">Reset filter</button>'
        });
      const emptyReset = document.getElementById('empty-reset');
      if (emptyReset) emptyReset.addEventListener('click', reset);
      LAB.hydrateIcons(listEl);
    };

    const renderScope = () => {
      if (!scopeBanner) return;
      if (state.scope === 'all') {
        scopeBanner.classList.add('hidden');
        return;
      }
      scopeBanner.classList.remove('hidden');
      if (scopeText) {
        scopeText.innerHTML =
          state.scope === 'mine'
            ? `Menampilkan tiket milik <b>${LAB.escape(LAB.current.name)}</b> saja.`
            : 'Menampilkan tiket aktif yang masuk ke <b>antrean teknisi</b>.';
      }
    };

    const renderAll = () => {
      renderTabs();
      renderList();
      renderScope();
      syncUrl();
    };

    const reset = () => {
      state.status = 'all';
      state.priority = 'all';
      state.lab = 'all';
      state.q = '';
      state.scope = 'all';
      if (searchEl) searchEl.value = '';
      if (priorityEl) priorityEl.value = 'all';
      if (labEl) labEl.value = 'all';
      renderAll();
    };

    if (labEl) {
      labEl.innerHTML =
        '<option value="all">Semua lab</option>' +
        D.labs.map((lab) => `<option value="${lab.name}">${lab.name}</option>`).join('');
      labEl.value = state.lab;
    }

    if (priorityEl) {
      priorityEl.innerHTML =
        '<option value="all">Semua prioritas</option>' +
        ['kritis', 'tinggi', 'sedang', 'rendah']
          .map((priority) => `<option value="${priority}">${LAB.priorityMeta[priority].label}</option>`)
          .join('');
      priorityEl.value = state.priority;
    }

    if (searchEl) searchEl.value = state.q;

    if (tabsEl) {
      tabsEl.addEventListener('click', (event) => {
        const button = event.target.closest('[data-status-tab]');
        if (!button) return;
        state.status = button.dataset.statusTab;
        renderAll();
      });
    }

    if (searchEl) {
      searchEl.addEventListener('input', () => {
        state.q = searchEl.value;
        renderList();
        syncUrl();
      });
    }

    if (priorityEl) {
      priorityEl.addEventListener('change', () => {
        state.priority = priorityEl.value;
        renderList();
        syncUrl();
      });
    }

    if (labEl) {
      labEl.addEventListener('change', () => {
        state.lab = labEl.value;
        renderList();
        syncUrl();
      });
    }

    if (resetEl) resetEl.addEventListener('click', reset);

    if (clearScope) {
      clearScope.addEventListener('click', () => {
        state.scope = 'all';
        renderAll();
      });
    }

    renderAll();
  };
})();
