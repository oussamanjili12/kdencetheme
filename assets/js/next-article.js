(() => {
  const container = document.querySelector('.next-article');
  const divider = document.getElementById('next-divider');
  if (!container) return;

  const { restUrl, postId, postDate, tags, categories } = container.dataset;

  // WordPress returns HTML entities in titles (e.g. &#8217;), so decode them safely
  const decodeEntities = (html) =>
    new DOMParser().parseFromString(html, 'text/html').documentElement.textContent;

  const formatDate = (iso) =>
    new Date(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

  async function query(params) {
    const url = new URL(restUrl);
    url.search = new URLSearchParams({
      per_page: '1',
      _embed: '1',
      exclude: postId,
      ...params,
    }).toString();

    const res = await fetch(url, {
      headers: { Accept: 'application/json' },
      signal: AbortSignal.timeout(8000),
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);

    const [post] = await res.json();
    return post ?? null;
  }

  // Prefer a shared tag (more specific), then fall back to the category.
  // For each scope, look for a newer post first, then an older one.
  async function findNextPost() {
    const scopes = [];
    if (tags) scopes.push({ tags });
    if (categories) scopes.push({ categories });

    for (const scope of scopes) {
      const newer = await query({ ...scope, after: postDate, orderby: 'date', order: 'asc' });
      if (newer) return newer;

      const older = await query({ ...scope, before: postDate, orderby: 'date', order: 'desc' });
      if (older) return older;
    }
    return null;
  }

  function buildCard(post) {
    const featured = post._embedded?.['wp:featuredmedia']?.[0];
    const imgSrc =
      featured?.media_details?.sizes?.medium_large?.source_url || featured?.source_url;
    const categoryName = post._embedded?.['wp:term']?.[0]?.[0]?.name;

    const link = document.createElement('a');
    link.className = 'next-card';
    link.href = post.link;

    const thumb = document.createElement('div');
    thumb.className = 'next-card__media';
    if (imgSrc) {
      const img = document.createElement('img');
      img.src = imgSrc;
      img.alt = '';
      img.loading = 'lazy';
      img.decoding = 'async';
      thumb.append(img);
    }

    const body = document.createElement('div');
    body.className = 'next-card__body';

    if (categoryName) {
      const cat = document.createElement('p');
      cat.className = 'next-card__category';
      cat.textContent = decodeEntities(categoryName);
      body.append(cat);
    }

    const title = document.createElement('h3');
    title.className = 'next-card__title';
    title.textContent = decodeEntities(post.title.rendered);

    const meta = document.createElement('p');
    meta.className = 'next-card__meta';
    meta.textContent = formatDate(post.date);

    body.append(title, meta);
    link.append(thumb, body);
    return link;
  }

  async function load() {
    try {
      const post = await findNextPost();
      if (!post) {
        container.hidden = true;
        if (divider) divider.hidden = true;
        return;
      }
      container.replaceChildren(buildCard(post));
    } catch (err) {
      // Keep the no-JS fallback link if the request fails
      console.warn('Next article unavailable:', err);
    }
  }

  // Load only when the section is near the viewport
  const io = new IntersectionObserver((entries, observer) => {
    if (entries.some((e) => e.isIntersecting)) {
      observer.disconnect();
      load();
    }
  }, { rootMargin: '600px 0px' });

  io.observe(container);
})();
