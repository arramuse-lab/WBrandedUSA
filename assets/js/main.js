/**
 * WBrandedUSA Front-End Interactions (Zero-jQuery Deferred Vanilla JS).
 *
 * Implements:
 * 1. Accessible header search popover & mobile nav focus trap (mutual exclusion, Escape restore).
 * 2. FashionLiveMockup-inspired interactive Lookbook Hero carousel (crossfade, swipe, keyboard, pause).
 * 3. Accessible Collections, Product Details (size XS-XL + WhatsApp link), and Showcase Bag modals.
 */
(function () {
	'use strict';

	var cfg = window.wbrandedusaFront || {};
	var showcase = Array.isArray(cfg.showcase) ? cfg.showcase : [];
	var i18n = cfg.i18n || {};
	var waDigits = cfg.waDigits || '628129859997';
	var BAG_KEY = 'wbrandedusa_showcase_bag_v1';
	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	var FOCUSABLE_SEL = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

	function getFocusable(container) {
		if (!container) {
			return [];
		}
		return Array.prototype.slice.call(container.querySelectorAll(FOCUSABLE_SEL)).filter(function (el) {
			return !el.hidden && el.offsetParent !== null;
		});
	}

	/* ======================================================================
	   1. Accessible Header Search Popover & Mobile Navigation Drawer
	   ====================================================================== */

	var searchToggle = document.getElementById('wbu-search-toggle');
	var searchPopover = document.getElementById('wbu-search-popover');
	var menuToggle = document.getElementById('wbu-menu-toggle');
	var mobileNav = document.getElementById('wbu-mobile-nav');

	function closeSearch(restoreFocus) {
		if (!searchPopover || searchPopover.hidden) {
			return;
		}
		searchPopover.hidden = true;
		if (searchToggle) {
			searchToggle.setAttribute('aria-expanded', 'false');
			if (restoreFocus) {
				searchToggle.focus();
			}
		}
	}

	function closeMobileNav(restoreFocus) {
		if (!mobileNav || mobileNav.hidden) {
			return;
		}
		mobileNav.hidden = true;
		mobileNav.classList.remove('is-open');
		if (menuToggle) {
			menuToggle.setAttribute('aria-expanded', 'false');
			if (restoreFocus) {
				menuToggle.focus();
			}
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			var willOpen = searchPopover.hidden;
			closeMobileNav(false);
			searchPopover.hidden = !willOpen;
			searchToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
			if (willOpen) {
				var input = searchPopover.querySelector('input[type="search"]');
				if (input) {
					input.focus();
				}
			}
		});
	}

	if (menuToggle && mobileNav) {
		menuToggle.addEventListener('click', function () {
			var willOpen = mobileNav.hidden;
			closeSearch(false);
			mobileNav.hidden = !willOpen;
			mobileNav.classList.toggle('is-open', willOpen);
			menuToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
			if (willOpen) {
				var items = getFocusable(mobileNav);
				if (items.length) {
					items[0].focus();
				}
			}
		});

		document.addEventListener('keydown', function (e) {
			if (mobileNav.hidden) {
				return;
			}
			if (e.key === 'Escape') {
				e.preventDefault();
				closeMobileNav(true);
				return;
			}
			if (e.key === 'Tab') {
				var items = getFocusable(mobileNav);
				if (!items.length) {
					return;
				}
				var first = items[0];
				var last = items[items.length - 1];
				if (document.activeElement === menuToggle) {
					e.preventDefault();
					(e.shiftKey ? last : first).focus();
				} else if (!e.shiftKey && document.activeElement === last) {
					e.preventDefault();
					menuToggle.focus();
				} else if (e.shiftKey && document.activeElement === first) {
					e.preventDefault();
					menuToggle.focus();
				}
			}
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && searchPopover && !searchPopover.hidden) {
			e.preventDefault();
			closeSearch(true);
		}
	});

	document.addEventListener('click', function (e) {
		var target = e.target;
		if (searchPopover && !searchPopover.hidden && !searchPopover.contains(target) && searchToggle && !searchToggle.contains(target)) {
			closeSearch(false);
		}
		if (mobileNav && !mobileNav.hidden && !mobileNav.contains(target) && menuToggle && !menuToggle.contains(target)) {
			closeMobileNav(false);
		}
	});

	/* ======================================================================
	   2. Interactive Lookbook Hero Carousel
	   ====================================================================== */

	var heroStage = document.getElementById('wbu-hero-stage');
	var heroTitle = document.getElementById('wbu-hero-title');
	var heroPrice = document.getElementById('wbu-hero-price');
	var heroStatusText = document.getElementById('wbu-hero-status-text');
	var plates = heroStage ? Array.prototype.slice.call(heroStage.querySelectorAll('[data-wbu-plate]')) : [];
	var railCards = heroStage ? Array.prototype.slice.call(heroStage.querySelectorAll('[data-wbu-rail-index]')) : [];
	var dots = heroStage ? Array.prototype.slice.call(heroStage.querySelectorAll('[data-wbu-dot]')) : [];
	var pillThumbImg = document.getElementById('wbu-pill-thumb-img');
	var pillName = document.getElementById('wbu-pill-name');
	var pillSub = document.getElementById('wbu-pill-sub');
	var pillPrice = document.getElementById('wbu-pill-price');
	var prevBtn = document.getElementById('wbu-prev-btn');
	var nextBtn = document.getElementById('wbu-next-btn');
	var pauseBtn = document.getElementById('wbu-pause-btn');
	var announcer = document.getElementById('wbu-live-announcer');

	var activeIndex = 0;
	var autoPaused = reducedMotion || !cfg.autoplay;
	var autoTimer = null;

	function updateCollectionActiveMarks(idx) {
		var picks = document.querySelectorAll('[data-wbu-select-look]');
		picks.forEach(function (btn) {
			var bIdx = parseInt(btn.getAttribute('data-wbu-select-look'), 10);
			btn.classList.toggle('is-active', bIdx === idx);
		});
	}

	function setLook(nextIdx, announce) {
		if (!showcase.length) {
			return;
		}
		var count = showcase.length;
		var target = ((nextIdx % count) + count) % count;
		activeIndex = target;
		var item = showcase[target];

		if (heroStage) {
			if (!reducedMotion) {
				heroStage.classList.add('is-transitioning');
			}
			window.setTimeout(function () {
				if (heroTitle) {
					heroTitle.textContent = item.title || '';
				}
				if (heroPrice) {
					heroPrice.textContent = item.price || '';
				}
				if (heroStatusText) {
					heroStatusText.textContent = (item.brand ? item.brand + ' · ' : '') + (item.status || '');
				}
				heroStage.classList.remove('is-transitioning');
			}, reducedMotion ? 0 : 120);
		}

		plates.forEach(function (img, idx) {
			img.classList.toggle('is-active', idx === target);
		});
		railCards.forEach(function (card, idx) {
			card.classList.toggle('is-active', idx === target);
			card.setAttribute('aria-pressed', idx === target ? 'true' : 'false');
		});
		dots.forEach(function (dot, idx) {
			dot.classList.toggle('is-active', idx === target);
			dot.setAttribute('aria-selected', idx === target ? 'true' : 'false');
		});

		if (pillThumbImg && item.thumb) {
			pillThumbImg.src = item.thumb;
		}
		if (pillName) {
			pillName.textContent = item.title || '';
		}
		if (pillSub) {
			pillSub.textContent = (item.color || '') + (item.status ? ' · ' + item.status : '');
		}
		if (pillPrice) {
			pillPrice.textContent = item.price || '';
		}

		updateCollectionActiveMarks(target);

		if (announce && announcer) {
			announcer.textContent = (i18n.lookAnnounce || 'Showing look') + ': ' + item.title + ' — ' + item.price;
		}
	}

	function scheduleAuto() {
		if (autoTimer) {
			window.clearInterval(autoTimer);
			autoTimer = null;
		}
		if (!heroStage || autoPaused || showcase.length < 2) {
			return;
		}
		autoTimer = window.setInterval(function () {
			if (!activeModalKey) {
				setLook(activeIndex + 1, false);
			}
		}, 5200);
	}

	function syncPauseButton() {
		if (!pauseBtn) {
			return;
		}
		pauseBtn.setAttribute('aria-pressed', autoPaused ? 'true' : 'false');
		pauseBtn.setAttribute('aria-label', autoPaused ? (i18n.playLabel || 'Resume automatic rotation') : (i18n.pauseLabel || 'Pause automatic rotation'));
	}

	if (heroStage && showcase.length) {
		railCards.forEach(function (card) {
			card.addEventListener('click', function () {
				var idx = parseInt(card.getAttribute('data-wbu-rail-index'), 10);
				if (!isNaN(idx)) {
					setLook(idx, true);
					scheduleAuto();
				}
			});
		});

		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				var idx = parseInt(dot.getAttribute('data-wbu-dot'), 10);
				if (!isNaN(idx)) {
					setLook(idx, true);
					scheduleAuto();
				}
			});
		});

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				setLook(activeIndex - 1, true);
				scheduleAuto();
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				setLook(activeIndex + 1, true);
				scheduleAuto();
			});
		}

		if (pauseBtn) {
			syncPauseButton();
			pauseBtn.addEventListener('click', function () {
				autoPaused = !autoPaused;
				syncPauseButton();
				scheduleAuto();
			});
		}

		// Touch / pointer horizontal swipe on hero stage
		var swipeStartX = 0;
		var swipeActive = false;
		heroStage.addEventListener('pointerdown', function (e) {
			if (e.target.closest('button, a')) {
				return;
			}
			swipeStartX = e.clientX;
			swipeActive = true;
		});
		heroStage.addEventListener('pointerup', function (e) {
			if (!swipeActive) {
				return;
			}
			swipeActive = false;
			var delta = e.clientX - swipeStartX;
			if (Math.abs(delta) > 48) {
				setLook(delta < 0 ? activeIndex + 1 : activeIndex - 1, true);
				scheduleAuto();
			}
		});

		scheduleAuto();
	}

	/* ======================================================================
	   3. Accessible Modals (Collections, Product Details, Concierge Bag)
	   ====================================================================== */

	var modals = {
		collections: {
			backdrop: document.getElementById('wbu-collections-backdrop'),
			dialog: document.getElementById('wbu-collections-modal')
		},
		details: {
			backdrop: document.getElementById('wbu-details-backdrop'),
			dialog: document.getElementById('wbu-details-modal')
		},
		bag: {
			backdrop: document.getElementById('wbu-bag-backdrop'),
			dialog: document.getElementById('wbu-bag-modal')
		}
	};

	var activeModalKey = null;
	var lastTrigger = null;
	var detailsIndex = 0;
	var selectedSize = 'S';

	function openModal(key, triggerEl) {
		var entry = modals[key];
		if (!entry || !entry.backdrop || !entry.dialog) {
			return;
		}
		closeSearch(false);
		closeMobileNav(false);
		if (activeModalKey && activeModalKey !== key) {
			closeModal(activeModalKey, false);
		}
		activeModalKey = key;
		lastTrigger = triggerEl || document.activeElement;
		entry.backdrop.hidden = false;
		document.body.style.overflow = 'hidden';

		var focusables = getFocusable(entry.dialog);
		if (focusables.length) {
			focusables[0].focus();
		}
	}

	function closeModal(key, restoreFocus) {
		var entry = modals[key];
		if (!entry || !entry.backdrop) {
			return;
		}
		entry.backdrop.hidden = true;
		if (activeModalKey === key) {
			activeModalKey = null;
			document.body.style.overflow = '';
			if (restoreFocus && lastTrigger && typeof lastTrigger.focus === 'function') {
				lastTrigger.focus();
			}
		}
	}

	Object.keys(modals).forEach(function (key) {
		var entry = modals[key];
		if (!entry || !entry.backdrop) {
			return;
		}
		entry.backdrop.addEventListener('click', function (e) {
			if (e.target === entry.backdrop) {
				closeModal(key, true);
			}
		});
	});

	document.querySelectorAll('[data-wbu-close-modal]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			closeModal(btn.getAttribute('data-wbu-close-modal'), true);
		});
	});

	document.addEventListener('keydown', function (e) {
		if (!activeModalKey) {
			return;
		}
		var entry = modals[activeModalKey];
		if (!entry || !entry.dialog) {
			return;
		}
		if (e.key === 'Escape') {
			e.preventDefault();
			closeModal(activeModalKey, true);
			return;
		}
		if (e.key === 'Tab') {
			var focusables = getFocusable(entry.dialog);
			if (!focusables.length) {
				return;
			}
			var first = focusables[0];
			var last = focusables[focusables.length - 1];
			if (e.shiftKey && document.activeElement === first) {
				e.preventDefault();
				last.focus();
			} else if (!e.shiftKey && document.activeElement === last) {
				e.preventDefault();
				first.focus();
			}
		}
	});

	// Collections triggers
	var collectionsBtn = document.getElementById('wbu-collections-btn');
	var mobileCollectionsBtn = document.getElementById('wbu-mobile-collections-btn');

	if (collectionsBtn) {
		collectionsBtn.addEventListener('click', function () {
			openModal('collections', collectionsBtn);
		});
	}
	if (mobileCollectionsBtn) {
		mobileCollectionsBtn.addEventListener('click', function () {
			openModal('collections', mobileCollectionsBtn);
		});
	}

	document.querySelectorAll('[data-wbu-select-look]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var idx = parseInt(btn.getAttribute('data-wbu-select-look'), 10);
			if (isNaN(idx)) {
				return;
			}
			closeModal('collections', false);
			if (heroStage) {
				setLook(idx, true);
				heroStage.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
			} else {
				populateDetails(idx);
				openModal('details', collectionsBtn);
			}
		});
	});

	// Product Details modal population & WhatsApp deep link
	var detailsBrand = document.getElementById('wbu-details-brand');
	var detailsTitle = document.getElementById('wbu-details-modal-title');
	var detailsImg = document.getElementById('wbu-details-img');
	var detailsPrice = document.getElementById('wbu-details-price');
	var detailsStatus = document.getElementById('wbu-details-status');
	var detailsDesc = document.getElementById('wbu-details-desc');
	var sizeSelectedEl = document.getElementById('wbu-size-selected');
	var sizeBtns = Array.prototype.slice.call(document.querySelectorAll('[data-wbu-size]'));
	var detailsAddBtn = document.getElementById('wbu-details-add-btn');
	var detailsWaBtn = document.getElementById('wbu-details-wa-btn');

	function buildWaUrl(text) {
		return 'https://wa.me/' + encodeURIComponent(waDigits) + '?text=' + encodeURIComponent(text);
	}

	function updateDetailsWaLink() {
		if (!detailsWaBtn || !showcase[detailsIndex]) {
			return;
		}
		var item = showcase[detailsIndex];
		var msg = (i18n.waGreeting || 'Hello WBrandedUSA, I would like to inquire / order:') + '\n- ' + item.brand + ' ' + item.title + ' (' + item.color + ', ' + (i18n.sizeLabel || 'Size') + ': ' + selectedSize + ') — ' + item.price + ' [' + item.status + ']';
		detailsWaBtn.href = buildWaUrl(msg);
	}

	function populateDetails(idx) {
		if (!showcase[idx]) {
			return;
		}
		detailsIndex = idx;
		var item = showcase[idx];
		if (detailsBrand) {
			detailsBrand.textContent = item.brand || '';
		}
		if (detailsTitle) {
			detailsTitle.textContent = item.title || '';
		}
		if (detailsImg) {
			detailsImg.src = item.image || '';
			detailsImg.alt = item.title || '';
		}
		if (detailsPrice) {
			detailsPrice.textContent = item.price || '';
		}
		if (detailsStatus) {
			detailsStatus.textContent = (item.color || '') + (item.status ? ' · ' + item.status : '');
		}
		if (detailsDesc) {
			detailsDesc.textContent = item.description || '';
		}
		updateDetailsWaLink();
	}

	sizeBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			selectedSize = btn.getAttribute('data-wbu-size') || 'S';
			sizeBtns.forEach(function (other) {
				var sel = other === btn;
				other.classList.toggle('is-selected', sel);
				other.setAttribute('aria-checked', sel ? 'true' : 'false');
			});
			if (sizeSelectedEl) {
				sizeSelectedEl.textContent = (i18n.sizeLabel || 'Size') + ': ' + selectedSize;
			}
			updateDetailsWaLink();
		});
	});

	var shopNowBtn = document.getElementById('wbu-shop-now-btn');
	var pillAddBtn = document.getElementById('wbu-pill-add-btn');

	if (shopNowBtn) {
		shopNowBtn.addEventListener('click', function () {
			populateDetails(activeIndex);
			openModal('details', shopNowBtn);
		});
	}
	if (pillAddBtn) {
		pillAddBtn.addEventListener('click', function () {
			populateDetails(activeIndex);
			openModal('details', pillAddBtn);
		});
	}

	document.querySelectorAll('[data-wbu-open-details]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var idx = parseInt(btn.getAttribute('data-wbu-open-details'), 10);
			if (!isNaN(idx)) {
				populateDetails(idx);
				openModal('details', btn);
			}
		});
	});

	/* ======================================================================
	   4. Local Showcase Concierge Bag (when WooCommerce is inactive)
	   ====================================================================== */

	var bagBtn = document.getElementById('wbu-bag-btn');
	var bagBadge = document.getElementById('wbu-bag-badge');
	var bagBody = document.getElementById('wbu-bag-body');
	var bagWaCheckout = document.getElementById('wbu-bag-wa-checkout');
	var bagClearBtn = document.getElementById('wbu-bag-clear-btn');

	function loadBag() {
		try {
			var raw = window.localStorage.getItem(BAG_KEY);
			var parsed = raw ? JSON.parse(raw) : [];
			return Array.isArray(parsed) ? parsed : [];
		} catch (err) {
			return [];
		}
	}

	function saveBag(items) {
		try {
			window.localStorage.setItem(BAG_KEY, JSON.stringify(items));
		} catch (err) {
			// Ignore storage quota errors.
		}
	}

	function renderBag() {
		var items = loadBag();
		var totalCount = items.reduce(function (acc, it) {
			return acc + (it.qty || 1);
		}, 0);

		if (bagBadge) {
			bagBadge.textContent = String(totalCount);
		}
		if (bagBtn) {
			var label = totalCount === 1
				? (i18n.bagAriaOne || 'Shopping bag, 1 item')
				: (i18n.bagAriaMany || 'Shopping bag, %d items').replace('%d', String(totalCount));
			bagBtn.setAttribute('aria-label', label);
		}

		if (!bagBody) {
			return;
		}
		bagBody.textContent = '';

		if (!items.length) {
			var empty = document.createElement('p');
			empty.textContent = i18n.emptyBag || 'Your showcase bag is currently empty.';
			bagBody.appendChild(empty);
			if (bagClearBtn) {
				bagClearBtn.hidden = true;
			}
			if (bagWaCheckout) {
				bagWaCheckout.href = buildWaUrl(i18n.waGreeting || 'Hello WBrandedUSA, I would like to inquire about your latest pieces.');
			}
			return;
		}

		var list = document.createElement('div');
		list.className = 'wbu-bag-list';
		var lines = [i18n.waGreeting || 'Hello WBrandedUSA, I would like to order:'];

		items.forEach(function (entry, idx) {
			var piece = showcase[entry.index] || showcase[0];
			if (!piece) {
				return;
			}
			lines.push('- ' + entry.qty + 'x ' + piece.brand + ' ' + piece.title + ' (' + piece.color + ', ' + (i18n.sizeLabel || 'Size') + ': ' + entry.size + ') — ' + piece.price);

			var row = document.createElement('div');
			row.className = 'wbu-bag-row';

			var img = document.createElement('img');
			img.src = piece.thumb || piece.image;
			img.alt = piece.title;
			img.width = 48;
			img.height = 56;
			row.appendChild(img);

			var info = document.createElement('div');
			info.className = 'wbu-bag-row-info';
			var t = document.createElement('div');
			t.className = 'wbu-bag-row-title';
			t.textContent = piece.title;
			var m = document.createElement('div');
			m.className = 'wbu-bag-row-meta';
			m.textContent = (i18n.sizeLabel || 'Size') + ': ' + entry.size + ' · Qty ' + entry.qty + ' · ' + piece.price;
			info.appendChild(t);
			info.appendChild(m);
			row.appendChild(info);

			var rm = document.createElement('button');
			rm.type = 'button';
			rm.className = 'wbu-bag-remove';
			rm.textContent = '×';
			rm.setAttribute('aria-label', i18n.removeItem || 'Remove item');
			rm.addEventListener('click', function () {
				var cur = loadBag();
				cur.splice(idx, 1);
				saveBag(cur);
				renderBag();
			});
			row.appendChild(rm);
			list.appendChild(row);
		});

		bagBody.appendChild(list);
		if (bagClearBtn) {
			bagClearBtn.hidden = false;
		}
		if (bagWaCheckout) {
			bagWaCheckout.href = buildWaUrl(lines.join('\n'));
		}
	}

	if (detailsAddBtn) {
		detailsAddBtn.addEventListener('click', function () {
			var cur = loadBag();
			var found = false;
			cur.forEach(function (it) {
				if (it.index === detailsIndex && it.size === selectedSize) {
					it.qty += 1;
					found = true;
				}
			});
			if (!found) {
				cur.push({ index: detailsIndex, size: selectedSize, qty: 1 });
			}
			saveBag(cur);
			renderBag();
			closeModal('details', false);
			if (bagBtn) {
				openModal('bag', bagBtn);
			}
		});
	}

	if (bagBtn) {
		bagBtn.addEventListener('click', function () {
			renderBag();
			openModal('bag', bagBtn);
		});
	}

	if (bagClearBtn) {
		bagClearBtn.addEventListener('click', function () {
			saveBag([]);
			renderBag();
		});
	}

	renderBag();
})();
