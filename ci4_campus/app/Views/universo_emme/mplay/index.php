<?= $this->extend('universo_emme/layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/universo_emme/css/mplay.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $driveBase = (defined('DRIVE') ? DRIVE : '') . 'assets/arquivos/emmevideos/'; ?>

<section class="mplay-hero">
	<div>
		<div class="mplay-hero-eyebrow"><i class="fa-solid fa-wand-magic-sparkles"></i> Escola de Matrículas · MPlay</div>
		<h1>Assessorias e Vídeos Institucionais</h1>
		<p>Conteúdos práticos, assessorias e materiais em vídeo organizados por categoria para apoiar a comunicação e a captação da sua escola.</p>
	</div>
	<div class="mplay-hero-stats">
		<div class="mplay-stat">
			<strong><?= (int) ($totalVideos ?? 0) ?></strong>
			<span>Vídeos ativos</span>
		</div>
		<div class="mplay-stat">
			<strong><?= count($categorias ?? []) ?></strong>
			<span>Categorias</span>
		</div>
	</div>
</section>

<?php if (empty($categorias)): ?>
	<div class="mplay-empty">
		<i class="fa-solid fa-film"></i>
		<h3>Nenhum vídeo disponível no momento</h3>
		<p>Quando novos conteúdos forem liberados para o seu pacote, eles aparecerão aqui.</p>
	</div>
<?php else: ?>
	<?php foreach ($categorias as $cat): ?>
		<section class="mplay-category">
			<div class="mplay-cat-head">
				<div class="mplay-cat-title">
                    <span class="mplay-cat-bar" aria-hidden="true"></span>
                    <h2><?= esc($cat['nome']) ?></h2>
                    <span class="mplay-cat-count">
                        <?= count($cat['videos']) ?> <?= count($cat['videos']) === 1 ? 'vídeo' : 'vídeos' ?>
                    </span>
                    <div class="mplay-cat-line"></div>
                </div>
				<div class="mplay-cat-nav">
					<button type="button" class="mplay-nav-btn" data-scroll="prev" aria-label="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
					<button type="button" class="mplay-nav-btn" data-scroll="next" aria-label="Próximo"><i class="fa-solid fa-chevron-right"></i></button>
				</div>
			</div>

			<div class="mplay-row">
				<?php foreach ($cat['videos'] as $mp): ?>
					<?php
					if (! empty($mp->capa)) {
						$thumb = $driveBase . $mp->capa;
					} elseif ($mp->tipo === 'ytb') {
						$thumb = "https://img.youtube.com/vi/{$mp->video}/hqdefault.jpg";
					} else {
						$thumb = base_url('assets/universo_emme/img/video-placeholder.jpg');
					}
					?>
					<button
						type="button"
						class="mplay-card"
						data-id="<?= (int) $mp->id ?>"
						data-video="<?= esc($mp->video, 'attr') ?>"
						data-tipo="<?= esc($mp->tipo, 'attr') ?>"
						data-titulo="<?= esc($mp->titulo, 'attr') ?>"
					>
						<div class="mplay-thumb">
							<img src="<?= esc($thumb, 'attr') ?>" alt="<?= esc($mp->titulo, 'attr') ?>" loading="lazy">
							<div class="mplay-play-overlay">
								<span class="mplay-play-btn"><i class="fa-solid fa-play"></i></span>
							</div>
						</div>
						<div class="mplay-card-body">
							<span class="mplay-tag"><?= esc($mp->categ) ?></span>
							<div class="mplay-card-title"><?= esc($mp->titulo) ?></div>
						</div>
					</button>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
<?php endif; ?>

<!-- Modal nativo do player -->
<div
	class="mplay-modal"
	id="mplay-modal"
	aria-hidden="true"
	data-view-url="<?= base_url('universo-emme/mplay/view') ?>"
	data-drive-base="<?= esc($driveBase, 'attr') ?>"
>
	<div class="mplay-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="mplay-modal-title">
		<div class="mplay-modal-head">
			<h3 id="mplay-modal-title">Reproduzindo vídeo</h3>
			<button type="button" class="mplay-modal-close" id="mplay-modal-close" aria-label="Fechar player">
				<i class="fa-solid fa-xmark"></i>
			</button>
		</div>
		<div class="mplay-player-wrap" id="mplay-player-wrap"></div>
	</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/universo_emme/js/mplay.js') ?>"></script>
<?= $this->endSection() ?>