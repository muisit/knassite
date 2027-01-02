// De visuele editor. De pagina staat als JSON in `state.data`; de server maakt er HTML van, die in het
// iframe komt. Typen past alleen het tekstveld en de JSON aan, al het andere rendert opnieuw.
'use strict';

(() => {
  const config = JSON.parse(document.getElementById('config').textContent);
  const { schema } = config;
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const clone = (value) => JSON.parse(JSON.stringify(value));
  const frame = $('#canvas');

  const state = {
    data: config.data,
    version: config.version,
    changed: config.changed,
    csrf: config.csrf,
    images: config.images,
    selected: '',
    saved: JSON.stringify(config.data),
    history: [JSON.stringify(config.data)],
    at: 0,
    lastEdit: { key: '', time: 0 },
    text: null, // laatste cursorplek in een tekstveld: { path, cell, from, to }
    drag: null,
    image: null, // gekozen afbeelding in een tekst: { path, cell, index }
  };
  let doc; // het document in het iframe

  /* ---------- Paden en beschrijving ---------- */

  const split = (path) => (path === '' ? [] : path.split('.').map((key) => (/^\d+$/.test(key) ? Number(key) : key)));
  const get = (path, root = state.data) => split(path).reduce((node, key) => node?.[key], root);
  const set = (path, value) => {
    const keys = split(path);
    const last = keys.pop();
    keys.reduce((node, key) => node[key], state.data)[last] = value;
  };
  const parentPath = (path) => path.slice(0, path.lastIndexOf('.'));
  const indexOf = (path) => Number(path.slice(path.lastIndexOf('.') + 1));

  const partTypes = (field) => {
    let types = Object.keys(schema.parts);
    if (!field.columns) types = types.filter((type) => type !== 'columns');
    if (field.only) types = types.filter((type) => field.only.includes(type));
    return types;
  };

  /**
   * Wat er op een pad staat: { kind: 'block'|'part'|'item'|'line', fields, label, field }.
   * `field` is de beschrijving van de lijst waar het in zit.
   */
  function describe(path) {
    const keys = split(path);
    if (keys[0] !== 'blocks' || keys.length < 2) return null;
    let node = state.data.blocks[keys[1]];
    if (!node) return null;
    let type = schema.blocks[node.type];
    let result = { kind: 'block', fields: type.fields, label: type.label, field: null, node };
    for (let i = 2; i < keys.length; i += 2) {
      const field = result.fields?.[keys[i]];
      const item = node[keys[i]]?.[keys[i + 1]];
      if (!field || item === undefined) return null;
      node = item;
      if (field.type === 'parts') {
        type = schema.parts[item.type];
        result = { kind: 'part', fields: type.fields, label: type.label, field, node };
      } else if (field.type === 'list') {
        result = { kind: 'item', fields: field.fields, label: field.item, field, node };
      } else {
        result = { kind: 'line', fields: null, label: 'Regel', field, node };
      }
    }
    return result;
  }

  /** Een nieuw blok, onderdeel of item met voorbeeldinhoud, zodat er iets is om aan te klikken. */
  function blank(fields, extra = {}) {
    const item = { ...extra };
    for (const [name, field] of Object.entries(fields)) {
      if (name in item) continue;
      if (field.type === 'list') item[name] = [];
      else if (field.type === 'parts') item[name] = [];
      else if (field.type === 'lines') item[name] = field.required ? ['Nieuw punt'] : [];
      else if (field.type === 'checkbox') item[name] = false;
      else if (field.type === 'select') item[name] = Object.keys(field.options)[0];
      else if (field.type === 'link') item[name] = field.required ? '/' : '';
      else if (field.type === 'text' || field.type === 'textarea') item[name] = field.required ? field.label.split(',')[0] : '';
      else item[name] = '';
    }
    return item;
  }

  const newItem = (field) => {
    if (field.type === 'lines') return 'Nieuw punt';
    const item = blank(field.fields);
    for (const [name, inner] of Object.entries(field.fields)) {
      if (inner.type === 'list' && name !== 'links' && name !== 'buttons') item[name] = [newItem(inner)];
    }
    return item;
  };

  function newPart(type) {
    const part = blank(schema.parts[type].fields, { type });
    for (const [name, field] of Object.entries(schema.parts[type].fields)) {
      if (field.type === 'list' && name !== 'buttons') {
        part[name] = [newItem(field)];
        if (type === 'columns') part[name].push(newItem(field));
      }
    }
    if (type === 'table') Object.assign(part, { caption: 'Tabel', head: 'Kolom | Kolom', rows: ['Tekst | Tekst'] });
    if (type === 'note') part.items = [];
    return part;
  }

  const anchor = () => 'blok-' + Math.random().toString(36).slice(2, 8);

  function newBlock(type) {
    const fields = schema.blocks[type].fields;
    const block = blank(fields, { type });
    // Een vast anker, zodat het adres van het blok niet verandert als het verschuift.
    if ('anchor' in block) block.anchor = anchor();
    for (const [name, field] of Object.entries(fields)) {
      if (field.type === 'list') block[name] = [newItem(field)];
    }
    if (type === 'checklist') block.label = 'Vinklijst';
    return block;
  }

  /* ---------- Wijzigingen, geschiedenis en weergave ---------- */

  const dirty = () => JSON.stringify(state.data) !== state.saved;

  function status(message = '', error = false) {
    const element = $('#status');
    element.textContent = message || (dirty() ? 'Niet opgeslagen' : state.changed ? 'Concept, nog niet gepubliceerd' : 'Gepubliceerd');
    element.classList.toggle('is-error', error);
  }

  /** Legt de huidige toestand vast. Opeenvolgend typen in hetzelfde veld is één stap. */
  function record(key = '') {
    const now = Date.now();
    const snapshot = JSON.stringify(state.data);
    if (snapshot === state.history[state.at]) return;
    const merge = key && key === state.lastEdit.key && now - state.lastEdit.time < 1500 && state.at > 0;
    state.history.length = state.at + 1;
    if (merge) state.history[state.at] = snapshot;
    else state.at = state.history.push(snapshot) - 1;
    state.lastEdit = { key, time: now };
    status();
    updateButtons();
  }

  function step(delta) {
    const at = state.at + delta;
    if (at < 0 || at >= state.history.length) return;
    state.at = at;
    state.data = JSON.parse(state.history[at]);
    state.lastEdit = { key: '', time: 0 };
    if (!describe(state.selected)) state.selected = '';
    status();
    updateButtons();
    renderPanel();
    refresh();
  }

  function updateButtons() {
    $('[data-cmd="undo"]').disabled = state.at === 0;
    $('[data-cmd="redo"]').disabled = state.at >= state.history.length - 1;
  }

  async function post(action, fields) {
    const body = new FormData();
    body.set('csrf', state.csrf);
    for (const [name, value] of Object.entries(fields)) body.set(name, value);
    let response = await fetch(`${config.url}/${action}`, { method: 'POST', body, credentials: 'same-origin' });
    const json = () => response.headers.get('Content-Type')?.includes('json');
    if (!json()) {
      // Na opnieuw inloggen in een ander tabblad hoort er een nieuw CSRF-token bij de sessie.
      const page = await (await fetch(`${config.url}/edit`, { credentials: 'same-origin' })).text();
      const token = new DOMParser().parseFromString(page, 'text/html').getElementById('config');
      if (token) {
        state.csrf = JSON.parse(token.textContent).csrf;
        body.set('csrf', state.csrf);
        response = await fetch(`${config.url}/${action}`, { method: 'POST', body, credentials: 'same-origin' });
      }
    }
    if (!json()) throw new Error('Niet gelukt. Ben je uitgelogd? Log in een ander tabblad in en probeer het opnieuw.');
    const result = await response.json();
    if (!response.ok) throw new Error(result.error);
    return result;
  }

  let renderTimer = 0;
  let renderNumber = 0;
  let afterRender = null;

  /** Laat de server de pagina opnieuw opbouwen. */
  function refresh(delay = 0, then = null) {
    afterRender = then ?? afterRender;
    clearTimeout(renderTimer);
    renderTimer = setTimeout(async () => {
      const number = ++renderNumber;
      const sent = JSON.stringify(state.data);
      try {
        const { html } = await post('render', { data: sent });
        if (number !== renderNumber) return;
        // Intussen getypt: dan is dit antwoord al verouderd.
        if (sent !== JSON.stringify(state.data)) return refresh(200);
        // Alleen als de cursor in de pagina staat, niet als er in het eigenschappenvenster getypt wordt.
        const active = document.activeElement === frame ? doc.activeElement?.closest?.('[data-field]') : null;
        const keep = active ? caret(active) : null;
        $('#ed-content', doc).innerHTML = html;
        prepare();
        markImage();
        if (keep) restore(keep);
        const callback = afterRender;
        afterRender = null;
        callback?.();
        draw();
      } catch (error) {
        status(error.message, true);
      }
    }, delay);
  }

  /** Verandering van de opbouw: vastleggen, opnieuw tonen, paneel bijwerken. */
  function structure(selected = state.selected, then = null) {
    doc.activeElement?.blur?.();
    state.selected = selected;
    state.text = null;
    record();
    renderPanel();
    refresh(0, then ?? (() => nodeElement(selected)?.scrollIntoView?.({ block: 'nearest' })));
  }

  /* ---------- Tekstvelden ---------- */

  const fieldSelector = (path, cell) => `[data-field="${path}"]` + (cell === null ? ':not([data-cell])' : `[data-cell="${cell}"]`);
  const fieldElement = (path, cell) => $(fieldSelector(path, cell), doc);
  const cellOf = (element) => element.dataset.cell ?? null;

  /** De cursor in een veld als [alinea, teken]. */
  function caret(element) {
    const selection = doc.getSelection();
    if (!selection.rangeCount) return null;
    const range = selection.getRangeAt(0);
    if (!element.contains(range.startContainer) || !element.contains(range.endContainer)) return null;
    const { positions } = RichText.parse(element, [[range.startContainer, range.startOffset], [range.endContainer, range.endOffset]]);
    return { path: element.dataset.field, cell: cellOf(element), from: positions[0], to: positions[1] };
  }

  function restore({ path, cell, from, to }) {
    const element = fieldElement(path, cell);
    if (!element) return;
    state.restoring = true;
    element.focus({ preventScroll: true });
    state.restoring = false;
    const mode = element.dataset.mode;
    const range = doc.createRange();
    range.setStart(...RichText.locate(element, mode, from));
    range.setEnd(...RichText.locate(element, mode, to));
    const selection = doc.getSelection();
    selection.removeAllRanges();
    selection.addRange(range);
    state.text = { path, cell, from, to };
  }

  /** Schrijft de inhoud van een veld in de JSON. */
  function commit(element) {
    const { field: path, mode, cell } = element.dataset;
    let value = mode === 'plain'
      ? element.textContent.replace(/[\s\u00a0]+/g, ' ').trim()
      : RichText.serialize(RichText.parse(element).paragraphs);
    if (cell !== undefined) {
      const cells = String(get(path)).split('|').map((text) => text.trim());
      while (cells.length <= Number(cell)) cells.push('');
      cells[cell] = value.replace(/\|/g, '/').replace(/\n+/g, ' ');
      value = cells.join(' | ');
    }
    set(path, value);
    record(`${path}:${cell ?? ''}`);
    // Staat hetzelfde veld in het eigenschappenvenster, dan loopt dat mee.
    const control = document.getElementById(`f-${path.replace(/\./g, '-')}`);
    if (control && control.tagName !== 'BUTTON') control.value = value;
  }

  /** Voert een bewerking uit op de alinea's van het veld met de selectie. */
  function format(change) {
    const where = state.text;
    const element = where && fieldElement(where.path, where.cell);
    if (!element || element.dataset.mode === 'plain') return;
    const mode = element.dataset.mode;
    const { paragraphs } = RichText.parse(element);
    if (!paragraphs.length) paragraphs.push({ type: 'p', chars: [] });
    let selection = [where.from, where.to];
    selection = change(paragraphs, selection, mode) ?? selection;
    RichText.render(element, paragraphs, mode, element.dataset.class ?? '');
    restore({ ...where, from: selection[0], to: selection[1] });
    commit(element);
    state.lastEdit = { key: '', time: 0 };
    showFormat();
  }

  const isCollapsed = ([from, to]) => from[0] === to[0] && from[1] === to[1];

  function formatCommand(name, value = '') {
    if (name === 'block' || name === 'list') {
      format((paragraphs, selection, mode) => {
        if (mode !== 'blocks') return;
        const touched = RichText.ranges(paragraphs, selection).map(([p]) => paragraphs[p]);
        const type = name === 'list' ? (touched.every((p) => p.type === 'li') ? 'p' : 'li') : value;
        touched.forEach((paragraph) => {
          paragraph.type = type;
        });
      });
    } else if (name === 'bold' || name === 'italic') {
      const key = name === 'bold' ? 'b' : 'i';
      format((paragraphs, selection) => {
        const chars = RichText.selected(paragraphs, selection);
        RichText.apply(paragraphs, selection, key, !chars.every((ch) => ch[key]));
      });
    } else if (name === 'clear') {
      format((paragraphs, selection) => RichText.clear(paragraphs, selection));
    } else if (name === 'link') {
      openLink();
    } else {
      format((paragraphs, selection) => RichText.apply(paragraphs, selection, name, value));
    }
  }

  /** Laat in de werkbalk zien wat bij de cursor geldt en wat hier kan. */
  function showFormat() {
    const where = state.text;
    const element = where && fieldElement(where.path, where.cell);
    const mode = element?.dataset.mode ?? '';
    for (const control of $$('[data-format]')) {
      const name = control.dataset.format;
      control.disabled = !element || mode === 'plain' || ((name === 'block' || name === 'list') && mode !== 'blocks');
      control.classList.remove('is-active');
      if (control.tagName === 'SELECT') control.value = name === 'block' ? 'p' : '';
    }
    if (!element || mode === 'plain') return;
    const { paragraphs } = RichText.parse(element);
    const selection = [where.from, where.to];
    let chars = RichText.selected(paragraphs, selection);
    if (!chars.length) chars = [paragraphs[where.from[0]]?.chars[Math.max(where.from[1] - 1, 0)] ?? {}];
    const common = (key) => (chars.every((ch) => ch[key] === chars[0]?.[key]) ? chars[0]?.[key] ?? '' : '');
    const type = paragraphs[where.from[0]]?.type ?? 'p';
    $('[data-format="block"]').value = type === 'h2' ? 'h2' : 'p';
    $('[data-format="list"]').classList.toggle('is-active', type === 'li');
    $('[data-format="font"]').value = common('font');
    $('[data-format="size"]').value = common('size');
    $('[data-format="bold"]').classList.toggle('is-active', common('b') === true);
    $('[data-format="italic"]').classList.toggle('is-active', common('i') === true);
    $('[data-format="link"]').classList.toggle('is-active', Boolean(common('href')));
  }

  function paste(event, element) {
    event.preventDefault();
    const clipboard = event.clipboardData;
    const plain = clipboard.getData('text/plain');
    const mode = element.dataset.mode;
    const where = caret(element);
    if (mode === 'plain' || !where) {
      doc.execCommand('insertText', false, plain.replace(/\s+/g, ' '));
      return;
    }
    const html = clipboard.getData('text/html');
    let incoming;
    if (html) {
      const body = new DOMParser().parseFromString(html, 'text/html').body;
      // Een gekopieerde afbeelding opnieuw opbouwen uit haar bron; geplakte HTML niet overnemen.
      body.querySelectorAll('ed-token').forEach((token) => {
        const image = RichText.readImage(token.getAttribute('data-src'));
        token.replaceWith(image ? RichText.writeImage(document.createElement('ed-token'), image, config.base) : token.textContent);
      });
      // Regeleinden in geplakte HTML zijn opmaak van de broncode, ook tussen de elementen.
      const walker = document.createTreeWalker(body, NodeFilter.SHOW_TEXT);
      while (walker.nextNode()) walker.currentNode.data = walker.currentNode.data.replace(/\s+/g, ' ');
      incoming = RichText.parse(body).paragraphs.filter((p) => p.chars.some((ch) => ch.c.trim()));
    } else {
      incoming = plain.split(/\r?\n/).filter((line) => line.trim()).map((line) => ({ type: 'p', chars: [...line].map((c) => ({ c })) }));
    }
    if (mode !== 'blocks') {
      incoming = [{ type: 'p', chars: incoming.flatMap((p, i) => (i ? [{ c: ' ' }, ...p.chars] : p.chars)) }];
    }
    state.text = where;
    format((paragraphs, selection) => {
      const end = RichText.replace(paragraphs, selection, incoming);
      return [end, end];
    });
  }

  /* ---------- Links ---------- */

  function openLink() {
    const where = state.text;
    const element = where && fieldElement(where.path, where.cell);
    if (!element || element.dataset.mode === 'plain') return;
    const { paragraphs } = RichText.parse(element);
    let selection = [where.from, where.to];
    // Een selectie over meer alinea's: alleen het deel in de eerste.
    if (selection[0][0] !== selection[1][0]) selection = [selection[0], [selection[0][0], paragraphs[selection[0][0]].chars.length]];
    const existing = RichText.linkAt(paragraphs, selection[0]);
    if (existing && isCollapsed(selection)) selection = existing.selection;
    const chars = RichText.selected(paragraphs, selection);
    const text = chars.map((ch) => ch.token?.textContent ?? ch.c).join('');
    const dialog = $('#link-dialog');
    const form = $('form', dialog);
    const error = $('.error', dialog);
    error.hidden = true;
    form.elements.text.value = text;
    form.elements.href.value = chars.find((ch) => ch.href)?.href ?? '';
    $('[value="remove"]', dialog).hidden = !chars.some((ch) => ch.href);
    form.onsubmit = (event) => {
      const action = event.submitter?.value;
      if (action === 'cancel') return;
      const href = form.elements.href.value.trim();
      const label = form.elements.text.value.trim() || href;
      if (action === 'ok' && !RichText.validLink(href)) {
        event.preventDefault();
        error.textContent = 'Gebruik een adres dat begint met /, docs/, uploads/, https://, mailto: of tel:.';
        error.hidden = false;
        return;
      }
      state.text = { ...where, from: selection[0], to: selection[1] };
      format((current, range) => {
        if (action === 'remove') {
          RichText.apply(current, range, 'href', '');
          return range;
        }
        if (label === text && chars.length) {
          RichText.apply(current, range, 'href', href);
          return range;
        }
        const style = { ...chars[0], c: '', token: undefined, href };
        const end = RichText.replace(current, range, [{ type: 'p', chars: [...label].map((c) => ({ ...style, c })) }]);
        return [range[0], end];
      });
    };
    dialog.returnValue = '';
    dialog.showModal();
    form.elements.href.focus();
  }

  /* ---------- Afbeeldingen ---------- */

  const imageUrl = (path) => `${config.base}/${path}`;

  /** Kiesvenster; `choose` krijgt de gekozen foto of null voor geen foto. */
  function pickImage(choose, allowNone = true) {
    const dialog = $('#image-dialog');
    const form = $('form', dialog);
    const list = $('#image-list');
    const error = $('.error', dialog);
    form.reset();
    error.hidden = true;
    $('[value="none"]', dialog).hidden = !allowNone;
    const done = (image) => {
      dialog.close();
      choose(image);
    };
    const show = () => {
      const search = form.elements.search.value.toLowerCase();
      list.textContent = '';
      for (const image of state.images) {
        if (search && !`${image.title} ${image.path}`.toLowerCase().includes(search)) continue;
        const button = document.createElement('button');
        button.type = 'button';
        button.title = image.path;
        const picture = document.createElement('img');
        picture.src = imageUrl(image.thumb || image.path);
        picture.alt = '';
        picture.loading = 'lazy';
        button.append(picture, image.title);
        button.onclick = () => done(image);
        list.append(button);
      }
    };
    form.elements.search.oninput = show;
    form.onsubmit = (event) => {
      if (event.submitter?.value === 'none') choose(null);
    };
    $('[data-upload]', dialog).onclick = async (event) => {
      const file = form.elements.file.files[0];
      error.hidden = true;
      event.target.disabled = true;
      try {
        if (!file) throw new Error('Kies eerst een bestand.');
        const image = await post('upload', {
          file, title: form.elements.title.value, alt: form.elements.alt.value, credit: form.elements.credit.value,
        });
        if (image.kind !== 'image') throw new Error('Dit is geen foto.');
        state.images.unshift(image);
        done(image);
      } catch (exception) {
        error.textContent = exception.message;
        error.hidden = false;
      } finally {
        event.target.disabled = false;
      }
    };
    show();
    dialog.showModal();
  }

  /** De ed-tokens met een afbeelding in een tekstveld. */
  const imagesIn = (field) => $$('ed-token', field).filter((token) => RichText.readImage(token.getAttribute('data-src')));

  const chosenImage = () => {
    const where = state.image;
    const field = where && fieldElement(where.path, where.cell);
    return field ? imagesIn(field)[where.index] ?? null : null;
  };

  /** Markeert de gekozen afbeelding in de pagina. */
  function markImage() {
    $$('ed-token.is-selected', doc).forEach((token) => token.classList.remove('is-selected'));
    chosenImage()?.classList.add('is-selected');
  }

  /** Voegt een afbeelding in op de plek van de cursor, rechts uitgelijnd. */
  function insertInlineImage(image) {
    const where = state.text;
    format((paragraphs) => {
      // Achter een selectie, zodat de tekst blijft staan.
      const at = where.to;
      const token = RichText.writeImage(doc.createElement('ed-token'), { path: image.path, alt: image.alt, align: 'right', size: '' }, config.base);
      const chars = [{ c: '\ufffc', token }];
      const end = RichText.replace(paragraphs, [at, at], [{ type: paragraphs[at[0]]?.type ?? 'p', chars }]);
      return [end, end];
    });
    const field = fieldElement(where.path, where.cell);
    const before = RichText.parse(field, [[doc.getSelection().anchorNode, doc.getSelection().anchorOffset]]);
    const [p, offset] = before.positions[0];
    const count = before.paragraphs.slice(0, p + 1)
      .flatMap((paragraph, i) => (i === p ? paragraph.chars.slice(0, offset) : paragraph.chars))
      .filter((ch) => ch.token && RichText.readImage(ch.token.getAttribute('data-src'))).length;
    state.image = { path: where.path, cell: where.cell, index: Math.max(count - 1, 0) };
    state.selected = field.closest('[data-node]')?.dataset.node ?? nearestNode(where.path);
    markImage();
    renderPanel();
    draw();
  }

  /** Velden van de gekozen afbeelding in het eigenschappenvenster. */
  function imageForm(container) {
    const token = chosenImage();
    if (!token) return;
    const image = RichText.readImage(token.getAttribute('data-src'));
    const field = token.closest('[data-field]');
    const update = (changes) => {
      Object.assign(image, changes);
      RichText.writeImage(token, image, config.base);
      token.querySelector('img').addEventListener('load', draw);
      commit(field);
      draw();
    };
    const choice = (label, key, options) => {
      const id = `img-${key}`;
      const select = make('select', { id });
      for (const [value, text] of options) select.append(new Option(text, value));
      select.value = image[key];
      select.onchange = () => update({ [key]: select.value });
      return make('div', {}, make('label', { htmlFor: id, textContent: label }), select);
    };
    const alt = make('input', { id: 'img-alt', value: image.alt });
    alt.oninput = () => update({ alt: alt.value });
    const other = make('button', { type: 'button', className: 'image-field' }, make('img', { src: imageUrl(image.path), alt: '' }), 'Andere foto');
    other.onclick = () => pickImage((chosen) => {
      if (!chosen) return;
      update({ path: chosen.path, alt: chosen.alt });
      renderPanel();
    }, false);
    const remove = make('button', { type: 'button', textContent: 'Afbeelding verwijderen' });
    remove.onclick = () => {
      token.remove();
      state.image = null;
      commit(field);
      renderPanel();
      draw();
    };
    container.append(make('fieldset', {},
      make('legend', { textContent: 'Afbeelding in de tekst' }),
      other,
      choice('Uitlijning', 'align', [['right', 'Rechts'], ['left', 'Links'], ['center', 'Midden']]),
      choice('Grootte', 'size', [['small', 'Klein'], ['', 'Middel'], ['large', 'Groot']]),
      make('div', {}, make('label', { htmlFor: 'img-alt', textContent: 'Beschrijving van de foto' }), alt),
      make('p', {}, remove)));
  }

  /** In de tekst als de cursor daar staat, anders als los onderdeel na de selectie. */
  function insertImage() {
    const element = state.text && fieldElement(state.text.path, state.text.cell);
    if (element && element.dataset.mode !== 'plain') {
      pickImage((image) => image && insertInlineImage(image), false);
      return;
    }
    const after = state.text?.path ?? state.selected;
    pickImage((image) => {
      if (!image) return;
      const part = { ...newPart('image'), image: image.path, alt: image.alt };
      insertPart('image', after, part);
    }, false);
  }

  /* ---------- Blokken en onderdelen ---------- */

  /** Het dichtstbijzijnde onderdeel of blok dat bij dit pad hoort. */
  function nearest(path, kind) {
    const keys = path.split('.');
    while (keys.length >= 2) {
      const candidate = keys.join('.');
      if (describe(candidate)?.kind === kind) return candidate;
      keys.pop();
    }
    return null;
  }

  function sectionAround(part) {
    return { ...newBlock('section'), title: '', parts: [part] };
  }

  function insertBlock(block, index) {
    const header = state.data.blocks.findIndex((b) => b.type === 'header');
    const at = Math.max(index, header + 1);
    state.data.blocks.splice(at, 0, block);
    structure(`blocks.${at}`);
  }

  /** Zet een onderdeel in de lijst `list` op positie `index`. */
  function insertInto(list, index, part) {
    get(list).splice(index, 0, part);
    structure(`${list}.${index}`);
  }

  const allowsPart = (list, type) => {
    const owner = describe(parentPath(list));
    const field = owner?.fields?.[list.slice(list.lastIndexOf('.') + 1)];
    return field?.type === 'parts' && partTypes(field).includes(type);
  };

  /** Invoegen vanuit de zijbalk door te klikken: na de selectie. */
  function insertPart(type, after = state.selected, part = newPart(type)) {
    const selected = after ? nearest(after, 'part') : null;
    if (selected && allowsPart(parentPath(selected), type)) {
      insertInto(parentPath(selected), indexOf(selected) + 1, part);
      return;
    }
    const block = after ? nearest(after, 'block') : null;
    if (block && describe(block).fields.parts) {
      insertInto(`${block}.parts`, get(`${block}.parts`).length, part);
      return;
    }
    insertBlock(sectionAround(part), block ? indexOf(block) + 1 : state.data.blocks.length);
  }

  function addBlockAfterSelection(type) {
    const block = state.selected ? nearest(state.selected, 'block') : null;
    insertBlock(newBlock(type), block ? indexOf(block) + 1 : state.data.blocks.length);
  }

  const canRemove = (path) => {
    const info = describe(path);
    if (!info) return false;
    if (info.kind === 'block') return !config.fixed && info.node.type !== 'header';
    return true;
  };

  function move(path, delta) {
    const list = get(parentPath(path));
    const from = indexOf(path);
    const to = from + delta;
    if (to < 0 || to >= list.length) return;
    if (describe(path).kind === 'block' && (config.fixed || list[from].type === 'header' || list[to].type === 'header')) return;
    [list[from], list[to]] = [list[to], list[from]];
    structure(`${parentPath(path)}.${to}`);
  }

  function duplicate(path) {
    const info = describe(path);
    const list = get(parentPath(path));
    if (info.field?.max && list.length >= info.field.max) return;
    const copy = clone(get(path));
    if (info.kind === 'block' && 'anchor' in copy) Object.assign(copy, { anchor: anchor(), menu: '' });
    list.splice(indexOf(path) + 1, 0, copy);
    structure(`${parentPath(path)}.${indexOf(path) + 1}`);
  }

  function remove(path) {
    if (!canRemove(path)) return;
    const info = describe(path);
    get(parentPath(path)).splice(indexOf(path), 1);
    const owner = info.kind === 'block' ? '' : parentPath(parentPath(path));
    structure(owner);
  }

  /** De lijsten van een onderdeel waar met "+" een item bij kan. */
  function addable(path) {
    const info = describe(path);
    if (!info?.fields) return [];
    const result = [];
    for (const [name, field] of Object.entries(info.fields)) {
      if (field.type !== 'list' && field.type !== 'lines') continue;
      if (field.max && info.node[name].length >= field.max) continue;
      result.push({ name, label: field.type === 'lines' ? 'Punt' : field.item, field });
    }
    return result;
  }

  function addItem(path, name) {
    const info = describe(path);
    const field = info.fields[name];
    const list = info.node[name];
    let item = newItem(field);
    if (name === 'rows' && info.node.head !== undefined) item = info.node.head.split('|').map(() => 'Tekst').join(' | ');
    list.push(item);
    structure(`${path}.${name}.${list.length - 1}`);
  }

  /* ---------- Het canvas ---------- */

  let overlay;

  const nodeElement = (path) => {
    const element = path ? $(`[data-node="${path}"]`, doc) : null;
    if (!element) return null;
    return element.tagName === 'ED-PART' ? element.firstElementChild ?? element : element;
  };

  /** De rechthoek van een element; een onderdeel (display: contents) heeft die van zijn kinderen. */
  function rectOf(element) {
    if (element.tagName !== 'ED-PART') return element.getBoundingClientRect();
    const rects = [...element.children].map(rectOf).filter((rect) => rect.width || rect.height);
    if (!rects.length) return element.getBoundingClientRect();
    const top = Math.min(...rects.map((r) => r.top));
    const left = Math.min(...rects.map((r) => r.left));
    const bottom = Math.max(...rects.map((r) => r.bottom));
    const right = Math.max(...rects.map((r) => r.right));
    return { top, left, bottom, right, width: right - left, height: bottom - top };
  }

  const place = (element, rect) => {
    const { scrollX, scrollY } = doc.defaultView;
    Object.assign(element.style, {
      display: 'block', top: `${rect.top + scrollY}px`, left: `${rect.left + scrollX}px`,
      width: `${rect.width}px`, height: `${rect.height}px`,
    });
  };

  const make = (tag, props = {}, ...children) => {
    const element = document.createElement(tag);
    Object.assign(element, props);
    element.append(...children);
    return element;
  };

  /** Kader en knoppen om de selectie. */
  function draw() {
    if (!overlay) return;
    const { outline, tools } = overlay;
    const path = state.selected;
    const element = path ? $(`[data-node="${path}"]`, doc) : null;
    const info = element && describe(path);
    if (!info) {
      outline.style.display = 'none';
      tools.style.display = 'none';
      return;
    }
    const rect = rectOf(element);
    place(outline, rect);
    tools.textContent = '';
    const button = (text, title, action, disabled = false) => {
      const b = doc.createElement('button');
      b.type = 'button';
      b.textContent = text;
      b.title = title;
      b.disabled = disabled;
      b.addEventListener('click', action);
      tools.append(b);
      return b;
    };
    const fixedBlock = info.kind === 'block' && (config.fixed || info.node.type === 'header');
    if (!fixedBlock && (info.kind === 'block' || info.kind === 'part')) {
      const handle = button('⠿', 'Slepen om te verplaatsen', () => {});
      handle.draggable = true;
      handle.className = 'ed-handle';
      handle.addEventListener('dragstart', (event) => startDrag(event, { move: path, kind: info.kind, type: info.node.type }));
      handle.addEventListener('dragend', endDrag);
    }
    const label = doc.createElement('span');
    label.textContent = info.label;
    tools.append(label);
    const parent = parentPath(parentPath(path));
    if (describe(parent)) button('⤴', `Selecteer ${describe(parent).label.toLowerCase()}`, () => select(parent));
    if (!fixedBlock) {
      const list = get(parentPath(path));
      button('↑', 'Omhoog', () => move(path, -1), indexOf(path) === 0);
      button('↓', 'Omlaag', () => move(path, 1), indexOf(path) === list.length - 1);
      button('⧉', 'Kopiëren', () => duplicate(path), Boolean(info.field?.max && list.length >= info.field.max));
    }
    for (const item of addable(path)) button(`+ ${item.label}`, `${item.label} toevoegen`, () => addItem(path, item.name));
    if (canRemove(path)) button('✕', 'Verwijderen', () => remove(path));

    tools.style.display = 'flex';
    const { scrollX, scrollY } = doc.defaultView;
    const above = rect.top - tools.offsetHeight - 4;
    const top = above >= 0 || scrollY > 0 ? above : rect.bottom + 4;
    const left = Math.min(rect.left, doc.documentElement.clientWidth - tools.offsetWidth - 4);
    tools.style.top = `${Math.max(top, 0) + scrollY}px`;
    tools.style.left = `${Math.max(left, 0) + scrollX}px`;
  }

  function select(path) {
    if (path === state.selected) return draw();
    state.selected = path;
    // De werkbalk hoort niet meer bij een veld buiten de selectie.
    if (state.text && !`${state.text.path}.`.startsWith(`${path}.`)) {
      state.text = null;
      showFormat();
    }
    renderPanel();
    draw();
  }

  /** Maakt de nieuw opgebouwde inhoud bewerkbaar. */
  function prepare() {
    for (const field of $$('[data-field]', doc)) {
      const plain = field.dataset.mode === 'plain';
      field.setAttribute('contenteditable', 'true');
      if (plain) {
        try {
          field.contentEditable = 'plaintext-only';
        } catch {
          // Oudere browsers: gewoon bewerkbaar; opmaak wordt bij het opslaan genegeerd.
        }
      }
      field.spellcheck = true;
      field.dataset.label = describe(field.dataset.field) ? 'Regel' : 'Tekst';
    }
    for (const image of $$('img', doc)) {
      image.draggable = false;
      image.addEventListener('load', draw);
    }
    for (const link of $$('a', doc)) link.draggable = false;
  }

  function startDrag(event, drag) {
    state.drag = drag;
    event.dataTransfer.effectAllowed = 'copyMove';
    event.dataTransfer.setData('text/plain', drag.type);
    doc.body.classList.add('ed-dragging');
  }

  function endDrag() {
    state.drag = null;
    doc.body.classList.remove('ed-dragging');
    overlay.line.style.display = 'none';
  }

  /** Waar het gesleepte komt als het hier wordt losgelaten. */
  function dropTarget(event) {
    const { kind, type, move: from } = state.drag;
    const element = event.target.nodeType === 1 ? event.target : event.target.parentElement;
    const y = event.clientY;
    const inside = (path) => from && (path === from || path.startsWith(`${from}.`));

    if (kind === 'part') {
      const empty = element.closest('ed-empty');
      if (empty) {
        const list = empty.dataset.list;
        return !inside(list) && allowsPart(list, type) ? { list, index: 0, rect: empty.getBoundingClientRect() } : null;
      }
      for (let part = element.closest('ed-part'); part; part = part.parentElement.closest('ed-part')) {
        const path = part.dataset.node;
        const list = parentPath(path);
        if (inside(path) || !allowsPart(list, type)) continue;
        const rect = rectOf(part);
        const after = y > (rect.top + rect.bottom) / 2;
        return { list, index: indexOf(path) + (after ? 1 : 0), rect, after };
      }
    }

    let block = element.closest('[data-node]');
    while (block && describe(block.dataset.node)?.kind !== 'block') block = block.parentElement.closest('[data-node]');
    const blocks = $$('[data-node]', doc).filter((node) => describe(node.dataset.node)?.kind === 'block');
    // Onder het laatste blok of in een lege ruimte: het blok waar de muis het dichtst bij is.
    block ??= blocks.find((node) => node.getBoundingClientRect().bottom >= y) ?? blocks.at(-1);
    if (config.fixed) return null;
    if (!block) return { block: 0, rect: { top: 0, bottom: 0, left: 0, width: doc.documentElement.clientWidth } };
    const path = block.dataset.node;
    const rect = block.getBoundingClientRect();
    const header = state.data.blocks[indexOf(path)].type === 'header';
    if (kind === 'part' && !header && y > rect.top + 32 && y < rect.bottom - 32) {
      const list = `${path}.parts`;
      if (!inside(path) && describe(path).fields.parts && allowsPart(list, type)) {
        return { list, index: get(list).length, rect, after: true, into: true };
      }
    }
    const after = header || y > (rect.top + rect.bottom) / 2;
    return { block: indexOf(path) + (after ? 1 : 0), rect, after };
  }

  function drop(target) {
    const { kind, type, move: from } = state.drag;
    if (!from) {
      if (kind === 'block') insertBlock(newBlock(type), target.block);
      else if (target.list) insertInto(target.list, target.index, newPart(type));
      else insertBlock(sectionAround(newPart(type)), target.block);
      return;
    }
    const moved = get(from);
    const source = get(parentPath(from));
    const index = indexOf(from);
    // Eerst invoegen en dan de oude plek weghalen: zo blijven de paden tot het eind kloppen.
    let list;
    let at;
    let item = clone(moved);
    if (kind === 'block') {
      list = state.data.blocks;
      at = target.block;
    } else if (target.list) {
      list = get(target.list);
      at = target.index;
    } else {
      list = state.data.blocks;
      at = target.block;
      item = sectionAround(item);
    }
    if (list === source && (at === index || at === index + 1)) return;
    list.splice(at, 0, item);
    source.splice(source === list && at <= index ? index + 1 : index, 1);
    // De selectie volgt het verplaatste; zoek zijn nieuwe pad.
    const find = (node, path) => {
      if (node === item) return path;
      if (!node || typeof node !== 'object') return null;
      for (const [key, value] of Object.entries(node)) {
        const found = find(value, path === '' ? key : `${path}.${key}`);
        if (found !== null) return found;
      }
      return null;
    };
    structure(find(state.data, '') ?? '');
  }

  function setupCanvas() {
    doc = frame.contentDocument;
    if (!$('#ed-content', doc)) {
      status('De pagina kon niet worden geladen. Ben je uitgelogd?', true);
      return;
    }
    doc.execCommand('defaultParagraphSeparator', false, 'p');
    overlay = {};
    for (const name of ['outline', 'tools', 'line']) {
      overlay[name] = doc.createElement('div');
      overlay[name].className = `ed-${name}`;
      doc.body.append(overlay[name]);
    }
    prepare();

    // De pagina werkt niet als site: geen links volgen, formulieren versturen of blokken openklappen.
    doc.addEventListener('click', (event) => {
      if (event.target.closest('.ed-tools')) return;
      event.preventDefault();
      if (!event.target.closest('#ed-content')) return;
      const token = event.target.closest('ed-token');
      const hadImage = Boolean(state.image);
      state.image = null;
      if (token && RichText.readImage(token.getAttribute('data-src'))) {
        const owner = token.closest('[data-field]');
        state.image = { path: owner.dataset.field, cell: cellOf(owner), index: imagesIn(owner).indexOf(token) };
      }
      markImage();
      const field = event.target.closest('[data-field]');
      if (field && !field.contains(doc.activeElement) && doc.activeElement !== field) field.focus();
      select(event.target.closest('[data-node]')?.dataset.node ?? (field ? nearestNode(field.dataset.field) : ''));
      if (state.image || hadImage) renderPanel();
    });
    doc.addEventListener('submit', (event) => event.preventDefault());
    doc.addEventListener('mousedown', (event) => {
      // Klikken in de werkbalk van de selectie houdt de cursor in de tekst.
      if (event.target.closest('.ed-tools') && !event.target.closest('.ed-handle')) event.preventDefault();
    });
    doc.addEventListener('input', (event) => {
      const field = event.target.closest?.('[data-field]');
      if (!field) return;
      commit(field);
      state.text = caret(field) ?? state.text;
      draw();
    });
    doc.addEventListener('selectionchange', () => {
      const selection = doc.getSelection();
      const node = selection.anchorNode;
      const field = (node?.nodeType === 1 ? node : node?.parentElement)?.closest('[data-field]');
      if (!field) return;
      state.text = caret(field) ?? state.text;
      showFormat();
    });
    doc.addEventListener('focusin', (event) => {
      const field = event.target.closest?.('[data-field]');
      if (field && !state.restoring) select(field.closest('[data-node]')?.dataset.node ?? nearestNode(field.dataset.field));
    });
    doc.addEventListener('focusout', (event) => {
      // Na het typen de server laten opmaken wat hij anders toont, zoals een losse link.
      if (event.target.closest?.('[data-field]') && event.relatedTarget === null) renderPanel();
    });
    doc.addEventListener('paste', (event) => {
      const field = event.target.closest?.('[data-field]') ?? event.target.parentElement?.closest('[data-field]');
      if (field) paste(event, field);
    });
    doc.addEventListener('keydown', (event) => {
      const field = event.target.closest?.('[data-field]');
      if (shortcuts(event)) return;
      if (!field) return;
      if (event.key === 'Enter' && field.dataset.mode !== 'blocks') event.preventDefault();
      // In een knop of uitklapkop zou de spatie die bedienen in plaats van een spatie te typen.
      if (event.key === ' ' && field.closest('button, summary')) {
        event.preventDefault();
        doc.execCommand('insertText', false, ' ');
      }
    });

    doc.addEventListener('dragstart', (event) => {
      if (!event.target.closest?.('.ed-handle')) event.preventDefault();
    });
    doc.addEventListener('dragover', (event) => {
      event.preventDefault();
      if (!state.drag) {
        event.dataTransfer.dropEffect = 'none';
        return;
      }
      const target = dropTarget(event);
      const { line } = overlay;
      if (!target) {
        event.dataTransfer.dropEffect = 'none';
        line.style.display = 'none';
        return;
      }
      const y = target.after ? target.rect.bottom : target.rect.top;
      place(line, target.into ? target.rect : { top: y - 2, left: target.rect.left, width: target.rect.width, height: 4 });
      line.classList.toggle('is-into', Boolean(target.into));
    });
    doc.addEventListener('drop', (event) => {
      event.preventDefault();
      if (!state.drag) return;
      const target = dropTarget(event);
      if (target) drop(target);
      endDrag();
    });
    doc.defaultView.addEventListener('resize', draw);
    showFormat();
    draw();
  }

  const nearestNode = (path) => {
    const keys = path.split('.');
    while (keys.length >= 2 && !describe(keys.join('.'))) keys.pop();
    return keys.length >= 2 ? keys.join('.') : '';
  };

  /* ---------- Zijbalk ---------- */

  function renderPalette() {
    const palette = $('#palette');
    if (config.fixed) {
      palette.append(make('p', { className: 'muted', textContent: 'Op deze pagina liggen de blokken vast. Je kunt de teksten en foto’s aanpassen; lijsten en filters worden automatisch opgebouwd.' }));
      return;
    }
    const group = (title, entries, kind, add) => {
      const list = make('div', { className: 'tiles' });
      for (const [type, definition] of entries) {
        const button = make('button', { type: 'button', textContent: definition.label, draggable: true });
        button.dataset.kind = kind;
        button.dataset.type = type;
        button.addEventListener('dragstart', (event) => startDrag(event, { kind, type }));
        button.addEventListener('dragend', endDrag);
        button.addEventListener('click', () => add(type));
        list.append(button);
      }
      palette.append(make('h2', { textContent: title }), list);
    };
    palette.append(make('p', { className: 'muted', textContent: 'Sleep naar de pagina, of klik om na de selectie in te voegen.' }));
    group('Blokken', Object.entries(schema.blocks).filter(([type, d]) => type !== 'header' && !d.fixed), 'block', addBlockAfterSelection);
    group('Onderdelen', Object.entries(schema.parts), 'part', (type) => insertPart(type));
  }

  /** Een veld van het eigenschappenvenster gewijzigd. */
  function change(path, value, delay = 500) {
    set(path, value);
    record(path);
    refresh(delay);
  }

  function control(path, field, value) {
    const id = `f-${path.replace(/\./g, '-')}`;
    const label = make('label', { htmlFor: id, textContent: field.label });
    if (field.type === 'checkbox') {
      const input = make('input', { type: 'checkbox', id, checked: value });
      input.onchange = () => change(path, input.checked, 0);
      return make('label', { className: 'check' }, input, field.label);
    }
    if (field.type === 'select' || field.type === 'icon') {
      const select = make('select', { id });
      const options = field.type === 'icon' ? config.icons : field.options;
      for (const [option, text] of Object.entries(options)) select.append(new Option(text, option));
      select.value = value;
      select.onchange = () => change(path, select.value, 0);
      return make('div', {}, label, select);
    }
    if (field.type === 'image') {
      const button = make('button', { type: 'button', id, className: 'image-field' });
      if (value) button.append(make('img', { src: imageUrl(value), alt: '' }), 'Andere foto');
      else button.append('Kies een foto');
      button.onclick = () => pickImage((image) => {
        set(path, image?.path ?? '');
        const alt = path.endsWith('.image') ? [`${path}_alt`, `${parentPath(path)}.alt`].find((p) => get(p) === '') : null;
        if (image && alt) set(alt, image.alt);
        record();
        renderPanel();
        refresh();
      });
      return make('div', {}, label, button);
    }
    if (field.type === 'textarea' || field.type === 'lines') {
      const area = make('textarea', { id, value: Array.isArray(value) ? value.join('\n') : value, rows: 4 });
      area.oninput = () => change(path, field.type === 'lines' ? area.value.split('\n') : area.value);
      return make('div', {}, label, area);
    }
    const input = make('input', { id, value });
    if (field.type === 'link') input.setAttribute('list', 'link-list');
    input.oninput = () => {
      const invalid = field.type === 'link' && input.value !== '' && !RichText.validLink(input.value);
      input.classList.toggle('is-invalid', invalid);
      // Een half getypt adres niet bewaren: de server weigert het bij het opslaan.
      if (!invalid) change(path, input.value);
    };
    return make('div', {}, label, input);
  }

  const openLists = new Set();

  function itemSummary(item) {
    if (typeof item === 'string') return item;
    for (const key of ['title', 'name', 'question', 'label', 'term', 'category', 'code', 'text', 'moment']) {
      if (typeof item?.[key] === 'string' && item[key]) return item[key].slice(0, 40);
    }
    return '';
  }

  /** De velden van een blok, onderdeel of item. Onderdelen zelf staan in de pagina, niet hier. */
  function fieldsForm(container, path, fields) {
    const node = get(path);
    for (const [name, field] of Object.entries(fields)) {
      const at = `${path}.${name}`;
      if (field.type === 'hidden' || field.type === 'parts') continue;
      if (field.type !== 'list') {
        container.append(control(at, field, node[name]));
        continue;
      }
      // Kolommen met onderdelen bewerk je in de pagina; hier alleen hun eigen velden.
      const set_ = make('fieldset', {}, make('legend', { textContent: field.label }));
      node[name].forEach((item, i) => {
        const itemPath = `${at}.${i}`;
        const details = make('details', { open: openLists.has(itemPath) }, make('summary', { textContent: `${field.item} ${i + 1} ${itemSummary(item)}` }));
        details.ontoggle = () => (details.open ? openLists.add(itemPath) : openLists.delete(itemPath));
        fieldsForm(details, itemPath, field.fields);
        const act = (text, title, action, disabled = false) => make('button', { type: 'button', textContent: text, title, disabled, onclick: action });
        details.append(make('p', { className: 'item-tools' },
          act('↑', 'Omhoog', () => listMove(itemPath, -1), i === 0),
          act('↓', 'Omlaag', () => listMove(itemPath, 1), i === node[name].length - 1),
          act('✕', 'Verwijderen', () => {
            node[name].splice(i, 1);
            listChanged();
          })));
        set_.append(details);
      });
      if (!field.max || node[name].length < field.max) {
        set_.append(make('button', {
          type: 'button', textContent: `+ ${field.item}`, onclick: () => {
            node[name].push(newItem(field));
            openLists.add(`${at}.${node[name].length - 1}`);
            listChanged();
          },
        }));
      }
      container.append(set_);
    }
  }

  function listChanged() {
    record();
    renderPanel();
    refresh();
  }

  function listMove(path, delta) {
    const list = get(parentPath(path));
    const from = indexOf(path);
    [list[from], list[from + delta]] = [list[from + delta], list[from]];
    listChanged();
  }

  function renderPanel() {
    const props = $('#props');
    const scroll = props.scrollTop;
    props.textContent = '';
    const info = state.selected ? describe(state.selected) : null;
    if (!info) {
      imageForm(props);
      props.append(make('h2', { textContent: 'Pagina' }));
      props.append(control('title', { type: 'text', label: 'Titel (tabblad en zoekmachines)' }, state.data.title));
      props.append(control('description', { type: 'textarea', label: 'Omschrijving voor zoekmachines' }, state.data.description));
      return;
    }
    const crumbs = make('p', { className: 'crumbs' }, make('button', { type: 'button', textContent: 'Pagina', onclick: () => select('') }));
    const keys = state.selected.split('.');
    for (let length = 2; length < keys.length; length += 2) {
      const path = keys.slice(0, length).join('.');
      crumbs.append(' › ', make('button', { type: 'button', textContent: describe(path).label, onclick: () => select(path) }));
    }
    props.append(crumbs);
    imageForm(props);
    props.append(make('h2', { textContent: info.label }));
    if (info.kind === 'line') {
      props.append(control(state.selected, { type: 'text', label: 'Tekst' }, info.node));
    } else {
      fieldsForm(props, state.selected, info.fields);
    }
    props.scrollTop = scroll;
  }

  /* ---------- Opslaan en publiceren ---------- */

  async function save() {
    if (!dirty()) return true;
    status('Opslaan…');
    const sent = JSON.stringify(state.data);
    try {
      const result = await post('save', { data: sent, version: state.version });
      state.version = result.version;
      state.changed = result.changed;
      // Niet intussen verder getypt: neem over wat de server bewaarde, zonder bijvoorbeeld lege regels.
      if (sent === JSON.stringify(state.data)) {
        const tidy = JSON.stringify(result.data);
        const differs = JSON.stringify(sortKeys(result.data)) !== JSON.stringify(sortKeys(state.data));
        state.data = result.data;
        state.saved = tidy;
        state.history[state.at] = tidy;
        if (differs) {
          if (!describe(state.selected)) state.selected = '';
          renderPanel();
          refresh();
        }
      } else {
        state.saved = sent;
      }
      status();
      return true;
    } catch (error) {
      status(error.message, true);
      return false;
    }
  }

  const sortKeys = (value) => {
    if (Array.isArray(value)) return value.map(sortKeys);
    if (!value || typeof value !== 'object') return value;
    return Object.fromEntries(Object.keys(value).sort().map((key) => [key, sortKeys(value[key])]));
  };

  async function publish() {
    if (!(await save())) return;
    if (!state.changed) return status('Er is niets te publiceren.');
    if (!window.confirm('Deze versie op de site zetten?')) return;
    try {
      await post('go-live', { version: state.version });
      state.changed = false;
      status('Gepubliceerd');
    } catch (error) {
      status(error.message, true);
    }
  }

  /** @return {boolean} True als de toets een opdracht van de editor was. */
  function shortcuts(event) {
    if (!(event.ctrlKey || event.metaKey) || event.altKey) return false;
    const key = event.key.toLowerCase();
    const inText = event.target.closest?.('[data-field]');
    let action = null;
    if (key === 's') action = save;
    else if (key === 'z' && (inText || event.target === doc.body)) action = () => step(event.shiftKey ? 1 : -1);
    else if (key === 'y' && (inText || event.target === doc.body)) action = () => step(1);
    else if (key === 'b' && inText) action = () => formatCommand('bold');
    else if (key === 'i' && inText) action = () => formatCommand('italic');
    else if (key === 'u' && inText) action = () => {};
    else if (key === 'k' && inText) action = openLink;
    if (!action) return false;
    event.preventDefault();
    action();
    return true;
  }

  const commands = { undo: () => step(-1), redo: () => step(1), save, publish, image: insertImage };

  $('.bar').addEventListener('mousedown', (event) => {
    if (event.target.closest('button')) event.preventDefault();
  });
  $('.bar').addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) return;
    if (button.dataset.cmd) commands[button.dataset.cmd]();
    else if (button.dataset.format) formatCommand(button.dataset.format, button.dataset.value);
  });
  $('#format').addEventListener('change', (event) => {
    const select = event.target;
    if (select.dataset.format) formatCommand(select.dataset.format, select.value);
  });
  // Het voorbeeld toont het opgeslagen concept.
  $('#preview').addEventListener('click', async (event) => {
    if (!dirty()) return;
    event.preventDefault();
    const tab = window.open('', '_blank');
    if (await save()) tab.location = event.target.href;
    else tab.close();
  });
  document.addEventListener('keydown', shortcuts);
  window.addEventListener('beforeunload', (event) => {
    if (dirty()) event.preventDefault();
  });

  $('#link-list').append(...config.links.map((link) => new Option(link.title, link.href)));
  renderPalette();
  renderPanel();
  updateButtons();
  showFormat();
  status();

  if (frame.contentDocument?.readyState === 'complete' && frame.contentDocument.getElementById('ed-content')) setupCanvas();
  else frame.addEventListener('load', setupCanvas, { once: true });
})();
