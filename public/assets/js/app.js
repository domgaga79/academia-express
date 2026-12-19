(function () {
  'use strict';
  const sidebar = document.getElementById('sidebar');
  const toggle = document.getElementById('sidebarToggle');
  if (sidebar) {
    const saveScroll = () => { try { sessionStorage.setItem('academia-sidebar-scroll', String(sidebar.scrollTop)); } catch (_) {} };
    sidebar.addEventListener('scroll', saveScroll, {passive:true});
    window.addEventListener('pagehide', saveScroll);
  }
  if (sidebar && toggle) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (event) => {
      if (innerWidth < 992 && sidebar.classList.contains('open') && !sidebar.contains(event.target) && !toggle.contains(event.target)) sidebar.classList.remove('open');
    });
  }
  // Delegation continues working for content inserted after a partial navigation.
  document.addEventListener('click', event => {
    const button = event.target.closest('[data-confirm]');
    if (button && !window.confirm(button.getAttribute('data-confirm') || 'Confirmar ação?')) event.preventDefault();
  });
  document.addEventListener('input', event => {
    const input = event.target.closest('input[data-mask="money"]');
    if (!input) return;
    const digits = input.value.replace(/\D/g, '');
    input.value = digits ? (parseInt(digits, 10) / 100).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
  });
  if ('serviceWorker' in navigator) window.addEventListener('load', () => navigator.serviceWorker.register('/service-worker.js').catch(() => {}));

  const page = document.querySelector('.app-shell .page-body');
  const topbar = document.querySelector('.app-shell .topbar');
  if (!page || !topbar || !window.fetch || !window.DOMParser || !window.history.pushState) return;

  let requestController = null;
  let navigationId = 0;
  const currentScroll = () => ({x: window.scrollX, y: window.scrollY});
  try { history.replaceState({...history.state, academiaScroll:currentScroll()}, '', location.href); history.scrollRestoration = 'manual'; } catch (_) {}

  function permitted(link, event) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
    if (link.target && link.target !== '_self' || link.hasAttribute('download') || link.hasAttribute('data-no-ajax')) return false;
    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin || !/\.php$/i.test(url.pathname) || url.hash) return false;
    if (/\/(?:logout|login|imprimir_[\w-]*|[\w-]*recibo|export[\w-]*)\.php$/i.test(url.pathname)) return false;
    return !!link.closest('.app-shell, .bottom-nav');
  }
  function setActive(url) {
    document.querySelectorAll('.sidebar .nav-link, .bottom-nav a').forEach(link => {
      const match = new URL(link.href, location.href).pathname === url.pathname;
      link.classList.toggle('active', match);
      if (match) link.setAttribute('aria-current', 'page'); else link.removeAttribute('aria-current');
    });
  }
  function loading(on) { document.documentElement.classList.toggle('academia-loading', on); page.setAttribute('aria-busy', String(on)); }
  async function navigate(address, opts = {}) {
    const url = new URL(address, location.href);
    if (requestController) requestController.abort();
    requestController = new AbortController();
    const myId = ++navigationId;
    loading(true);
    try {
      const response = await fetch(url.href, {credentials:'same-origin', cache:'no-store', redirect:'follow', headers:{'X-Requested-With':'AcademiaNavigation'}, signal:requestController.signal});
      if (!response.ok || new URL(response.url).origin !== location.origin) throw new Error('Resposta incompatível');
      const html = await response.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const freshPage = doc.querySelector('.app-shell .page-body');
      const freshHeader = doc.querySelector('.app-shell .topbar');
      if (!freshPage || !freshHeader) { location.assign(response.url); return; }
      if (myId !== navigationId) return;
      if (!opts.fromPop) history.replaceState({...history.state, academiaScroll:currentScroll()}, '', location.href);
      // Replace content only; the sidebar remains mounted and never jumps.
      page.replaceChildren(...Array.from(freshPage.childNodes).map(n => document.importNode(n, true)));
      const heading = topbar.querySelector('h1');
      const nextHeading = freshHeader.querySelector('h1');
      if (heading && nextHeading) heading.textContent = nextHeading.textContent;
      const subtitle = topbar.querySelector('small');
      const nextSubtitle = freshHeader.querySelector('small');
      if (subtitle && nextSubtitle) subtitle.textContent = nextSubtitle.textContent;
      document.title = doc.title;
      if (!opts.fromPop) history.pushState({academiaScroll:{x:0,y:0}}, '', response.url);
      setActive(new URL(response.url));
      sidebar?.classList.remove('open');
      const scroll = opts.scroll || {x:0,y:0};
      window.scrollTo(scroll.x || 0, scroll.y || 0);
      // Reinitialize Bootstrap components used by dynamically inserted markup.
      if (window.bootstrap) page.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    } catch (error) {
      if (error.name !== 'AbortError' && myId === navigationId) location.assign(url.href);
    } finally { if (myId === navigationId) loading(false); }
  }
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || !permitted(link, event)) return;
    event.preventDefault();
    const target = new URL(link.href, location.href);
    if (target.href === location.href) { sidebar?.classList.remove('open'); window.scrollTo(0,0); return; }
    navigate(target.href);
  });
  addEventListener('popstate', event => navigate(location.href, {fromPop:true, scroll:event.state?.academiaScroll || {x:0,y:0}}));
})();
