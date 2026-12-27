/* ==========================================================================
   FixGeekGuide Theme interactions
   Requires Bootstrap 5 bundle (data-bs-toggle / collapse).
   ========================================================================== */
(function () {
	'use strict';

	var config = window.kdenceTheme || {
		ajaxUrl: '',
		nonce: '',
		postsPerPage: 10,
		loadMoreLabel: 'Load more',
		loadingLabel: 'Loading…'
	};

	/* Dark mode ----------------------------------------------------------- */
	var themeToggle = document.querySelector('.wr-theme-toggle');
	var themeIcon = themeToggle ? themeToggle.querySelector('.bi') : null;
	var storedTheme = null;
	try {
		storedTheme = window.localStorage.getItem('kdence-theme');
	} catch (e) {
		storedTheme = null;
	}

	function applyDarkMode(enabled) {
		document.body.classList.toggle('dark-mode', enabled);
		document.documentElement.setAttribute('data-theme', enabled ? 'dark' : 'light');
		if (themeToggle) {
			themeToggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
		}
		if (themeIcon) {
			themeIcon.className = enabled ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
		}
		if (themeToggle) {
			var label = enabled ? 'Switch to light mode' : 'Switch to dark mode';
			themeToggle.setAttribute('aria-label', label);
			themeToggle.setAttribute('title', label);
		}
		try {
			window.localStorage.setItem('kdence-theme', enabled ? 'dark' : 'light');
		} catch (e) {
			/* storage unavailable */
		}
	}

	if (storedTheme === 'dark') {
		applyDarkMode(true);
	}

	if (themeToggle) {
		themeToggle.addEventListener('click', function () {
			applyDarkMode(!document.body.classList.contains('dark-mode'));
		});
	}

	/* AJAX Load more ----------------------------------------------------- */
	var loadMoreWrap = document.querySelector('.wr-load-more');
	var loadMoreBtn = document.getElementById('wr-load-more-btn');
	var feed = document.getElementById('wr-articles-feed');
	var loadMoreStatus = document.getElementById('wr-load-more-status');

	if (loadMoreBtn && loadMoreWrap && feed) {
		loadMoreBtn.addEventListener('click', function () {
			var offset = parseInt(loadMoreBtn.getAttribute('data-offset'), 10) || 0;
			var label = loadMoreBtn.querySelector('.wr-load-more__label');

			// Static preview / demo mode: replicate the visible rows to demo the control.
			if (!config.ajaxUrl) {
				var rows = feed.querySelectorAll('.wr-articles-row');
				if (rows.length) {
					rows.forEach(function (row) {
						feed.appendChild(row.cloneNode(true));
					});
					loadMoreBtn.setAttribute('data-offset', String(offset + rows.length * 2));
				}
				return;
			}

			loadMoreWrap.classList.add('is-loading');
			loadMoreBtn.disabled = true;
			if (label) {
				label.textContent = config.loadingLabel;
			}

			var body = new FormData();
			body.append('action', 'kdence_load_more');
			body.append('nonce', config.nonce);
			body.append('offset', String(offset));

			fetch(config.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (response) { return response.json(); })
				.then(function (result) {
					if (result && result.success && result.data) {
						var temp = document.createElement('div');
						temp.innerHTML = result.data.html;
						while (temp.firstChild) {
							feed.appendChild(temp.firstChild);
						}
						loadMoreBtn.setAttribute('data-offset', String(result.data.nextOffset));
						if (!result.data.hasMore) {
							loadMoreBtn.disabled = true;
							loadMoreWrap.classList.add('wr-load-more--inactive');
							if (loadMoreStatus) { loadMoreStatus.textContent = 'All articles loaded.'; }
						} else if (loadMoreStatus) {
							loadMoreStatus.textContent = 'More articles loaded.';
						}
					} else {
						loadMoreBtn.disabled = true;
						if (loadMoreStatus) { loadMoreStatus.textContent = 'No more articles available.'; }
					}
				})
				.catch(function () {
					loadMoreBtn.disabled = false;
					if (loadMoreStatus) { loadMoreStatus.textContent = 'Could not load more articles. Please try again.'; }
				})
				.finally(function () {
					loadMoreWrap.classList.remove('is-loading');
					if (label) {
						label.textContent = config.loadMoreLabel;
					}
				});
		});
	}

	/* Newsletter --------------------------------------------------------- */
	var subscribeForm = document.querySelector('.wr-subscribe__form');
	if (subscribeForm && config.ajaxUrl) {
		subscribeForm.addEventListener('submit', function (event) {
			var actionField = subscribeForm.querySelector('input[name="action"]');
			if (!actionField || actionField.value !== 'kdence_newsletter') {
				return;
			}
			event.preventDefault();
			var data = new FormData(subscribeForm);
			data.append('action', 'kdence_newsletter');

			var feedback = subscribeForm.querySelector('.wr-subscribe-feedback');
			if (!feedback) {
				feedback = document.createElement('div');
				feedback.className = 'wr-subscribe-feedback';
				subscribeForm.appendChild(feedback);
			}
			feedback.textContent = config.loadingLabel;

			fetch(config.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
				.then(function (response) { return response.json(); })
				.then(function (result) {
					feedback.textContent = result && result.data && result.data.message
						? result.data.message
						: 'Thanks for subscribing!';
					if (result && result.success) {
						subscribeForm.reset();
					}
				})
				.catch(function () {
					feedback.textContent = 'Could not subscribe. Please try again.';
				});
		});
	}

	// Keyboard / touch support for desktop nav dropdowns.
	var navParents = document.querySelectorAll('.wr-primary-nav .menu-item-has-children, .wr-primary-nav .cat-item:has(> ul.children)');
	navParents.forEach(function (parent) {
		var trigger = parent.querySelector(':scope > a');
		if (!trigger) { return; }
		trigger.setAttribute('aria-expanded', 'false');
		trigger.addEventListener('click', function (event) {
			var otherOpen = document.querySelector('.wr-primary-nav .is-open');
			if (otherOpen && otherOpen !== parent) { otherOpen.classList.remove('is-open'); }
			var open = parent.classList.toggle('is-open');
			trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { event.preventDefault(); }
		});
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			document.querySelectorAll('.wr-primary-nav .is-open').forEach(function (item) {
				item.classList.remove('is-open');
				var link = item.querySelector(':scope > a');
				if (link) { link.setAttribute('aria-expanded', 'false'); }
			});
		}
	});

	// Hamburger opens the topic directory downward at every screen size.
	var menuToggle = document.querySelector('.wr-menu-toggle');
	var megaMenu = document.getElementById('wrMegaMenu');
	if (menuToggle && megaMenu) {
		var setMegaState = function (open) {
			menuToggle.classList.toggle('is-open', open);
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			var icon = menuToggle.querySelector('.bi');
			if (icon) {
				icon.classList.toggle('bi-list', !open);
				icon.classList.toggle('bi-x-lg', open);
			}
			if (window.bootstrap && window.bootstrap.Collapse) {
				var collapse = window.bootstrap.Collapse.getOrCreateInstance(megaMenu, { toggle: false });
				if (open) { collapse.show(); } else { collapse.hide(); }
			} else {
				megaMenu.classList.toggle('show', open);
			}
		};
		menuToggle.addEventListener('click', function () {
			setMegaState(!megaMenu.classList.contains('show'));
		});
		document.addEventListener('click', function (event) {
			if (!megaMenu.classList.contains('show')) { return; }
			if (megaMenu.contains(event.target) || menuToggle.contains(event.target)) { return; }
			setMegaState(false);
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && megaMenu.classList.contains('show')) {
				setMegaState(false);
				menuToggle.focus();
			}
		});
	}

	// In-article TOC: open by default on desktop, collapsed on mobile.
	var tocDetails = document.querySelector('.ed-toc details');
	var tocDesktopQuery = window.matchMedia('(min-width: 768px)');
	if (tocDetails && tocDesktopQuery.matches) {
		tocDetails.open = true;
	}
	if (tocDetails && tocDesktopQuery.addEventListener) {
		tocDesktopQuery.addEventListener('change', function (event) {
			tocDetails.open = event.matches;
		});
	}

	// Highlight the current section in the table of contents.
	var tocLinks = new Map();
	document.querySelectorAll('.ed-toc a, .toc a, .toc-mobile a').forEach(function (a) {
		if (a.hash) {
			tocLinks.set(a.hash.slice(1), a);
		}
	});
	var articleHeadings = document.querySelectorAll('.ed-entry-content h2[id], .ed-entry-content h3[id], .wr-single__content h2[id], .wr-single__content h3[id]');
	if (tocLinks.size && articleHeadings.length && 'IntersectionObserver' in window) {
		var tocObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					tocLinks.forEach(function (a) { a.removeAttribute('aria-current'); });
					var active = tocLinks.get(entry.target.id);
					if (active) {
						active.setAttribute('aria-current', 'true');
					}
				}
			});
		}, { rootMargin: '0px 0px -70% 0px' });
		articleHeadings.forEach(function (heading) { tocObserver.observe(heading); });
	}

	// Inline share link copy button.
	var copyBtn = document.querySelector('.wr-share__copy');
	if (copyBtn) {
		copyBtn.addEventListener('click', function () {
			var icon = copyBtn.querySelector('.bi');
			var done = function () {
				if (icon) {
					icon.classList.remove('bi-link-45deg');
					icon.classList.add('bi-check-lg');
				}
				window.setTimeout(function () {
					if (icon) {
						icon.classList.remove('bi-check-lg');
						icon.classList.add('bi-link-45deg');
					}
				}, 1800);
			};
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(window.location.href).then(done).catch(function () {});
			}
		});
	}

	// Collapsible comments section toggle.
	var comments = document.querySelector('.wr-comments');
	if (comments) {
		var commentToggle = comments.querySelector('.wr-comments__toggle');
		if (commentToggle) {
			commentToggle.addEventListener('click', function () {
				var collapsed = comments.classList.toggle('is-collapsed');
				commentToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
			});
		}
	}


	// Post-footer Show/Hide comments toggle with first-open Disqus lazy load.
	var commentsToggle = document.querySelector('.comments-toggle');
	var commentsPanel = document.getElementById('comments-panel');
	if (commentsToggle && commentsPanel) {
		commentsToggle.addEventListener('click', function () {
			var isOpen = commentsToggle.getAttribute('aria-expanded') === 'true';
			commentsToggle.setAttribute('aria-expanded', String(!isOpen));
			var toggleLabel = commentsToggle.querySelector('.comments-toggle__label');
			if (toggleLabel) {
				toggleLabel.textContent = isOpen
					? (commentsToggle.getAttribute('data-show-label') || 'Show Comments')
					: (commentsToggle.getAttribute('data-hide-label') || 'Hide comments');
			}
			commentsPanel.hidden = isOpen;

			if (!isOpen && !commentsPanel.dataset.loaded) {
				var shortname = commentsPanel.getAttribute('data-disqus-shortname');
				if (shortname) {
					var script = document.createElement('script');
					script.src = 'https://' + shortname + '.disqus.com/embed.js';
					script.setAttribute('data-timestamp', String(+new Date()));
					script.async = true;
					document.body.appendChild(script);
				}
				commentsPanel.dataset.loaded = 'true';
			}
		});
	}


	// Reading progress bar and back-to-top button.
	var progressBar = document.querySelector('.reading-progress__bar');
	var backToTop = document.querySelector('.back-to-top');
	var updateScrollUI = function () {
		var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
		var docHeight = document.documentElement.scrollHeight - window.innerHeight;
		var pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
		if (progressBar) {
			progressBar.style.width = pct + '%';
		}
		if (backToTop) {
			backToTop.classList.toggle('is-visible', docHeight > 0 && pct >= 50);
		}
	};
	window.addEventListener('scroll', updateScrollUI, { passive: true });
	window.addEventListener('resize', updateScrollUI);
	updateScrollUI();
	if (backToTop) {
		backToTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

})();
