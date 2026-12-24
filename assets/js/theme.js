/* ==========================================================================
   Windows Report Theme interactions
   Requires Bootstrap 5 bundle (data-bs-toggle / offcanvas / collapse).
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
	var storedTheme = null;
	try {
		storedTheme = window.localStorage.getItem('kdence-theme');
	} catch (e) {
		storedTheme = null;
	}

	function applyDarkMode(enabled) {
		document.body.classList.toggle('dark-mode', enabled);
		if (themeToggle) {
			themeToggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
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
						}
					} else {
						loadMoreBtn.disabled = true;
					}
				})
				.catch(function () {
					loadMoreBtn.disabled = false;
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

	/* Floating like / share ---------------------------------------------- */
	var likeBtn = document.querySelector('.wr-fab--like');
	var likeCount = document.querySelector('.wr-fab-count');
	if (likeBtn && likeCount) {
		var count = parseInt(likeCount.textContent, 10) || 267;
		try {
			if (window.localStorage.getItem('kdence-liked') === '1') {
				likeBtn.classList.add('is-liked');
				count += 1;
				likeCount.textContent = String(count);
			}
		} catch (e) {
			/* storage unavailable */
		}
		likeBtn.addEventListener('click', function () {
			var liked = likeBtn.classList.toggle('is-liked');
			likeCount.textContent = String(liked ? count + 1 : count);
			try {
				window.localStorage.setItem('kdence-liked', liked ? '1' : '0');
			} catch (e) {
				/* storage unavailable */
			}
		});
	}

	var shareBtn = document.querySelector('.wr-fab--share');
	if (shareBtn) {
		shareBtn.addEventListener('click', function () {
			if (navigator.share) {
				navigator.share({ title: document.title, url: window.location.href }).catch(function () {});
			} else if (navigator.clipboard) {
				navigator.clipboard.writeText(window.location.href).catch(function () {});
			}
		});
	}
})();
