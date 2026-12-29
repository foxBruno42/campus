<aside class="sidebar">
	<div class="brand">
		<a class="brand-logo" href="<?= base_url('universo-emme') ?>">
			<div class="brand-logo-icon"><i class="fa-solid fa-plus"></i></div>
			<span>Universo EMME<em class="plus">+</em></span>
		</a>
		<button class="collapse" type="button" aria-label="Recolher menu"><i class="fa-solid fa-angles-left"></i></button>
	</div>
	<nav class="nav" aria-label="Navegação principal">
		<div>
			<div class="nav-label">Visão geral</div>
			<a class="nav-link active" href="<?= base_url('universo-emme') ?>"><i class="fa-solid fa-chart-pie"></i><span>Cockpit</span></a>
		</div>
		<div>
			<div class="nav-label">Ferramentas & recursos</div>
			<a class="nav-link" href="<?= base_url('campus') ?>"><i class="fa-solid fa-building-columns"></i><span>Campus</span></a>
			<a class="nav-link" href="<?= base_url('universo-emme/mplay') ?>"><i class="fa-solid fa-wand-magic-sparkles"></i><span>Escola de Matrículas</span></a>
			<a class="nav-link" href="https://canalescola.com.br" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-globe"></i><span>Canal Escola</span></a>
			<a class="nav-link" href="<?= base_url('universo-emme/emme-mais') ?>"><i class="fa-solid fa-circle-play"></i><span>Eventos de formação</span></a>
			<a class="nav-link" href="#trilhas"><i class="fa-solid fa-photo-film"></i><span>Trilhas & conteúdos</span><b class="tag">120+</b></a>
			<a class="nav-link" href="#solucoes"><i class="fa-solid fa-network-wired"></i><span>Soluções complementares</span></a>
		</div>
	</nav>
	<div class="account">
		<div class="account-card">
			<div class="school-avatar"><?= esc($iniciais) ?></div>
			<div class="account-copy">
				<strong><?= esc($nomeEscola) ?></strong>
				<span><i class="fa-solid fa-circle"></i> Universo EMME+ ativo</span>
			</div>
			<i class="fa-solid fa-gear"></i>
		</div>
		<a class="nav-link logout" href="<?= base_url('login/sair') ?>"><i class="fa-solid fa-right-from-bracket"></i><span>Sair</span></a>
	</div>
</aside>