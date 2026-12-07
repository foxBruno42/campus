<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#310921">
  <title>Ficha de cadastro | Campus SOMOS</title>
  <style>
    :root {
      color-scheme: light;
      --wine: #310921;
      --ink: #381027;
      --muted: #735568;
      --pink: #bf005e;
      --line: #e5c7d8;
      --pale: #fff7fc;
    }
    * { box-sizing: border-box; }
    .brandbar, footer { background: var(--wine); color: white; }
    body > .brandbar {
      padding: 14px clamp(18px, 2.4vw, 42px);
      text-align: right;
      font-size: clamp(1rem, 2vw, 1.5rem);
      font-weight: 750;
    }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: stretch;
      background: radial-gradient(ellipse at 75% 0%, #f7cfe7, transparent 56%), #fdf1f8;
      color: var(--ink);
      font: 1rem/1.45 system-ui, "Segoe UI", sans-serif;
    }
    body > .brandbar,
    body > .brand-footer {
      width: 100%;
      flex: 0 0 auto;
    }
    body > main {
      width: min(100%, 1100px);
      margin: 32px auto;
      flex: 0 0 auto;
    }
    body > .brand-footer {
      margin-top: auto;
    }
    main {
      width: min(100%, 1100px);
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1.95fr);
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 26px;
      overflow: hidden;
      box-shadow: 0 20px 55px #4b17361a;
    }
    main > header {
      background: radial-gradient(ellipse at 95% 75%, #82004a 0%, transparent 65%), var(--wine);
      color: #fff;
      padding: clamp(24px, 4vw, 45px);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    h1 {
      margin: 0;
      font-size: clamp(2.25rem, 4.6vw, 4rem);
      line-height: 1;
      letter-spacing: -.055em;
    }
    main > header p { max-width: 25ch; color: #ffe5f3; margin: 18px 0 0; }
    form { padding: clamp(20px, 4vw, 44px); min-width: 0; }
    .progress {
      display: grid;
      gap: 8px;
      margin-bottom: 18px;
      color: var(--pink);
      font-size: .92rem;
      font-weight: 750;
    }
    progress { width: 100%; height: 8px; accent-color: var(--pink); }
    .progress[hidden], .actions[hidden], #overview-toggle[hidden] { display: none; }
    #overview-toggle {
      margin-bottom: 16px;
      padding: 7px 12px;
      border: 1px solid var(--line);
      background: var(--pale);
      color: var(--pink);
      font-size: .9rem;
    }
    #overview-toggle:hover { background: #fce1f0; }
    .overview fieldset + fieldset {
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid var(--line);
    }
    .hint { margin: 0 0 18px; color: var(--muted); font-size: .9rem; }
    fieldset { min-width: 0; border: 0; padding: 0; margin: 0; }
    h2 { margin: 0 0 12px; font-size: 1.15rem; letter-spacing: -.025em; }
    .grid { display: grid; gap: 13px 16px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .wide { grid-column: 1 / -1; }
    label { display: grid; gap: 5px; font-size: .9rem; font-weight: 650; min-width: 0; }
    input, select {
      min-width: 0;
      width: 100%;
      min-height: 44px;
      padding: 9px 11px;
      border: 1px solid var(--line);
      border-radius: 9px;
      background: var(--pale);
      color: var(--ink);
      font: 1rem system-ui, sans-serif;
    }
    input::placeholder { color: var(--muted); opacity: 1; }
    :focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }
    .actions { display: flex; gap: 10px; margin-top: 22px; }
    .actions [hidden] { display: none; }
    #back { background: #fce1f0; color: var(--ink); flex: 0 1 34%; }
    #back:hover { background: #f6cde4; }
    button {
      flex: 1;
      padding: 12px 16px;
      border: 0;
      border-radius: 10px;
      background: var(--pink);
      color: white;
      font: inherit;
      font-weight: 750;
      cursor: pointer;
    }
    button:hover { background: #99004d; }
    button:disabled { opacity: .65; cursor: default; }
    output { display: block; margin-top: 10px; color: var(--ink); font-size: .95rem; }
    output:empty { margin: 0; }
    noscript { display: block; margin-top: 10px; }
    @media (max-width: 720px) {
      main { grid-template-columns: minmax(0, 1fr); border-radius: 19px; }
      main > header p { max-width: none; margin-top: 10px; }
    }
    @media (max-width: 460px) { .grid { grid-template-columns: minmax(0, 1fr); } }
    .brand-footer { width:100%; flex:0 0 auto; min-height:88px; display:flex; align-items:center; justify-content:center; gap:25px; padding:14px 24px; border-top:1px solid #ffffff25; background:#1c1019; }
    .brand-footer img { display:block; object-fit:contain; }
    .footer-somos { width:88px; height:auto; }
    .footer-emme { width:50px; height:50px; border-radius:50%; }
    .footer-divider { width:1px; height:34px; background:#ffffff30; }
  </style>
</head>
<body>
  <header class="brandbar">CAMPUS SOMOS</header>
  <main>
    <header>
      <h1>Ficha de cadastro</h1>
      <p>Cadastre sua escola para receber informações sobre os eventos do Campus SOMOS.</p>
    </header>
<!-- Preencha data-endpoint com a rota do seu site que recebe o cadastro em JSON. -->
    <form id="cadastro" method="post" data-endpoint="" novalidate>
      <button id="overview-toggle" type="button" hidden>Ver todas as etapas</button>
      <div class="progress" id="progress-panel">
        <span id="step-count">Etapa 1 de 5</span>
        <progress id="step-progress" value="1" max="5" aria-labelledby="step-count"></progress>
      </div>
      <p class="hint">* Campos obrigatórios</p>
      <fieldset aria-labelledby="etapa-1">
        <h2 id="etapa-1" tabindex="-1">Dados da escola</h2>
        <div class="grid">
          <label>Cód. MEC
            <input name="codigo_mec" inputmode="numeric" maxlength="20">
          </label>
          <label>Razão social *
            <input name="razao_social" autocomplete="organization" maxlength="160" required>
          </label>
          <label class="wide">Nome da escola (nome fantasia) *
            <input name="nome_fantasia" maxlength="160" required>
          </label>
          <label>CNPJ *
            <input name="cnpj" autocapitalize="characters" spellcheck="false" maxlength="18" pattern="[0-9A-Za-z]{12}[0-9]{2}|[0-9A-Za-z]{2}\\.[0-9A-Za-z]{3}\\.[0-9A-Za-z]{3}\\/[0-9A-Za-z]{4}-[0-9]{2}" placeholder="00.000.000/0000-00" title="Informe o CNPJ com ou sem pontuação." required>
          </label>
          <label>Telefone *
            <input name="telefone" type="tel" autocomplete="tel" maxlength="25" placeholder="(00) 0000-0000" required>
          </label>
          <label>WhatsApp *
            <input name="whatsapp" type="tel" maxlength="25" placeholder="(00) 00000-0000" required>
          </label>
          <label>E-mail *
            <input name="email" type="email" autocomplete="email" maxlength="254" required>
          </label>
          <label>Site / rede social
            <input name="site_rede_social" maxlength="300" placeholder="Endereço ou @perfil">
          </label>
          <label>UF *
            <select name="estado" autocomplete="address-level1" required>
              <option value="">Selecione a UF</option>
              <option>AC</option>
              <option>AL</option>
              <option>AP</option>
              <option>AM</option>
              <option>BA</option>
              <option>CE</option>
              <option>DF</option>
              <option>ES</option>
              <option>GO</option>
              <option>MA</option>
              <option>MT</option>
              <option>MS</option>
              <option>MG</option>
              <option>PA</option>
              <option>PB</option>
              <option>PR</option>
              <option>PE</option>
              <option>PI</option>
              <option>RJ</option>
              <option>RN</option>
              <option>RS</option>
              <option>RO</option>
              <option>RR</option>
              <option>SC</option>
              <option>SP</option>
              <option>SE</option>
              <option>TO</option>
            </select>
          </label>
          <label>Cidade *
            <input name="cidade" autocomplete="address-level2" maxlength="120" required>
          </label>
        </div>
      </fieldset>
      <fieldset aria-labelledby="etapa-2" hidden>
        <h2 id="etapa-2" tabindex="-1">Responsável pela direção da escola</h2>
        <div class="grid">
          <label class="wide">Nome *
            <input name="diretor_nome" autocomplete="section-direcao name" maxlength="120" required>
          </label>
          <label>Celular *
            <input name="diretor_celular" type="tel" autocomplete="section-direcao tel" maxlength="25" required>
          </label>
          <label>E-mail *
            <input name="diretor_email" type="email" autocomplete="section-direcao email" maxlength="254" required>
          </label>
        </div>
      </fieldset>
      <fieldset aria-labelledby="etapa-3" hidden>
        <h2 id="etapa-3" tabindex="-1">Responsável pela gestão do marketing/portal</h2>
        <div class="grid">
          <label class="wide">Nome do gestor *
            <input name="marketing_nome" autocomplete="section-marketing name" maxlength="120" required>
          </label>
          <label>Celular *
            <input name="marketing_celular" type="tel" autocomplete="section-marketing tel" maxlength="25" required>
          </label>
          <label>E-mail *
            <input name="marketing_email" type="email" autocomplete="section-marketing email" maxlength="254" required>
          </label>
        </div>
      </fieldset>
      <fieldset aria-labelledby="etapa-4" hidden>
        <h2 id="etapa-4" tabindex="-1">Informações adicionais</h2>
        <div class="grid">
          <label>Número de professores
            <input name="numero_professores" type="number" min="0" step="1">
          </label>
          <label>Número de funcionários
            <input name="numero_funcionarios" type="number" min="0" step="1">
          </label>
          <label>Número de alunos
            <input name="numero_alunos" type="number" min="0" step="1">
          </label>
        </div>
      </fieldset>
      <fieldset aria-labelledby="etapa-5" hidden>
        <h2 id="etapa-5" tabindex="-1">Dados de login</h2>
        <div class="grid">
          <label>Usuário (use um e-mail) *
            <input name="usuario" type="email" autocomplete="username" maxlength="254" required>
          </label>
          <label>Senha
            <input name="senha" type="password" autocomplete="new-password">
          </label>
        </div>
      </fieldset>
      <div class="actions">
        <button id="back" type="button" hidden>Voltar</button>
        <button id="next" type="submit" disabled>Avançar</button>
      </div>
      <output role="status"></output>
      <noscript>Ative o JavaScript para preencher a ficha por etapas.</noscript>
    </form>
  </main>
    <footer class="brand-footer">
    <img class="footer-somos" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALgAAABiCAYAAADjlhmOAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAACxMAAAsTAQCanBgAAAaTaVRYdFhNTDpjb20uYWRvYmUueG1wAAAAAAA8P3hwYWNrZXQgYmVnaW49Iu+7vyIgaWQ9Ilc1TTBNcENlaGlIenJlU3pOVGN6a2M5ZCI/PiA8eDp4bXBtZXRhIHhtbG5zOng9ImFkb2JlOm5zOm1ldGEvIiB4OnhtcHRrPSJBZG9iZSBYTVAgQ29yZSA3LjEtYzAwMCA3OS45Y2NjNGRlOTMsIDIwMjIvMDMvMTQtMTQ6MDc6MjIgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0RXZ0PSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VFdmVudCMiIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIgeG1sbnM6ZGM9Imh0dHA6Ly9wdXJsLm9yZy9kYy9lbGVtZW50cy8xLjEvIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCAyMy4zIChNYWNpbnRvc2gpIiB4bXA6Q3JlYXRlRGF0ZT0iMjAyMi0wOS0yN1QxMToxMDozMS0wMzowMCIgeG1wOk1ldGFkYXRhRGF0ZT0iMjAyMi0wOS0yN1QxMToxMDozMS0wMzowMCIgeG1wOk1vZGlmeURhdGU9IjIwMjItMDktMjdUMTE6MTA6MzEtMDM6MDAiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6NGMxZWZjOTItYzFiZC00NjZjLTgyMjEtZGE3ZGE4YzQ4MmY1IiB4bXBNTTpEb2N1bWVudElEPSJhZG9iZTpkb2NpZDpwaG90b3Nob3A6ZGNiMTJmOGItNmNhMy0yMjQ5LWI1NTAtZWQ4MDFjYWZjMDUxIiB4bXBNTTpPcmlnaW5hbERvY3VtZW50SUQ9InhtcC5kaWQ6ZmZjZjYxYzktYzcyNi00ZDg4LTg1ZTQtMzM4NmRkMzkwZjk1IiBwaG90b3Nob3A6Q29sb3JNb2RlPSIzIiBkYzpmb3JtYXQ9ImltYWdlL3BuZyI+IDx4bXBNTTpIaXN0b3J5PiA8cmRmOlNlcT4gPHJkZjpsaSBzdEV2dDphY3Rpb249ImNyZWF0ZWQiIHN0RXZ0Omluc3RhbmNlSUQ9InhtcC5paWQ6ZmZjZjYxYzktYzcyNi00ZDg4LTg1ZTQtMzM4NmRkMzkwZjk1IiBzdEV2dDp3aGVuPSIyMDIyLTA5LTI3VDExOjEwOjMxLTAzOjAwIiBzdEV2dDpzb2Z0d2FyZUFnZW50PSJBZG9iZSBQaG90b3Nob3AgMjMuMyAoTWFjaW50b3NoKSIvPiA8cmRmOmxpIHN0RXZ0OmFjdGlvbj0ic2F2ZWQiIHN0RXZ0Omluc3RhbmNlSUQ9InhtcC5paWQ6NGMxZWZjOTItYzFiZC00NjZjLTgyMjEtZGE3ZGE4YzQ4MmY1IiBzdEV2dDp3aGVuPSIyMDIyLTA5LTI3VDExOjEwOjMxLTAzOjAwIiBzdEV2dDpzb2Z0d2FyZUFnZW50PSJBZG9iZSBQaG90b3Nob3AgMjMuMyAoTWFjaW50b3NoKSIgc3RFdnQ6Y2hhbmdlZD0iLyIvPiA8L3JkZjpTZXE+IDwveG1wTU06SGlzdG9yeT4gPHBob3Rvc2hvcDpEb2N1bWVudEFuY2VzdG9ycz4gPHJkZjpCYWc+IDxyZGY6bGk+MjlBQ0EyNEUzQzdGQjREOUE2ODRDREE4QTYwNkIzNjQ8L3JkZjpsaT4gPHJkZjpsaT54bXAuZGlkOmRjYjdmN2JmLTUwZDctNDc2Yy1hMGI0LWY5ZmRhODI4NmEyNzwvcmRmOmxpPiA8L3JkZjpCYWc+IDwvcGhvdG9zaG9wOkRvY3VtZW50QW5jZXN0b3JzPiA8L3JkZjpEZXNjcmlwdGlvbj4gPC9yZGY6UkRGPiA8L3g6eG1wbWV0YT4gPD94cGFja2V0IGVuZD0iciI/PsszF1AAAAAhdEVYdENyZWF0aW9uIFRpbWUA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" alt="SOMOS Educação">
    <span class="footer-divider" aria-hidden="true"></span>
    <img class="footer-emme" src="data:image/jpeg;base64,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" width="50" height="50" alt="EMME">
  </footer>
  <script>
    const form = document.querySelector('#cadastro');
    const steps = [...form.querySelectorAll('fieldset')];
    const back = document.querySelector('#back');
    const next = document.querySelector('#next');
    const count = document.querySelector('#step-count');
    const progress = document.querySelector('#step-progress');
    const progressPanel = document.querySelector('#progress-panel');
    const overviewToggle = document.querySelector('#overview-toggle');
    const actions = form.querySelector('.actions');
    const status = form.querySelector('output');
    const endpoint = form.dataset.endpoint.trim();
    let current = 0;
    let overview = false;

    function showStep(index, moveFocus = true) {
      current = index;
      steps.forEach((step, position) => { step.hidden = position !== index; });
      count.textContent = `Etapa ${index + 1} de ${steps.length}`;
      progress.value = index + 1;
      back.hidden = index === 0;
      next.textContent = index < steps.length - 1
        ? 'Avançar'
        : endpoint ? 'Enviar cadastro' : 'Validar cadastro';
      status.textContent = '';
      if (moveFocus) steps[index].querySelector('h2').focus();
    }

    function checkStep(index) {
      for (const field of steps[index].querySelectorAll('input, select')) {
        field.setCustomValidity('');
        if (field.required && !field.value.trim()) {
          field.setCustomValidity('Preencha este campo.');
        } else if (field.type === 'tel' && field.value) {
          const digits = field.value.replace(/\D/g, '');
          if (digits.length < 10 || digits.length > 13) {
            field.setCustomValidity('Informe um número de telefone com DDD.');
          }
        }
        if (!field.validity.valid) {
          if (index !== current) showStep(index);
          field.reportValidity();
          return false;
        }
      }
      return true;
    }

    next.disabled = false;
    overviewToggle.hidden = false;
    showStep(0, false);

    overviewToggle.addEventListener('click', () => {
      if (next.disabled) return;
      overview = !overview;
      form.classList.toggle('overview', overview);
      overviewToggle.textContent = overview ? 'Voltar ao passo a passo' : 'Ver todas as etapas';
      progressPanel.hidden = actions.hidden = overview;
      if (overview) {
        steps.forEach(step => { step.hidden = false; });
        status.textContent = '';
      } else {
        showStep(current);
      }
    });

    back.addEventListener('click', () => showStep(current - 1));
    form.addEventListener('input', (event) => {
      event.target.setCustomValidity('');
      status.textContent = '';
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (overview || next.disabled || !checkStep(current)) return;
      if (current < steps.length - 1) {
        showStep(current + 1);
        return;
      }
      if (!steps.every((_, index) => checkStep(index))) return;
      if (!endpoint) {
        status.textContent = 'Ficha validada. Nenhum dado foi enviado.';
        return;
      }

      const data = Object.fromEntries(new FormData(form));
      for (const name of Object.keys(data)) {
        if (name !== 'senha') data[name] = data[name].trim();
      }
      data.cnpj = data.cnpj.replace(/[./-]/g, '').toUpperCase();
      next.disabled = back.disabled = overviewToggle.disabled = true;
      status.textContent = 'Enviando cadastro…';
      try {
        const response = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        if (!response.ok) throw new Error('Falha no envio');
        form.reset();
        showStep(0);
        status.textContent = 'Cadastro enviado.';
      } catch {
        status.textContent = 'Não foi possível enviar o cadastro. Tente novamente.';
      } finally {
        next.disabled = back.disabled = overviewToggle.disabled = false;
      }
    });
  </script>
</body>
</html>
