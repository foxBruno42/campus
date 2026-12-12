<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#2b0c22">
  <meta name="description" content="Conheça PROFS, Plurall e Red1000 no Laboratório de Soluções do Campus SOMOS.">
  <title>Laboratório de Soluções | Campus SOMOS</title>
  <style>
    :root {
      color-scheme: light;
      --wine: #2b0c22;
      --ink: #321329;
      --muted: #6c4b60;
      --pink: #a90b55;
      --line: #eacbde;
      --paper: #fffafd;
      --canvas: #f8edf4;
    }
    * { box-sizing: border-box; }
    body { margin: 0; background: var(--canvas); color: var(--ink); font: 1rem/1.55 system-ui, "Segoe UI", sans-serif; }
    h1, h2, h3, p, ol { margin: 0; }
    a { color: inherit; }
    [hidden] { display: none !important; }
    :focus-visible { outline: 3px solid #a22267; outline-offset: 4px; }
    .skip { position: fixed; top: 8px; left: 8px; z-index: 3; padding: 8px 14px; background: #fff; transform: translateY(-160%); }
    .skip:focus { transform: none; }
    .shell { display: grid; grid-template-columns: 232px minmax(0, 1fr); min-height: 100vh; }
    .sidebar {
      position: sticky; top: 0; height: 100vh; height: 100dvh; overflow-y: auto;
      display: flex; flex-direction: column; background: var(--wine); color: #ffeaf6; padding: 28px 16px 18px;
    }
    .sidebar-head { display: flex; justify-content: space-between; align-items: center; padding: 2px 10px 28px; }
    .brand { color: #fff; font-weight: 850; font-size: 1.23rem; letter-spacing: -.05em; line-height: 1; text-decoration: none; }
    .menu-toggle { border: 1px solid #ffffff4a; border-radius: 9px; background: transparent; color: white; padding: 6px; line-height: 0; cursor: pointer; }
    .sidebar :focus-visible, .hero :focus-visible { outline-color: #fdb2d7; }
    .sidebar nav, .nav-spaces { display: grid; gap: 5px; }
    .nav-spaces { gap: 3px; margin: 2px 0 5px 11px; padding: 0 0 0 9px; list-style: none; border-left: 1px solid #ffffff35; }
    .nav-link, .login {
      display: flex; align-items: center; gap: 10px; padding: 10px;
      border-radius: 9px; text-decoration: none; font-size: .9rem; font-weight: 650;
    }
    .nav-spaces .nav-link { padding-block: 8px; font-size: .84rem; }
    svg { height: 22px; width: 22px; flex: none; }
    .nav-link svg, .login svg { width: 18px; height: 18px; color: #f599cb; }
    .nav-link:hover, .login:hover { background: #ffffff15; }
    .nav-link[aria-current] { color: #fff; background: #721749; }
    .login { margin-top: auto; border: 1px solid #ffffff29; }
    .topbar { background: var(--paper); border-bottom: 1px solid var(--line); }
    .topbar ol {
      display: flex; align-items: baseline; flex-wrap: wrap; gap: 6px 10px; list-style: none;
      max-width: 1440px; margin: auto; padding: 13px clamp(18px, 3.5vw, 44px);
      color: var(--muted); font-size: .86rem;
    }
    .topbar li + li::before { content: "/"; margin-right: 10px; color: #926680; }
    .topbar a { text-decoration: none; }
    .topbar a:hover { text-decoration: underline; }
    .topbar [aria-current] { color: var(--ink); font-weight: 700; }
    main { max-width: 1440px; margin-inline: auto; padding: clamp(18px, 3.5vw, 44px); }
    .hero {
      position: relative; isolation: isolate; display: grid; align-content: center; min-height: 315px;
      overflow: hidden; border-radius: 24px; padding: clamp(25px, 5.5vw, 70px); color: white;
      background: radial-gradient(ellipse at 95% 65%, #95235c, transparent 58%), linear-gradient(128deg, #300e27, #541235);
    }
    .hero::before, .hero::after {
      content: ""; position: absolute; z-index: -1; pointer-events: none;
      border: 1px solid #ffb4d450; border-radius: 50%; width: 29rem; height: 29rem;
      right: -10rem; bottom: -19rem; box-shadow: 0 0 0 24px #ffb4d419, 0 0 0 52px #ffb4d412;
    }
    .hero::after { right: -17rem; bottom: -16rem; }
    .hero-icon {
      display: grid; place-items: center; width: 46px; height: 46px; margin-bottom: 16px;
      border: 1px solid #ffc7e15c; border-radius: 13px; background: #ffffff18; color: #ffc6e3;
    }
    h1 { font-size: clamp(2.45rem, 5.3vw, 5rem); line-height: .99; letter-spacing: -.067em; font-weight: 850; }
    h1 span { color: #fbb1d6; }
    .hero p { max-width: 49ch; margin-top: 16px; color: #ffe6f3; font-size: clamp(.99rem, 1.5vw, 1.16rem); }
    .solutions { margin-top: clamp(28px, 4.2vw, 54px); }
    h2 { font-size: clamp(1.5rem, 2.5vw, 2.2rem); line-height: 1.15; letter-spacing: -.045em; }
    .grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 235px), 1fr));
      gap: 16px; margin-top: 16px;
    }
    .solution {
      --tone: #a90b55; --tint: #f8ddeb;
      display: flex; flex-direction: column; align-items: start; min-width: 0;
      padding: clamp(19px, 2.4vw, 28px); border: 1px solid var(--line); border-top: 3px solid var(--tone);
      border-radius: 16px; background: var(--paper); box-shadow: 0 8px 25px #4d123b0a;
    }
    .solution:nth-child(2) { --tone: #61328f; --tint: #efe4f9; }
    .solution:nth-child(3) { --tone: #8c2955; --tint: #fbe7ed; }
    .symbol {
      display: grid; place-items: center; width: 44px; height: 44px; margin-bottom: 13px;
      border-radius: 11px; background: var(--tint); color: var(--tone); font-weight: 850; letter-spacing: -.05em;
    }
    h3 { font-size: 1.47rem; letter-spacing: -.04em; line-height: 1.15; }
    .solution p { color: var(--muted); font-size: .93rem; margin-top: 8px; }
    .solution ul { padding-left: 18px; margin: 14px 0 20px; color: var(--ink); font-size: .89rem; }
    .solution li + li { margin-top: 4px; }
    .solution li::marker { color: var(--tone); }
    .solution a {
      display: inline-flex; align-items: center; gap: 7px; margin-top: auto; min-height: 44px;
      padding: 7px 11px; border: 1px solid var(--line); border-radius: 9px;
      color: var(--tone); font-size: .89rem; font-weight: 750; text-decoration: none;
    }
    .solution a:hover { background: var(--tint); border-color: var(--tone); }
    .solution a span { font-size: 1.08rem; }
    .return { display: inline-flex; align-items: center; gap: 7px; color: var(--pink); font-size: .9rem; font-weight: 750; margin-top: 24px; text-decoration: none; }
    .return:hover { text-decoration: underline; }
    @media (max-width: 850px) {
      .shell { grid-template-columns: minmax(0, 1fr); }
      .sidebar { position: static; height: auto; padding: 12px 16px; }
      .sidebar-head { padding: 0; }
      .sidebar nav { margin: 9px 0; grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .nav-group { grid-column: 1 / -1; }
      .nav-spaces { grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); }
      .login { margin-top: 5px; }
    }
    @media (max-width: 520px) {
      .hero { min-height: 0; }
      .grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <a class="skip" href="#laboratorio">Ir para o conteúdo</a>
  <div class="shell">
    <aside class="sidebar">
      <div class="sidebar-head">
        <a class="brand" href="Campus-SOMOS-Painel.html#inicio">CAMPUS SOMOS</a>
        <button class="menu-toggle" type="button" aria-expanded="true" aria-controls="campus-nav" aria-label="Menu principal" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
      </div>
      <nav id="campus-nav" aria-label="Navegação principal">
      <a class="nav-link" href="<?= base_url('campus') ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>Início</a>
      <div class="nav-group">
          <a class="nav-link" href="Campus-SOMOS-Painel.html#espacos"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21h16M7 21V3h10v18m-5-8h2"/></svg>Espaços do Campus</a>
          <ul class="nav-spaces" aria-label="Espaços do Campus">
            <li><a class="nav-link" href="<?= base_url('sala-reunioes') ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/></svg>Sala de Reuniões</a></li>
            <li><a class="nav-link" href="https://emmemais.com.br/" target="_blank"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 6v15M3 4h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5v15h-5a4 4 0 0 0-4 2 4 4 0 0 0-4-2H3z"/></svg>Biblioteca de Conteúdos</a></li>
            <li><a class="nav-link" href="<?= base_url('laboratorio-solucoes') ?>" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2h6m-5 0v7l-6 9a2 2 0 0 0 1.7 3h12.6a2 2 0 0 0 1.7-3l-6-9V2M7 16h10"/></svg>Laboratório de Soluções</a></li>
            <li><a class="nav-link" href="Campus-SOMOS-Painel.html#sala-de-aula"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5zM6 11v5c3 3 9 3 12 0v-5m4-2v7"/></svg>Sala de Formação</a></li>
            <li><a class="nav-link" href="Campus-SOMOS-Painel.html#emme-ia"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l2.5 7.5L22 12l-7.5 2.5L12 22l-2.5-7.5L2 12l7.5-2.5z"/></svg>Assistente mIA</a></li>
            <li><a class="nav-link" href="https://compliance-myth-bruce-dramatically.trycloudflare.com/?layout=celular" target="_blank"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>APP Campus</a></li>
          </ul>
        </div>
        <a class="nav-link" href="Campus-SOMOS-Painel.html#materiais"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 6v15M3 4h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5v15h-5a4 4 0 0 0-4 2 4 4 0 0 0-4-2H3z"/></svg>Materiais e vídeos</a>
        <a class="nav-link" href="Campus-SOMOS-Painel.html#passaporte"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M9 16h6"/></svg>Passaporte SOMOS</a>
      </nav>
      <a class="login" href="Campus-SOMOS-Login.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 4h7v16h-7M4 12h11m-4-4 4 4-4 4"/></svg>Entrar na minha conta</a>
    </aside>
    <div>
      <nav class="topbar" aria-label="Localização no Campus">
        <ol>
          <li><a href="Campus-SOMOS-Painel.html#espacos">Espaços do Campus</a></li>
          <li aria-current="page">Laboratório de Soluções</li>
        </ol>
      </nav>
      <main id="laboratorio">
        <header class="hero">
          <span class="hero-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2h6m-5 0v7l-6 9a2 2 0 0 0 1.7 3h12.6a2 2 0 0 0 1.7-3l-6-9V2M7 16h10"/></svg></span>
          <h1>Laboratório <span>de Soluções</span></h1>
          <p>Conheça na prática as soluções da SOMOS para formar educadores, apoiar as aulas e acompanhar a evolução dos estudantes.</p>
        </header>
        <section class="solutions" aria-labelledby="solucoes-title">
          <h2 id="solucoes-title">Soluções para sua escola</h2>
          <div class="grid">
  <article class="solution">
    <span class="symbol" aria-hidden="true" style="display: inline-flex; width: fit-content; padding: 6px 12px; background: var(--tone);">
      <img src="<?= base_url('assets/images/logo-profs.png') ?>" alt="PROFS" style="height: 26px; width: auto; object-fit: contain; display: block;">
    </span>
    <h3>PROFS</h3>
    <p>Formação continuada para professores e gestores de escolas parceiras.</p>
    <ul>
      <li>Cursos on-line de atualização</li>
      <li>Temas voltados à prática pedagógica</li>
      <li>Certificação nos cursos</li>
    </ul>
    <a href="https://www.somoseducacao.com.br/profs">Conhecer o PROFS <span aria-hidden="true">↗</span></a>
  </article>

  <article class="solution">
    <span class="symbol" aria-hidden="true" style="display: inline-flex; width: fit-content; padding: 6px 12px;">
      <img src="https://www.plurall.net/images/plurall-brand.svg" alt="Plurall" style="height: 24px; width: auto; object-fit: contain; display: block;">
    </span>
    <h3>Plurall</h3>
    <p>Ambiente digital de ensino e aprendizagem para a comunidade escolar.</p>
    <ul>
      <li>Materiais didáticos digitais</li>
      <li>Atividades, exercícios e avaliações</li>
      <li>Relatórios de desempenho</li>
    </ul>
    <a href="https://www.somoseducacao.com.br/plurall">Conhecer o Plurall <span aria-hidden="true">↗</span></a>
  </article>

  <article class="solution">
    <span class="symbol" aria-hidden="true" style="display: inline-flex; width: fit-content; padding: 6px 12px;">
      <img src="<?= base_url('assets/images/red1000-logo-toolbar.png') ?>" alt="Red1000" style="height: 24px; width: auto; object-fit: contain; display: block;">
    </span>
    <h3>Red1000</h3>
    <p>Plataforma de prática e correção de redações, com devolutivas que orientam a reescrita.</p>
    <ul>
      <li>Produções digitadas ou manuscritas</li>
      <li>Comentários e marcações no texto</li>
      <li>Acompanhamento da evolução da escrita</li>
    </ul>
    <a href="https://ajuda.plurall.net/hc/pt-br/articles/35438644389275-O-que-%C3%A9-a-Reda%C3%A7%C3%A3o-Nota-1000">Conhecer a Red1000 <span aria-hidden="true">↗</span></a>
  </article>
</div>
        </section>
        <a class="return" href="Campus-SOMOS-Painel.html#espacos"><span aria-hidden="true">←</span> Voltar aos Espaços do Campus</a>
      </main>
    </div>
  </div>
  <script>
    const menu = document.querySelector('.menu-toggle');
    const nav = document.getElementById('campus-nav');
    const narrow = matchMedia('(max-width: 850px)');

    function setMenu(expanded) {
      nav.hidden = !expanded;
      menu.setAttribute('aria-expanded', String(expanded));
    }

    function updateLayout() {
      menu.hidden = !narrow.matches;
      setMenu(!narrow.matches);
    }

    menu.addEventListener('click', () => setMenu(nav.hidden));
    narrow.addEventListener('change', updateLayout);
    updateLayout();
  </script>
</body>
</html>
