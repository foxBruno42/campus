<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Acesso Unificado — Campus Somos &amp; Universo EMME+</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.ico') ?>">
	<link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon.ico') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="<?= base_url('assets/css/base.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>" />
</head>
<body>
  <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Alternar tema do card de login">
    <svg id="themeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="4"></circle>
      <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
    </svg>
    <span id="themeLabel">Card Claro</span>
  </button>
  <main class="auth-stage">
    <div class="split-bg" aria-hidden="true">
      <section class="panel-somos">
        <div class="brand-content">
          <div class="brand-pill pill-somos">
            <span class="dot-somos"></span>
            Campus Somos
          </div>
          <div class="brand-logo-wrap">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="64" height="64" rx="18" fill="rgba(248, 67, 145, 0.14)" stroke="#f84391" stroke-width="2" />
              <path d="M18 39L32 21L46 39" stroke="#fffbfd" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
              <circle cx="32" cy="40" r="5" fill="#f84391" />
            </svg>
          </div>
          <h2 class="brand-title">Campus <span class="accent-pink">Somos</span></h2>
          <p class="brand-subtitle">
            Ambiente educacional consolidado para gestão, aprendizagem e conexão escolar.
          </p>
        </div>
      </section>
      <section class="panel-emme">
        <div class="emme-decor">
          <div class="shape shape-square-yellow"></div>
          <div class="shape shape-circle-magenta"></div>
          <div class="shape shape-dot-yellow"></div>
          <div class="shape shape-square-outline"></div>
          <svg class="shape shape-plus-white" width="38" height="38" viewBox="0 0 38 38" fill="currentColor">
            <rect x="14" y="2" width="10" height="34" rx="5" />
            <rect x="2" y="14" width="34" height="10" rx="5" />
          </svg>
        </div>
        <div class="brand-content">
          <div class="brand-pill pill-emme">Universo EMME+</div>
          <div class="brand-logo-wrap">
            <svg width="68" height="68" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="40" cy="40" r="38" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.85)" stroke-width="2.5" />
              <text x="40" y="36" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="18" letter-spacing="1">EM</text>
              <text x="40" y="54" text-anchor="middle" fill="#ffb800" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="18" letter-spacing="1">ME</text>
            </svg>
          </div>
          <h2 class="brand-title">Universo <span class="accent-yellow">EMME+</span></h2>
          <p class="brand-subtitle">
            Ecossistema criativo e estratégico para impulsionar sua escola.
          </p>
          <div class="emme-tags">
            <span>marketing</span>
            <span class="plus">+</span>
            <span>comunicação</span>
            <span class="plus">+</span>
            <span>matrículas</span>
          </div>
        </div>
      </section>
    </div>
    <section class="login-card" id="loginCard" aria-label="Formulário de login unificado Campus Somos e Universo EMME+">
      <div class="mobile-brands">
        <span style="color: #ff8dc0;">Campus Somos</span>
        <span class="divider-x">+</span>
        <span style="color: #c7a6ff;">Universo EMME+</span>
      </div>
      <div class="card-bridge-bar"></div>
      <header class="card-header">
        <h1 class="card-title">Acesso Unificado</h1>
        <p class="card-desc">Entre com suas credenciais para acessar o ecossistema.</p>
      </header>
      <?php $loginError = session()->getFlashdata('error'); ?>
      <div class="login-alert" id="loginAlert" role="alert" <?= $loginError ? '' : 'hidden'; ?>>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span id="loginAlertText"><?= esc($loginError ?? ''); ?></span>
      </div>
      <form id="loginForm" action="<?= base_url('login'); ?>" method="post" novalidate>
        <div class="form-group">
          <label for="email" class="form-label">E-mail</label>
          <div class="input-wrap">
            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="20" height="16" x="2" y="4" rx="2"></rect>
              <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
            </svg>
            <input type="email" id="email" name="email" class="form-input" placeholder="seu.email@escola.com.br" autocomplete="email" required />
          </div>
        </div>
        <div class="form-group">
          <label for="password" class="form-label">Senha</label>
          <div class="input-wrap">
            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <input type="password" id="password" name="password" class="form-input" placeholder="Digite sua senha" autocomplete="current-password" required />
            <button type="button" class="toggle-pwd-btn" id="togglePwdBtn" aria-label="Mostrar senha">
              <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
            </button>
          </div>
        </div>
        <div class="form-row">
          <a href="<?= base_url('login/recuperar-senha'); ?>" class="forgot-link">Esqueci minha senha</a>
        </div>
        <button type="submit" class="submit-btn" id="submitBtn">
          <span class="spinner" aria-hidden="true"></span>
          <span class="btn-text">Entrar</span>
        </button>
      </form>
      <footer class="card-footer">
        <span class="dot-somos" aria-hidden="true"></span>
        <span>Campus Somos</span>
        <span style="opacity: 0.45;">•</span>
        <span>Universo EMME+</span>
        <span class="dot-emme" aria-hidden="true"></span>
      </footer>
    </section>
  </main>
  <div class="toast" id="toast" role="status" aria-live="polite">
    <span id="toastText"></span>
  </div>
  <script src="<?= base_url('assets/js/login.js'); ?>"></script>
</body>
</html>