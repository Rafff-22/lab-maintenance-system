/* Pengaturan kebijakan SLA. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;

  LAB.pages['pengaturan-sla'] = () => {
    const rowsEl = document.getElementById('sla-rows');
    const form = document.getElementById('sla-form');
    const reset = document.getElementById('sla-reset');
    if (!rowsEl || !form) return;

    const defaults = D.sla.map((item) => ({ ...item }));

    const renderRows = () => {
      rowsEl.innerHTML = D.sla
        .map((policy) => {
          const meta = LAB.priorityMeta[policy.priority];
          return `<div class="grid gap-4 border-b border-slate-100 p-4 last:border-0 md:grid-cols-[minmax(0,1fr)_7.5rem_8rem_minmax(0,1fr)] md:items-center">
            <div class="flex items-center gap-3">
              <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[10px] font-extrabold text-white ${meta.bar}">${policy.label.slice(0, 1)}</span>
              <div>
                <div class="flex items-center gap-2">${LAB.priorityBadge(policy.priority)}<span class="text-[10px] text-slate-400">prioritas</span></div>
                <p class="mt-1 text-[10px] text-slate-400">Target penyelesaian tiket ${policy.label.toLowerCase()}.</p>
              </div>
            </div>
            <label class="block">
              <span class="mb-1 block text-[9px] font-bold uppercase tracking-wider text-slate-400">Hari kerja</span>
              <div class="relative">
                <input type="number" min="1" max="30" value="${policy.days}" data-sla-days="${policy.priority}" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 pr-12 text-[12px] font-bold text-navy-900 focus:border-navy-300 focus:outline-none">
                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[9.5px] font-semibold text-slate-400">hari</span>
              </div>
            </label>
            <label class="block">
              <span class="mb-1 block text-[9px] font-bold uppercase tracking-wider text-slate-400">Peringatan</span>
              <div class="relative">
                <input type="number" min="1" max="100" value="${policy.warning}" data-sla-warning="${policy.priority}" class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 pr-8 text-[12px] font-bold text-navy-900 focus:border-navy-300 focus:outline-none">
                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[9.5px] font-semibold text-slate-400">%</span>
              </div>
            </label>
            <div>
              <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Contoh target</p>
              <p class="mt-1 text-[10.5px] font-medium leading-relaxed text-slate-500">${policy.example}</p>
            </div>
          </div>`;
        })
        .join('');
      LAB.hydrateIcons(rowsEl);
    };

    const syncData = () => {
      D.sla.forEach((policy) => {
        const daysInput = rowsEl.querySelector(`[data-sla-days="${policy.priority}"]`);
        const warningInput = rowsEl.querySelector(`[data-sla-warning="${policy.priority}"]`);
        if (daysInput) policy.days = Number(daysInput.value);
        if (warningInput) policy.warning = Number(warningInput.value);
      });
    };

    renderRows();

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const errors = [];
      D.sla.forEach((policy) => {
        const daysInput = rowsEl.querySelector(`[data-sla-days="${policy.priority}"]`);
        const warningInput = rowsEl.querySelector(`[data-sla-warning="${policy.priority}"]`);
        const days = Number(daysInput ? daysInput.value : 0);
        const warning = Number(warningInput ? warningInput.value : 0);
        if (!Number.isInteger(days) || days < 1 || days > 30) {
          errors.push(`Target SLA ${policy.label} harus 1–30 hari kerja.`);
        }
        if (!Number.isInteger(warning) || warning < 1 || warning > 100) {
          errors.push(`Ambang peringatan ${policy.label} harus 1–100%.`);
        }
      });

      const start = document.getElementById('work-start');
      const end = document.getElementById('work-end');
      if (start && end && start.value >= end.value) {
        errors.push('Jam selesai kerja harus lebih besar dari jam mulai.');
      }

      if (errors.length) {
        LAB.toast(errors[0], 'error');
        return;
      }

      syncData();
      LAB.toast('Kebijakan SLA berhasil disimpan.', 'success');
    });

    if (reset) {
      reset.addEventListener('click', () => {
        D.sla.forEach((policy, index) => {
          policy.days = defaults[index].days;
          policy.warning = defaults[index].warning;
        });
        renderRows();
        LAB.toast('Perubahan dikembalikan ke nilai terakhir yang tersimpan.', 'info');
      });
    }

    const addHoliday = document.getElementById('add-holiday');
    if (addHoliday) {
      addHoliday.addEventListener('click', () => {
        LAB.toast('Prototipe: form hari libur belum dihubungkan ke backend.', 'info');
      });
    }
  };
})();
