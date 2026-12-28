(function () {
  const loginCard = document.getElementById('loginCard');
  const themeToggleBtn = document.getElementById('themeToggleBtn');
  const themeLabel = document.getElementById('themeLabel');
  const themeIcon = document.getElementById('themeIcon');

  const passwordInput = document.getElementById('password');
  const togglePwdBtn = document.getElementById('togglePwdBtn');
  const eyeIcon = document.getElementById('eyeIcon');

  const loginForm = document.getElementById('loginForm');
  const emailInput = document.getElementById('email');
  const submitBtn = document.getElementById('submitBtn');
  const btnText = submitBtn.querySelector('.btn-text');

  const loginAlert = document.getElementById('loginAlert');
  const loginAlertText = document.getElementById('loginAlertText');

  function showAlert(message) {
    loginAlertText.textContent = message;
    loginAlert.hidden = false;
    loginAlert.style.animation = 'none';
    loginAlert.offsetHeight; // reinicia a animação de shake
    loginAlert.style.animation = '';
  }

  function clearAlert() {
    loginAlert.hidden = true;
    emailInput.classList.remove('is-invalid');
    passwordInput.classList.remove('is-invalid');
  }

  emailInput.addEventListener('input', clearAlert);
  passwordInput.addEventListener('input', clearAlert);


  themeToggleBtn.addEventListener('click', () => {
    const isLight = loginCard.classList.toggle('light-mode');
    if (isLight) {
      themeLabel.textContent = 'Card Escuro';
      themeIcon.innerHTML = '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>';
    } else {
      themeLabel.textContent = 'Card Claro';
      themeIcon.innerHTML =
        '<circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>';
    }
  });

  togglePwdBtn.addEventListener('click', () => {
    const isHidden = passwordInput.type === 'password';
    passwordInput.type = isHidden ? 'text' : 'password';
    togglePwdBtn.setAttribute('aria-label', isHidden ? 'Ocultar senha' : 'Mostrar senha');
    eyeIcon.innerHTML = isHidden
      ? '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" x2="22" y1="2" y2="22"></line>'
      : '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle>';
  });

  loginForm.addEventListener('submit', (e) => {
    const email = emailInput.value.trim();
    const pwd = passwordInput.value.trim();

    if (!email || !pwd) {
      e.preventDefault();
      showAlert('Preencha seu e-mail e senha para continuar.');
      if (!email) {
        emailInput.classList.add('is-invalid');
        emailInput.focus();
      } else {
        passwordInput.classList.add('is-invalid');
        passwordInput.focus();
      }
      return;
    }

    submitBtn.disabled = true;
    submitBtn.classList.add('loading');
    btnText.textContent = 'Entrando...';
  });
})();
