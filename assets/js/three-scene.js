/**
 * Walnut Hollow Farm — subtle Three.js scene for the "peace band".
 *
 * A calm, low-detail landscape: rolling hills at dusk, a warm low sun and
 * slow-drifting motes of light. Intentionally restrained — no gimmicks. The
 * section falls back to its CSS gradient if WebGL is unavailable or the
 * visitor prefers reduced motion.
 */
(function () {
	'use strict';

	var canvas = document.querySelector('[data-three-canvas]');
	if (!canvas || !window.THREE) {
		return;
	}

	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	// Opt-out for QA / automation / low-power contexts: append ?no3d to the URL.
	if (window.location.search.indexOf('no3d') !== -1) {
		return;
	}

	var THREE = window.THREE;
	var host = canvas.parentElement;
	var width = host.clientWidth || 1;
	var height = host.clientHeight || 1;

	var renderer, scene, camera, motes, sunMesh, sunGlow;
	var clock, raf = null, running = false;
	var motesSpeed = [];

	try {
		renderer = new THREE.WebGLRenderer({
			canvas: canvas,
			alpha: true,
			antialias: true,
			powerPreference: 'high-performance',
		});
	} catch (e) {
		return; // No WebGL — keep the gradient background.
	}

	renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
	renderer.setSize(width, height, false);

	scene = new THREE.Scene();
	camera = new THREE.PerspectiveCamera(52, width / height, 0.1, 120);
	camera.position.set(0, 1.7, 9);
	camera.lookAt(0, 1.2, 0);

	scene.add(new THREE.HemisphereLight(0xcdd9b0, 0x22301a, 0.95));
	var sunLight = new THREE.DirectionalLight(0xffe3ab, 0.85);
	sunLight.position.set(5, 6, 4);
	scene.add(sunLight);

	/* Warm low sun + soft glow */
	sunMesh = new THREE.Mesh(
		new THREE.IcosahedronGeometry(1.45, 1),
		new THREE.MeshBasicMaterial({ color: 0xf2c66d, transparent: true, opacity: 0.95 })
	);
	sunMesh.position.set(4.6, 3.1, -7);
	scene.add(sunMesh);

	var glowCanvas = document.createElement('canvas');
	glowCanvas.width = glowCanvas.height = 128;
	var gctx = glowCanvas.getContext('2d');
	var grad = gctx.createRadialGradient(64, 64, 0, 64, 64, 64);
	grad.addColorStop(0, 'rgba(255, 224, 150, 0.9)');
	grad.addColorStop(0.4, 'rgba(255, 205, 120, 0.35)');
	grad.addColorStop(1, 'rgba(255, 205, 120, 0)');
	gctx.fillStyle = grad;
	gctx.fillRect(0, 0, 128, 128);
	var glowTex = new THREE.CanvasTexture(glowCanvas);
	var glowMat = new THREE.SpriteMaterial({ map: glowTex, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending, opacity: 0.85 });
	sunGlow = new THREE.Sprite(glowMat);
	sunGlow.scale.set(9, 9, 1);
	sunGlow.position.copy(sunMesh.position);
	scene.add(sunGlow);

	/* Layered hill silhouettes built from a displaced plane. */
	function makeRidge(opts) {
		var geo = new THREE.PlaneBufferGeometry(64, 20, 150, 1);
		var pos = geo.attributes.position;
		for (var i = 0; i < pos.count; i++) {
			if (pos.getY(i) > 0) {
				var x = pos.getX(i);
				var h =
					Math.sin(x * opts.freq + opts.phase) * opts.amp +
					Math.sin(x * opts.freq * 2.15 + opts.phase * 1.6) * opts.amp * 0.45;
				pos.setY(i, 10 + h);
			}
		}
		pos.needsUpdate = true;
		geo.computeBoundingSphere();
		var mat = new THREE.MeshBasicMaterial({ color: opts.color, fog: false });
		var mesh = new THREE.Mesh(geo, mat);
		mesh.position.set(0, opts.horizon - 10, opts.z);
		return mesh;
	}

	scene.add(makeRidge({ horizon: -0.1, amp: 0.9, freq: 0.16, phase: 0.4, color: 0x3c5333, z: -5 }));
	scene.add(makeRidge({ horizon: -1.15, amp: 1.25, freq: 0.12, phase: 2.1, color: 0x2b3d24, z: -2.6 }));
	scene.add(makeRidge({ horizon: -2.4, amp: 1.7, freq: 0.09, phase: 4.2, color: 0x1e2c19, z: -0.4 }));

	/* Drifting motes of light */
	var COUNT = 150;
	var positions = new Float32Array(COUNT * 3);
	for (var p = 0; p < COUNT; p++) {
		positions[p * 3] = (Math.random() - 0.5) * 30;
		positions[p * 3 + 1] = Math.random() * 9 - 2.5;
		positions[p * 3 + 2] = Math.random() * 9 - 6;
		motesSpeed.push(0.12 + Math.random() * 0.35);
	}
	var moteGeo = new THREE.BufferGeometry();
	moteGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
	var moteMat = new THREE.PointsMaterial({
		color: 0xffe2a4,
		size: 0.075,
		transparent: true,
		opacity: 0.9,
		depthWrite: false,
		blending: THREE.AdditiveBlending,
		sizeAttenuation: true,
	});
	motes = new THREE.Points(moteGeo, moteMat);
	scene.add(motes);

	clock = new THREE.Clock();

	function frame() {
		raf = window.requestAnimationFrame(frame);
		var t = clock.getElapsedTime();

		// Sun: gentle rotation + bob.
		sunMesh.rotation.y += 0.0016;
		sunMesh.position.y = 3.1 + Math.sin(t * 0.35) * 0.12;
		sunGlow.position.y = sunMesh.position.y;
		glowMat.opacity = 0.72 + Math.sin(t * 0.8) * 0.1;

		// Drifting motes.
		var arr = moteGeo.attributes.position.array;
		for (var i = 0; i < COUNT; i++) {
			arr[i * 3 + 1] += motesSpeed[i] * 0.01;
			arr[i * 3] += Math.sin(t * 0.3 + i) * 0.0016;
			if (arr[i * 3 + 1] > 7) {
				arr[i * 3 + 1] = -2.5;
				arr[i * 3] = (Math.random() - 0.5) * 30;
			}
		}
		moteGeo.attributes.position.needsUpdate = true;

		// Very gentle camera sway.
		camera.position.x = Math.sin(t * 0.08) * 0.35;
		camera.lookAt(0, 1.2, 0);

		renderer.render(scene, camera);
	}

	function start() {
		if (running) {
			return;
		}
		running = true;
		clock.getDelta();
		frame();
	}
	function stop() {
		running = false;
		if (raf) {
			window.cancelAnimationFrame(raf);
			raf = null;
		}
	}

	function resize() {
		width = host.clientWidth || 1;
		height = host.clientHeight || 1;
		camera.aspect = width / height;
		camera.updateProjectionMatrix();
		renderer.setSize(width, height, false);
	}
	window.addEventListener('resize', resize, { passive: true });

	if ('IntersectionObserver' in window) {
		new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting && !document.hidden) {
						start();
					} else {
						stop();
					}
				});
			},
			{ threshold: 0.05 }
		).observe(host);
	} else {
		start();
	}

	document.addEventListener('visibilitychange', function () {
		if (document.hidden) {
			stop();
		} else {
			start();
		}
	});
})();
