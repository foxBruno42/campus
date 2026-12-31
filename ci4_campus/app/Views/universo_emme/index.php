<?= $this->extend('universo_emme/layout/main') ?>
<?= $this->section('content') ?>
<?php $nomeEscola = $fantasia ?? 'Escola'; ?>
<section class="welcome">
	<div>
		<div class="eyebrow">Cockpit do ecossistema</div>
		<h2>Bom ter você por aqui, <?= esc($nomeEscola) ?>.</h2>
		<p>Acompanhe os sinais da sua escola e acesse suas ferramentas de captação.</p>
	</div>
	<div class="campaign"><i class="fa-solid fa-bullhorn"></i> CAMPANHA 2027 <span>·</span> FASE DE CAPTAÇÃO</div>
</section>
<div class="top-banners">
	<section class="community-feature" id="comunidade">
		<div>
			<div class="community-platform"><i class="fa-brands fa-whatsapp"></i> Comunidade oficial no WhatsApp</div>
			<h2>Gestores EMME+, juntos em uma só comunidade.</h2>
			<p>Troque experiências, acompanhe novidades e comunicados importantes com a rede.</p>
		</div>
		<a class="community-cta" href="https://chat.whatsapp.com/JGo0txYj6cHIWR0q7rSCCO" target="_blank" rel="noopener noreferrer">
			<i class="fa-brands fa-whatsapp"></i>
			ENTRAR NA COMUNIDADE
			<i class="fa-solid fa-arrow-up-right-from-square"></i>
		</a>
	</section>
	<section class="app-feature" id="app-comunicacao">
		<div>
			<div class="app-platform"><i class="fa-solid fa-mobile-screen-button"></i> App de comunicação</div>
			<h2>O Universo EMME+ no bolso da sua escola.</h2>
			<p>Acompanhe contatos, notificações e atendimentos em tempo real. Disponível para Android e iOS.</p>
		</div>
		<div class="app-store-actions">
			<a class="store-btn primary" href="https://drunk-father-labour-rotary.trycloudflare.com/" target="_blank" rel="noopener noreferrer">
				<i class="fa-brands fa-google-play"></i>
				<span class="store-btn-copy"><small>Disponível no</small>Google Play</span>
			</a>
			<a class="store-btn secondary" href="https://drunk-father-labour-rotary.trycloudflare.com/" target="_blank" rel="noopener noreferrer">
				<i class="fa-brands fa-apple"></i>
				<span class="store-btn-copy"><small>Baixar na</small>App Store</span>
			</a>
		</div>
	</section>
