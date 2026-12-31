let toastTimer;
function notify(message) {
	const toast = document.getElementById('toast');
	if (!toast) return;
	toast.textContent = message;
	toast.classList.add('show');
	clearTimeout(toastTimer);
	toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
}

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.nav-link').forEach((link) => {
		link.addEventListener('click', () => {
			document.querySelectorAll('.nav-link').forEach((item) => item.classList.remove('active'));
			link.classList.add('active');
		});
	});
	document.querySelectorAll('[data-carousel]').forEach((carousel) => {
		const track = carousel.querySelector('.mini-carousel-track');
		const dotsWrap = carousel.querySelector('.carousel-dots');
		if (!track || !dotsWrap) return;
		const slides = Array.from(track.children);
		if (slides.length === 0) return;
		const prevBtn = carousel.querySelector('[data-prev]');
		const nextBtn = carousel.querySelector('[data-next]');
		const isSolucoes = carousel.dataset.carousel === 'solucoes';
		const solCta = document.getElementById('solucoes-cta');
		const solCtaText = document.getElementById('solucoes-cta-text');
		let index = 0;
		slides.forEach((_, i) => {
			const dot = document.createElement('button');
			dot.type = 'button';
			dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
			dot.setAttribute('aria-label', `Ir para o item ${i + 1}`);
			dot.addEventListener('click', () => goTo(i));
			dotsWrap.appendChild(dot);
		});
		const dots = Array.from(dotsWrap.querySelectorAll('.carousel-dot'));
		function updateCta() {
			if (!isSolucoes || !solCta || !solCtaText) return;
			const current = slides[index];
			solCtaText.textContent = current.dataset.ctaLabel || 'Ver todas as soluções';
			solCta.href = current.dataset.ctaUrl || '#solucoes';
		}
		function goTo(newIndex) {
			index = (newIndex + slides.length) % slides.length;
			track.style.transform = `translateX(-${index * 100}%)`;
			dots.forEach((d, i) => d.classList.toggle('active', i === index));
			updateCta();
		}
		if (prevBtn) prevBtn.addEventListener('click', () => goTo(index - 1));
		if (nextBtn) nextBtn.addEventListener('click', () => goTo(index + 1));
		let timer = setInterval(() => goTo(index + 1), 5000);
		carousel.addEventListener('mouseenter', () => clearInterval(timer));
		carousel.addEventListener('mouseleave', () => {
			clearInterval(timer);
			timer = setInterval(() => goTo(index + 1), 5000);
		});
		updateCta();
	});

	// Carrossel dinâmico do card Trilhas & conteúdos (muda cor e slide por selo)
	document.querySelectorAll('.card-trilhas.has-carousel').forEach((card) => {
		const slides = [...card.querySelectorAll('.trilhas-slide')];
		if (slides.length <= 1) return;
		const dots = [...card.querySelectorAll('.trilhas-dot')];
		const delay = Number(card.dataset.autoplay) || 5000;
		let index = 0;
		let timer = null;
		const show = (nextIndex) => {
			index = (nextIndex + slides.length) % slides.length;
			slides.forEach((s, i) => s.classList.toggle('is-active', i === index));
			dots.forEach((d, i) => d.classList.toggle('is-active', i === index));
			const active = slides[index];
			card.style.setProperty('--selo-cor', active.dataset.cor);
			card.style.setProperty('--selo-texto', active.dataset.texto);
		};
		const start = () => {
			stop();
			timer = setInterval(() => show(index + 1), delay);
		};
		const stop = () => {
			if (timer) clearInterval(timer);
		};
		card.querySelectorAll('.trilhas-btn').forEach((btn) => {
			btn.addEventListener('click', (e) => {
				e.preventDefault();
				e.stopPropagation();
				show(index + Number(btn.dataset.dir));
				start();
			});
		});
		dots.forEach((dot) => {
			dot.addEventListener('click', (e) => {
				e.preventDefault();
				e.stopPropagation();
				show(Number(dot.dataset.index));
				start();
			});
		});
		card.addEventListener('mouseenter', stop);
		card.addEventListener('mouseleave', start);
		start();
	});
});
