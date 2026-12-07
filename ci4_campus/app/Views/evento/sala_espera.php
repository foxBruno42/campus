<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#320a25">
  <title>Sala de Espera | Campus SOMOS</title>
  <style>
    :root {
      color-scheme: light;
      --wine: #320a25;
      --ink: #2d0c23;
      --accent: #bf0059;
      --pink: #ff007c;
      --border: #ff5fcc;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: var(--ink);
      font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
    }
    .wrap { width: min(1428px, 86.1%); margin-inline: auto; }
    .brandbar, footer { background: var(--wine); color: white; }
    .brandbar {
      padding: 14px clamp(18px, 2.4vw, 42px);
      text-align: right;
      font-size: clamp(1rem, 2vw, 1.5rem);
      font-weight: 750;
    }
    main { flex: 1; display: flex; flex-direction: column; }
    .hero {
      padding: clamp(30px, 4vw, 36px) 0 clamp(34px, 4vw, 56px);
      color: white;
      background: radial-gradient(ellipse at 65% 58%, #750247, transparent 53%),
        linear-gradient(158deg, #450a30, #29091f);
    }
    .hero p { margin: 0; font-size: clamp(1rem, 2vw, 1.3rem); }
    .registration-actions {
      display: flex;
      margin-top: auto;
      padding-top: 16px;
      justify-content: space-between;
    }
    .registration-status {
      max-width: 100%;
      padding: 10px 16px;
      border: 1px solid #ffa5d7;
      border-radius: 11px;
      background: #fce3f1;
      color: var(--ink);
      font: inherit;
      font-weight: 700;
      text-align: left;
      opacity: 1;
    }
    h1 { margin: 4px 0 6px; font-size: clamp(2rem, 4vw, 2.75rem); }
    h2 { margin: 0; font-size: clamp(1.4rem, 3vw, 2rem); letter-spacing: -.035em; }
    .content {
      flex: 1;
      padding-block: 16px 34px;
      background: radial-gradient(ellipse at center, #fff5fb, #fbe5f2);
    }
    .section-heading {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      flex-wrap: wrap;
      gap: 4px 18px;
      margin-bottom: 16px;
    }
    .note { margin: 0; color: #33222b; font-size: .975rem; }
    .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 36px; }
    .event, .material {
      background: #fffdfe;
      border: 1px solid var(--border);
      border-radius: 20px;
    }
    .event {
      display: flex;
      flex-direction: column;
      padding: 16px clamp(16px, 2vw, 28px) 28px;
    }
    .format, dt, summary, .instructions strong { color: var(--accent); font-weight: 750; }
    .format { margin: 0; font-size: 1.1rem; }
    h3 { margin: 1px 0 0; font-size: clamp(1.25rem, 2.35vw, 1.8rem); letter-spacing: -.035em; }
    dl {
      display: grid;
      grid-template-columns: minmax(95px, 20%) 1fr;
      gap: 3px 10px;
      margin: 12px 0 18px;
    }
    dd { margin: 0; overflow-wrap: anywhere; }
    details { border-top: 1px solid #ffc2e6; padding-top: 10px; }
    summary { cursor: pointer; width: fit-content; }
    .schedule { margin: 2px 0 0; padding-left: 22px; list-style: none; }
    .schedule li + li { margin-top: 2px; }
    .instructions { margin: 14px 0 0; }
    .instructions strong { display: block; }
    .materials { margin-top: 12px; }
    .materials h2 { margin-bottom: 9px; }
    .material {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 9px 15px;
      padding: 11px 18px 11px 24px;
      border-radius: 15px;
    }
    .download {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      border: 0;
      border-radius: 11px;
      padding: 10px 16px;
      color: white;
      background: var(--pink);
      background: linear-gradient(#dc0069, #c80060);
      font: inherit;
      font-weight: 750;
      cursor: pointer;
    }
    .download:hover { background: #a80050; }
    .registration-link { text-decoration: none; }
    .download:disabled { opacity: .72; cursor: wait; }
    .download-icon {
      position: relative;
      width: 19px;
      height: 7px;
      margin-top: 10px;
      border: solid currentColor;
      border-width: 0 2px 2px;
      border-radius: 0 0 3px 3px;
    }
    .download-icon::before, .download-icon::after {
      content: "";
      position: absolute;
      left: 50%;
    }
    .download-icon::before {
      width: 2px; height: 11px; top: -10px;
      transform: translateX(-50%); background: currentColor;
    }
    .download-icon::after {
      width: 8px; height: 8px; top: -5px;
      border: solid currentColor; border-width: 0 2px 2px 0;
      transform: translateX(-50%) rotate(45deg);
    }
    :focus-visible { outline: 3px solid #6a1d83; outline-offset: 4px; }
    .feedback:empty { margin: 0; }
    footer {
      min-height: 74px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 34px;
      padding: 6px 16px;
    }
    .footer-somos { width: 112px; height: auto; }
    .footer-emme { width: 62px; height: 62px; object-fit: cover; border-radius: 50%; }
    .separator { width: 1px; height: 38px; background: #fff; }
    @media (max-width: 760px) {
      .wrap { width: calc(100% - 32px); }
      .grid { grid-template-columns: 1fr; gap: 14px; }
      .materials { margin-top: 24px; }
      .material { padding-inline: 16px; }
    }
    .brand-footer { min-height:88px; display:flex; align-items:center; justify-content:center; gap:25px; padding:14px 24px; border-top:1px solid #ffffff25; background:#1c1019; }
    .brand-footer img { display:block; object-fit:contain; }
    .footer-somos { width:88px; height:auto; }
    .footer-emme { width:50px; height:50px; border-radius:50%; }
    .footer-divider { width:1px; height:34px; background:#ffffff30; }
  </style>
</head>
<body>
  <header class="brandbar">CAMPUS SOMOS</header>
  <main>
    <section class="hero" aria-labelledby="page-title">
      <div class="wrap">
        <p>Convite Aceito</p>
        <h1 id="page-title">Sala de Espera</h1>
        <p>Confira os próximos eventos disponíveis para o seu convite e veja como participar.</p>
      </div>
    </section>
    <div class="content">
      <div class="wrap">
        <section aria-labelledby="event-title">
          <div class="section-heading">
            <h2 id="event-title">Eventos & Materiais</h2>
            <p class="note">Datas e programação</p>
          </div>
          <div class="grid">
            <article class="event">
              <p class="format">Presencial</p>
              <h3>Decola Escola</h3>
              <dl>
                <dt>Data:</dt><dd><time datetime="2027-02-23">23 de fevereiro de 2027</time></dd>
                <dt>Horário:</dt><dd>9h às 11h</dd>
                <dt>Local:</dt><dd>Auditório do Campus SOMOS</dd>
              </dl>
              <details open>
                <summary>Programação</summary>
                <ul class="schedule" role="list">
                  <li>9h · Recepção e abertura</li>
                  <li>9h30 · Oficina de planejamento da jornada escolar</li>
                  <li>10h30 · Próximos passos e perguntas</li>
                </ul>
              </details>
              <p class="instructions"><strong>Como participar</strong>Apresente a confirmação da inscrição na recepção. Chegue com 15 minutos de antecedência.</p>
              <div class="registration-actions">
                <a class="download registration-link" href="Campus-SOMOS-Formulario-de-Interesse.html">Faça sua inscrição</a>
                <button class="download" type="button" data-campaign="decola escola" aria-label="Baixar material de divulgação de Decola Escola">
                    <span class="download-icon" aria-hidden="true"></span>Baixar material
                </button>
            </div>
            </article>
            <article class="event">
              <p class="format">On-line</p>
              <h3>Acelera Matrículas</h3>
              <dl>
                <dt>Data:</dt><dd><time datetime="2027-03-04">4 de março de 2027</time></dd>
                <dt>Horário:</dt><dd>14h às 15h30</dd>
                <dt>Local ou link:</dt><dd>A confirmar</dd>
              </dl>
              <details open>
                <summary>Programação</summary>
                <ul class="schedule" role="list">
                  <li>14h · Abertura e diagnóstico das campanhas</li>
                  <li>14h20 · Estratégias de captação e conversão</li>
                  <li>15h · Perguntas e orientações</li>
                </ul>
              </details>
              <p class="instructions"><strong>Como participar</strong>Use o link da transmissão enviado pela organização no e-mail informado na inscrição.</p>
              <div class="registration-actions">
                <button class="registration-status" type="button" disabled>Aguarde a liberação da inscrição</button>
                <button class="download" type="button" data-campaign="acelera matrículas" aria-label="Baixar material de divulgação de Acelera Matrículas">
                    <span class="download-icon" aria-hidden="true"></span>Baixar material
                </button> 
                </div>
            </article>
          </div>
        </section>
        <section class="materials" aria-labelledby="materials-title">
          <p class="feedback" role="status"></p>
        </section>
      </div>
    </div>
  </main>
  <footer class="brand-footer">
    <img class="footer-somos" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALgAAABiCAYAAADjlhmOAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAACxMAAAsTAQCanBgAAAaTaVRYdFhNTDpjb20uYWRvYmUueG1wAAAAAAA8P3hwYWNrZXQgYmVnaW49Iu+7vyIgaWQ9Ilc1TTBNcENlaGlIenJlU3pOVGN6a2M5ZCI/PiA8eDp4bXBtZXRhIHhtbG5zOng9ImFkb2JlOm5zOm1ldGEvIiB4OnhtcHRrPSJBZG9iZSBYTVAgQ29yZSA3LjEtYzAwMCA3OS45Y2NjNGRlOTMsIDIwMjIvMDMvMTQtMTQ6MDc6MjIgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0RXZ0PSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VFdmVudCMiIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIgeG1sbnM6ZGM9Imh0dHA6Ly9wdXJsLm9yZy9kYy9lbGVtZW50cy8xLjEvIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCAyMy4zIChNYWNpbnRvc2gpIiB4bXA6Q3JlYXRlRGF0ZT0iMjAyMi0wOS0yN1QxMToxMDozMS0wMzowMCIgeG1wOk1ldGFkYXRhRGF0ZT0iMjAyMi0wOS0yN1QxMToxMDozMS0wMzowMCIgeG1wOk1vZGlmeURhdGU9IjIwMjItMDktMjdUMTE6MTA6MzEtMDM6MDAiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6NGMxZWZjOTItYzFiZC00NjZjLTgyMjEtZGE3ZGE4YzQ4MmY1IiB4bXBNTTpEb2N1bWVudElEPSJhZG9iZTpkb2NpZDpwaG90b3Nob3A6ZGNiMTJmOGItNmNhMy0yMjQ5LWI1NTAtZWQ4MDFjYWZjMDUxIiB4bXBNTTpPcmlnaW5hbERvY3VtZW50SUQ9InhtcC5kaWQ6ZmZjZjYxYzktYzcyNi00ZDg4LTg1ZTQtMzM4NmRkMzkwZjk1IiBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIiBkYzpmb3JtYXQ9ImltYWdlL3BuZyI+IDx4bXBNTTpIaXN0b3J5PiA8cmRmOlNlcT4gPHJkZjpsaSBzdEV2dDphY3Rpb249ImNyZWF0ZWQiIHN0RXZ0Omluc3RhbmNlSUQ9InhtcC5paWQ6ZmZjZjYxYzktYzcyNi00ZDg4LTg1ZTQtMzM4NmRkMzkwZjk1IiBzdEV2dDp3aGVuPSIyMDIyLTA5LTI3VDExOjEwOjMxLTAzOjAwIiBzdEV2dDpzb2Z0d2FyZUFnZW50PSJBZG9iZSBQaG90b3Nob3AgMjMuMyAoTWFjaW50b3NoKSIvPiA8cmRmOmxpIHN0RXZ0OmFjdGlvbj0ic2F2ZWQiIHN0RXZ0Omluc3RhbmNlSUQ9InhtcC5paWQ6NGMxZWZjOTItYzFiZC00NjZjLTgyMjEtZGE3ZGE4YzQ4MmY1IiBzdEV2dDp3aGVuPSIyMDIyLTA5LTI3VDExOjEwOjMxLTAzOjAwIiBzdEV2dDpzb2Z0d2FyZUFnZW50PSJBZG9iZSBQaG90b3Nob3AgMjMuMyAoTWFjaW50b3NoKSIgc3RFdnQ6Y2hhbmdlZD0iLyIvPiA8L3JkZjpTZXE+IDwveG1wTU06SGlzdG9yeT4gPHBob3Rvc2hvcDpEb2N1bWVudEFuY2VzdG9ycz4gPHJkZjpCYWc+IDxyZGY6bGk+MjlBQ0EyNEUzQzdGQjREOUE2ODRDREE4QTYwNkIzNjQ8L3JkZjpsaT4gPHJkZjpsaT54bXAuZGlkOmRjYjdmN2JmLTUwZDctNDc2Yy1hMGI0LWY5ZmRhODI4NmEyNzwvcmRmOmxpPiA8L3JkZjpCYWc+IDwvcGhvdG9zaG9wOkRvY3VtZW50QW5jZXN0b3JzPiA8L3JkZjpEZXNjcmlwdGlvbj4gPC9yZGY6UkRGPiA8L3g6eG1wbWV0YT4gPD94cGFja2V0IGVuZD0iciI/PsszF1AAAAAhdEVYdENyZWF0aW9uIFRpbWUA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" alt="SOMOS Educação">
    <span class="footer-divider" aria-hidden="true"></span>
    <img class="footer-emme" src="data:image/jpeg;base64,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" width="50" height="50" alt="EMME">
  </footer>
  <script>
    const campaigns = {
      'decola escola': {
        file: 'Decola-Escola-Campus-SOMOS.png',
        title: ['Decola', 'Escola'],
        copy: ['Planejamento para a jornada escolar', 'e próximos passos para sua equipe.'],
        accent: '#ff9bd6',
        glow: '#b81266'
      },
      'acelera matrículas': {
        file: 'Acelera-Matriculas-Campus-SOMOS.png',
        title: ['Acelera', 'Matrículas'],
        copy: ['Estratégias de campanha, captação', 'e conversão para sua escola.'],
        accent: '#e8b5ff',
        glow: '#772cba'
      }
    };

    async function downloadCampaign(campaign) {
      const somos = document.querySelector('.footer-somos');
      const emme = document.querySelector('.footer-emme');
      await Promise.all([somos.decode(), emme.decode()]);

      const canvas = document.createElement('canvas');
      canvas.width = canvas.height = 1080;
      const ctx = canvas.getContext('2d');
      const gradient = ctx.createLinearGradient(0, 80, 1080, 1040);
      gradient.addColorStop(0, '#300d29');
      gradient.addColorStop(.66, '#441034');
      gradient.addColorStop(1, campaign.glow);
      ctx.fillStyle = gradient;
      ctx.fillRect(0, 0, 1080, 1080);

      ctx.save();
      ctx.translate(920, 310);
      ctx.rotate(-.30);
      ctx.lineWidth = 3;
      ctx.strokeStyle = campaign.accent;
      ctx.globalAlpha = .40;
      for (const radius of [165, 210, 255, 300]) {
        ctx.beginPath();
        ctx.ellipse(0, 0, radius, radius * 1.34, 0, 0, 2 * Math.PI);
        ctx.stroke();
      }
      ctx.restore();

      ctx.fillStyle = campaign.accent;
      ctx.font = '700 39px Arial, sans-serif';
      ctx.fillText('CAMPUS SOMOS', 86, 136);
      ctx.font = '600 24px Arial, sans-serif';
      ctx.fillText('MATERIAL ILUSTRATIVO', 86, 187);
      ctx.fillStyle = '#fff9fc';
      ctx.font = '800 118px Arial, sans-serif';
      campaign.title.forEach((line, index) => ctx.fillText(line, 78, 386 + 125 * index));
      ctx.fillStyle = campaign.accent;
      ctx.fillRect(86, 587, 92, 7);
      ctx.fillStyle = '#fff9fc';
      ctx.font = '400 42px Arial, sans-serif';
      campaign.copy.forEach((line, index) => ctx.fillText(line, 86, 666 + 55 * index));

      ctx.fillStyle = '#270b24';
      ctx.fillRect(0, 881, 1080, 199);
      const somosWidth = 176;
      const somosHeight = somosWidth * somos.naturalHeight / somos.naturalWidth;
      ctx.drawImage(somos, 86, 980 - somosHeight / 2, somosWidth, somosHeight);
      ctx.fillStyle = '#f8ddee';
      ctx.fillRect(302, 944, 2, 72);
      ctx.save();
      ctx.beginPath();
      ctx.arc(389, 980, 47, 0, 2 * Math.PI);
      ctx.clip();
      ctx.drawImage(emme, 341, 932, 96, 96);
      ctx.restore();

      const png = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
      if (!png) throw new Error('Arte indisponível');
      const url = URL.createObjectURL(png);
      const anchor = document.createElement('a');
      anchor.href = url;
      anchor.download = campaign.file;
      document.body.append(anchor);
      anchor.click();
      anchor.remove();
      setTimeout(() => URL.revokeObjectURL(url), 1000);
    }


    const feedback = document.querySelector('.feedback');

    for (const button of document.querySelectorAll('[data-campaign]')) {
      button.addEventListener('click', async () => {
        button.disabled = true;
        feedback.textContent = 'Preparando o material…';
        try {
          await downloadCampaign(campaigns[button.dataset.campaign]);
          feedback.textContent = 'Download iniciado.';
        } catch {
          feedback.textContent = 'Não foi possível preparar o material. Tente novamente.';
        } finally {
          button.disabled = false;
        }
      });
    }
  </script>
</body>
</html>
