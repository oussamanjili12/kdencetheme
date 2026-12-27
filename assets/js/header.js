/* ==========================================================================
   FixGeekGuide header: mobile drawer, More dropdown, search panel, compact scroll
   ========================================================================== */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var header = document.getElementById('siteHeader');
		var menuToggle = document.getElementById('menuToggle');
		var navList = document.getElementById('navList');
		var searchBtn = document.getElementById('searchToggle');
		var searchPanel = document.getElementById('searchPanel');
		var dropdowns = document.querySelectorAll('.nav-list .has-dropdown');

		var closeDropdowns = function () {
			dropdowns.forEach(function (item) {
				item.classList.remove('open');
				var btn = item.querySelector(':scope > button');
				if (btn) { btn.setAttribute('aria-expanded', 'false'); }
			});
		};

		var closeDrawer = function () {
			if (navList && menuToggle) {
				navList.classList.remove('open');
				menuToggle.setAttribute('aria-expanded', 'false');
				menuToggle.setAttribute('aria-label', 'Open menu');
			}
		};

		// 1. Mobile drawer.
		if (menuToggle && navList) {
			menuToggle.addEventListener('click', function () {
				var isOpen = navList.classList.toggle('open');
				menuToggle.setAttribute('aria-expanded', String(isOpen));
				menuToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
			});
		}

		// 2. "More" dropdown (clipped previously by nav overflow-x: auto).
		dropdowns.forEach(function (item) {
			var btn = item.querySelector(':scope > button');
			if (!btn) { return; }
			btn.addEventListener('click', function (event) {
				event.stopPropagation();
				var willOpen = !item.classList.contains('open');
				closeDropdowns();
				item.classList.toggle('open', willOpen);
				btn.setAttribute('aria-expanded', String(willOpen));
			});
		});

		// 3. Search panel.
		if (searchBtn && searchPanel) {
			searchBtn.addEventListener('click', function () {
				searchPanel.hidden = !searchPanel.hidden;
				searchBtn.setAttribute('aria-expanded', String(!searchPanel.hidden));
				if (!searchPanel.hidden) {
					var input = searchPanel.querySelector('input[type="search"]');
					if (input) { input.focus(); }
				}
			});
		}

		// 4. Close dropdown / drawer on outside click or Escape.
		document.addEventListener('click', function (event) {
			if (event.target.closest && event.target.closest('.has-dropdown')) { return; }
			closeDropdowns();
			if (navList && navList.classList.contains('open') &&
				!event.target.closest('#menuToggle') && !event.target.closest('#navList')) {
				closeDrawer();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeDropdowns();
				closeDrawer();
				if (searchPanel && searchBtn) {
					searchPanel.hidden = true;
					searchBtn.setAttribute('aria-expanded', 'false');
				}
			}
		});

		// 5. Compact header on scroll: hides the logo row so the nav stays visible.
		if (header) {
			var onScroll = function () {
				header.classList.toggle('is-scrolled', window.scrollY > 120);
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		}
	});
})();
