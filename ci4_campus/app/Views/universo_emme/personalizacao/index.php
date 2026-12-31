<?= $this->extend('universo_emme/layout/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/universo_emme/css/personalizacao.css') ?>">

<?php
$temLogoEscola  = ! empty($logoClaro) || ! empty($logoEscuro);
$temLogoSistema = ! empty($logoSisClaro) || ! empty($logoSisEscuro);
?>

<div class="pers-page">
	<!-- TOPBAR -->
	<div class="pers-topbar">
		<div class="pers-topbar-left">
			<a href="<?= base_url('universo-emme/kit/' . (int) ($peca->idConj ?? 0) . '?sis=' . urlencode($sisAtivo ?? '')) ?>" class="pers-back-btn">
				<i class="fa-solid fa-arrow-left"></i> Voltar ao kit
			</a>
			<div class="pers-title-wrap">
				<h1><?= esc($peca->nome ?? 'Personalizar peça') ?></h1>
				<span>Arraste, redimensione e ajuste os elementos diretamente sobre a arte</span>
			</div>
		</div>
		<div class="pers-topbar-actions">
			<button type="button" class="pers-btn is-primary" id="btnAbrirSalvar">
				<i class="fa-solid fa-floppy-disk"></i> Salvar e baixar
			</button>
		</div>
	</div>

	<!-- ÁREA DE TRABALHO -->
	<div class="pers-workspace">
		<div class="pers-stage-card" id="persStage">
			<div class="pers-canvas-wrap">
				<canvas id="persCanvas"></canvas>
			</div>
			<div class="pers-stage-hint">
				<i class="fa-solid fa-circle-info"></i>
				Clique duas vezes em um texto para editar o conteúdo. Use <strong>Delete</strong> para remover o item selecionado.
			</div>
		</div>

		<!-- PAINEL LATERAL -->
		<aside class="pers-panel">
			<div>
				<h2 class="pers-section-title">Adicionar elementos</h2>
				<div class="pers-add-grid">
					<button type="button" class="pers-tool-btn" id="btnAddTexto">
						<i class="fa-solid fa-font"></i> Adicionar texto
					</button>

					<button type="button" class="pers-tool-btn" id="btnAddLogoEscola" <?= $temLogoEscola ? '' : 'disabled' ?>>
						<i class="fa-solid fa-school"></i> Logo da escola
					</button>

					<button type="button" class="pers-tool-btn" id="btnAddLogoSistema" <?= $temLogoSistema ? '' : 'disabled' ?>>
						<i class="fa-solid fa-building-columns"></i> Logo do sistema (<?= esc($sisAtivo ?: 'Sistema') ?>)
					</button>
				</div>

				<?php if (! $temLogoEscola): ?>
					<div class="pers-logo-warning">
						<i class="fa-solid fa-triangle-exclamation"></i>
						Sua escola ainda não possui logo cadastrada. Atualize em <strong>Meus Dados</strong> ou fale com o suporte.
					</div>
				<?php endif; ?>
			</div>

			<!-- PROPRIEDADES DO TEXTO -->
			<div class="pers-props-box" id="propsTexto">
				<h2 class="pers-section-title" style="margin:0;">Propriedades do texto</h2>

				<div class="pers-field">
					<label>Estilo</label>
					<div class="pers-btn-group">
						<button type="button" class="pers-mini-btn" id="btnBold" title="Negrito"><i class="fa-solid fa-bold"></i></button>
						<button type="button" class="pers-mini-btn" id="btnItalic" title="Itálico"><i class="fa-solid fa-italic"></i></button>
						<button type="button" class="pers-mini-btn" id="btnUnderline" title="Sublinhado"><i class="fa-solid fa-underline"></i></button>
					</div>
				</div>

				<div class="pers-field">
					<label>Alinhamento</label>
					<div class="pers-btn-group">
						<button type="button" class="pers-mini-btn btn-align" data-align="left"><i class="fa-solid fa-align-left"></i></button>
						<button type="button" class="pers-mini-btn btn-align" data-align="center"><i class="fa-solid fa-align-center"></i></button>
						<button type="button" class="pers-mini-btn btn-align" data-align="right"><i class="fa-solid fa-align-right"></i></button>
					</div>
				</div>

				<div class="pers-row">
					<div class="pers-field">
						<label>Tamanho (px)</label>
						<input type="number" class="pers-input" id="inputFontSize" min="10" max="300" value="42">
					</div>
					<div class="pers-field">
						<label>Cor do texto</label>
						<div class="pers-color-row">
							<input type="color" id="inputTextColor" value="#ffffff">
						</div>
					</div>
				</div>

				<div class="pers-field">
					<label>Cor de fundo (opcional)</label>
					<div class="pers-color-row">
						<input type="color" id="inputBgColor" value="#000000">
						<button type="button" class="pers-mini-btn" id="btnClearBg">Remover fundo</button>
					</div>
				</div>
			</div>

			<!-- PROPRIEDADES DA LOGO -->
			<div class="pers-props-box" id="propsLogo">
				<h2 class="pers-section-title" style="margin:0;">Versão do logo</h2>
				<div class="pers-btn-group">
					<button type="button" class="pers-mini-btn" id="btnLogoClaro">Fundo claro</button>
					<button type="button" class="pers-mini-btn" id="btnLogoEscuro">Fundo escuro</button>
				</div>
			</div>

			<!-- AÇÕES DO ELEMENTO SELECIONADO -->
			<div class="pers-props-box" id="propsCamada">
				<h2 class="pers-section-title" style="margin:0;">Camada</h2>
				<div class="pers-btn-group">
					<button type="button" class="pers-mini-btn" id="btnBringFront" title="Trazer para frente">
						<i class="fa-solid fa-arrow-up"></i> Frente
					</button>
					<button type="button" class="pers-mini-btn" id="btnSendBack" title="Enviar para trás">
						<i class="fa-solid fa-arrow-down"></i> Trás
					</button>
					<button type="button" class="pers-mini-btn is-danger" id="btnDeleteObj" title="Excluir selecionado">
						<i class="fa-solid fa-trash"></i>
					</button>
				</div>
			</div>
		</aside>
	</div>
