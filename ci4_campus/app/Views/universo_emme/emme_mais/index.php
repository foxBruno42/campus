<?= $this->extend('universo_emme/layout/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/universo_emme/css/emme_mais.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="em-hero">
	<div>
		<div class="em-badge"><i class="fa-solid fa-play"></i> EMME Mais</div>
		<h1>Área de Escolas Parceiras</h1>
		<p>Cursos, trilhas práticas, materiais de apoio e acompanhamento de desempenho da sua equipe em um só lugar.</p>
	</div>
	<div class="em-kpis">
		<div class="em-kpi">
			<strong>0%</strong>
			<span>Progresso geral</span>
		</div>
		<div class="em-kpi">
			<strong>0</strong>
			<span>Aulas concluídas</span>
		</div>
	</div>
</section>

<div class="em-toolbar">
	<div class="em-tabs">
		<button type="button" class="em-tab active">Início</button>
		<button type="button" class="em-tab">Continuar assistindo</button>
		<button type="button" class="em-tab">Oficina Criativa</button>
		<button type="button" class="em-tab">Métricas & Comparativos</button>
	</div>
	<div class="em-search">
		<i class="fa-solid fa-magnifying-glass"></i>
		<input type="text" placeholder="Pesquisar aulas ou trilhas...">
	</div>
</div>

<!-- Prateleira 1: Continuar assistindo -->
<section class="em-shelf">
	<div class="em-shelf-head">
		<div class="em-shelf-title">
			<span class="em-shelf-bar" aria-hidden="true"></span>
			<h2>Continuar assistindo</h2>
			<div class="em-shelf-line"></div>
		</div>
		<div class="em-shelf-nav">
			<button type="button" class="em-nav-btn" data-scroll="prev" aria-label="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
			<button type="button" class="em-nav-btn" data-scroll="next" aria-label="Próximo"><i class="fa-solid fa-chevron-right"></i></button>
		</div>
	</div>
	<div class="em-row">
		<article class="em-poster" onclick="notify('Abrindo módulo...')">
			<img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80" alt="Encerramento de Ano Escolar">
			<div class="em-poster-overlay">
				<span class="em-poster-tag">Em andamento</span>
				<div class="em-poster-title">Encerramento de Ano Escolar</div>
				<div class="em-poster-meta">35% concluído</div>
				<div class="em-progress"><span style="width: 35%"></span></div>
			</div>
		</article>
		<article class="em-poster" onclick="notify('Abrindo módulo...')">
			<img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600&q=80" alt="Posicionamento de Marca">
			<div class="em-poster-overlay">
				<span class="em-poster-tag">Oficina Criativa</span>
				<div class="em-poster-title">Posicionamento</div>
				<div class="em-poster-meta">70% concluído</div>
				<div class="em-progress"><span style="width: 70%"></span></div>
			</div>
		</article>
	</div>
</section>

<!-- Prateleira 2: Presentes para a sua escola -->
<section class="em-shelf">
	<div class="em-shelf-head">
		<div class="em-shelf-title">
			<span class="em-shelf-bar" aria-hidden="true"></span>
			<h2>Presentes para a sua escola</h2>
			<div class="em-shelf-line"></div>
		</div>
		<div class="em-shelf-nav">
			<button type="button" class="em-nav-btn" data-scroll="prev" aria-label="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
			<button type="button" class="em-nav-btn" data-scroll="next" aria-label="Próximo"><i class="fa-solid fa-chevron-right"></i></button>
		</div>
	</div>
	<div class="em-row">
		<article class="em-poster" onclick="notify('Abrindo conteúdo...')">
			<img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80" alt="Vídeo Dia dos Professores">
			<div class="em-poster-overlay">
				<span class="em-poster-tag">Material</span>
				<div class="em-poster-title">Vídeo Dia dos Professores</div>
				<div class="em-poster-meta">Pronto para usar</div>
			</div>
		</article>
		<article class="em-poster" onclick="notify('Abrindo conteúdo...')">
			<img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80" alt="É a nossa causa">
			<div class="em-poster-overlay">
				<span class="em-poster-tag">Campanha</span>
				<div class="em-poster-title">É a nossa causa</div>
				<div class="em-poster-meta">Vídeo institucional</div>
			</div>
		</article>
		<article class="em-poster" onclick="notify('Abrindo conteúdo...')">
			<img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80" alt="Pesquisa Clima">
			<div class="em-poster-overlay">
				<span class="em-poster-tag">Gestão</span>
				<div class="em-poster-title">Pesquisa Clima e Informações</div>
				<div class="em-poster-meta">Time escolar</div>
			</div>
		</article>
		<article class="em-poster" onclick="notify('Abrindo conteúdo...')">
			<img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80" alt="Material de Apoio GTM">
			<div class="em-poster-overlay">
				<span class="em-poster-tag">Apoio</span>
				<div class="em-poster-title">Material de Apoio GTM</div>
				<div class="em-poster-meta">Grupo de matrículas</div>
			</div>
		</article>
	</div>
</section>

<!-- Espaço reservado para Comparativos & Métricas -->
<section class="em-shelf">
	<div class="em-shelf-head">
		<div class="em-shelf-title">
			<span class="em-shelf-bar" aria-hidden="true"></span>
			<h2>Métricas & Comparativos</h2>
			<div class="em-shelf-line"></div>
		</div>
	</div>
	<div class="em-metrics-grid">
		<div class="em-metric-card">
			<h3>Taxa de conclusão</h3>
			<p>Percentual de aulas finalizadas pela equipe</p>
			<div class="em-metric-value">0%</div>
		</div>
		<div class="em-metric-card">
			<h3>Tempo assistido</h3>
			<p>Total acumulado nos últimos 30 dias</p>
			<div class="em-metric-value">0h 00m</div>
		</div>
		<div class="em-metric-card">
			<h3>Comparativo da rede</h3>
			<p>Posição da escola em relação à média</p>
			<div class="em-metric-value">—</div>
		</div>
	</div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
	document.querySelectorAll('.em-shelf').forEach((shelf) => {
		const row = shelf.querySelector('.em-row');
		const prev = shelf.querySelector('[data-scroll="prev"]');
		const next = shelf.querySelector('[data-scroll="next"]');
		if (!row) return;
		const step = () => Math.max(row.clientWidth * 0.75, 240);
		if (prev) prev.addEventListener('click', () => row.scrollBy({ left: -step(), behavior: 'smooth' }));
		if (next) next.addEventListener('click', () => row.scrollBy({ left: step(), behavior: 'smooth' }));
	});
</script>
<?= $this->endSection() ?>