/* NEONMINT — інтерактив теми: хедер, меню, поява при прокрутці, паралакс, таймер */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Хедер: скляний фон після прокрутки ---------- */
	var header = document.querySelector('.site-header');
	function onScroll() {
		if (header) header.classList.toggle('is-scrolled', window.scrollY > 10);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* ---------- Мобільне меню ---------- */
	var navToggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			navToggle.querySelector('.nav-toggle__open').classList.toggle('hidden', open);
			navToggle.querySelector('.nav-toggle__close').classList.toggle('hidden', !open);
		});
	}

	/* ---------- Меню користувача ----------
	   На десктопі відкривається наведенням (CSS), клік — для сенсорних екранів і клавіатури. */
	var userMenu = document.querySelector('.user-menu');
	if (userMenu) {
		var toggle = userMenu.querySelector('.user-menu__toggle');
		var dropdown = userMenu.querySelector('.user-menu__dropdown');
		var setOpen = function (open) {
			userMenu.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			dropdown.classList.toggle('max-lg:hidden', !open); // мобільна версія
		};
		toggle.addEventListener('click', function (e) {
			e.stopPropagation();
			setOpen(!userMenu.classList.contains('is-open'));
		});
		document.addEventListener('click', function (e) {
			if (!userMenu.contains(e.target)) setOpen(false);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && userMenu.classList.contains('is-open')) {
				setOpen(false);
				toggle.focus();
			}
		});
	}

	/* ---------- Поява блоків при прокрутці ---------- */
	var revealEls = document.querySelectorAll('[data-reveal]');
	if (reduceMotion || !('IntersectionObserver' in window)) {
		revealEls.forEach(function (el) { el.classList.add('is-visible'); });
	} else {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
		revealEls.forEach(function (el) { io.observe(el); });
	}

	/* ---------- Паралакс плаваючих карток за курсором ---------- */
	var root = document.querySelector('[data-parallax-root]');
	if (root && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
		var layers = root.querySelectorAll('[data-depth]');
		var raf = null;
		root.addEventListener('pointermove', function (e) {
			var r = root.getBoundingClientRect();
			var x = (e.clientX - r.left) / r.width - 0.5;
			var y = (e.clientY - r.top) / r.height - 0.5;
			if (raf) cancelAnimationFrame(raf);
			raf = requestAnimationFrame(function () {
				layers.forEach(function (el) {
					var d = parseFloat(el.dataset.depth) || 0;
					el.style.translate = (-x * d).toFixed(1) + 'px ' + (-y * d).toFixed(1) + 'px';
				});
			});
		});
		root.addEventListener('pointerleave', function () {
			layers.forEach(function (el) { el.style.translate = ''; });
		});
		layers.forEach(function (el) { el.style.transition = 'translate .4s ease-out'; });
	}

	/* ---------- Таймер аукціону ---------- */
	document.querySelectorAll('[data-countdown]').forEach(function (el) {
		var end = parseInt(el.dataset.countdown, 10) * 1000;
		var pad = function (n) { return String(n).padStart(2, '0'); };
		var tick = function () {
			var left = Math.max(0, end - Date.now());
			var s = Math.floor(left / 1000);
			var d = Math.floor(s / 86400);
			var h = Math.floor((s % 86400) / 3600);
			var m = Math.floor((s % 3600) / 60);
			el.textContent = (d ? d + 'д ' : '') + pad(h) + ':' + pad(m) + ':' + pad(s % 60);
		};
		tick();
		setInterval(tick, 1000);
	});
})();
