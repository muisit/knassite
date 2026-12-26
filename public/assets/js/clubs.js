// Clubzoeker: filteren, zoeken op afstand en de kaart.
(() => {
  'use strict';

  const root = document.querySelector('[data-clubfinder]');
  if (!root) return;
  const $ = (selector) => root.querySelector(selector);
  const $$ = (selector) => [...root.querySelectorAll(selector)];

  const NL_CENTER = [52.1326, 5.2913];
  const pageSize = Number(root.dataset.pageSize);
  const list = $('.k-clubfinder__list');
  const input = $('#club-query');
  const wheelchair = $('[data-wheelchair]');
  const clubs = $$('[data-club]').map((el) => ({
    el,
    id: el.dataset.club,
    name: el.dataset.name,
    search: el.dataset.search,
    lat: Number(el.dataset.lat),
    lng: Number(el.dataset.lng),
    wheelchair: el.hasAttribute('data-wheelchair-club'),
  }));

  let origin = null; // { point, label } na zoeken op plaats of postcode
  let status = 'idle';
  let selectedId = null;
  let showAll = false;

  // --- Kaart ---------------------------------------------------------------
  let map = null;
  const markers = new Map();
  if (window.L) {
    const images = root.dataset.markerPath;
    const pin = (selected) => new L.Icon({
      iconUrl: `${images}marker-icon.png`,
      iconRetinaUrl: `${images}marker-icon-2x.png`,
      shadowUrl: `${images}marker-shadow.png`,
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      shadowSize: [41, 41],
      className: selected ? 'k-clubmap__pin is-selected' : 'k-clubmap__pin',
    });
    map = L.map($('[data-map]'), { center: NL_CENTER, zoom: 7, scrollWheelZoom: false });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>-bijdragers',
    }).addTo(map);
    markers.pins = { normal: pin(false), selected: pin(true) };
    clubs.forEach((club) => {
      const marker = L.marker([club.lat, club.lng], { icon: markers.pins.normal, title: club.name, alt: club.name });
      marker.on('click', () => select(club.id));
      markers.set(club.id, marker);
    });
  }

  const toRadians = (degrees) => degrees * (Math.PI / 180);
  const distanceKm = (from, to) => {
    const h = Math.sin(toRadians(to.lat - from.lat) / 2) ** 2
      + Math.cos(toRadians(from.lat)) * Math.cos(toRadians(to.lat)) * Math.sin(toRadians(to.lng - from.lng) / 2) ** 2;
    return 2 * 6371 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h));
  };
  const formatDistance = (km) => (km < 10 ? `${km.toFixed(1).replace('.', ',')} km` : `${Math.round(km)} km`);
  const isPostcode = (query) => /^\d{4}\s?[a-z]{0,2}$/i.test(query.trim());

  // PDOK Locatieserver (Kadaster): Nederlandse plaatsen en postcodes, zonder tracking of API-sleutel.
  async function geocode(query) {
    const postcode = query.replace(/\s+/g, '').toUpperCase();
    const params = isPostcode(query)
      ? `fq=type:postcode&q=${encodeURIComponent(`postcode:${postcode}${postcode.length === 4 ? '*' : ''}`)}`
      : `fq=${encodeURIComponent('type:(woonplaats OR gemeente)')}&q=${encodeURIComponent(query)}`;
    const response = await fetch(`https://api.pdok.nl/bzk/locatieserver/search/v3_1/free?rows=1&fl=centroide_ll&${params}`);
    if (!response.ok) return null;
    const data = await response.json();
    const match = data.response?.docs?.[0]?.centroide_ll?.match(/POINT\(([-\d.]+) ([-\d.]+)\)/);
    return match ? { lng: Number(match[1]), lat: Number(match[2]) } : null;
  }

  const pool = () => clubs.filter((club) => !wheelchair.checked || club.wheelchair);

  function results() {
    if (origin) {
      return pool()
        .map((club) => ({ ...club, distance: distanceKm(origin.point, club) }))
        .sort((a, b) => a.distance - b.distance)
        .slice(0, 8);
    }
    const q = input.value.trim().toLowerCase();
    // De server levert de clubs al op naam gesorteerd aan.
    return pool().filter((club) => !q || club.search.includes(q));
  }

  function render(fit = true) {
    const found = results();
    const visible = showAll ? found : found.slice(0, pageSize);

    clubs.forEach((club) => { club.el.hidden = true; });
    // Bij zoeken op afstand op afstand ordenen, anders de oorspronkelijke volgorde herstellen.
    const ordered = [...found, ...clubs.filter((club) => !found.some((f) => f.id === club.id))];
    ordered.forEach((club) => list.append(club.el));
    visible.forEach((club) => { club.el.hidden = false; });
    clubs.forEach((club) => {
      const distance = club.el.querySelector('.k-clubfinder__distance');
      const hit = found.find((f) => f.id === club.id);
      distance.hidden = hit?.distance === undefined;
      distance.textContent = distance.hidden ? '' : formatDistance(hit.distance);
    });

    const query = input.value.trim();
    const count = `${found.length} ${found.length === 1 ? 'locatie' : 'locaties'}${query ? ` voor “${query}”` : ''}`;
    $('[data-status]').textContent = {
      searching: 'Locatie zoeken…',
      'not-found': `Geen plaats of postcode gevonden voor “${query}”. Controleer de spelling of zoek op een plaats in de buurt.`,
      error: 'Zoeken op afstand lukt nu niet. Zoek op clubnaam of plaatsnaam.',
      idle: origin ? `De ${found.length} dichtstbijzijnde locaties bij ${origin.label}` : count,
    }[status];
    $('.k-calendar-count [data-reset]').hidden = !(query || origin);
    $('[data-empty]').hidden = found.length > 0 || status !== 'idle';
    $('[data-more]').hidden = showAll || found.length <= pageSize;
    $('[data-total]').textContent = found.length;
    showSelection(found);

    if (map) {
      const shown = new Set(found.map((club) => club.id));
      markers.forEach((marker, id) => {
        if (id === 'pins') return;
        if (shown.has(id)) marker.addTo(map);
        else marker.remove();
      });
      if (fit) {
        if (!found.length) map.setView(NL_CENTER, 7);
        else map.fitBounds(L.latLngBounds(found.map((club) => [club.lat, club.lng])), { padding: [16, 16], maxZoom: 12 });
      }
    }
  }

  function showSelection(found) {
    const current = found.some((club) => club.id === selectedId) ? selectedId : '';
    $$('[data-profile]').forEach((profile) => {
      profile.hidden = profile.dataset.profile !== current;
      const heading = profile.querySelector('h2');
      if (profile.hidden) heading.removeAttribute('id');
      else heading.id = 'club-profile-title';
    });
    clubs.forEach((club) => {
      const on = club.id === current;
      club.el.querySelector('button').setAttribute('aria-pressed', String(on));
      const marker = markers.get(club.id);
      if (marker) {
        marker.setIcon(on ? markers.pins.selected : markers.pins.normal);
        marker.setZIndexOffset(on ? 1000 : 0);
      }
    });
  }

  function select(id) {
    selectedId = id;
    showSelection(results());
    // Op smalle schermen staat het profiel onder de lijst: breng het in beeld.
    requestAnimationFrame(() => {
      const heading = $('#club-profile-title');
      if (!heading) return;
      if (!window.matchMedia('(min-width: 64em)').matches) {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        heading.closest('section').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      }
      heading.focus({ preventScroll: true });
    });
  }

  clubs.forEach((club) => club.el.querySelector('button').addEventListener('click', () => select(club.id)));

  input.addEventListener('input', () => {
    origin = null;
    status = 'idle';
    showAll = false;
    render();
  });
  wheelchair.addEventListener('change', () => render());
  $('[data-more]').addEventListener('click', () => { showAll = true; render(false); });
  $$('[data-reset]').forEach((button) => button.addEventListener('click', () => {
    input.value = '';
    origin = null;
    status = 'idle';
    selectedId = null;
    render();
  }));

  $('.k-clubfinder__search').addEventListener('submit', async (event) => {
    event.preventDefault();
    const q = input.value.trim();
    if (!q) return;
    // Een clubnaam of adres filtert al tijdens het typen.
    if (!isPostcode(q) && pool().some((club) => club.search.includes(q.toLowerCase()))) return;
    status = 'searching';
    render(false);
    try {
      const point = await geocode(q);
      if (point) {
        origin = { point, label: q };
        status = 'idle';
      } else status = 'not-found';
    } catch {
      status = 'error';
    }
    render();
  });

  render();
})();
