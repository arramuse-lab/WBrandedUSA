/**
 * Interactive Live Preview Token Switcher (mirrors inc/settings.php formulas).
 */
(function () {
	'use strict';

	var PRESETS = {
		'liquid-glass': {
			borderless: false,
			ambient_glow: true,
			box_radius: 14,
			glass_opacity: 42,
			glass_blur: 20,
			color_canvas: '#e5ebf0',
			color_surface: '#ffffff',
			color_accent: '#141d26',
			color_accent_hover: '#2a3948',
			color_heading: '#111821',
			color_body: '#2e3b47',
			color_muted: '#52606d'
		},
		'studio-lookbook': {
			borderless: false,
			ambient_glow: false,
			box_radius: 10,
			glass_opacity: 96,
			glass_blur: 6,
			color_canvas: '#dee4e8',
			color_surface: '#ffffff',
			color_accent: '#18222d',
			color_accent_hover: '#28384a',
			color_heading: '#18222d',
			color_body: '#2c3844',
			color_muted: '#56616a'
		},
		'flat-box': {
			borderless: false,
			ambient_glow: false,
			box_radius: 0,
			glass_opacity: 100,
			glass_blur: 0,
			color_canvas: '#f5f6f7',
			color_surface: '#ffffff',
			color_accent: '#111111',
			color_accent_hover: '#333333',
			color_heading: '#111111',
			color_body: '#262626',
			color_muted: '#555555'
		},
		'midnight-glass': {
			borderless: false,
			ambient_glow: true,
			box_radius: 14,
			glass_opacity: 16,
			glass_blur: 22,
			color_canvas: '#090a0d',
			color_surface: '#1c2029',
			color_accent: '#c9b38c',
			color_accent_hover: '#dfceae',
			color_heading: '#f8f6f2',
			color_body: '#d8d3c8',
			color_muted: '#a39e93'
		}
	};

	function hexToRgb(hex) {
		var clean = String(hex || '#ffffff').replace('#', '');
		if (clean.length === 3) {
			clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
		}
		var n = parseInt(clean, 16);
		return ((n >> 16) & 255) + ', ' + ((n >> 8) & 255) + ', ' + (n & 255);
	}

	function luminance(hex) {
		var clean = String(hex || '#ffffff').replace('#', '');
		var rgb = [
			parseInt(clean.slice(0, 2), 16) / 255,
			parseInt(clean.slice(2, 4), 16) / 255,
			parseInt(clean.slice(4, 6), 16) / 255
		].map(function (c) {
			return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
		});
		return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
	}

	var state = Object.assign({ preset: 'liquid-glass' }, PRESETS['liquid-glass']);

	function applyTokens() {
		var root = document.documentElement;
		var isDark = luminance(state.color_canvas) < 0.24;
		var accentInk = luminance(state.color_accent) > 0.34 ? '#090a0d' : '#ffffff';
		var surfaceRgb = hexToRgb(state.color_surface);
		var headingRgb = hexToRgb(state.color_heading);
		var accentRgb = hexToRgb(state.color_accent);
		var alpha = Math.round(Math.max(5, Math.min(100, state.glass_opacity))) / 100;
		var navAlpha = Math.min(0.96, Math.max(alpha + 0.28, isDark ? 0.68 : 0.76)).toFixed(2);
		var pillAlpha = Math.min(0.98, Math.max(alpha + 0.24, isDark ? 0.62 : 0.72)).toFixed(2);
		var modalAlpha = Math.min(0.98, Math.max(alpha + 0.44, isDark ? 0.92 : 0.90)).toFixed(2);
		var r = state.box_radius;
		var pillR = Math.min(16, Math.max(r, r === 0 ? 0 : 12));
		var btnR = (state.preset === 'studio-lookbook' || state.preset === 'flat-box') ? 0 : Math.min(999, Math.max(4, r));

		root.style.setProperty('--wbu-canvas', state.color_canvas);
		root.style.setProperty('--wbu-surface', state.color_surface);
		root.style.setProperty('--wbu-surface-rgb', surfaceRgb);
		root.style.setProperty('--wbu-glass-alpha', String(alpha));
		root.style.setProperty('--wbu-glass-bg', 'rgba(' + surfaceRgb + ',' + alpha + ')');
		root.style.setProperty('--wbu-nav-bg', 'rgba(' + surfaceRgb + ',' + navAlpha + ')');
		root.style.setProperty('--wbu-pill-bg', 'rgba(' + surfaceRgb + ',' + pillAlpha + ')');
		root.style.setProperty('--wbu-modal-bg', 'rgba(' + surfaceRgb + ',' + modalAlpha + ')');
		root.style.setProperty('--wbu-glass-blur', state.glass_blur + 'px');
		root.style.setProperty('--wbu-radius', r + 'px');
		root.style.setProperty('--wbu-pill-radius', pillR + 'px');
		root.style.setProperty('--wbu-btn-radius', btnR + 'px');
		root.style.setProperty('--wbu-accent', state.color_accent);
		root.style.setProperty('--wbu-accent-rgb', accentRgb);
		root.style.setProperty('--wbu-accent-hover', state.color_accent_hover);
		root.style.setProperty('--wbu-accent-contrast', accentInk);
		root.style.setProperty('--wbu-heading', state.color_heading);
		root.style.setProperty('--wbu-heading-rgb', headingRgb);
		root.style.setProperty('--wbu-body', state.color_body);
		root.style.setProperty('--wbu-muted', state.color_muted);
		root.style.setProperty('--wbu-border', isDark ? 'rgba(255,255,255,0.14)' : 'rgba(' + headingRgb + ',0.12)');
		root.style.setProperty('--wbu-shadow', isDark
			? '0 18px 48px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.08)'
			: '0 14px 36px rgba(17, 24, 33, 0.09), inset 0 1px 0 rgba(255, 255, 255, 0.65)');
		root.style.setProperty('--wbu-glow-1', isDark ? 'rgba(201,179,140,0.18)' : 'rgba(255,255,255,0.85)');
		root.style.setProperty('--wbu-glow-2', isDark ? 'rgba(130,148,178,0.14)' : 'rgba(201,179,140,0.20)');
		root.style.setProperty('--wbu-glow-3', isDark ? 'rgba(168,140,96,0.10)' : 'rgba(176,198,218,0.34)');

		document.body.classList.remove('wbu-preset-liquid-glass', 'wbu-preset-studio-lookbook', 'wbu-preset-flat-box', 'wbu-preset-midnight-glass');
		document.body.classList.add('wbu-preset-' + state.preset);
		document.body.classList.toggle('wbu-scheme-dark', isDark);
		document.body.classList.toggle('wbu-scheme-light', !isDark);
		document.body.classList.toggle('wbu-borderless', Boolean(state.borderless));
		document.body.classList.toggle('wbu-ambient-on', Boolean(state.ambient_glow));
	}

	function syncInputs() {
		document.querySelectorAll('[data-preview-preset]').forEach(function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-preview-preset') === state.preset);
		});
		var opacity = document.getElementById('pv-opacity');
		var blur = document.getElementById('pv-blur');
		var radius = document.getElementById('pv-radius');
		var borderless = document.getElementById('pv-borderless');
		var accent = document.getElementById('pv-accent');
		if (opacity) opacity.value = state.glass_opacity;
		if (blur) blur.value = state.glass_blur;
		if (radius) radius.value = state.box_radius;
		if (borderless) borderless.checked = Boolean(state.borderless);
		if (accent) accent.value = state.color_accent;
	}

	window.wbuApplyPreviewPreset = function (name) {
		if (!PRESETS[name]) return;
		state = Object.assign({ preset: name }, PRESETS[name]);
		syncInputs();
		applyTokens();
	};

	document.addEventListener('DOMContentLoaded', function () {
		var params = new URLSearchParams(window.location.search);
		var qPreset = params.get('preset');
		if (qPreset && PRESETS[qPreset]) {
			state = Object.assign({ preset: qPreset }, PRESETS[qPreset]);
		}
		if (params.get('hidebar') === '1') {
			var barEl = document.getElementById('wbu-preview-bar');
			if (barEl) barEl.hidden = true;
			document.body.classList.remove('wbu-has-preview-bar');
		}

		document.querySelectorAll('[data-preview-preset]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				window.wbuApplyPreviewPreset(btn.getAttribute('data-preview-preset'));
			});
		});

		var opacity = document.getElementById('pv-opacity');
		var blur = document.getElementById('pv-blur');
		var radius = document.getElementById('pv-radius');
		var borderless = document.getElementById('pv-borderless');
		var accent = document.getElementById('pv-accent');
		var toggleBtn = document.getElementById('pv-collapse-btn');
		var bar = document.getElementById('wbu-preview-bar');

		if (opacity) opacity.addEventListener('input', function () { state.glass_opacity = parseInt(opacity.value, 10); applyTokens(); });
		if (blur) blur.addEventListener('input', function () { state.glass_blur = parseInt(blur.value, 10); applyTokens(); });
		if (radius) radius.addEventListener('input', function () { state.box_radius = parseInt(radius.value, 10); applyTokens(); });
		if (borderless) borderless.addEventListener('change', function () { state.borderless = borderless.checked; applyTokens(); });
		if (accent) accent.addEventListener('input', function () { state.color_accent = accent.value; state.color_accent_hover = accent.value; applyTokens(); });
		if (toggleBtn && bar) {
			toggleBtn.addEventListener('click', function () {
				var collapsed = bar.classList.toggle('is-collapsed');
				toggleBtn.textContent = collapsed ? 'Theme Presets' : 'Hide';
			});
		}

		syncInputs();
		applyTokens();
	});
})();
