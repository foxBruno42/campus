<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#2b0c22">
  <meta name="description" content="Assista aos vídeos e acompanhe os encontros do Campus SOMOS no Sala-Reuniões.">
  <title>Sala de Reuniões | Campus SOMOS</title>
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
      overflow: hidden; border-radius: 24px; padding: 1.75rem 6rem; color: white;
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
    .hero { min-height: 250px; }
    .video-layout {
      display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(245px, 1fr);
      gap: 18px; align-items: start; margin-top: 16px;
    }
    .watch, .queue {
      background: var(--paper); border: 1px solid var(--line); border-radius: 17px;
      box-shadow: 0 8px 25px #4d123b0a; overflow: hidden;
    }
    .stage {
      position: relative; isolation: isolate; aspect-ratio: 16 / 9; display: grid; place-items: center;
      overflow: hidden; color: #fff; background: radial-gradient(ellipse at 80% 95%, #8a2054, transparent 64%), #2b0c22;
    }
    .stage::before {
      content: ""; position: absolute; z-index: -1; width: 73%; aspect-ratio: 1;
      border: 1px solid #fbb1d649; border-radius: 50%; box-shadow: 0 0 0 23px #fbb1d61c, 0 0 0 53px #fbb1d60e;
    }
    .stage iframe { display: block; width: 100%; height: 100%; position: absolute; inset: 0; border: 0; }
    .play {
      display: grid; justify-items: center; gap: 11px; background: transparent; border: 0;
      color: #fff; font: 750 .92rem/1.35 system-ui, sans-serif; cursor: pointer; padding: 14px;
    }
    
/* Player de vídeo */
.stage {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #101820;
    color: #fff;
}

.thumbnail-play {
    position: relative;
    display: block;
    width: 100%;
    height: 100%;
    padding: 0;
    border: 0;
    cursor: pointer;
    background: transparent;
}

.thumbnail-play img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, .12);
    transition: background .25s ease;
}

.thumbnail-overlay svg {
    width: 68px;
    height: 68px;
    padding: 20px;
    color: #fff;
    background: #ee3780;
    border-radius: 50%;
    transition: transform .25s ease;
}

.thumbnail-play:hover .thumbnail-overlay {
    background: rgba(0, 0, 0, .3);
}

.thumbnail-play:hover .thumbnail-overlay svg {
    transform: scale(1.1);
}

.stage iframe {
    position: absolute;
    inset: 0;
    display: block;
    width: 100%;
    height: 100%;
    border: 0;
}

