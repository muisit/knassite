// Interactie voor de hele site. Zonder JavaScript blijven alle pagina's leesbaar.
(() => {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // --- Scrollen naar secties ---------------------------------------------

  // Ruimte die de plakkende kopbalk (en eventueel de Snel naar-balk) bovenaan inneemt.
  const stickyOffset = () => {
    const nav = $('.k-sectionnav');
    if (nav) return parseFloat(getComputedStyle(nav).top) + nav.offsetHeight;
    return $('.k-header')?.offsetHeight ?? 0;
  };

  // Een sectiekop telt vanaf het begin van zijn sectie.
  const sectionTop = (target) => {
    const section = target.closest('section');
    const anchor = section && section !== target && section.querySelector('h2') === target ? section : target;
    return anchor.getBoundingClientRect().top - stickyOffset() - (anchor.tagName === 'SECTION' ? 0 : 16);
  };

  const scrollToSection = (target) => {
    window.scrollTo({ top: sectionTop(target) + window.scrollY, behavior: reducedMotion() ? 'auto' : 'smooth' });
  };

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest('a[href^="#"]');
    const target = link && document.getElementById(link.getAttribute('href').slice(1));
    if (!target) return;
    event.preventDefault();
    if (link.classList.contains('k-skip-link')) target.focus();
    else scrollToSection(target);
  });

  const initialSection = document.getElementById(document.body.dataset.scrollTo);
  if (initialSection) window.addEventListener('load', () => scrollToSection(initialSection));

  // --- Menu ----------------------------------------------------------------

  const header = $('.k-header');
  const triggers = $$('.k-header__nav-trigger', header);
  const hamburger = $('.k-header__hamburger', header);
  const drawer = $('#k-mobile-nav');

  const setExpanded = (button, open) => {
    button.setAttribute('aria-expanded', String(open));
    document.getElementById(button.getAttribute('aria-controls')).hidden = !open;
  };
  const openTrigger = () => triggers.find((button) => button.getAttribute('aria-expanded') === 'true');
  const closeMenus = (except) => triggers.forEach((button) => { if (button !== except) setExpanded(button, false); });

  const setDrawer = (open) => {
    if (open) drawer.style.top = `${header.getBoundingClientRect().bottom}px`;
    setExpanded(hamburger, open);
    hamburger.setAttribute('aria-label', open ? 'Menu sluiten' : 'Menu openen');
    document.body.style.overflow = open ? 'hidden' : '';
    // Achter de open lade mag niets bereikbaar zijn met toetsenbord of schermlezer.
    [$('#main'), $('footer')].forEach((el) => el?.toggleAttribute('inert', open));
  };

  triggers.forEach((button) => {
    button.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') !== 'true';
      closeMenus(button);
      setExpanded(button, open);
    });
    const item = button.closest('li');
    item.addEventListener('focusout', (event) => {
      if (!item.contains(event.relatedTarget)) setExpanded(button, false);
    });
  });

  hamburger.addEventListener('click', () => setDrawer(drawer.hidden));
  $$('.k-drawer__trigger', drawer).forEach((button) => button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    $$('.k-drawer__trigger', drawer).forEach((other) => setExpanded(other, false));
    setExpanded(button, open);
  }));

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const open = openTrigger();
    if (open) {
      open.focus();
      setExpanded(open, false);
    } else if (!drawer.hidden) {
      setDrawer(false);
      hamburger.focus();
    }
  });
  document.addEventListener('mousedown', (event) => { if (!header.contains(event.target)) closeMenus(); });
  window.matchMedia('(min-width: 64em)').addEventListener('change', (mq) => { if (mq.matches && !drawer.hidden) setDrawer(false); });

  // --- "Snel naar"-balk ----------------------------------------------------

  const sectionList = $('.k-sectionnav__list');
  if (sectionList) {
    const links = $$('.k-sectionnav__link', sectionList);
    let active = '';
    let frame = 0;
    const update = () => {
      sectionList.classList.toggle('has-more', sectionList.scrollWidth - sectionList.clientWidth - sectionList.scrollLeft > 4);
      const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
      let current = '';
      links.forEach((link) => {
        const el = document.getElementById(link.dataset.id);
        if (el && sectionTop(el) <= 24) current = link.dataset.id;
      });
      if (atBottom && current) current = links[links.length - 1].dataset.id;
      if (current === active) return;
      active = current;
      links.forEach((link) => {
        if (link.dataset.id !== active) return link.removeAttribute('aria-current');
        link.setAttribute('aria-current', 'location');
        if (sectionList.scrollWidth > sectionList.clientWidth) {
          sectionList.scrollTo({ left: link.offsetLeft - (sectionList.clientWidth - link.offsetWidth) / 2, behavior: 'smooth' });
        }
      });
    };
    const schedule = () => {
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(update);
    };
    update();
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    sectionList.addEventListener('scroll', schedule, { passive: true });
  }

  // --- Tabbladen en schakelaars (wapens, ranglijsten, reglement) -----------

  $$('[data-toggle]').forEach((button) => {
    const group = button.dataset.toggle;
    const buttons = () => $$(`[data-toggle="${group}"]`);
    const select = (value) => {
      buttons().forEach((other) => {
        const on = other.dataset.value === value;
        if (other.getAttribute('role') === 'tab') {
          other.setAttribute('aria-selected', String(on));
          other.tabIndex = on ? 0 : -1;
        } else {
          other.setAttribute('aria-pressed', String(on));
        }
        other.classList.toggle('is-active', on);
      });
      $$(`[data-panel="${group}"]`).forEach((panel) => { panel.hidden = panel.dataset.value !== value; });
    };
    button.addEventListener('click', () => select(button.dataset.value));
    if (button.getAttribute('role') === 'tab') {
      button.addEventListener('keydown', (event) => {
        const all = buttons();
        const index = all.indexOf(button);
        const next = { ArrowRight: index + 1, ArrowDown: index + 1, ArrowLeft: index - 1, ArrowUp: index - 1, Home: 0, End: all.length - 1 }[event.key];
        if (next === undefined) return;
        event.preventDefault();
        const target = all[(next + all.length) % all.length];
        select(target.dataset.value);
        target.focus();
      });
    }
  });

  // --- Filters (kalender en nieuws) ----------------------------------------

  const setCount = (count) => {
    $('[data-count]').textContent = count;
    const noun = $('[data-count-noun]');
    noun.textContent = count === 1 ? noun.dataset.one : noun.dataset.many;
  };
  const pressButtons = (form, name, value) => $$(`button[name="${name}"]`, form).forEach((button) => {
    const on = button.value === value;
    button.setAttribute('aria-pressed', String(on));
    button.classList.toggle('is-active', on);
  });
  const replaceQuery = (path, params) => {
    const query = new URLSearchParams(Object.entries(params).filter(([, value]) => value)).toString();
    history.replaceState(history.state, '', path + (query ? `?${query}` : ''));
  };

  const calendar = $('[data-calendar]');
  if (calendar) {
    const fields = calendar.elements;
    const hidden = $('input[type="hidden"][name="wapen"]', calendar);
    const defaultKind = calendar.dataset.defaultKind;

    const apply = () => {
      const search = fields.zoek.value.trim().toLowerCase();
      const weapon = hidden.value;
      const kind = fields.soort.value;
      const month = fields.maand.value;
      let count = 0;
      $$('[data-event]').forEach((el) => {
        const show = (!search || el.dataset.search.includes(search))
          && (weapon === 'Alle' || el.dataset.weapons.includes(weapon.toLowerCase()))
          && (month === 'alle' || el.dataset.month === month)
          && el.dataset.kinds.split(' ').includes(kind);
        el.hidden = !show;
        if (show) count += 1;
      });
      $$('.k-calendar-month').forEach((section) => { section.hidden = !$('[data-event]:not([hidden])', section); });
      setCount(count);
      $('[data-empty]').hidden = count > 0;
      $('.k-calendar-count [data-reset]').hidden = !(search || weapon !== 'Alle' || month !== 'alle' || kind !== 'alle');
      $$('[data-calendar-title]').forEach((el) => { el.textContent = kind === 'nk' ? 'Nederlandse kampioenschappen' : 'Wedstrijdkalender'; });
      const intro = $('[data-calendar-intro]');
      intro.textContent = kind === 'nk' ? intro.dataset.introNk : intro.dataset.introAlle;
      replaceQuery(calendar.getAttribute('action'), {
        zoek: fields.zoek.value.trim(),
        wapen: weapon === 'Alle' ? '' : weapon,
        soort: kind === defaultKind ? '' : kind,
        maand: month === 'alle' ? '' : month,
      });
    };

    calendar.addEventListener('submit', (event) => {
      event.preventDefault();
      if (event.submitter?.name === 'wapen') {
        hidden.value = event.submitter.value;
        pressButtons(calendar, 'wapen', hidden.value);
      }
      apply();
    });
    calendar.addEventListener('input', apply);
    $$('[data-reset]').forEach((link) => link.addEventListener('click', (event) => {
      event.preventDefault();
      fields.zoek.value = '';
      hidden.value = 'Alle';
      fields.soort.value = 'alle';
      fields.maand.value = 'alle';
      pressButtons(calendar, 'wapen', 'Alle');
      apply();
    }));
  }

  const news = $('[data-news]');
  if (news) {
    // Bredere filters uit de footer en oude adressen; gelijk aan NEWS_COMBINED_FILTERS in app/content.php.
    const combined = { 'alle-uitslagen': ['topsport', 'wedstrijden'], uitslagen: ['topsport'], 'ek-wk': ['topsport'], nk: ['wedstrijden'] };
    const hidden = $('input[type="hidden"][name="onderwerp"]', news);
    const search = news.elements.q;
    const pageSize = Number(news.dataset.pageSize);
    let limit = Math.max(pageSize, Number(new URLSearchParams(location.search).get('aantal')) || 0);

    const apply = () => {
      const slug = hidden.value;
      const groups = combined[slug] ?? (slug ? [slug] : []);
      const q = search.value.trim().toLowerCase();
      let count = 0;
      $$('[data-item]').forEach((item) => {
        const match = (!groups.length || groups.includes(item.dataset.group)) && (!q || item.dataset.search.includes(q));
        if (match) count += 1;
        item.hidden = !match || count > limit;
      });
      setCount(count);
      $('[data-empty]').hidden = count > 0;
      $('[data-more]').hidden = count <= limit;
      $('[data-remaining]').textContent = Math.max(0, count - limit);
      $('.k-calendar-count [data-reset]').hidden = !(groups.length || q);
      $$('button[name="onderwerp"]', news).forEach((button) => {
        const on = button.value ? groups.includes(button.value) : !groups.length;
        button.setAttribute('aria-pressed', String(on));
        button.classList.toggle('is-active', on);
      });
    };
    const filter = () => {
      limit = pageSize;
      apply();
      replaceQuery(news.getAttribute('action'), { onderwerp: hidden.value, q: search.value.trim() });
    };

    news.addEventListener('submit', (event) => {
      event.preventDefault();
      if (event.submitter?.name === 'onderwerp') hidden.value = event.submitter.value;
      filter();
    });
    search.addEventListener('input', filter);
    $$('[data-reset]').forEach((link) => link.addEventListener('click', (event) => {
      event.preventDefault();
      hidden.value = '';
      search.value = '';
      filter();
    }));
    $('[data-more] a').addEventListener('click', (event) => {
      event.preventDefault();
      limit += pageSize;
      apply();
    });
  }

  // --- Nieuwsartikel in een venster ----------------------------------------

  let dialog = null;
  let opener = null;
  let pushed = false;
  const listTitle = document.title;

  const closeDialog = () => {
    if (!dialog) return;
    dialog.remove();
    dialog = null;
    pushed = false;
    document.body.style.overflow = '';
    document.title = listTitle;
    opener?.focus({ preventScroll: true });
  };

  const requestClose = () => {
    if (pushed) history.back();
    else {
      history.replaceState(null, '', $('[data-article-close]', dialog).getAttribute('href'));
      closeDialog();
    }
  };

  const activate = (element) => {
    dialog = element;
    document.body.style.overflow = 'hidden';
    $('[data-article-close]', dialog).focus();
    dialog.addEventListener('click', (event) => {
      const outside = event.target === dialog || event.target.hasAttribute('data-article-backdrop');
      // Alleen op de nieuwspagina staat de lijst al achter het venster.
      if (news && (outside || event.target.closest('[data-article-close]'))) {
        event.preventDefault();
        requestClose();
      }
    });
  };

  document.addEventListener('keydown', (event) => {
    if (!dialog) return;
    if (event.key === 'Escape') requestClose();
    if (event.key !== 'Tab') return;
    // Focus blijft binnen het venster zolang het open is.
    const focusable = $$('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])', dialog);
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  });

  if ($('[data-article]')) activate($('[data-article]'));

  if (news) {
    $('.k-news-grid').addEventListener('click', async (event) => {
      const link = event.target.closest('a.k-card__link');
      if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      try {
        const response = await fetch(link.href);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const element = document.importNode($('[data-article]', page), true);
        history.pushState({ article: true }, '', link.href);
        document.title = page.title;
        document.body.append(element);
        opener = link;
        pushed = true;
        activate(element);
      } catch {
        location.href = link.href;
      }
    });
    window.addEventListener('popstate', () => {
      if (location.pathname === new URL(news.action).pathname) closeDialog();
      else location.reload();
    });
  }
})();