</div>

<!-- MODAL SALVAR -->
<div class="pers-modal" id="modalSalvar" aria-hidden="true">
	<div class="pers-modal-box">
		<div class="pers-modal-head">
			<h3>Salvar personalização</h3>
			<button type="button" class="pers-modal-close" id="btnFecharSalvar" aria-label="Fechar">
				<i class="fa-solid fa-xmark"></i>
			</button>
		</div>

		<div class="pers-field" style="margin-bottom:12px;">
			<label for="inputNomePeca">Nome para identificação</label>
			<input type="text" id="inputNomePeca" class="pers-input" placeholder="Ex.: Post Matrículas 2027" maxlength="120">
		</div>

		<div class="pers-field">
			<label for="selectFormato">Formato do arquivo</label>
			<select id="selectFormato" class="pers-select">
				<option value="jpg" selected>JPG (Imagem leve - redes sociais)</option>
				<option value="png">PNG (Alta qualidade)</option>
			</select>
		</div>

		<div id="salvarFeedback" style="font-size:12.5px; margin-top:12px; display:none;"></div>

		<div class="pers-modal-footer">
			<button type="button" class="pers-btn is-ghost" id="btnCancelarSalvar">Cancelar</button>
			<button type="button" class="pers-btn is-primary" id="btnConfirmarSalvar">
				<i class="fa-solid fa-check"></i> Salvar e baixar
			</button>
		</div>
	</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<script>
