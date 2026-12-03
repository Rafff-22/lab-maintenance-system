/* Formulir laporan kerusakan baru. */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;
  const ui = LAB.ui;

  const slaLabel = {
    kritis: 'Sisa 1 hari kerja',
    tinggi: 'Sisa 2 hari kerja',
    sedang: 'Sisa 3 hari kerja',
    rendah: 'Sisa 5 hari kerja'
  };

  LAB.pages['laporan-baru'] = () => {
    const form = document.getElementById('report-form');
    const formWrap = document.getElementById('report-form-wrap');
    const success = document.getElementById('report-success');
    if (!form || !formWrap || !success) return;

    const labSelect = document.getElementById('report-lab');
    const pcSelect = document.getElementById('report-pc');
    const info = document.getElementById('report-pc-info');
    const description = document.getElementById('report-description');
    const counter = document.getElementById('desc-count');
    const errorBox = document.getElementById('report-error');
    const submit = document.getElementById('report-submit');
    const codeOut = document.getElementById('report-success-code');

    let blockedReason = '';

    const setError = (message) => {
      if (!errorBox) return;
      errorBox.textContent = message;
      errorBox.classList.remove('hidden');
      errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    const clearError = () => errorBox && errorBox.classList.add('hidden');

    const showInfo = (html) => {
      if (info) {
        info.innerHTML = html;
        LAB.hydrateIcons(info);
      }
    };

    const defaultInfo = () => {
      showInfo(`<div class="flex items-start gap-3 text-slate-500">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-100 text-[16px] text-slate-400" data-icon="cpu"></span>
        <div>
          <p class="text-[11.5px] font-bold text-slate-600">Informasi unit</p>
          <p class="mt-0.5 text-[10.5px] leading-relaxed">Pilih lab, lalu pilih PC untuk melihat kondisi dan tiket aktifnya.</p>
        </div>
      </div>`);
    };

    const fillLabs = () => {
      if (!labSelect) return;
      labSelect.innerHTML =
        '<option value="">Pilih ruang lab</option>' +
        D.labs.map((lab) => `<option value="${lab.id}">${lab.name} — ${lab.location}</option>`).join('');
    };

    const fillPcs = (labId) => {
      if (!pcSelect) return;
      const computers = D.computers.filter((computer) => computer.labId === labId);
      pcSelect.innerHTML =
        '<option value="">Pilih unit PC</option>' +
        computers
          .map((computer) => {
            const suffix = computer.condition === 'rusak_permanen' ? ' — Rusak Permanen' : computer.status === 'rusak' ? ' — Bermasalah' : '';
            return `<option value="${computer.code}">${computer.code}${suffix}</option>`;
          })
          .join('');
      pcSelect.disabled = !labId;
      pcSelect.classList.toggle('bg-slate-50', !labId);
    };

    const evaluatePc = () => {
      blockedReason = '';
      if (!submit) return;
      submit.disabled = false;
      submit.classList.remove('opacity-50', 'cursor-not-allowed');

      const code = pcSelect ? pcSelect.value : '';
      if (!code) {
        defaultInfo();
        return;
      }

      const computer = D.computers.find((item) => item.code === code);
      if (!computer) return;

      const active = ui.activeTicketForPc(code);
      const permanent = computer.condition === 'rusak_permanen';

      if (permanent) {
        blockedReason = 'PC ini berstatus Rusak Permanen dan tidak dapat dilaporkan sampai kondisinya dikembalikan oleh Kepala Lab.';
        showInfo(`<div class="rounded-lg border border-red-200 bg-red-50 p-3">
          <div class="flex items-start gap-2.5">
            <span class="mt-0.5 text-[16px] text-[#DC2626]" data-icon="alert-triangle"></span>
            <div>
              <p class="text-[11.5px] font-bold text-[#991B1B]">Aset tidak dapat dilaporkan</p>
              <p class="mt-1 text-[10.5px] leading-relaxed text-red-800/80">${blockedReason}</p>
              <a href="${LAB.withRole('master-lab-pc.html')}" class="mt-2 inline-flex items-center gap-1 text-[10.5px] font-bold text-[#B91C1C] hover:underline">Lihat master aset →</a>
            </div>
          </div>
        </div>`);
        submit.disabled = true;
        submit.classList.add('opacity-50', 'cursor-not-allowed');
        return;
      }

      if (active) {
        blockedReason = 'Aset ini sudah dalam antrean Teknisi.';
        showInfo(`<div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
          <div class="flex items-start gap-2.5">
            <span class="mt-0.5 text-[16px] text-amber-600" data-icon="alert-triangle"></span>
            <div>
              <p class="text-[11.5px] font-bold text-amber-800">Aset ini sudah dalam antrean Teknisi</p>
              <p class="mt-1 text-[10.5px] leading-relaxed text-amber-800/80">${code} memiliki tiket aktif <b>${active.code}</b> berstatus ${LAB.statusMeta[active.status].label}. Tambahkan komentar pada tiket tersebut agar teknisi mendapat informasi terbaru.</p>
              <a href="${LAB.withRole(`detail-tiket.html?ticket=${active.code}`)}" class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-1.5 text-[10.5px] font-bold text-amber-800 ring-1 ring-inset ring-amber-200 hover:bg-amber-100">Buka tiket ${active.code} <span data-icon="arrow-right" class="text-[11px]"></span></a>
            </div>
          </div>
        </div>`);
        submit.disabled = true;
        submit.classList.add('opacity-50', 'cursor-not-allowed');
        return;
      }

      showInfo(`<div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3">
        <div class="flex items-start gap-2.5">
          <span class="mt-0.5 text-[16px] text-emerald-600" data-icon="check-circle"></span>
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <p class="text-[11.5px] font-bold text-emerald-800">${computer.code} siap dilaporkan</p>
              <span class="rounded-full bg-white px-2 py-0.5 text-[9.5px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">Kondisi normal</span>
            </div>
            <p class="mt-1 text-[10.5px] leading-relaxed text-emerald-900/70">${computer.spec}</p>
            <p class="mt-1 text-[10px] text-emerald-700/60">${computer.lab}</p>
          </div>
        </div>
      </div>`);
    };

    fillLabs();
    defaultInfo();

    if (labSelect) {
      labSelect.addEventListener('change', () => {
        clearError();
        fillPcs(labSelect.value);
        evaluatePc();
      });
    }

    if (pcSelect) {
      pcSelect.addEventListener('change', () => {
        clearError();
        evaluatePc();
      });
    }

    if (description && counter) {
      description.addEventListener('input', () => {
        counter.textContent = `${description.value.length} / 1000`;
      });
    }

    document.querySelectorAll('[data-priority-card]').forEach((card) => {
      card.addEventListener('click', () => {
        document.querySelectorAll('[data-priority-card]').forEach((item) => {
          item.classList.remove('border-navy-500', 'bg-navy-50', 'ring-2', 'ring-navy-100');
          item.classList.add('border-slate-200', 'bg-white');
          const dot = item.querySelector('[data-priority-dot]');
          if (dot) dot.classList.add('opacity-0');
        });
        card.classList.remove('border-slate-200', 'bg-white');
        card.classList.add('border-navy-500', 'bg-navy-50', 'ring-2', 'ring-navy-100');
        const dot = card.querySelector('[data-priority-dot]');
        if (dot) dot.classList.remove('opacity-0');
        const input = card.querySelector('input[type="radio"]');
        if (input) input.checked = true;
      });
    });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      clearError();

      const lab = labSelect ? labSelect.value : '';
      const pc = pcSelect ? pcSelect.value : '';
      const body = description ? description.value.trim() : '';
      const priorityInput = form.querySelector('input[name="priority"]:checked');
      const priority = priorityInput ? priorityInput.value : 'sedang';

      if (!lab || !pc) {
        setError('Pilih lab dan unit PC terlebih dahulu.');
        return;
      }
      if (!body) {
        setError('Form tidak boleh ada yang kosong!');
        if (description) description.focus();
        return;
      }
      if (blockedReason) {
        setError(blockedReason);
        return;
      }

      const computer = D.computers.find((item) => item.code === pc);
      if (!computer) {
        setError('Unit PC tidak ditemukan. Muat ulang halaman lalu coba lagi.');
        return;
      }

      const nextNumber = D.tickets.length + 1;
      const code = `TK-2026-${String(nextNumber).padStart(3, '0')}`;
      D.tickets.unshift({
        id: code,
        code,
        computer: pc,
        lab: computer.lab,
        reporter: LAB.current.name,
        reporterRole: LAB.roleMeta[LAB.role] ? LAB.roleMeta[LAB.role].label : 'Asisten Lab',
        technician: null,
        priority,
        status: 'open',
        description: body,
        createdAt: ui.nowIso,
        updatedAt: ui.nowIso,
        sla: { state: 'safe', label: slaLabel[priority] || 'Sisa 3 hari kerja' },
        lockedBy: null,
        lockedAt: null,
        comments: 0
      });

      if (codeOut) codeOut.textContent = code;
      const detailLink = document.getElementById('report-success-detail');
      if (detailLink) detailLink.href = LAB.withRole(`detail-tiket.html?ticket=${code}`);
      formWrap.classList.add('hidden');
      success.classList.remove('hidden');
      success.scrollIntoView({ behavior: 'smooth', block: 'start' });
      LAB.toast('Laporan berhasil dibuat dan masuk ke antrean teknisi.', 'success');
      LAB.hydrateIcons(success);
    });

    const resetButton = document.getElementById('report-again');
    if (resetButton) {
      resetButton.addEventListener('click', () => {
        form.reset();
        fillPcs('');
        evaluatePc();
        if (counter) counter.textContent = '0 / 1000';
        document.querySelectorAll('[data-priority-card]').forEach((card) => {
          const input = card.querySelector('input[type="radio"]');
          const checked = input && input.value === 'sedang';
          if (input) input.checked = checked;
          card.classList.toggle('border-navy-500', checked);
          card.classList.toggle('bg-navy-50', checked);
          card.classList.toggle('ring-2', checked);
          card.classList.toggle('ring-navy-100', checked);
          card.classList.toggle('border-slate-200', !checked);
          card.classList.toggle('bg-white', !checked);
          const dot = card.querySelector('[data-priority-dot]');
          if (dot) dot.classList.toggle('opacity-0', !checked);
        });
        success.classList.add('hidden');
        formWrap.classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  };
})();
