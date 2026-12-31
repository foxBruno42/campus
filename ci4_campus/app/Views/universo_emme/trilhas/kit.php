<?= $this->extend('universo_emme/layout/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/universo_emme/css/kit.css') ?>">

<?php
$capaUrl    = ! empty($kit->capa) ? $hostPort . $kit->capa : '';
$totalPecas = count($desdob);
$ocultarQtd = in_array((int) $kit->id, [772, 773, 774, 775, 776, 777, 778, 779, 780, 781, 782, 783], true);
?>

<div class="kit-page">
	<!-- HERO DO KIT -->
	<section class="kit-card kit-hero">
		<div class="kit-preview-col">
			<div class="kit-preview-box" id="kitPreviewBox">
				<?php if ($capaUrl): ?>
					<img id="kitPreviewImg" src="<?= esc($capaUrl, 'attr') ?>" alt="<?= esc($kit->nome, 'attr') ?>">
				<?php else: ?>
					<div class="kit-preview-fallback"><i class="fa-solid fa-photo-film"></i></div>
				<?php endif; ?>
				<button type="button" class="kit-zoom-btn" id="kitZoomBtn" title="Ampliar imagem" aria-label="Ampliar imagem">
					<i class="fa-solid fa-expand"></i>
				</button>
			</div>

			<div class="kit-action-bar" id="kitActionBar">
				<span class="kit-action-hint">
					<i class="fa-solid fa-hand-pointer"></i>
					Selecione uma peça abaixo para visualizar e baixar
				</span>
			</div>
		</div>

		<div class="kit-info-col">
			<div class="kit-info-top">
				<span class="kit-eyebrow">
					<i class="fa-solid fa-box-open"></i> Kit de marketing
				</span>
				<?php if (! empty($kit->ico)): ?>
					<img class="kit-label-ico" src="<?= base_url('assets/img/labels/' . $kit->ico) ?>" alt="Selo">
				<?php endif; ?>
			</div>

			<h1><?= esc($kit->nome) ?></h1>

			<?php if (! empty($kit->descr)): ?>
				<div class="kit-descr"><?= $kit->descr ?></div>
			<?php endif; ?>

			<div class="kit-meta-row">
				<?php if (! $ocultarQtd): ?>
					<div class="kit-meta-pill">
						<i class="fa-solid fa-layer-group"></i>
						<strong><?= $totalPecas ?></strong> <?= $totalPecas === 1 ? 'peça' : 'peças' ?>
					</div>
				<?php endif; ?>

				<?php if (! $ocultarQtd && (int) ($kit->idTrilha ?? 0) !== 27): ?>
					<div class="kit-meta-pill is-soft">
						<i class="fa-solid fa-download"></i>
						Clique na peça e depois em <strong>Baixar peça</strong>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- GRADE DE DESDOBRAMENTOS -->
	<section class="kit-card kit-desdob-section">
		<div class="kit-section-head">
			<div>
				<h2>Peças do kit</h2>
				<p>Escolha o formato desejado para visualizar ou fazer o download.</p>
			</div>
			<?php if ($totalPecas > 0): ?>
				<form id="formBaixarTudo" method="post" action="<?= base_url('universo-emme/kit/baixar-tudo') ?>" style="margin:0;">
					<?= csrf_field() ?>
					<input type="hidden" name="idConj" value="<?= (int) $idConj ?>">
					<input type="hidden" name="sis" value="<?= esc($sisAtivo ?? '', 'attr') ?>">
					<button type="submit" id="btnBaixarTudo" class="kit-btn is-primary">
						<i class="fa-solid fa-file-zipper"></i> Baixar tudo (.zip)
					</button>
				</form>
			<?php endif; ?>
		</div>

		<?php if ($totalPecas === 0): ?>
			<div class="kit-empty">
				<i class="fa-regular fa-folder-open"></i>
				<p>Nenhuma peça disponível neste kit no momento.</p>
			</div>
		<?php else: ?>
			<div class="swiper kitSwiper">
				<div class="swiper-wrapper">
					<?php foreach ($desdob as $des):
						$arquivo   = (string) ($des->peca ?? '');
						$ext       = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));
						$fileUrl   = $arquivo !== '' ? $hostPort . $arquivo : '';
						$isVideo   = in_array($ext, ['mp4', 'webm', 'mov'], true);
						$isImage   = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
						$canPerson = in_array($ext, ['jpg', 'jpeg', 'png'], true);
						$ytLink    = trim((string) ($des->link ?? ''));
						$thumbUrl  = ! empty($des->thumb)
							? $hostPort . $des->thumb
							: ($isImage && $fileUrl ? $fileUrl : '');
					?>
						<div class="swiper-slide">
							<button
								type="button"
								class="kit-piece-card"
								data-id="<?= (int) $des->id ?>"
								data-nome="<?= esc($des->nome ?? '', 'attr') ?>"
								data-tag="<?= esc($des->tag ?? '', 'attr') ?>"
								data-ext="<?= esc($ext, 'attr') ?>"
								data-url="<?= esc($fileUrl, 'attr') ?>"
								data-thumb="<?= esc($thumbUrl, 'attr') ?>"
								data-link="<?= esc($ytLink, 'attr') ?>"
								data-person="<?= $canPerson ? '1' : '0' ?>"
								data-video="<?= $isVideo ? '1' : '0' ?>"
							>
								<div class="kit-piece-thumb">
									<?php if ($thumbUrl): ?>
										<img src="<?= esc($thumbUrl, 'attr') ?>" alt="<?= esc($des->nome ?? '', 'attr') ?>" loading="lazy">
									<?php else: ?>
										<div class="kit-piece-ext">
											<i class="fa-solid <?= $isVideo ? 'fa-film' : 'fa-file-arrow-down' ?>"></i>
											<span><?= esc(strtoupper($ext ?: 'ARQ')) ?></span>
										</div>
									<?php endif; ?>
									<?php if ($isVideo): ?>
										<span class="kit-piece-badge"><i class="fa-solid fa-play"></i></span>
									<?php elseif ($ext !== ''): ?>
										<span class="kit-piece-badge is-ext"><?= esc(strtoupper($ext)) ?></span>
									<?php endif; ?>
								</div>
								<div class="kit-piece-info">
									<strong><?= esc($des->nome ?? 'Peça') ?></strong>
									<?php if (! empty($des->tag)): ?>
										<span><?= esc($des->tag) ?></span>
									<?php endif; ?>
								</div>
							</button>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</section>
