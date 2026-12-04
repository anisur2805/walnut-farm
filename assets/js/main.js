/**
 * Walnut Hollow Farm — front-end interactions.
 *
 * Progressive enhancement: navigation, sticky header and the hero slideshow
 * work without JS where possible, then GSAP is layered on for elegance.
 */
(function () {
	'use strict';

	var doc = document;
	var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------------------------------------------------------------------
	 * Mobile navigation
	 * ------------------------------------------------------------------ */
	var toggle = doc.querySelector('.nav-toggle');
	var nav = doc.getElementById('primary-nav');

	if (toggle && nav) {
		var scrim = doc.createElement('div');
		scrim.className = 'nav-scrim';
		scrim.setAttribute('aria-hidden', 'true');
		doc.body.appendChild(scrim);

		var setNav = function (open) {
			doc.body.classList.toggle('nav-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		};

		toggle.addEventListener('click', function () {
			setNav(!doc.body.classList.contains('nav-open'));
		});
		scrim.addEventListener('click', function () {
			setNav(false);
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				setNav(false);
			}
		});
		doc.addEventListener('keyup', function (e) {
			if (e.key === 'Escape') {
				setNav(false);
			}
		});

		var closeBtn = doc.querySelector('.nav-close');
		if (closeBtn) {
			closeBtn.addEventListener('click', function () {
				setNav(false);
			});
		}
	}

	/* ---------------------------------------------------------------------
	 * Sticky header shadow
	 * ------------------------------------------------------------------ */
	var header = doc.querySelector('[data-header]');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-stuck', window.scrollY > 12);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* ---------------------------------------------------------------------
	 * Hero slideshow
	 * ------------------------------------------------------------------ */
	var hero = doc.querySelector('[data-hero]');
	if (hero) {
		var slides = Array.prototype.slice.call(hero.querySelectorAll('[data-slide]'));
		var dots = Array.prototype.slice.call(hero.querySelectorAll('[data-hero-dot]'));
		var current = 0;
		var timer = null;
		var DURATION = 6800;

		var animateSlide = function (slide) {
			if (!window.gsap || prefersReduced || !slide) {
				return;
			}
			var items = slide.querySelectorAll('[data-hero-anim]');
			if (!items.length) {
				return;
			}
			window.gsap.fromTo(
				items,
				{ y: 28, opacity: 0 },
				{ y: 0, opacity: 1, duration: 0.9, stagger: 0.12, ease: 'power3.out', delay: 0.12, overwrite: true }
			);
		};

		var goTo = function (index) {
			if (!slides.length) {
				return;
			}
			index = (index + slides.length) % slides.length;
			slides.forEach(function (slide, i) {
				var active = i === index;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', active ? 'false' : 'true');
			});
			dots.forEach(function (dot, i) {
				var active = i === index;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-selected', active ? 'true' : 'false');
			});
			current = index;
			animateSlide(slides[index]);
		};

		var stop = function () {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		};
		var start = function () {
			if (prefersReduced || slides.length < 2) {
				return;
			}
			stop();
			timer = window.setInterval(function () {
				goTo(current + 1);
			}, DURATION);
		};

		var nextBtn = hero.querySelector('[data-hero-next]');
		var prevBtn = hero.querySelector('[data-hero-prev]');
		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo(current + 1);
				start();
			});
		}
		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo(current - 1);
				start();
			});
		}
		dots.forEach(function (dot, i) {
			dot.addEventListener('click', function () {
				goTo(i);
				start();
			});
		});

		hero.addEventListener('mouseenter', stop);
		hero.addEventListener('mouseleave', start);
		hero.addEventListener('focusin', stop);
		hero.addEventListener('focusout', start);
		doc.addEventListener('visibilitychange', function () {
			if (doc.hidden) {
				stop();
			} else {
				start();
			}
		});

		start();
	}

	/* ---------------------------------------------------------------------
	 * GSAP scroll reveals + counters
	 * ------------------------------------------------------------------ */
	if (window.gsap) {
		if (window.ScrollTrigger) {
			window.gsap.registerPlugin(window.ScrollTrigger);
		}

		if (!prefersReduced) {
			window.gsap.utils.toArray('[data-reveal]').forEach(function (el) {
				window.gsap.from(el, {
					y: 34,
					opacity: 0,
					duration: 0.9,
					ease: 'power3.out',
					scrollTrigger: { trigger: el, start: 'top 86%', once: true },
				});
			});

			window.gsap.utils.toArray('[data-banner-title]').forEach(function (el) {
				window.gsap.from(el, { y: 24, opacity: 0, duration: 0.9, ease: 'power3.out', delay: 0.1 });
			});

			window.gsap.utils.toArray('[data-count]').forEach(function (el) {
				var end = parseFloat(el.getAttribute('data-count')) || 0;
				var state = { v: 0 };
				window.gsap.to(state, {
					v: end,
					duration: 1.6,
					ease: 'power2.out',
					scrollTrigger: { trigger: el, start: 'top 92%', once: true },
					onUpdate: function () {
						el.textContent = Math.round(state.v).toString();
					},
				});
			});
		}
	}
})();
