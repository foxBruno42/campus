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
	// Estado ativo do menu lateral
	document.querySelectorAll('.nav-link').forEach((link) => {
		link.addEventListener('click', () => {
			document.querySelectorAll('.nav-link').forEach((item) => item.classList.remove('active'));
			link.classList.add('active');
		});
	});

	// Carrosséis internos (Trilhas & Soluções)
	document.querySelectorAll('[data-carousel]').forEach((carousel) => {
		const track = carousel.querySelector('.mini-carousel-track');
		if (!track) return;

		const slides = Array.from(track.children);
		const dotsWrap = carousel.querySelector('.carousel-dots');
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
			timer = setInterval(() => goTo(index + 1), 5000);
		});

		updateCta();
	});
});