(function () {
	const idPeca        = <?= json_encode((int) $peca->id) ?>;
	const sisAtivo      = <?= json_encode($sisAtivo ?? '') ?>;
	const urlSalvar     = <?= json_encode(base_url('universo-emme/personalizacao/salvar')) ?>;
	const csrfName      = <?= json_encode(csrf_token()) ?>;
	const csrfHash      = <?= json_encode(csrf_hash()) ?>;
	const urlProxy = <?= json_encode(base_url('universo-emme/personalizacao/proxy-img')) ?>;
	const proxy    = (u) => {
		if (!u) return null;
		const b64 = btoa(unescape(encodeURIComponent(u)))
			.replace(/\+/g, '-')
			.replace(/\//g, '_')
			.replace(/=+$/, '');
		return `${urlProxy}?u=${b64}`;
	};


	const pecaUrl = proxy(<?= json_encode($pecaUrl) ?>);
	const logos = {
		escola: {
			claro:  proxy(<?= json_encode($logoClaro) ?>),
			escuro: proxy(<?= json_encode($logoEscuro) ?>)
		},
		sistema: {
			claro:  proxy(<?= json_encode($logoSisClaro) ?>),
			escuro: proxy(<?= json_encode($logoSisEscuro) ?>)
		}
	};

	const canvas = new fabric.Canvas('persCanvas', { preserveObjectStacking: true });
	const stage  = document.getElementById('persStage');

	let bgNaturalW = 1080;
	let bgNaturalH = 1080;
	let scaleRatio = 1;

	// Carrega imagem de fundo com crossOrigin para permitir exportação do canvas
	fabric.Image.fromURL(pecaUrl, function (img) {
		if (!img) return;
		bgNaturalW = img.width || 1080;
		bgNaturalH = img.height || 1080;

		const maxW = Math.max(320, stage.clientWidth - 48);
		const maxH = Math.max(420, window.innerHeight - 250);
		scaleRatio = Math.min(maxW / bgNaturalW, maxH / bgNaturalH, 1);

		canvas.setWidth(Math.round(bgNaturalW * scaleRatio));
		canvas.setHeight(Math.round(bgNaturalH * scaleRatio));

		img.set({
			originX: 'left',
			originY: 'top',
			scaleX: scaleRatio,
			scaleY: scaleRatio,
			selectable: false,
			evented: false
		});

		canvas.setBackgroundImage(img, canvas.renderAll.bind(canvas));
	}, { crossOrigin: 'anonymous' });

	// Adicionar texto
	document.getElementById('btnAddTexto').addEventListener('click', () => {
		const txt = new fabric.IText('Digite seu texto', {
			left: canvas.getWidth() / 2 - 120,
			top: canvas.getHeight() / 2 - 20,
			fontFamily: 'Manrope, Arial, sans-serif',
			fontSize: 42,
			fill: '#ffffff',
			fontWeight: 'bold',
			textAlign: 'center',
			shadow: new fabric.Shadow({ color: 'rgba(0,0,0,0.45)', blur: 8, offsetX: 0, offsetY: 2 })
		});
		canvas.add(txt).setActiveObject(txt).renderAll();
	});

	// Adicionar logos
	function addLogo(tipo) {
		const url = logos[tipo].claro || logos[tipo].escuro;
		if (!url) return;
		const variante = logos[tipo].claro ? 'claro' : 'escuro';

		fabric.Image.fromURL(url, function (img) {
			if (!img) return;
			const targetW = canvas.getWidth() * 0.28;
			const s = targetW / (img.width || 1);
			img.set({
				left: 30,
				top: canvas.getHeight() - (img.height * s) - 30,
				scaleX: s,
				scaleY: s,
				logoTipo: tipo,
				logoVariante: variante
			});
			canvas.add(img).setActiveObject(img).renderAll();
		}, { crossOrigin: 'anonymous' });
	}

	document.getElementById('btnAddLogoEscola').addEventListener('click', () => addLogo('escola'));
	document.getElementById('btnAddLogoSistema').addEventListener('click', () => addLogo('sistema'));

	// Painéis contextuais
	const propsTexto  = document.getElementById('propsTexto');
	const propsLogo   = document.getElementById('propsLogo');
	const propsCamada = document.getElementById('propsCamada');
	const btnBold     = document.getElementById('btnBold');
	const btnItalic   = document.getElementById('btnItalic');
	const btnUnder    = document.getElementById('btnUnderline');
	const inputSize   = document.getElementById('inputFontSize');
	const inputColor  = document.getElementById('inputTextColor');
	const inputBg     = document.getElementById('inputBgColor');
	const btnLogoC    = document.getElementById('btnLogoClaro');
	const btnLogoE    = document.getElementById('btnLogoEscuro');

	function syncPanels() {
		const obj = canvas.getActiveObject();
		propsTexto.classList.remove('is-open');
		propsLogo.classList.remove('is-open');
		propsCamada.classList.remove('is-open');

		if (!obj) return;
		propsCamada.classList.add('is-open');

		if (obj.type === 'i-text' || obj.type === 'text') {
			propsTexto.classList.add('is-open');
			btnBold.classList.toggle('is-active', obj.fontWeight === 'bold');
			btnItalic.classList.toggle('is-active', obj.fontStyle === 'italic');
			btnUnder.classList.toggle('is-active', Boolean(obj.underline));
			inputSize.value = Math.round(obj.fontSize || 42);
			inputColor.value = obj.fill || '#ffffff';
			if (obj.backgroundColor) inputBg.value = obj.backgroundColor;

			document.querySelectorAll('.btn-align').forEach(b => {
				b.classList.toggle('is-active', b.dataset.align === (obj.textAlign || 'left'));
			});
		} else if (obj.type === 'image' && obj.logoTipo) {
			propsLogo.classList.add('is-open');
			const info = logos[obj.logoTipo];
			btnLogoC.disabled = !info.claro;
			btnLogoE.disabled = !info.escuro;
			btnLogoC.classList.toggle('is-active', obj.logoVariante === 'claro');
			btnLogoE.classList.toggle('is-active', obj.logoVariante === 'escuro');
		}
	}

	canvas.on('selection:created', syncPanels);
	canvas.on('selection:updated', syncPanels);
	canvas.on('selection:cleared', syncPanels);

	// Controles de texto
	btnBold.addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('fontWeight', obj.fontWeight === 'bold' ? 'normal' : 'bold');
		canvas.renderAll(); syncPanels();
	});
	btnItalic.addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('fontStyle', obj.fontStyle === 'italic' ? 'normal' : 'italic');
		canvas.renderAll(); syncPanels();
	});
	btnUnder.addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('underline', !obj.underline);
		canvas.renderAll(); syncPanels();
	});
	document.querySelectorAll('.btn-align').forEach(btn => {
		btn.addEventListener('click', () => {
			const obj = canvas.getActiveObject();
			if (!obj) return;
			obj.set('textAlign', btn.dataset.align);
			canvas.renderAll(); syncPanels();
		});
	});
	inputSize.addEventListener('input', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('fontSize', parseInt(inputSize.value, 10) || 12);
		canvas.renderAll();
	});
	inputColor.addEventListener('input', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('fill', inputColor.value);
		canvas.renderAll();
	});
	inputBg.addEventListener('input', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('backgroundColor', inputBg.value);
		canvas.renderAll();
	});
	document.getElementById('btnClearBg').addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (!obj) return;
		obj.set('backgroundColor', '');
		canvas.renderAll();
	});

	// Trocar variante da logo
	function trocarVarianteLogo(variante) {
		const obj = canvas.getActiveObject();
		if (!obj || !obj.logoTipo) return;
		const novaUrl = logos[obj.logoTipo][variante];
		if (!novaUrl) return;
		obj.setSrc(novaUrl, function () {
			obj.set('logoVariante', variante);
			canvas.renderAll();
			syncPanels();
		}, { crossOrigin: 'anonymous' });
	}
	btnLogoC.addEventListener('click', () => trocarVarianteLogo('claro'));
	btnLogoE.addEventListener('click', () => trocarVarianteLogo('escuro'));

	// Camadas & exclusão
	document.getElementById('btnBringFront').addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (obj) { canvas.bringForward(obj); canvas.renderAll(); }
	});
	document.getElementById('btnSendBack').addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (obj) { canvas.sendBackwards(obj); canvas.renderAll(); }
	});
	document.getElementById('btnDeleteObj').addEventListener('click', () => {
		const obj = canvas.getActiveObject();
		if (obj) { canvas.remove(obj); canvas.discardActiveObject().renderAll(); }
	});
	document.addEventListener('keydown', e => {
		if (e.key === 'Delete' || e.key === 'Backspace') {
			const activeEl = document.activeElement;
			if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA')) return;
			const obj = canvas.getActiveObject();
			if (obj && !obj.isEditing) {
				canvas.remove(obj);
				canvas.discardActiveObject().renderAll();
			}
		}
	});

	// Modal Salvar
	const modalSalvar  = document.getElementById('modalSalvar');
	const inputNome    = document.getElementById('inputNomePeca');
	const selectFmt    = document.getElementById('selectFormato');
	const feedback     = document.getElementById('salvarFeedback');
	const btnConfirmar = document.getElementById('btnConfirmarSalvar');

	const openSalvar  = () => { modalSalvar.classList.add('is-open'); feedback.style.display = 'none'; inputNome.focus(); };
	const closeSalvar = () => modalSalvar.classList.remove('is-open');

	document.getElementById('btnAbrirSalvar').addEventListener('click', openSalvar);
	document.getElementById('btnFecharSalvar').addEventListener('click', closeSalvar);
	document.getElementById('btnCancelarSalvar').addEventListener('click', closeSalvar);

	btnConfirmar.addEventListener('click', async () => {
		const nome = inputNome.value.trim();
		const fmt  = selectFmt.value;

		if (!nome) {
			feedback.style.display = 'block';
			feedback.style.color = '#fca5a5';
			feedback.textContent = 'Informe um nome para identificar sua peça.';
			return;
		}

		btnConfirmar.disabled = true;
		btnConfirmar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Salvando...';
		feedback.style.display = 'none';

		try {
			canvas.discardActiveObject().renderAll();

			// Exporta na resolução real da imagem de fundo
			const multiplier = scaleRatio > 0 ? (1 / scaleRatio) : 1;
			const mime       = fmt === 'png' ? 'image/png' : 'image/jpeg';
			const dataUrl    = canvas.toDataURL({ format: fmt === 'png' ? 'png' : 'jpeg', quality: 0.94, multiplier });

			const blob = await (await fetch(dataUrl)).blob();

			const formData = new FormData();
			formData.append(csrfName, csrfHash);
			formData.append('idPeca', idPeca);
			formData.append('sis', sisAtivo);
			formData.append('nome', nome);
			formData.append('arquivo', blob, `${nome}.${fmt}`);

			const resp = await fetch(urlSalvar, { method: 'POST', body: formData });
			const json = await resp.json();

			if (!resp.ok || !json.ok) {
				throw new Error(json.msg || 'Erro ao salvar.');
			}

			// Dispara download imediato
			const a = document.createElement('a');
			a.href = dataUrl;
			a.download = `${nome}.${fmt}`;
			document.body.appendChild(a);
			a.click();
			a.remove();

			feedback.style.display = 'block';
			feedback.style.color = '#86efac';
			feedback.textContent = 'Personalização salva e baixada com sucesso!';
			setTimeout(closeSalvar, 1200);
		} catch (err) {
			feedback.style.display = 'block';
			feedback.style.color = '#fca5a5';
			feedback.textContent = err.message || 'Não foi possível salvar a arte. Verifique se as imagens permitem CORS.';
		} finally {
			btnConfirmar.disabled = false;
			btnConfirmar.innerHTML = '<i class="fa-solid fa-check"></i> Salvar e baixar';
		}
	});
})();
</script>
<?= $this->endSection() ?>