.thumbnail-play:focus-visible,
.stage iframe:focus-visible {
    outline-color: #fdb2d7;
    outline-offset: -4px;
}

    .play span:first-child {
      display: grid; place-items: center; width: 62px; height: 62px; border-radius: 50%;
      padding-left: 3px; color: #fff; background: #b21361; border: 1px solid #fbb1d680;
    }
    .play:hover span:first-child { background: #cf287b; }
    .play:focus-visible, .stage iframe:focus-visible { outline-color: #fdb2d7; outline-offset: -4px; }
    .watch-info { padding: 17px 20px 20px; }
    .watch-info h3 { font-size: clamp(1.1rem, 2vw, 1.42rem); line-height: 1.22; letter-spacing: -.032em; }
    .youtube { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; color: var(--pink); font-size: .87rem; font-weight: 750; text-underline-offset: 3px; }
    .queue { padding: 15px; }
    .queue h3 { margin: 2px 4px 10px; font-size: 1.04rem; }
    .queue ul { display: grid; gap: 7px; list-style: none; margin: 0; padding: 0; }
    .episode {
      display: flex; align-items: center; min-height: 58px; gap: 10px; padding: 8px;
      text-decoration: none; color: var(--ink); font-size: .89rem; font-weight: 700;
      border: 1px solid transparent; border-radius: 10px;
    }
    .episode:hover, .episode[aria-current="true"] { border-color: var(--line); background: #faeaf4; }
    .episode-icon {
      display: grid; place-items: center; flex: none; width: 36px; height: 36px;
      padding-left: 2px; border-radius: 9px; color: var(--pink); background: #f5d9e9;
    }
    .episode-icon svg { width: 17px; height: 17px; }
    .agenda-note {
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
      margin-top: 20px; padding: 17px 20px; border: 1px solid var(--line); border-radius: 15px; background: #fbf1f7;
    }
    .agenda-note h3 { font-size: 1.05rem; }
    .agenda-note p { color: var(--muted); margin-top: 3px; font-size: .91rem; }
    .agenda-note a { color: var(--pink); font-size: .9rem; font-weight: 750; text-underline-offset: 3px; }
    @media (max-width: 780px) { .video-layout { grid-template-columns: 1fr; } }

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
    }


.latest-lives {
    margin-top: clamp(35px, 5vw, 65px);
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 20px;
}

.eyebrow {
    display: block;
    margin-bottom: 7px;
    color: var(--pink);
    font-size: .72rem;
    font-weight: 850;
    letter-spacing: .12em;
}

.section-heading p {
    margin-top: 7px;
    color: var(--muted);
    font-size: .92rem;
}

.carousel-controls {
    display: flex;
    gap: 8px;
    flex: none;
}

.carousel-controls button {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border: 1px solid var(--line);
    border-radius: 50%;
    background: var(--paper);
    color: var(--pink);
    font-size: 1.2rem;
    cursor: pointer;
    transition: .2s ease;
}

.carousel-controls button:hover {
    color: white;
    background: var(--pink);
    border-color: var(--pink);
}

.lives-track {
    display: grid;
    grid-auto-columns: calc((100% - 36px) / 3);
    grid-auto-flow: column;
    gap: 18px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    scrollbar-width: none;
    padding-bottom: 8px;
}

.lives-track::-webkit-scrollbar {
    display: none;
}

.live-card {
    min-width: 0;
    overflow: hidden;
    scroll-snap-align: start;
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 15px;
    text-decoration: none;
    box-shadow: 0 8px 25px #4d123b0a;
    transition: transform .25s ease, box-shadow .25s ease;
}

.live-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px #4d123b15;
}

.live-cover {
    position: relative;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #2b0c22;
}

.live-cover img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
}

.live-card:hover .live-cover img {
    transform: scale(1.04);
}

.live-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 5px 9px;
    border-radius: 5px;
    background: var(--pink);
    color: white;
    font-size: .68rem;
    font-weight: 850;
    letter-spacing: .07em;
}

.live-play {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    color: white;
    font-size: 23px;
    text-shadow: 0 2px 8px #0008;
    opacity: .9;
    transition: transform .2s ease;
}

.live-card:hover .live-play {
    transform: scale(1.2);
}

.live-info {
    padding: 15px 16px 17px;
}

.live-info h3 {
    font-size: 1rem;
    line-height: 1.35;
    letter-spacing: -.02em;
    color: var(--ink);
}

.live-info > span {
    display: inline-block;
    margin-top: 10px;
    color: var(--pink);
    font-size: .82rem;
    font-weight: 750;
}

@media (max-width: 950px) {
    .lives-track {
        grid-auto-columns: calc((100% - 18px) / 2);
    }
}

@media (max-width: 520px) {
    .lives-track {
        grid-auto-columns: 85%;
    }

    .section-heading {
        align-items: center;
    }
}

  </style>
