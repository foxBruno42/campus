<?= $this->extend('universo_emme/layout/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="<?= base_url('assets/universo_emme/css/trilhas.css') ?>">
<div class="trilhas-page" style="--selo-cor: <?= esc($selo->cor, 'attr') ?>; --selo-texto: <?= esc($selo->cor_texto, 'attr') ?>;">
    <!-- HERO DO SELO -->
    <section class="trilhas-hero-banner">
        <div class="trilhas-hero-info">
            <div class="trilhas-hero-logo">
                <img src="<?= base_url('assets/universo_emme/img/selos/' . $selo->slug . '.png') ?>" alt="<?= esc($selo->nome, 'attr') ?>">
            </div>
            <div>
                <span class="trilhas-hero-eyebrow">Trilhas &amp; conteúdos</span>
                <h1><?= esc($selo->nome) ?></h1>
                <p>Explore campanhas, peças e materiais exclusivos liberados para a sua escola.</p>
            </div>
        </div>
        <div class="trilhas-hero-stats">
            <div class="trilhas-stat">
                <strong><?= count($trilhas) ?></strong>
                <span><?= count($trilhas) === 1 ? 'Trilha ativa' : 'Trilhas ativas' ?></span>
            </div>
        </div>
    </section>
    <!-- ESTADO VAZIO -->
    <?php if (empty($trilhas)): ?>
        <div class="trilha-empty">
            <i class="fa-regular fa-folder-open"></i>
            <h3>Nenhuma trilha ativa para <?= esc($selo->nome) ?></h3>
            <p>Assim que novos materiais forem publicados para o seu perfil, eles aparecerão aqui.</p>
            <a href="<?= base_url('universo-emme') ?>" class="trilhas-back-btn dark">
                <i class="fa-solid fa-arrow-left"></i> Voltar ao cockpit
            </a>
        </div>
    <?php endif; ?>
    <!-- LISTAGEM DE TRILHAS -->
    <?php foreach ($trilhas as $row => $t): ?>
        <?php
        if (in_array((int) $t->id, [3, 35], true) && (int) ($map ?? 0) === 4) {
            continue;
        }
        $pecasTrilha = $pecasPorTrilha[$t->id] ?? [];
        if (empty($pecasTrilha)) {
            continue;
        }
        $tituloTrilha = mb_strtoupper(str_replace('{{SISTEMA}}', $selo->nome, $t->trilha));
        $apresentador = ($t->apresentador !== '{{SISTEMA}}') ? $t->apresentador : $apresentadorPadrao;
        $videoSlug    = str_replace('{{SISTEMA}}', $selo->sis, (string) $t->video);
        ?>
        <section class="trilha-section <?= ($row % 2 === 1) ? 'is-alt' : '' ?>" id="section-trilha-<?= (int) $t->id ?>">
            <div class="trilha-section-head">
                <div class="trilha-section-title">
                    <span class="trilha-dot"></span>
                    <h2><?= esc($tituloTrilha) ?></h2>
                    <span class="trilha-count"><?= count($pecasTrilha) ?> <?= count($pecasTrilha) === 1 ? 'conjunto' : 'conjuntos' ?></span>
                </div>
                <div class="trilha-nav-inline">
                    <button type="button" class="trilha-nav-btn" data-nav-prev="<?= (int) $t->id ?>" aria-label="Anterior">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="trilha-nav-btn" data-nav-next="<?= (int) $t->id ?>" aria-label="Próximo">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="trilha-layout <?= $videoSlug !== '' ? 'has-video' : '' ?>">
                <?php if ($videoSlug !== ''): ?>
                    <button type="button" class="trilha-video-card" onclick="emmeExplica('<?= esc($apresentador, 'js') ?>', '<?= esc($videoSlug, 'js') ?>')" >
                        <div class="trilha-video-thumb">
                            <img src="<?= esc($driveUrl . 'assets/arquivos/videos_home/' . $videoSlug . '.png', 'attr') ?>" alt="<?= esc($apresentador, 'attr') ?>" loading="lazy">
                        </div>
                        <span class="trilha-video-label">Apresentação</span>
                        <strong><?= esc($apresentador) ?></strong>
                    </button>
                <?php endif; ?>

                <div class="trilha-carousel-wrap">
                    <div class="swiper trilha-swiper" data-trilha-swiper="<?= (int) $t->id ?>">
                        <div class="swiper-wrapper">
                            <?php foreach ($pecasTrilha as $p): ?>
                                <div class="swiper-slide">
                                    <a class="peca-card" href="<?= base_url('universo-emme/kit/' . (int) $p->id) ?>">
                                        <div class="peca-thumb">
                                            <img
                                                src="<?= esc($driveUrl . 'assets/arquivos/portais/' . $p->capa, 'attr') ?>"
                                                alt="<?= esc($p->nome, 'attr') ?>"
                                                loading="lazy"
                                            >
                                            <div class="peca-overlay">
                                                <span><i class="fa-solid fa-eye"></i> Ver peça</span>
                                            </div>
                                        </div>
                                        <div class="peca-info">
                                            <h3><?= esc($p->nome) ?></h3>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<!-- MODAL DE VÍDEO -->
<div class="emme-modal" id="vidTrilha" aria-hidden="true">
    <div class="emme-modal-backdrop" onclick="stopEmmePlay()"></div>
    <div class="emme-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="explicaTitulo">
        <div class="emme-modal-header">
            <h3 id="explicaTitulo">Apresentação</h3>
            <button type="button" class="emme-modal-close" onclick="stopEmmePlay()" aria-label="Fechar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div id="explicaVideo" class="emme-modal-body"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
const DRIVE_URL = <?= json_encode($driveUrl) ?>;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-trilha-swiper]').forEach((el) => {
        const id = el.dataset.trilhaSwiper;
        new Swiper(el, {
            slidesPerView: 1.15,
            spaceBetween: 14,
            breakpoints: {
                576: { slidesPerView: 2, spaceBetween: 14 },
                992: { slidesPerView: 3, spaceBetween: 16 },
                1280: { slidesPerView: 4, spaceBetween: 16 },
            },
            pagination: {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
            },
            navigation: {
                nextEl: `[data-nav-next="${id}"]`,
                prevEl: `[data-nav-prev="${id}"]`,
            },
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') stopEmmePlay();
    });
});

function emmeExplica(apresentador, videoSlug) {
    const modal = document.getElementById('vidTrilha');
    const title = document.getElementById('explicaTitulo');
    const body  = document.getElementById('explicaVideo');
    if (!modal || !title || !body) return;

    title.textContent = apresentador || 'Apresentação';
    body.innerHTML = `
        <video controls autoplay playsinline>
            <source src="${DRIVE_URL}assets/arquivos/videos_home/${encodeURIComponent(videoSlug)}.mp4" type="video/mp4">
            Seu navegador não suporta a reprodução de vídeo.
        </video>
    `;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
}

function stopEmmePlay() {
    const modal = document.getElementById('vidTrilha');
    const body  = document.getElementById('explicaVideo');
    if (body) body.innerHTML = '';
    if (modal) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }
}
</script>
<?= $this->endSection() ?>