</div>

<!-- MODAL DE ZOOM / VÍDEO -->
<div class="emme-modal" id="kitModal" aria-hidden="true">
	<div class="emme-modal-backdrop" data-close-kit-modal></div>
	<div class="emme-modal-dialog">
		<div class="emme-modal-header">
			<h3 id="kitModalTitle">Visualização</h3>
			<button type="button" class="emme-modal-close" data-close-kit-modal aria-label="Fechar">
				<i class="fa-solid fa-xmark"></i>
			</button>
		</div>
		<div class="emme-modal-body" id="kitModalBody"></div>
	</div>
</div>

<!-- MODAL DE LOADING DO DOWNLOAD -->
<div class="kit-loading-modal" id="kitLoadingModal" aria-hidden="true">
	<div class="kit-loading-box">
		<div class="kit-loading-spinner"></div>
		<h3>Preparando seu kit...</h3>
		<p>Estamos compactando todas as peças em um arquivo <strong>.zip</strong>. Isso pode levar alguns segundos.</p>
	</div>
</div>

<script>
(function () {
	const previewBox = document.getElementById('kitPreviewBox');
	const actionBar  = document.getElementById('kitActionBar');
	const zoomBtn    = document.getElementById('kitZoomBtn');
	const cards      = document.querySelectorAll('.kit-piece-card');
	const modal      = document.getElementById('kitModal');
	const modalTitle = document.getElementById('kitModalTitle');
	const modalBody  = document.getElementById('kitModalBody');

	const urlBaixar       = <?= json_encode(base_url('universo-emme/kit/baixar')) ?>;
	const urlPersonalizar = <?= json_encode(base_url('universo-emme/personalizacao')) ?>;
	const sisAtivo        = <?= json_encode($sisAtivo ?? '') ?>;
	const csrfName        = <?= json_encode(csrf_token()) ?>;
	const csrfHash        = <?= json_encode(csrf_hash()) ?>;

	let activeItem = {
		url: <?= json_encode($capaUrl) ?>,
		nome: <?= json_encode($kit->nome ?? 'Visualização') ?>,
		video: false,
		youtube: ''
	};

	function extractYoutubeId(url) {
		if (!url) return '';
		const match = url.match(/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{11})/);
		return match ? match[1] : '';
	}

	function openModal(item) {
		const ytId = extractYoutubeId(item.youtube);
		if (!item.url && !ytId) return;

		modalTitle.textContent = item.nome || 'Visualização';

		if (ytId) {
			modalBody.innerHTML = `<iframe src="https://www.youtube.com/embed/${ytId}?autoplay=1" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
		} else if (item.video) {
			modalBody.innerHTML = `<video src="${item.url}" controls autoplay playsinline></video>`;
		} else {
			modalBody.innerHTML = `<img src="${item.url}" alt="">`;
		}

		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
	}

	function closeModal() {
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		modalBody.innerHTML = '';
	}

	if (zoomBtn) {
		zoomBtn.addEventListener('click', () => openModal(activeItem));
	}

	modal.querySelectorAll('[data-close-kit-modal]').forEach(el => el.addEventListener('click', closeModal));
	document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

	cards.forEach(card => {
		card.addEventListener('click', () => {
			cards.forEach(c => c.classList.remove('is-active'));
			card.classList.add('is-active');

			const id     = card.dataset.id || '';
			const nome   = card.dataset.nome || 'Peça';
			const url    = card.dataset.url || '';
			const thumb  = card.dataset.thumb || '';
			const ext    = (card.dataset.ext || '').toUpperCase();
			const ytLink = card.dataset.link || '';
			const video  = card.dataset.video === '1';
			const person = card.dataset.person === '1';
			const isDoc  = !video && !thumb;

			activeItem = {
				url: video ? url : (thumb || ''),
				nome,
				video,
				youtube: ytLink
			};

			// Preview principal
			if (thumb) {
				previewBox.innerHTML = `
					<img id="kitPreviewImg" src="${thumb}" alt="${nome}">
					<button type="button" class="kit-zoom-btn" id="kitZoomBtn" title="${(video || ytLink) ? 'Assistir' : 'Ampliar'}" aria-label="Ampliar">
						<i class="fa-solid ${(video || ytLink) ? 'fa-play' : 'fa-expand'}"></i>
					</button>
				`;
				previewBox.querySelector('#kitZoomBtn').addEventListener('click', () => openModal(activeItem));
			} else {
				previewBox.innerHTML = `
					<div class="kit-preview-fallback">
						<i class="fa-solid ${video ? 'fa-film' : 'fa-file-arrow-down'}"></i>
						<span>${ext || 'ARQUIVO'}</span>
					</div>
				`;
			}

			// Barra de ações
			const hasPreview = Boolean(video || ytLink || (!isDoc && thumb));
			const btnPreviewHtml = hasPreview
				? `<button type="button" class="kit-btn is-ghost" id="kitOpenPreviewBtn">
						<i class="fa-solid ${(video || ytLink) ? 'fa-play' : 'fa-eye'}"></i> ${(video || ytLink) ? 'Assistir' : 'Ampliar'}
				   </button>`
				: '';

			const btnPersonHtml = person
				? `<a href="${urlPersonalizar}/${id}?sis=${encodeURIComponent(sisAtivo)}" target="_blank" class="kit-btn is-accent">
						<i class="fa-solid fa-wand-magic-sparkles"></i> Personalizar
				   </a>`
				: '';

			const btnDownloadHtml = url
				? `<form method="post" action="${urlBaixar}" style="margin:0;">
						<input type="hidden" name="${csrfName}" value="${csrfHash}">
						<input type="hidden" name="idPeca" value="${id}">
						<input type="hidden" name="sis" value="${sisAtivo}">
						<button type="submit" class="kit-btn is-primary">
							<i class="fa-solid fa-download"></i> Baixar peça
						</button>
				   </form>`
				: '';

			actionBar.innerHTML = (url || person || ytLink) ? `
				<div class="kit-selected-name">
					<strong>${nome}</strong>
					${ext ? `<span>${ext}</span>` : ''}
				</div>
				<div class="kit-action-buttons">
					${btnPreviewHtml}
					${btnPersonHtml}
					${btnDownloadHtml}
				</div>
			` : `<span class="kit-action-hint">Arquivo indisponível para download.</span>`;

			const btnPreview = actionBar.querySelector('#kitOpenPreviewBtn');
			if (btnPreview) {
				btnPreview.addEventListener('click', () => openModal(activeItem));
			}
		});
	});
})();

	// Loading ao baixar kit completo (.zip)
	const formBaixarTudo = document.getElementById('formBaixarTudo');
	const btnBaixarTudo  = document.getElementById('btnBaixarTudo');
	const loadingModal   = document.getElementById('kitLoadingModal');

	if (formBaixarTudo && loadingModal) {
		formBaixarTudo.addEventListener('submit', async (e) => {
			e.preventDefault();

			const textoOriginal = btnBaixarTudo.innerHTML;
			btnBaixarTudo.disabled = true;
			btnBaixarTudo.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Compactando...';
			loadingModal.classList.add('is-open');
			loadingModal.setAttribute('aria-hidden', 'false');

			try {
				const formData = new FormData(formBaixarTudo);
				const response = await fetch(formBaixarTudo.action, {
					method: 'POST',
					body: formData
				});

				if (!response.ok) {
					throw new Error('Erro ao gerar o ZIP.');
				}

				const disposition = response.headers.get('Content-Disposition') || '';
				const match = disposition.match(/filename="?([^"]+)"?/i);
				const fileName = match ? match[1] : 'kit.zip';

				const blob = await response.blob();
				const downloadUrl = URL.createObjectURL(blob);

				const a = document.createElement('a');
				a.href = downloadUrl;
				a.download = fileName;
				document.body.appendChild(a);
				a.click();
				a.remove();
				URL.revokeObjectURL(downloadUrl);
			} catch (err) {
				alert('Não foi possível baixar o kit agora. Tente novamente em instantes.');
			} finally {
				btnBaixarTudo.disabled = false;
				btnBaixarTudo.innerHTML = textoOriginal;
				loadingModal.classList.remove('is-open');
				loadingModal.setAttribute('aria-hidden', 'true');
			}
		});
	}
</script>
<?= $this->endSection() ?>