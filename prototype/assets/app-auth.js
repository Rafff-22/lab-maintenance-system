/* Interaksi halaman autentikasi. */
(function () {
  const LAB = window.LAB;

  const bindPasswordToggle = (buttonId, inputId) => {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    if (!button || !input) return;
    button.addEventListener('click', () => {
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.innerHTML = LAB.icon(show ? 'eye-off' : 'eye');
      button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  };

  LAB.pages.login = () => {
    const form = document.getElementById('login-form');
    if (!form) return;
    const email = document.getElementById('login-email');
    const password = document.getElementById('login-password');
    const error = document.getElementById('login-error');

    bindPasswordToggle('toggle-password', 'login-password');

    const forgot = document.getElementById('forgot-password');
    if (forgot) {
      forgot.addEventListener('click', (event) => {
        event.preventDefault();
        LAB.toast('Hubungi Super Admin lab untuk mengatur ulang kata sandi.', 'info');
      });
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (error) error.classList.add('hidden');

      const emailValue = email ? email.value.trim() : '';
      const passwordValue = password ? password.value : '';

      if (!emailValue || !passwordValue) {
        if (error) {
          error.textContent = 'Email dan kata sandi wajib diisi.';
          error.classList.remove('hidden');
        }
        if (!emailValue && email) email.focus();
        else if (password) password.focus();
        return;
      }

      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
        if (error) {
          error.textContent = 'Format email tidak valid.';
          error.classList.remove('hidden');
        }
        if (email) email.focus();
        return;
      }

      window.location.href = 'dashboard-asisten.html';
    });
  };

  LAB.pages.register = () => {
    const form = document.getElementById('register-form');
    if (!form) return;
    const name = document.getElementById('register-name');
    const email = document.getElementById('register-email');
    const password = document.getElementById('register-password');
    const confirm = document.getElementById('register-confirm');
    const terms = document.getElementById('register-terms');
    const error = document.getElementById('register-error');
    const formWrap = document.getElementById('register-form-wrap');
    const success = document.getElementById('register-success');
    const strengthBar = document.getElementById('password-strength-bar');
    const strengthText = document.getElementById('password-strength-text');

    bindPasswordToggle('toggle-register-password', 'register-password');
    bindPasswordToggle('toggle-register-confirm', 'register-confirm');

    const showError = (message, focusEl) => {
      if (error) {
        error.textContent = message;
        error.classList.remove('hidden');
      }
      if (focusEl) focusEl.focus();
    };

    if (password && strengthBar && strengthText) {
      password.addEventListener('input', () => {
        const value = password.value;
        let score = 0;
        if (value.length >= 8) score += 1;
        if (/[A-Z]/.test(value)) score += 1;
        if (/[0-9]/.test(value)) score += 1;
        if (/[^A-Za-z0-9]/.test(value)) score += 1;
        const percent = [0, 25, 50, 75, 100][score];
        const labels = ['Belum diisi', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];
        const colors = ['bg-slate-200', 'bg-[#DC2626]', 'bg-[#EA580C]', 'bg-[#16A34A]', 'bg-[#16A34A]'];
        strengthBar.style.width = `${percent}%`;
        strengthBar.className = `h-full rounded-full transition-all ${colors[score]}`;
        strengthText.textContent = value ? labels[score] : 'Minimal 8 karakter';
      });
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (error) error.classList.add('hidden');

      const nameValue = name ? name.value.trim() : '';
      const emailValue = email ? email.value.trim() : '';
      const passwordValue = password ? password.value : '';
      const confirmValue = confirm ? confirm.value : '';

      if (!nameValue || !emailValue || !passwordValue || !confirmValue) {
        showError('Semua kolom wajib diisi.', !nameValue ? name : !emailValue ? email : !passwordValue ? password : confirm);
        return;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
        showError('Format email tidak valid.', email);
        return;
      }
      if (passwordValue.length < 8) {
        showError('Kata sandi minimal 8 karakter.', password);
        return;
      }
      if (passwordValue !== confirmValue) {
        showError('Konfirmasi kata sandi tidak cocok.', confirm);
        return;
      }
      if (terms && !terms.checked) {
        showError('Centang persetujuan agar pendaftaran dapat diproses.', terms);
        return;
      }

      if (formWrap) formWrap.classList.add('hidden');
      if (success) {
        success.classList.remove('hidden');
        success.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
      LAB.toast('Pendaftaran diterima. Akun menunggu persetujuan Super Admin.', 'success');
      LAB.hydrateIcons(success);
    });
  };
})();