</head>
<body>
  <a class="skip" href="#emme-tube">Ir para o conteúdo</a>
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
            <li><a class="nav-link" href="<?= base_url('sala-reunioes') ?>" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/></svg>Sala de Reuniões</a></li>
            <li><a class="nav-link" href="https://emmemais.com.br/" target="_blank"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 6v15M3 4h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5v15h-5a4 4 0 0 0-4 2 4 4 0 0 0-4-2H3z"/></svg>Biblioteca de Conteúdos</a></li>
            <li><a class="nav-link" href="<?= base_url('laboratorio-solucoes') ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2h6m-5 0v7l-6 9a2 2 0 0 0 1.7 3h12.6a2 2 0 0 0 1.7-3l-6-9V2M7 16h10"/></svg>Laboratório de Soluções</a></li>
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
          <li aria-current="page">Sala de Reuniões</li>
        </ol>
      </nav>
      <main id="sala-reunioes">
        <header class="hero">
          <h1>Sala de <br><span>REUNIÕES</span></h1>
          <p>Vídeos, lives e encontros sobre marketing educacional, matrículas e gestão escolar.</p>
        </header>
        <section class="solutions" aria-labelledby="videos-title">
          <h2 id="videos-title">Pílulas de Assessoria</h2>
          <div class="video-layout">
            <article class="watch" aria-labelledby="watch-title">
                <div class="stage" id="stage" hidden>
                    <button class="thumbnail-play" id="play" type="button" aria-label="Reproduzir vídeo">
                        <img id="video-thumbnail" src="" alt="">
                        <span class="thumbnail-overlay">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m8 4 13 8-13 8z"/>
                            </svg>
                        </span>
                    </button>
                </div>
              <div class="watch-info">
                <h3 id="watch-title" aria-live="polite">Como organizar o atendimento para conquistar novos alunos</h3>
                <a class="youtube" id="watch-link" href="https://www.youtube.com/watch?v=f6iWXGWp8Lw" target="_blank" rel="noopener noreferrer">Assistir no YouTube <span aria-hidden="true">↗</span></a>
              </div>
            </article>
            <nav class="queue" aria-labelledby="queue-title">
              <h3 id="queue-title">Vídeos da série</h3>
              <ul>
                <li>
                    <a class="episode" href="https://www.youtube.com/watch?v=No34VHW0lXc" target="_blank" rel="noopener noreferrer">
                        <span class="episode-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="m8 4 13 8-13 8z"/>
                            </svg>
                        </span>
                        <span class="episode-title">Como tornar o cotidiano da escola um argumento de venda?</span>
                    </a>
                </li>
                <li>
                    <a class="episode" href="https://www.youtube.com/watch?v=f6iWXGWp8Lw" target="_blank" rel="noopener noreferrer">
                        <span class="episode-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="m8 4 13 8-13 8z"/>
                            </svg>
                        </span>
                        <span class="episode-title">Como organizar o atendimento para conquistar novos alunos</span>
                    </a>
                </li>
                <li>
                    <a class="episode" href="https://www.youtube.com/watch?v=kUeXQt3OqI4" target="_blank" rel="noopener noreferrer">
                        <span class="episode-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="m8 4 13 8-13 8z"/>
                            </svg>
                        </span>
                        <span class="episode-title">5 fundamentos para um projeto de marketing educacional</span>
                    </a>
                </li>
            </ul>
            </nav>
          </div>
        </section>
        <section class="latest-lives" aria-labelledby="lives-title">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">CONTEÚDOS EXCLUSIVOS</span>
                    <h2 id="lives-title">Últimas lives</h2>
                    <p>Reveja nossos encontros e conversas sobre educação e gestão escolar.</p>
                </div>

                <div class="carousel-controls">
                    <button type="button" id="lives-prev" aria-label="Lives anteriores">
                        &#8592;
                    </button>
                    <button type="button" id="lives-next" aria-label="Próximas lives">
                        &#8594;
                    </button>
                </div>
            </div>
            <div class="lives-track" id="lives-track">
                <a class="live-card" href="https://www.youtube.com/watch?v=-1GWjpK-AZ8"
                target="_blank" rel="noopener noreferrer">
                    <div class="live-cover">
                        <img src="https://img.youtube.com/vi/-1GWjpK-AZ8/maxresdefault.jpg"
                            alt="Capa da live" loading="lazy">
                        <span class="live-badge">LIVE</span>
                        <span class="live-play">&#9654;</span>
                    </div>
                    <div class="live-info">
                        <h3>Título da primeira live</h3>
                        <span>Assistir no YouTube <b>↗</b></span>
                    </div>
                </a>
                <a class="live-card" href="https://www.youtube.com/watch?v=hC-SNhykXCM"
                target="_blank" rel="noopener noreferrer">
                    <div class="live-cover">
                        <img src="https://img.youtube.com/vi/hC-SNhykXCM/maxresdefault.jpg"
                            alt="Capa da live" loading="lazy">
                        <span class="live-badge">LIVE</span>
                        <span class="live-play">&#9654;</span>
                    </div>
                    <div class="live-info">
                        <h3>Título da segunda live</h3>
                        <span>Assistir no YouTube <b>↗</b></span>
                    </div>
                </a>
                <a class="live-card" href="https://www.youtube.com/watch?v=dLU-q17EgEM"
                target="_blank" rel="noopener noreferrer">
                    <div class="live-cover">
                        <img src="https://img.youtube.com/vi/dLU-q17EgEM/maxresdefault.jpg"
                            alt="Capa da live" loading="lazy">
                        <span class="live-badge">LIVE</span>
                        <span class="live-play">&#9654;</span>
                    </div>
                    <div class="live-info">
                        <h3>Título da terceira live</h3>
                        <span>Assistir no YouTube <b>↗</b></span>
                    </div>
                </a>
                <a class="live-card" href="https://www.youtube.com/watch?v=btL9Wch3ZGs"
                target="_blank" rel="noopener noreferrer">
                    <div class="live-cover">
                        <img src="https://img.youtube.com/vi/btL9Wch3ZGs/maxresdefault.jpg"
                            alt="Capa da live" loading="lazy">
                        <span class="live-badge">LIVE</span>
                        <span class="live-play">&#9654;</span>
                    </div>
                    <div class="live-info">
                        <h3>Título da quarta live</h3>
                        <span>Assistir no YouTube <b>↗</b></span>
                    </div>
                </a>
                <a class="live-card" href="https://www.youtube.com/watch?v=qqv8lJM9XL8"
                target="_blank" rel="noopener noreferrer">
                    <div class="live-cover">
                        <img src="https://img.youtube.com/vi/qqv8lJM9XL8/maxresdefault.jpg"
                            alt="Capa da live" loading="lazy">
                        <span class="live-badge">LIVE</span>
                        <span class="live-play">&#9654;</span>
                    </div>
                    <div class="live-info">
                        <h3>Título da quinta live</h3>
                        <span>Assistir no YouTube <b>↗</b></span>
                    </div>
                </a>
            </div>
        </section>
        <a class="return" href="<?=base_url('campus')?>"><span aria-hidden="true">←</span> Voltar aos Espaços do Campus</a>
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

    const episodes = [...document.querySelectorAll('.episode')];
