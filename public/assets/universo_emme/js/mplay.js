document.addEventListener('DOMContentLoaded', () => {
	const modal = document.getElementById('mplay-modal');
	const playerWrap = document.getElementById('mplay-player-wrap');
	const modalTitle = document.getElementById('mplay-modal-title');
	const closeBtn = document.getElementById('mplay-modal-close');
	const viewUrl = modal?.dataset.viewUrl || '';
	const driveBase = modal?.dataset.driveBase || '';

	// Setas das prateleiras horizontais
	document.querySelectorAll('.mplay-category').forEach((section) => {
		const row = section.querySelector('.mplay-row');
		const prev = section.querySelector('[data-scroll="prev"]');
		const next = section.querySelector('[data-scroll="next"]');
		if (!row) return;

		const step = () => Math.max(row.clientWidth * 0.75, 260);
		if (prev) prev.addEventListener('click', () => row.scrollBy({ left: -step(), behavior: 'smooth' }));
		if (next) next.addEventListener('click', () => row.scrollBy({ left: step(), behavior: 'smooth' }));
	});

	function openVideo(card) {
		if (!modal || !playerWrap) return;

		const id = card.dataset.id;
		const video = card.dataset.video;
		const tipo = card.dataset.tipo;
		const titulo = card.dataset.titulo;

		modalTitle.textContent = titulo;
		playerWrap.innerHTML = '';

		if (tipo === 'ytb') {
			const iframe = document.createElement('iframe');
			iframe.src = `https://www.youtube.com/embed/${encodeURIComponent(video)}?rel=0&autoplay=1`;
			iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
			iframe.allowFullscreen = true;
			playerWrap.appendChild(iframe);
		} else {
			const vid = document.createElement('video');
			vid.controls = true;
			vid.autoplay = true;
			const src = document.createElement('source');
			src.src = `${driveBase}${video}`;
			src.type = 'video/mp4';
			vid.appendChild(src);
			playerWrap.appendChild(vid);
		}

		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';

		// Registra visualização
		if (viewUrl && id) {
			const formData = new FormData();
			formData.append('id', id);
			fetch(viewUrl, {
				method: 'POST',
				body: formData,
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
			}).catch(() => {});
		}
	}

	function closeVideo() {
		if (!modal || !playerWrap) return;
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		playerWrap.innerHTML = '';
		document.body.style.overflow = '';
	}

	document.querySelectorAll('.mplay-card').forEach((card) => {
		card.addEventListener('click', () => openVideo(card));
	});

	if (closeBtn) closeBtn.addEventListener('click', closeVideo);
	if (modal) {
		modal.addEventListener('click', (e) => {
			if (e.target === modal) closeVideo();
		});
	}
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape' && modal?.classList.contains('is-open')) {
			closeVideo();
		}
	});
});