</div>
<section>
	<div class="section-head">
		<div>
			<h2>Ferramentas & Recursos</h2>
			<p>Gerencie campanhas, crie conteúdos e monitore o desempenho da sua escola.</p>
		</div>
		<span class="section-meta">ATUALIZADO PARA A CAMPANHA 2027</span>
	</div>
	<div class="bento">
		<!-- 1. CAMPUS -->
		<a class="card card-campus card-link" id="campus-card" href="<?= base_url('campus') ?>">
			<div class="card-body">
				<div class="card-top">
					<span class="pill"><i class="fa-solid fa-building-columns"></i> Acesso principal</span>
					<span class="card-kicker">CAMPUS SOMOS</span>
				</div>
				<h3>Campus</h3>
				<p>Acesse o ambiente completo de gestão, materiais e acompanhamento da sua escola.</p>
				<div class="campus-preview">
					<div class="campus-tile"><i class="fa-solid fa-layer-group"></i><span>Painel</span></div>
					<div class="campus-tile"><i class="fa-solid fa-folder-open"></i><span>Materiais</span></div>
					<div class="campus-tile"><i class="fa-solid fa-bullhorn"></i><span>Campanhas</span></div>
					<div class="campus-tile"><i class="fa-solid fa-sliders"></i><span>Gestão</span></div>
				</div>
			</div>
			<div class="card-footer">
				<span>Ir para o Campus</span>
				<span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
			</div>
		</a>
		<!-- 2. ESCOLA DE MATRÍCULAS (MPlay) -->
		<a class="card card-escola card-link" id="escola-matriculas" href="<?= base_url('universo-emme/mplay') ?>">
			<div class="card-body">
				<div class="card-top">
					<span class="pill"><i class="fa-solid fa-wand-magic-sparkles"></i> Marketing + Comunicação</span>
					<span class="card-kicker">OFICINA CRIATIVA</span>
				</div>
				<h3>Escola de Matrículas</h3>
				<p>Estratégias práticas de redes sociais, atração de famílias e conversão para acelerar suas matrículas.</p>
				<div class="media-grid">
					<div class="media"><img src="https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?auto=format&fit=crop&w=600&q=85" alt="Estúdio de gravação de vídeo"><span>Módulo 1: Produção</span></div>
					<div class="media"><img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=600&q=85" alt="Criação de conteúdo e Redes Sociais"><span>Módulo 2: Redes</span></div>
					<div class="media"><img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=600&q=85" alt="Estratégia de Matrículas em vídeo"><span>Módulo 3: Matrículas</span></div>
				</div>
			</div>
			<div class="card-footer">
				<span>Acessar Oficina Criativa</span>
				<span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
			</div>
		</a>
		<!-- 3. CANAL ESCOLA -->
		<a class="card card-canal card-link" id="canal-escola" href="https://canalescola.com.br" target="_blank" rel="noopener noreferrer">
			<div class="card-body">
				<div class="card-top">
					<span class="pill"><i class="fa-solid fa-globe"></i> Presença digital</span>
					<span class="card-kicker">02 / CANAL</span>
				</div>
				<h3>Canal Escola</h3>
				<p>Acesse sua landing page personalizada de captação, notícias, lives e agendamento de visitas.</p>
				<div class="browser">
					<div class="browser-bar">
						<i class="browser-dot"></i><i class="browser-dot"></i><i class="browser-dot"></i>
						<div class="browser-url">canalescola.com.br</div>
					</div>
					<div class="browser-preview">
						<span>O FUTURO DA EDUCAÇÃO</span>
						<strong><?= esc($nomeEscola) ?></strong>
						<em class="browser-cta-pill">Ver página ativa</em>
					</div>
				</div>
			</div>
			<div class="card-footer">
				<span>Acessar Canal Escola</span>
				<span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
			</div>
		</a>
		<!-- 4. EVENTOS DE FORMAÇÃO -->
		<a class="card card-eventos card-link" id="eventos-formacao" href="<?= base_url('universo-emme/emme-mais') ?>">
			<div class="card-body">
				<div class="card-top">
					<span class="pill"><i class="fa-solid fa-circle-play"></i> Capacitação</span>
					<span class="card-kicker">03 / FORMAÇÃO</span>
				</div>
				<h3>Eventos de formação</h3>
				<p>Assista a vídeos gravados e percorra trilhas de aprendizagem para evoluir sua equipe.</p>
				<div class="eventos-list">
					<div class="evento-item">
						<div class="evento-play"><i class="fa-solid fa-play"></i></div>
						<div><strong>Trilhas de Aprendizagem</strong><span>Aulas práticas e conteúdos guiados</span></div>
					</div>
					<div class="evento-item">
						<div class="evento-play"><i class="fa-solid fa-video"></i></div>
						<div><strong>Biblioteca de Vídeos</strong><span>Encontros, lives e workshops gravados</span></div>
					</div>
				</div>
			</div>
			<div class="card-footer">
				<span>Acessar vídeos e trilhas</span>
				<span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
			</div>
		</a>
		<!-- 5. TRILHAS & CONTEÚDOS (CARROSSEL POR SELO) -->
		<?php
		$selos      = $selos ?? [];
		$totalSelos = count($selos);
		$primeiro   = $selos[0] ?? (object) [
			'sis'       => 'EMME',
			'nome'      => 'Trilhas & conteúdos',
			'slug'      => '',
			'cor'       => '#5c19e0',
			'cor_texto' => '#ffffff',
		];
		?>
		<article
			class="card card-trilhas <?= $totalSelos > 1 ? 'has-carousel' : 'is-single' ?>"
			id="trilhas"
			data-autoplay="5000"
			style="--selo-cor: <?= esc($primeiro->cor, 'attr') ?>; --selo-texto: <?= esc($primeiro->cor_texto, 'attr') ?>;"
		>
			<div class="trilhas-slides">
				<?php if ($totalSelos > 0): ?>
					<?php foreach ($selos as $i => $selo): ?>
						<a
							class="trilhas-slide <?= $i === 0 ? 'is-active' : '' ?>"
							href="<?= base_url('universo-emme/trilhas/' . $selo->slug) ?>"
							data-cor="<?= esc($selo->cor, 'attr') ?>"
							data-texto="<?= esc($selo->cor_texto, 'attr') ?>"
						>
							<div class="card-body">
								<div class="card-top">
									<span class="pill"><i class="fa-solid fa-photo-film"></i> Trilhas &amp; conteúdos</span>
									<span class="card-kicker"><?= ($i + 1) ?> / <?= $totalSelos ?></span>
								</div>

								<div class="trilhas-hero">
									<div class="trilhas-logo-box">
										<img
											src="<?= base_url('assets/universo_emme/img/selos/' . $selo->slug . '.png') ?>"
											alt="<?= esc($selo->nome, 'attr') ?>"
											loading="lazy"
										>
									</div>
									<div class="trilhas-hero-copy">
										<h3><?= esc($selo->nome) ?></h3>
										<p>Campanhas, materiais e trilhas exclusivas do sistema.</p>
									</div>
								</div>
							</div>

							<div class="card-footer">
								<span>Explorar <?= esc($selo->nome) ?></span>
								<span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
							</div>
						</a>
					<?php endforeach; ?>
				<?php else: ?>
					<div class="trilhas-slide is-active">
						<div class="card-body">
							<div class="card-top">
								<span class="pill"><i class="fa-solid fa-photo-film"></i> Trilhas &amp; conteúdos</span>
							</div>
							<div class="trilhas-hero">
								<div class="trilhas-hero-copy">
									<h3>Nenhum selo disponível</h3>
									<p>Em breve os materiais do seu sistema estarão liberados aqui.</p>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<?php if ($totalSelos > 1): ?>
				<div class="trilhas-controls" aria-label="Navegação de selos">
					<button type="button" class="trilhas-btn" data-dir="-1" aria-label="Selo anterior">
						<i class="fa-solid fa-chevron-left"></i>
					</button>
					<div class="trilhas-dots">
						<?php foreach ($selos as $i => $selo): ?>
							<button
								type="button"
								class="trilhas-dot <?= $i === 0 ? 'is-active' : '' ?>"
								data-index="<?= $i ?>"
								aria-label="Ir para <?= esc($selo->nome, 'attr') ?>"
							></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="trilhas-btn" data-dir="1" aria-label="Próximo selo">
						<i class="fa-solid fa-chevron-right"></i>
					</button>
				</div>
			<?php endif; ?>
		</article>
		<!-- 6. SOLUÇÕES COMPLEMENTARES (CARROSSEL) -->
		<article class="card card-sol" id="solucoes">
			<div class="card-body">
				<div class="card-top">
					<span class="pill"><i class="fa-solid fa-network-wired"></i> Integrações</span>
					<span class="card-kicker">05 / SOLUÇÕES</span>
				</div>
				<h3>Soluções complementares</h3>
				<p>Conheça as soluções do ecossistema e acesse conteúdos ou próximos passos.</p>
				<div class="mini-carousel" data-carousel="solucoes">
					<div class="carousel-controls">
						<button type="button" class="carousel-btn" data-prev aria-label="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
						<button type="button" class="carousel-btn" data-next aria-label="Próximo"><i class="fa-solid fa-chevron-right"></i></button>
					</div>
					<div class="mini-carousel-track">
						<div class="sol-slide" data-cta-label="Conhecer Plurall" data-cta-url="#plurall">
							<img src="https://somos.emmedrive.com.br/assets/arquivos/portais/368b8bda40fff6b10d8dc3ca222e3e76.png" alt="Plurall">
							<div class="sol-slide-copy"><strong>Plurall</strong><span>Plataforma digital integrada para alunos e professores.</span></div>
						</div>
						<div class="sol-slide" data-cta-label="Ver Mind Makers" data-cta-url="#mind-makers">
							<img src="https://somos.emmedrive.com.br/assets/arquivos/portais/eb494bd2a7249cad7a59a72f9fbd241f.png" alt="Mind Makers">
							<div class="sol-slide-copy"><strong>Mind Makers</strong><span>Pensamento computacional e projetos criativos.</span></div>
						</div>
						<div class="sol-slide" data-cta-label="Explorar Eduall" data-cta-url="#eduall">
							<img src="https://somos.emmedrive.com.br/assets/arquivos/portais/8fd1481469ea84c80b0ef40dbd503560.jpg" alt="Eduall">
							<div class="sol-slide-copy"><strong>Eduall</strong><span>Solução bilíngue para ampliar diferenciais da escola.</span></div>
						</div>
						<div class="sol-slide" data-cta-label="Ver Entre Mundos" data-cta-url="#entre-mundos">
							<img src="https://somos.emmedrive.com.br/assets/arquivos/portais/dcb53f253e853fea07ae17c78a4d6c14.jpg" alt="Entre Mundos">
							<div class="sol-slide-copy"><strong>Entre Mundos</strong><span>Conteúdos e experiências para novas gerações.</span></div>
						</div>
					</div>
					<div class="carousel-dots"></div>
				</div>
			</div>
			<div class="card-footer">
				<a class="footer-link" id="solucoes-cta" href="#plurall">
					<span id="solucoes-cta-text">Conhecer Plurall</span>
					<span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
				</a>
			</div>
		</article>
	</div>
</section>
<?= $this->endSection() ?>