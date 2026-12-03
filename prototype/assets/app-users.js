/* Manajemen pengguna dan penetapan role (Super Admin). */
(function () {
  const LAB = window.LAB;
  const D = window.LAB_DATA;

  LAB.pages['manajemen-user'] = () => {
    const table = document.getElementById('user-table');
    const pendingList = document.getElementById('pending-list');
    const search = document.getElementById('user-search');
    const roleFilter = document.getElementById('user-role-filter');
    const statusFilter = document.getElementById('user-status-filter');
    const countEl = document.getElementById('user-count');
    const modalName = document.getElementById('user-modal-name');
    const modalEmail = document.getElementById('user-modal-email');
    const form = document.getElementById('user-form');

    let editingId = '';

    const statusBadge = (status) => {
      if (status === 'active') return '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>';
      if (status === 'pending') return '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-inset ring-amber-200"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Menunggu</span>';
      return '<span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500 ring-1 ring-inset ring-slate-200"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Nonaktif</span>';
    };

    const roleChips = (roles) =>
      roles.length
        ? roles.map((role) => LAB.roleChip(role)).join(' ')
        : '<span class="text-[10px] font-semibold text-slate-300">Belum ada role</span>';

    const renderPending = () => {
      if (!pendingList) return;
      const pending = D.users.filter((user) => user.status === 'pending');
      const wrapper = document.getElementById('pending-wrapper');
      if (!pending.length) {
        if (wrapper) wrapper.classList.add('hidden');
        pendingList.innerHTML = '';
        return;
      }
      if (wrapper) wrapper.classList.remove('hidden');
      pendingList.innerHTML = pending
        .map(
          (user) => `<div class="flex flex-col gap-3 border-b border-amber-100 p-4 last:border-0 sm:flex-row sm:items-center">
            <div class="flex min-w-0 flex-1 items-center gap-3">
              ${LAB.avatar(user.name, 'h-9 w-9 text-[11px]')}
              <div class="min-w-0">
                <p class="truncate text-[12px] font-bold text-navy-900">${user.name}</p>
                <p class="truncate text-[10.5px] text-slate-500">${user.email} · ${user.lab}</p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-[10px] font-semibold text-amber-700">Daftar ${LAB.fmtRelative(user.lastLogin || '2026-12-02T09:00:00+07:00')}</span>
              <button type="button" data-manage-user="${user.id}" class="inline-flex items-center gap-1.5 rounded-lg bg-navy-600 px-3 py-1.5 text-[10.5px] font-bold text-white transition hover:bg-navy-700"><span data-icon="user-check" class="text-[12px]"></span> Tetapkan role</button>
            </div>
          </div>`
        )
        .join('');
      LAB.hydrateIcons(pendingList);
    };

    const filteredUsers = () => {
      const q = search ? search.value.trim().toLowerCase() : '';
      const role = roleFilter ? roleFilter.value : 'all';
      const status = statusFilter ? statusFilter.value : 'all';
      return D.users.filter((user) => {
        if (status !== 'all' && user.status !== status) return false;
        if (role === 'none' && user.roles.length) return false;
        if (role !== 'all' && role !== 'none' && !user.roles.includes(role)) return false;
        if (!q) return true;
        return [user.name, user.username, user.email, user.lab].join(' ').toLowerCase().includes(q);
      });
    };

    const renderUsers = () => {
      if (!table) return;
      const rows = filteredUsers();
      if (countEl) countEl.textContent = `${rows.length} pengguna ditampilkan`;
      table.innerHTML = `<div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left">
          <thead>
            <tr class="border-b border-slate-200 bg-slate-50/70 text-[9.5px] uppercase tracking-wider text-slate-400">
              <th class="px-4 py-3 font-bold">Pengguna</th>
              <th class="px-4 py-3 font-bold">Username</th>
              <th class="px-4 py-3 font-bold">Role</th>
              <th class="px-4 py-3 font-bold">Status</th>
              <th class="px-4 py-3 font-bold">Login terakhir</th>
              <th class="px-4 py-3 text-right font-bold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            ${
              rows
                .map(
                  (user) => `<tr class="row-link">
                    <td class="px-4 py-3">
                      <div class="flex items-center gap-2.5">
                        ${LAB.avatar(user.name, 'h-8 w-8 text-[10px]')}
                        <div class="min-w-0">
                          <p class="truncate text-[11.5px] font-bold text-navy-900">${user.name}</p>
                          <p class="truncate text-[10px] text-slate-400">${user.email}</p>
                        </div>
                      </div>
                    </td>
                    <td class="px-4 py-3"><span class="code-chip text-[10px] text-slate-500">${user.username}</span></td>
                    <td class="px-4 py-3"><div class="flex flex-wrap gap-1">${roleChips(user.roles)}</div></td>
                    <td class="px-4 py-3">${statusBadge(user.status)}</td>
                    <td class="px-4 py-3 text-[10.5px] text-slate-500">${user.lastLogin ? LAB.fmtDateTime(user.lastLogin) : '<span class="text-slate-300">Belum pernah</span>'}</td>
                    <td class="px-4 py-3 text-right"><button type="button" data-manage-user="${user.id}" class="inline-flex items-center gap-1 rounded-md border border-slate-200 px-2 py-1 text-[10px] font-semibold text-slate-600 transition hover:border-navy-200 hover:text-navy-700"><span data-icon="sliders" class="text-[11px]"></span> Kelola</button></td>
                  </tr>`
                )
                .join('') ||
              `<tr><td colspan="6" class="px-4 py-10 text-center text-[11px] text-slate-400">Tidak ada pengguna yang cocok dengan filter.</td></tr>`
            }
          </tbody>
        </table>
      </div>`;
      LAB.hydrateIcons(table);
    };

    const openUserModal = (id) => {
      const user = D.users.find((item) => item.id === id);
      if (!user || !form) return;
      editingId = id;
      if (modalName) modalName.textContent = user.name;
      if (modalEmail) modalEmail.textContent = `${user.email} · ${user.lab}`;
      form.querySelectorAll('input[name="roles"]').forEach((input) => {
        input.checked = user.roles.includes(input.value);
      });
      const statusInput = document.getElementById('user-status');
      if (statusInput) statusInput.value = user.status;
      LAB.openModal('user-modal');
    };

    if (search) search.addEventListener('input', renderUsers);
    if (roleFilter) roleFilter.addEventListener('change', renderUsers);
    if (statusFilter) statusFilter.addEventListener('change', renderUsers);

    document.addEventListener('click', (event) => {
      const button = event.target.closest('[data-manage-user]');
      if (button) openUserModal(button.dataset.manageUser);
    });

    if (form) {
      form.addEventListener('submit', (event) => {
        event.preventDefault();
        const user = D.users.find((item) => item.id === editingId);
        if (!user) return;
        const roles = Array.from(form.querySelectorAll('input[name="roles"]:checked')).map((input) => input.value);
        const status = document.getElementById('user-status') ? document.getElementById('user-status').value : user.status;

        if (!roles.length && status === 'active') {
          LAB.toast('Akun aktif harus memiliki minimal satu role.', 'error');
          return;
        }

        user.roles = roles;
        user.status = status;
        LAB.closeModal('user-modal');
        renderPending();
        renderUsers();
        LAB.toast(`Perubahan akun ${user.name} disimpan.`, 'success');
      });
    }

    renderPending();
    renderUsers();

    const requestedUser = new URLSearchParams(window.location.search).get('user');
    if (requestedUser) {
      window.setTimeout(() => openUserModal(requestedUser), 120);
    }
  };
})();
