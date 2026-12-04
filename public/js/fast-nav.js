/**
 * BK Packages ERP — Instant PJAX Navigation Engine (v2)
 * Eliminates full-page Tailwind CDN re-parses, font reloads, and sidebar rebuilds.
 * Features:
 *  - Instant 0ms memory cache (stale-while-revalidate, 60s TTL)
 *  - Zero-flood pointerdown prefetch (only fetches the exact link being clicked)
 *  - Automatic cache clear on form submissions
 *  - Full browser Back/Forward (popstate) and DOMContentLoaded script shim
 */
(function () {
  'use strict';

  const CACHE_TTL_MS = 60000;
  const MAX_CACHE_ENTRIES = 25;
  const pageCache = new Map();
  const inflight = new Map();
  let activeNavToken = 0;

  function isEligibleLink(a) {
    if (!a || !a.href) return false;
    if (a.hasAttribute('download') || a.hasAttribute('data-no-pjax')) return false;
    if (a.target && a.target !== '_self') return false;
    const rawHref = a.getAttribute('href') || '';
    if (rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
      return false;
    }

    let url;
    try {
      url = new URL(a.href, window.location.origin);
    } catch (e) {
      return false;
    }

    if (url.origin !== window.location.origin) return false;

    const skipPrefixes = ['/logout', '/login', '/reports/receipt', '/documents/', '/petty-cash/print'];
    if (skipPrefixes.some((p) => url.pathname.startsWith(p))) return false;
    if (url.pathname.endsWith('/slip') || url.pathname.endsWith('/print')) return false;

    return true;
  }

  function cacheKey(urlStr) {
    const u = new URL(urlStr, window.location.origin);
    return u.pathname + u.search;
  }

  function setProgress(pct, visible) {
    const bar = document.getElementById('pjax-progress');
    if (!bar) return;
    bar.style.width = pct + '%';
    bar.style.opacity = visible ? '1' : '0';
  }

  function fetchHtml(urlStr) {
    const key = cacheKey(urlStr);
    if (inflight.has(key)) {
      return inflight.get(key);
    }

    const p = fetch(urlStr, {
      method: 'GET',
      credentials: 'same-origin',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-BK-PJAX': '1',
        'Accept': 'text/html'
      }
    })
      .then(async (res) => {
        if (!res.ok || res.redirected && new URL(res.url).pathname === '/login') {
          throw new Error('PJAX fallback');
        }
        const html = await res.text();
        if (pageCache.size >= MAX_CACHE_ENTRIES) {
          const oldest = pageCache.keys().next().value;
          pageCache.delete(oldest);
        }
        pageCache.set(key, { html, ts: Date.now(), finalUrl: res.url || urlStr });
        return { html, finalUrl: res.url || urlStr };
      })
      .finally(() => {
        inflight.delete(key);
      });

    inflight.set(key, p);
    return p;
  }

  function updateSidebarActiveState(pathname) {
    const navLinks = document.querySelectorAll('#sidebar nav a[href]');
    navLinks.forEach((link) => {
      let lp;
      try {
        lp = new URL(link.href, window.location.origin).pathname;
      } catch (e) {
        return;
      }
      const isMatch = lp === '/' ? pathname === '/' : (pathname === lp || pathname.startsWith(lp + '/'));
      const icon = link.querySelector('.material-symbols-outlined');
      if (isMatch) {
        link.classList.add('bg-navy-800', 'text-white', 'border-l-4', 'border-blue-500');
        link.classList.remove('text-slate-300', 'hover:bg-navy-800/60', 'hover:text-white');
        if (icon) icon.classList.add('text-blue-400');
      } else {
        link.classList.remove('bg-navy-800', 'text-white', 'border-l-4', 'border-blue-500');
        link.classList.add('text-slate-300', 'hover:bg-navy-800/60', 'hover:text-white');
        if (icon) icon.classList.remove('text-blue-400');
      }
    });
  }

  function executeContainerScripts(container) {
    if (!container) return;
    const scripts = Array.from(container.querySelectorAll('script'));
    if (scripts.length === 0) return;

    const deferredDomCallbacks = [];
    const origAddEventListener = document.addEventListener.bind(document);
    document.addEventListener = function (type, listener, options) {
      if (type === 'DOMContentLoaded' && typeof listener === 'function') {
        deferredDomCallbacks.push(listener);
        return;
      }
      return origAddEventListener(type, listener, options);
    };

    try {
      scripts.forEach((oldScript) => {
        const newScript = document.createElement('script');
        Array.from(oldScript.attributes).forEach((attr) => newScript.setAttribute(attr.name, attr.value));
        if (!oldScript.src) {
          newScript.textContent = oldScript.textContent;
        }
        oldScript.parentNode.replaceChild(newScript, oldScript);
      });
    } finally {
      document.addEventListener = origAddEventListener;
    }

    deferredDomCallbacks.forEach((cb) => {
      try {
        cb(new Event('DOMContentLoaded'));
      } catch (e) {
        console.warn('PJAX DOMContentLoaded callback error:', e);
      }
    });
  }

  function applyHtmlSwap(html, targetUrl) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');

    const newMain = doc.getElementById('pjax-main');
    const curMain = document.getElementById('pjax-main');
    if (!newMain || !curMain) {
      window.location.href = targetUrl;
      return false;
    }

    // Close any open modal & mobile sidebar
    document.body.classList.remove('overflow-hidden');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('mobile-backdrop');
    if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
      sidebar.classList.add('-translate-x-full');
      if (backdrop) backdrop.classList.add('hidden');
    }

    document.title = doc.title || document.title;

    const newHeader = doc.getElementById('pjax-header-slot');
    const curHeader = document.getElementById('pjax-header-slot');
    if (newHeader && curHeader) {
      curHeader.innerHTML = newHeader.innerHTML;
    }

    curMain.innerHTML = newMain.innerHTML;

    const newModals = doc.getElementById('pjax-modals');
    const curModals = document.getElementById('pjax-modals');
    if (newModals && curModals) {
      curModals.innerHTML = newModals.innerHTML;
    }

    const newScripts = doc.getElementById('pjax-scripts');
    const curScripts = document.getElementById('pjax-scripts');
    if (newScripts && curScripts) {
      curScripts.innerHTML = newScripts.innerHTML;
    }

    const parsedUrl = new URL(targetUrl, window.location.origin);
    updateSidebarActiveState(parsedUrl.pathname);

    executeContainerScripts(curMain);
    executeContainerScripts(curScripts);

    return true;
  }

  function isUserEditing() {
    const active = document.activeElement;
    if (active && ['INPUT', 'TEXTAREA', 'SELECT'].includes(active.tagName)) return true;
    return document.body.classList.contains('overflow-hidden');
  }

  async function navigateTo(urlStr, pushHistory = true) {
    const token = ++activeNavToken;
    const key = cacheKey(urlStr);
    const cached = pageCache.get(key);
    const isFreshCache = cached && (Date.now() - cached.ts) < CACHE_TTL_MS;

    if (isFreshCache) {
      if (pushHistory && window.location.href !== urlStr) {
        history.pushState({ pjax: true, url: urlStr }, '', urlStr);
      }
      applyHtmlSwap(cached.html, urlStr);
      window.scrollTo({ top: 0, behavior: 'instant' });

      // Stale-while-revalidate silently in background
      fetchHtml(urlStr)
        .then(({ html, finalUrl }) => {
          if (token === activeNavToken && !isUserEditing() && html !== cached.html) {
            applyHtmlSwap(html, finalUrl);
          }
        })
        .catch(() => {});
      return;
    }

    setProgress(35, true);
    try {
      const { html, finalUrl } = await fetchHtml(urlStr);
      if (token !== activeNavToken) return;
      setProgress(90, true);

      if (pushHistory && window.location.href !== finalUrl) {
        history.pushState({ pjax: true, url: finalUrl }, '', finalUrl);
      }
      applyHtmlSwap(html, finalUrl);
      window.scrollTo({ top: 0, behavior: 'instant' });
    } catch (e) {
      window.location.href = urlStr;
    } finally {
      setProgress(100, false);
      setTimeout(() => setProgress(0, false), 150);
    }
  }

  // Zero-flood pointerdown prefetch: only starts fetching the exact link the user is pressing
  document.addEventListener('pointerdown', (e) => {
    const a = e.target.closest('a');
    if (!isEligibleLink(a)) return;
    const key = cacheKey(a.href);
    const cached = pageCache.get(key);
    if (!cached || (Date.now() - cached.ts) > CACHE_TTL_MS) {
      fetchHtml(a.href).catch(() => {});
    }
  }, { passive: true });

  // Intercept clicks for instant PJAX swap
  document.addEventListener('click', (e) => {
    if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
    const a = e.target.closest('a');
    if (!isEligibleLink(a)) return;
    e.preventDefault();
    navigateTo(a.href, true);
  });

  // Handle Browser Back / Forward
  window.addEventListener('popstate', () => {
    navigateTo(window.location.href, false);
  });

  // Prevent browser bfcache from displaying locked pages when hitting Back
  window.addEventListener('pageshow', (e) => {
    if (e.persisted) {
      pageCache.clear();
      window.location.reload();
    }
  });

  // Invalidate cache on any form submission so saved/edited data is always fresh
  document.addEventListener('submit', () => {
    pageCache.clear();
  });

  window.BKFastNav = {
    navigate: (url) => navigateTo(url, true),
    prefetch: (url) => fetchHtml(url).catch(() => {}),
    clear: () => pageCache.clear()
  };
})();