const stage = document.getElementById('stage');
const play = document.getElementById('play');
const thumbnail = document.getElementById('video-thumbnail');
const watchTitle = document.getElementById('watch-title');
const watchLink = document.getElementById('watch-link');

let selected = episodes[0];

function selectEpisode(episode) {
    selected.removeAttribute('aria-current');

    selected = episode;
    selected.setAttribute('aria-current', 'true');

    const id = new URL(selected.href).searchParams.get('v');

    watchTitle.textContent = selected.querySelector('.episode-title').textContent;
    watchLink.href = selected.href;

    thumbnail.src = `https://img.youtube.com/vi/${id}/maxresdefault.jpg`;
    thumbnail.alt = watchTitle.textContent;

    stage.replaceChildren(play);
}

for (const episode of episodes) {
    episode.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        event.preventDefault();

        selectEpisode(episode);

        play.scrollIntoView({ block: 'nearest' });
        play.focus({ preventScroll: true });
    });
}

play.addEventListener('click', () => {
    const id = new URL(selected.href).searchParams.get('v');

    if (!id || !/^[\w-]{11}$/.test(id)) return;

    const player = document.createElement('iframe');

    player.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1';
    player.title = watchTitle.textContent;
    player.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    player.allowFullscreen = true;

    stage.replaceChildren(player);
});

selectEpisode(selected);
stage.hidden = false;


const livesTrack = document.getElementById('lives-track');

document.getElementById('lives-prev').addEventListener('click', () => {
    livesTrack.scrollBy({
        left: -livesTrack.clientWidth * 0.75,
        behavior: 'smooth'
    });
});

document.getElementById('lives-next').addEventListener('click', () => {
    livesTrack.scrollBy({
        left: livesTrack.clientWidth * 0.75,
        behavior: 'smooth'
    });
});

  </script>
</body>
</html>
