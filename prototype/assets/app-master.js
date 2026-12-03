/* Master data lab dan unit PC. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;

  LAB.pages['master-lab-pc'] = () => {
    const labGrid = document.getElementById('lab-grid');
    const pcTable = document.getElementById('pc-table');
    const pcLabFilter = document.getElementById('pc-lab-filter');
    const pcConditionFilter = document.getElementById('pc-condition-filter');
    const pcSearch = document.getElementById('pc-search');
    const pcCount = document.getElementById('pc-count');
    const tabLabs = document.getElementById('tab-labs');
    const tabPcs = document.getElementById('tab-pcs');
    const panelLabs = document.getElementById('panel-labs');
    const panelPcs = document.getElementById('panel-pcs');
    const labCount = document.getElementById('lab-count');
    const tabLabsCount = document.getElementById('tab-labs-count');
    const tabPcsCount = document.getElementById('tab-pcs-count');

    let pcMode = 'add';
    let editingCode = '';

    const canSetPermanent = ['kepala_lab', 'super_admin'].includes(LAB.role);

    const conditionBadge = (condition) =>
      condition === 'rusak_permanen'
        ? '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-[#B91C1C] ring-1 ring-inset ring-red-200"><span data-icon="lock" class="text-[10px]"></span> Rusak Permanen</span>'
        : '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Normal</span>';

    const statusBadge = (status) =>
      status === 'rusak'
        ? '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-orange-50 px-2 py-0.5 text-[10px] font-bold text-[#C2410C] ring-1 ring-inset ring-orange-200"><span class="h-1.5 w-1.5 rounded-full bg-[#EA580C]"></span> Bermasalah</span>'
        : '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500 ring-1 ring-inset ring-slate-200"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Normal</span>';

    const fillLabOptions = () => {
      if (pcLabFilter) {
        const current = pcLabFilter.value || 'all';
        pcLabFilter.innerHTML =
          '<option value="all">Semua lab</option>' +
          D.labs.map((lab) => `<option value="${lab.id}">${lab.name}</option>`).join('');
        pcLabFilter.value = D.labs.some((lab) => lab.id === current) ? current : 'all';
      }
      const modalLab = document.getElementById('pc-lab');
      if (modalLab) {
        modalLab.innerHTML =
          '<option value="">Pilih lab</option>' +
          D.labs.map((lab) => `<option value="${lab.id}">${lab.name}</option>`).join('');
      }
    };

    const renderLabs = () => {
      if (!labGrid) return;
      if (labCount) labCount.textContent = `${D.labs.length} ruang lab`;
      if (tabLabsCount) tabLabsCount.textContent = D.labs.length;
      if (tabPcsCount) tabPcsCount.textContent = D.computers.length;

      labGrid.innerHTML = D.labs
        .map((lab) => {
          const computers = D.computers.filter((computer) => computer.labId === lab.id);
          const broken = computers.filter((computer) => computer.status === 'rusak').length;
          const permanent = computers.filter((computer) => computer.condition === 'rusak_permanen').length;
          const percent = Math.round((broken / Math.max(1, computers.length)) * 100);
          const codes = computers.slice(0, 7);
          return `<article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card transition hover:shadow-lift">
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-[19px] text-navy-600 ring-1 ring-inset ring-navy-100" data-icon="building"></span>
                <div>
                  <h3 class="text-[12.5px] font-bold text-navy-900">${lab.name}</h3>
                  <p class="mt-0.5 text-[10px] text-slate-400">${lab.location} · kapasitas ${lab.capacity}</p>
                </div>
              </div>
              <span class="code-chip rounded-md bg-slate-50 px-1.5 py-0.5 text-[9px] font-bold text-slate-500 ring-1 ring-inset ring-slate-200">${computers.length} PC</span>
            </div>
            <div class="mt-4 flex flex-wrap gap-1">
              ${codes.map((computer) => `<span class="code-chip rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[9px] font-semibold ${computer.condition === 'rusak_permanen' ? 'text-[#B91C1C] line-through' : computer.status === 'rusak' ? 'text-[#C2410C]' : 'text-slate-500'}">${computer.code}</span>`).join('')}
              ${computers.length > 7 ? `<span class="px-1 py-0.5 text-[9px] font-semibold text-slate-400">+${computers.length - 7}</span>` : ''}
            </div>
            <div class="mt-4">
              <div class="flex items-center justify-between text-[10.5px]"><span class="text-slate-500">${broken} unit bermasalah</span><span class="font-bold ${permanent ? 'text-[#DC2626]' : 'text-slate-400'}">${permanent} permanen</span></div>
              <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full ${percent > 40 ? 'bg-[#DC2626]' : percent > 20 ? 'bg-[#EA580C]' : 'bg-[#16A34A]'}" style="width:${percent}%"></div></div>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
              <button type="button" data-lab-filter="${lab.id}" class="inline-flex items-center gap-1 text-[10.5px] font-bold text-navy-600 hover:text-navy-800">Lihat unit PC <span data-icon="arrow-right" class="text-[11px]"></span></button>
              <button type="button" data-add-pc-lab="${lab.id}" class="rounded-md border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-500 hover:bg-slate-50">+ PC</button>
            </div>
          </article>`;
        })
        .join('');
      LAB.hydrateIcons(labGrid);
    };

    const filteredComputers = () => {
      const labId = pcLabFilter ? pcLabFilter.value : 'all';
      const condition = pcConditionFilter ? pcConditionFilter.value : 'all';
      const q = pcSearch ? pcSearch.value.trim().toLowerCase() : '';
      return D.computers.filter((computer) => {
        if (labId !== 'all' && computer.labId !== labId) return false;
        if (condition !== 'all' && computer.condition !== condition) return false;
        if (!q) return true;
        return [computer.code, computer.spec, computer.lab].join(' ').toLowerCase().includes(q);
      });
    };

    const renderPcs = () => {
      if (!pcTable) return;
      const rows = filteredComputers();
      if (pcCount) pcCount.textContent = `${rows.length} unit ditampilkan`;
      pcTable.innerHTML = `<div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left">
          <thead>
            <tr class="border-b border-slate-200 bg-slate-50/70 text-[9.5px] uppercase tracking-wider text-slate-400">
              <th class="px-4 py-3 font-bold">Kode</th>
              <th class="px-4 py-3 font-bold">Spesifikasi</th>
              <th class="px-4 py-3 font-bold">Lab</th>
              <th class="px-4 py-3 font-bold">Kondisi</th>
              <th class="px-4 py-3 font-bold">Status</th>
              <th class="px-4 py-3 font-bold">Tiket aktif</th>
              <th class="px-4 py-3 text-right font-bold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            ${
              rows
                .map((computer) => {
                  const active = D.tickets.find((ticket) => ticket.computer === computer.code && LAB.ui.isActive(ticket));
                  return `<tr class="row-link">
                    <td class="px-4 py-3"><span class="code-chip text-[11px] font-bold text-navy-900">${computer.code}</span></td>
                    <td class="max-w-[16rem] px-4 py-3 text-[10.5px] leading-relaxed text-slate-500">${computer.spec}</td>
                    <td class="px-4 py-3 text-[10.5px] font-medium text-slate-600">${computer.lab}</td>
                    <td class="px-4 py-3">${conditionBadge(computer.condition)}</td>
                    <td class="px-4 py-3">${statusBadge(computer.status)}</td>
                    <td class="px-4 py-3">${active ? `<a href="${LAB.withRole(`detail-tiket.html?ticket=${active.code}`)}" class="code-chip text-[10px] font-bold text-navy-600 hover:underline">${active.code}</a>` : '<span class="text-[10px] text-slate-300">—</span>'}</td>
                    <td class="px-4 py-3 text-right"><button type="button" data-edit-pc="${computer.code}" class="inline-flex items-center gap-1 rounded-md border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><span data-icon="edit" class="text-[11px]"></span> Ubah</button></td>
                  </tr>`;
                })
                .join('') ||
              `<tr><td colspan="7" class="px-4 py-10 text-center text-[11px] text-slate-400">Tidak ada unit PC yang cocok dengan filter.</td></tr>`
            }
          </tbody>
        </table>
      </div>`;
      LAB.hydrateIcons(pcTable);
    };

    const setTab = (tab) => {
      const labs = tab === 'labs';
      if (panelLabs) panelLabs.classList.toggle('hidden', !labs);
      if (panelPcs) panelPcs.classList.toggle('hidden', labs);
      if (tabLabs) {
        tabLabs.classList.toggle('bg-white', labs);
        tabLabs.classList.toggle('text-navy-900', labs);
        tabLabs.classList.toggle('shadow-sm', labs);
        tabLabs.classList.toggle('text-slate-500', !labs);
      }
      if (tabPcs) {
        tabPcs.classList.toggle('bg-white', !labs);
        tabPcs.classList.toggle('text-navy-900', !labs);
        tabPcs.classList.toggle('shadow-sm', !labs);
        tabPcs.classList.toggle('text-slate-500', labs);
      }
    };

    const openPcModal = (code = '') => {
      const modal = document.getElementById('pc-modal');
      if (!modal) return;
      const title = document.getElementById('pc-modal-title');
      const codeInput = document.getElementById('pc-code');
      const labInput = document.getElementById('pc-lab');
      const specInput = document.getElementById('pc-spec');
      const conditionInput = document.getElementById('pc-condition');
      const statusInput = document.getElementById('pc-status');
      const hint = document.getElementById('pc-permanent-hint');

      pcMode = code ? 'edit' : 'add';
      editingCode = code;
      const computer = code ? D.computers.find((item) => item.code === code) : null;

      if (title) title.textContent = computer ? `Ubah ${computer.code}` : 'Tambah unit PC';
      if (codeInput) {
        const nextNumber = D.computers.length + 1;
        codeInput.value = computer ? computer.code : `PC-${String(nextNumber).padStart(2, '0')}`;
        codeInput.readOnly = Boolean(computer);
        codeInput.classList.toggle('bg-slate-50', Boolean(computer));
        codeInput.classList.toggle('text-slate-400', Boolean(computer));
      }
      if (labInput) labInput.value = computer ? computer.labId : pcLabFilter && pcLabFilter.value !== 'all' ? pcLabFilter.value : '';
      if (specInput) specInput.value = computer ? computer.spec : 'Intel Core i5-11400 · RAM 16 GB · SSD 512 GB · Monitor 24"';
      if (conditionInput) {
        conditionInput.value = computer ? computer.condition : 'normal';
        conditionInput.disabled = !canSetPermanent;
      }
      if (statusInput) statusInput.value = computer ? computer.status : 'normal';
      if (hint) hint.classList.toggle('hidden', canSetPermanent);
      LAB.openModal('pc-modal');
    };

    fillLabOptions();
    renderLabs();
    renderPcs();

    if (tabLabs) tabLabs.addEventListener('click', () => setTab('labs'));
    if (tabPcs) tabPcs.addEventListener('click', () => setTab('pcs'));

    if (pcLabFilter) pcLabFilter.addEventListener('change', renderPcs);
    if (pcConditionFilter) pcConditionFilter.addEventListener('change', renderPcs);
    if (pcSearch) pcSearch.addEventListener('input', renderPcs);

    document.querySelectorAll('[data-modal-target]').forEach((button) => {
      button.addEventListener('click', () => {
        const target = button.dataset.modalTarget;
        if (target === 'pc-modal') openPcModal('');
        else if (target === 'lab-modal') LAB.openModal('lab-modal');
      });
    });

    if (labGrid) {
      labGrid.addEventListener('click', (event) => {
        const filterButton = event.target.closest('[data-lab-filter]');
        if (filterButton) {
          if (pcLabFilter) pcLabFilter.value = filterButton.dataset.labFilter;
          setTab('pcs');
          renderPcs();
          return;
        }
        const addButton = event.target.closest('[data-add-pc-lab]');
        if (addButton) {
          openPcModal('');
          const labInput = document.getElementById('pc-lab');
          if (labInput) labInput.value = addButton.dataset.addPcLab;
        }
      });
    }

    if (pcTable) {
      pcTable.addEventListener('click', (event) => {
        const editButton = event.target.closest('[data-edit-pc]');
        if (editButton) openPcModal(editButton.dataset.editPc);
      });
    }

    const pcForm = document.getElementById('pc-form');
    if (pcForm) {
      pcForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const code = (document.getElementById('pc-code') ? document.getElementById('pc-code').value : '').trim().toUpperCase();
        const labId = document.getElementById('pc-lab') ? document.getElementById('pc-lab').value : '';
        const spec = (document.getElementById('pc-spec') ? document.getElementById('pc-spec').value : '').trim();
        const condition = document.getElementById('pc-condition') ? document.getElementById('pc-condition').value : 'normal';
        const status = document.getElementById('pc-status') ? document.getElementById('pc-status').value : 'normal';
        const lab = D.labs.find((item) => item.id === labId);

        if (!/^PC-\d{2,3}$/.test(code)) {
          LAB.toast('Kode PC harus berformat PC-01 sampai PC-999.', 'error');
          return;
        }
        if (!lab) {
          LAB.toast('Pilih ruang lab terlebih dahulu.', 'error');
          return;
        }
        if (!spec) {
          LAB.toast('Spesifikasi PC wajib diisi.', 'error');
          return;
        }
        if (pcMode === 'add' && D.computers.some((item) => item.code === code)) {
          LAB.toast(`Kode ${code} sudah dipakai. Kode PC harus unik.`, 'error');
          return;
        }

        if (pcMode === 'edit') {
          const computer = D.computers.find((item) => item.code === editingCode);
          if (computer) {
            computer.labId = lab.id;
            computer.lab = lab.name;
            computer.spec = spec;
            computer.condition = condition;
            computer.status = condition === 'rusak_permanen' ? 'rusak' : status;
          }
          LAB.toast(`${editingCode} berhasil diperbarui.`, 'success');
        } else {
          D.computers.push({
            id: code,
            code,
            labId: lab.id,
            lab: lab.name,
            spec,
            condition,
            status: condition === 'rusak_permanen' ? 'rusak' : status
          });
          LAB.toast(`${code} berhasil ditambahkan ke ${lab.name}.`, 'success');
        }

        LAB.closeModal('pc-modal');
        renderLabs();
        renderPcs();
      });
    }

    const labForm = document.getElementById('lab-form');
    if (labForm) {
      labForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const name = (document.getElementById('lab-name') ? document.getElementById('lab-name').value : '').trim();
        const location = (document.getElementById('lab-location') ? document.getElementById('lab-location').value : '').trim();
        const capacity = Number(document.getElementById('lab-capacity') ? document.getElementById('lab-capacity').value : 0);
        if (!name || !location || !capacity) {
          LAB.toast('Nama, lokasi, dan kapasitas lab wajib diisi.', 'error');
          return;
        }
        D.labs.push({
          id: `lab-${D.labs.length + 1}`,
          name,
          location,
          capacity,
          pcStart: 0,
          pcEnd: 0
        });
        LAB.closeModal('lab-modal');
        labForm.reset();
        fillLabOptions();
        renderLabs();
        renderPcs();
        LAB.toast(`Ruang ${name} berhasil ditambahkan.`, 'success');
      });
    }
  };
})();
