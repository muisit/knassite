// Tekstmodel van de editor. Een tekstveld is een lijst alinea's met per teken de opmaak. Daaruit volgt
// zowel wat in de pagina staat als de opmaak die in de JSON komt (zie markup() in app/blocks.php).
'use strict';

const RichText = (() => {
  const GROUPS = {
    font: ['serif', 'sans'],
    size: ['small', 'large', 'xlarge'],
    color: ['navy', 'blue', 'orange', 'gray', 'red', 'green'],
    mark: ['yellow', 'orange', 'blue', 'green'],
  };
  const KEYS = ['href', 'font', 'size', 'color', 'mark', 'b', 'i'];
  const BLOCKS = ['P', 'DIV', 'LI', 'H1', 'H2', 'H3', 'H4', 'TR', 'UL', 'OL', 'TABLE', 'BLOCKQUOTE'];
  const SKIP = ['SCRIPT', 'STYLE', 'TEMPLATE', 'META', 'TITLE', 'svg'];

  function validLink(href) {
    return /^(\/(?!\/)[^\s\\]*|#[\w-]+|(docs|uploads)\/(?!.*\.\.)[^\s\\]+|https:\/\/\S+|mailto:\S+@\S+|tel:\+?[\d-]+)$/.test(href);
  }

  function styleOf(element, style) {
    const next = { ...style };
    const tag = element.tagName;
    if (tag === 'STRONG' || tag === 'B') next.b = true;
    if (tag === 'EM' || tag === 'I') next.i = true;
    if (tag === 'A') {
      const href = element.getAttribute('data-href') ?? element.getAttribute('href') ?? '';
      if (validLink(href)) next.href = href;
    }
    for (const name of element.classList) {
      const match = /^k-(t|m)-([a-z]+)$/.exec(name);
      if (!match) continue;
      const [, kind, value] = match;
      if (kind === 'm') {
        if (GROUPS.mark.includes(value)) next.mark = value;
      } else if (value === 'italic') {
        next.i = true;
      } else {
        const group = ['font', 'size', 'color'].find((key) => GROUPS[key].includes(value));
        if (group) next[group] = value;
      }
    }
    return next;
  }

  /**
   * Leest de inhoud van een element. Elk teken wordt { c, b, i, href, … }; een ed-token is één teken.
   * `points` is een lijst [node, offset]; de teruggegeven posities zijn [alinea, teken].
   */
  function parse(root, points = []) {
    const paragraphs = [];
    const found = points.map(() => null);
    let current = null;

    const open = (type) => {
      current = { type, chars: [] };
      paragraphs.push(current);
    };
    const close = () => {
      current = null;
    };
    const here = () => (current ? [paragraphs.length - 1, current.chars.length] : [Math.max(paragraphs.length, 0), 0]);
    const note = (node, offset) => {
      points.forEach(([n, o], index) => {
        if (n === node && o === offset && !found[index]) found[index] = here();
      });
    };
    const push = (char, style, type) => {
      if (!current) open(type);
      current.chars.push({ ...style, c: char });
    };

    const walk = (node, style, type) => {
      if (node.nodeType === Node.TEXT_NODE) {
        const text = node.data;
        // Regeleinden in de HTML van de server zijn geen onderdeel van de tekst.
        const source = /[\n\r\t]/.test(text);
        for (let i = 0; i <= text.length; i++) {
          note(node, i);
          if (i === text.length) break;
          let char = text[i];
          if (source && /\s/.test(char) && char !== '\u00a0') {
            const last = current?.chars[current.chars.length - 1]?.c;
            if (last === undefined || last === ' ' || last === '\n') continue;
            char = ' ';
          }
          push(char === '\u00a0' ? ' ' : char, style, type);
        }
        return;
      }
      if (node.nodeType !== Node.ELEMENT_NODE || SKIP.includes(node.tagName) || node.classList.contains('k-visually-hidden')) return;
      if (node.tagName === 'ED-TOKEN') {
        if (!current) open(type);
        current.chars.push({ ...style, c: '\ufffc', token: node });
        return;
      }
      if (node.tagName === 'BR') {
        push('\n', style, type);
        return;
      }
      const block = BLOCKS.includes(node.tagName);
      let inner = type;
      if (node.tagName === 'LI') inner = 'li';
      else if (/^H[1-4]$/.test(node.tagName)) inner = 'h2';
      else if (block) inner = 'p';
      if (block) close();
      const nextStyle = styleOf(node, style);
      node.childNodes.forEach((child, index) => {
        note(node, index);
        walk(child, nextStyle, inner);
      });
      // Een leeg blok, bijvoorbeeld na Enter, is een lege alinea waar de cursor in staat.
      if (block && !current && !['UL', 'OL', 'TABLE'].includes(node.tagName) && node.querySelector(':scope > br')) open(inner);
      note(node, node.childNodes.length);
      if (block) close();
    };

    root.childNodes.forEach((child, index) => {
      note(root, index);
      walk(child, {}, 'p');
    });
    note(root, root.childNodes.length);

    // De browser zet een <br> aan het eind van een alinea om de cursor zichtbaar te houden.
    for (const paragraph of paragraphs) {
      while (paragraph.chars.at(-1)?.c === '\n') paragraph.chars.pop();
    }
    const last = paragraphs.length ? [paragraphs.length - 1, paragraphs.at(-1).chars.length] : [0, 0];
    return {
      paragraphs,
      positions: found.map((position) => {
        if (!position) return last;
        const paragraph = paragraphs[position[0]];
        if (!paragraph) return last;
        return [position[0], Math.min(position[1], paragraph.chars.length)];
      }),
    };
  }

  /** Verdeelt tekens in een boom: de opmaak die het langst doorloopt, komt aan de buitenkant. */
  function group(chars, done = []) {
    const nodes = [];
    let i = 0;
    while (i < chars.length) {
      let best = null;
      let length = 0;
      for (const key of KEYS) {
        if (done.includes(key) || !chars[i][key]) continue;
        let n = 1;
        while (i + n < chars.length && chars[i + n][key] === chars[i][key]) n++;
        if (n > length) {
          best = key;
          length = n;
        }
      }
      if (!best) {
        nodes.push({ char: chars[i] });
        i++;
        continue;
      }
      const slice = chars.slice(i, i + length);
      nodes.push({ key: best, value: chars[i][best], chars: slice, children: group(slice, [...done, best]) });
      i += length;
    }
    return nodes;
  }

  const wordChar = /[\p{L}\p{N}_]/u;
  const rawText = (chars) => chars.map((ch) => (ch.token ? 'x' : ch.c)).join('');

  function escapeChar(chars, i) {
    const c = chars[i].c;
    const next = chars[i + 1]?.c;
    const previous = chars[i - 1]?.c;
    if (chars[i].token) return chars[i].token.getAttribute('data-src');
    // Een uitroepteken vlak voor een link zou er een afbeelding van maken.
    if (c === '!' && chars[i + 1]?.href) return '\\!';
    if (c === '\\' || c === '[' || c === ']') return '\\' + c;
    if (c === '*' && (next === '*' || previous === '*' || chars[i].b !== chars[i - 1]?.b || chars[i].b !== chars[i + 1]?.b)) return '\\*';
    if (c === '_' && !(wordChar.test(previous ?? '') && wordChar.test(next ?? ''))) return '\\_';
    return c;
  }

  /** Eén regel tekst met opmaak. */
  function inline(chars) {
    const emit = (nodes, list, offset) => {
      let out = '';
      let position = offset;
      for (const node of nodes) {
        if (node.char) {
          out += escapeChar(list, position);
          position++;
          continue;
        }
        const length = node.chars.length;
        out += wrap(node, emit(node.children, list, position), list, position);
        position += length;
      }
      return out;
    };
    const wrap = (node, body, list, start) => {
      // Witruimte aan de randen hoort buiten de tekens.
      const [, lead, core, trail] = /^(\s*)([\s\S]*?)(\s*)$/.exec(body);
      if (!core) return body;
      // Opmaak loopt niet door over een regeleinde.
      const marked = (text) => {
        if (node.key === 'href') return `[${text}](${node.value})`;
        if (node.key === 'b') return `**${text}**`;
        if (node.key === 'i') {
          const before = list[start - 1]?.c ?? '';
          const after = list[start + node.chars.length]?.c ?? '';
          const edges = rawText(node.chars).trim();
          const safe = !wordChar.test(lead ? ' ' : before) && !wordChar.test(trail ? ' ' : after) && edges[0] !== '_' && edges.at(-1) !== '_';
          return safe ? `_${text}_` : `[${text}]{italic}`;
        }
        return `[${text}]{${node.key === 'mark' ? 'mark-' : ''}${node.value}}`;
      };
      return lead + core.split('\n').map((line) => (line.trim() ? marked(line) : line)).join('\n') + trail;
    };
    return emit(group(chars), chars, 0);
  }

  const trimChars = (chars) => {
    let start = 0;
    let end = chars.length;
    while (start < end && /\s/.test(chars[start].c)) start++;
    while (end > start && /\s/.test(chars[end - 1].c)) end--;
    return chars.slice(start, end);
  };

  function serialize(paragraphs) {
    let out = '';
    let previous = null;
    for (const paragraph of paragraphs) {
      const chars = trimChars(paragraph.chars);
      if (!chars.length) continue;
      let text = inline(chars);
      if (paragraph.type === 'li') text = '- ' + text;
      else if (paragraph.type === 'h2') text = '## ' + text.replace(/\n/g, ' ');
      else if (/^(- |## )/.test(text)) text = '\\' + text;
      if (previous) out += previous === 'li' && paragraph.type === 'li' ? '\n' : '\n\n';
      out += text;
      previous = paragraph.type;
    }
    return out;
  }

  function buildNode(node, document) {
    if (node.char) {
      if (node.char.token) return node.char.token.cloneNode(true);
      return node.char.c === '\n' ? document.createElement('br') : document.createTextNode(node.char.c);
    }
    let element;
    if (node.key === 'href') {
      element = document.createElement('a');
      element.setAttribute('data-href', node.value);
      element.setAttribute('href', node.value);
    } else if (node.key === 'b') {
      element = document.createElement('strong');
    } else if (node.key === 'i') {
      element = document.createElement('em');
    } else {
      element = document.createElement('span');
      element.className = `k-${node.key === 'mark' ? 'm' : 't'}-${node.value}`;
    }
    for (const child of node.children) element.append(buildNode(child, document));
    return element;
  }

  const fill = (element, chars, document) => {
    for (const node of group(chars)) element.append(buildNode(node, document));
    // Zonder <br> heeft een lege regel geen hoogte en geen plek voor de cursor.
    if (!chars.length || chars.at(-1).c === '\n') element.append(document.createElement('br'));
    element.normalize();
  };

  /** Zet de alinea's in het element. `className` komt op elke alinea. */
  function render(root, paragraphs, mode, className = '') {
    const document = root.ownerDocument;
    root.textContent = '';
    if (mode !== 'blocks') {
      const chars = paragraphs.flatMap((paragraph, i) => (i ? [{ c: ' ' }, ...paragraph.chars] : paragraph.chars));
      if (chars.length) fill(root, chars, document);
      return;
    }
    let list = null;
    for (const paragraph of paragraphs) {
      const element = document.createElement(paragraph.type === 'li' ? 'li' : paragraph.type);
      if (paragraph.type === 'p' && className) element.className = className;
      fill(element, paragraph.chars, document);
      if (paragraph.type === 'li') {
        if (!list) root.append((list = document.createElement('ul')));
        list.append(element);
      } else {
        list = null;
        root.append(element);
      }
    }
  }

  /** De plek in de gerenderde inhoud van positie [alinea, teken]. */
  function locate(root, mode, [index, offset]) {
    const blocks = mode === 'blocks' ? [...root.querySelectorAll(':scope > p, :scope > h2, :scope > ul > li')] : [root];
    const block = blocks[Math.min(index, blocks.length - 1)] ?? root;
    let left = offset;
    let result = null;
    const walk = (node) => {
      for (const child of node.childNodes) {
        if (result) return;
        const position = [...node.childNodes].indexOf(child);
        if (child.nodeType === Node.TEXT_NODE) {
          if (left <= child.length) result = [child, left];
          else left -= child.length;
        } else if (child.tagName === 'BR' || child.tagName === 'ED-TOKEN') {
          if (left === 0) result = [node, position];
          else left -= 1;
        } else {
          walk(child);
        }
      }
    };
    walk(block);
    return result ?? [block, block.childNodes.length];
  }

  /** De tekens in de selectie, als [alinea, van, tot]. */
  function ranges(paragraphs, [from, to]) {
    const result = [];
    for (let p = from[0]; p <= to[0] && p < paragraphs.length; p++) {
      result.push([p, p === from[0] ? from[1] : 0, p === to[0] ? to[1] : paragraphs[p].chars.length]);
    }
    return result;
  }

  const selected = (paragraphs, selection) => ranges(paragraphs, selection).flatMap(([p, a, b]) => paragraphs[p].chars.slice(a, b));

  /** Zet opmaak `key` op de selectie; een lege waarde haalt haar weg. */
  function apply(paragraphs, selection, key, value) {
    for (const ch of selected(paragraphs, selection)) {
      if (value) ch[key] = value;
      else delete ch[key];
    }
  }

  function clear(paragraphs, selection) {
    for (const ch of selected(paragraphs, selection)) {
      for (const key of KEYS) delete ch[key];
    }
  }

  /** De hele link waar de cursor in staat, als selectie. */
  function linkAt(paragraphs, [p, offset]) {
    const chars = paragraphs[p]?.chars ?? [];
    const at = chars[offset]?.href ? offset : offset - 1;
    const href = chars[at]?.href;
    if (!href) return null;
    let from = at;
    let to = at + 1;
    while (chars[from - 1]?.href === href) from--;
    while (chars[to]?.href === href) to++;
    return { href, selection: [[p, from], [p, to]] };
  }

  /** Vervangt de selectie door andere alinea's. Geeft de positie erna. */
  function replace(paragraphs, [from, to], insert) {
    if (!paragraphs.length) paragraphs.push({ type: 'p', chars: [] });
    const head = paragraphs[from[0]].chars.slice(0, from[1]);
    const tail = paragraphs[to[0]].chars.slice(to[1]);
    const type = paragraphs[from[0]].type;
    const added = insert.length ? insert.map((paragraph) => ({ type: paragraph.type, chars: [...paragraph.chars] })) : [{ type, chars: [] }];
    if (head.length || added.length === 1) added[0].type = type;
    added[0].chars = [...head, ...added[0].chars];
    const end = [from[0] + added.length - 1, added.at(-1).chars.length];
    added.at(-1).chars.push(...tail);
    paragraphs.splice(from[0], to[0] - from[0] + 1, ...added);
    return end;
  }

  const IMAGE = /^!\[((?:\\.|[^[\]\\\n])*)\]\(((?:uploads|images)\/(?![^)]*\.\.)[\w./-]+\.(?:jpe?g|png|webp))\)(?:\{([a-z ]*)\})?$/;

  /** De gegevens van een afbeelding in de tekst, of null. */
  function readImage(source) {
    const match = IMAGE.exec(source ?? '');
    if (!match) return null;
    const options = (match[3] ?? '').split(' ');
    return {
      alt: match[1].replace(/\\(.)/g, '$1'),
      path: match[2],
      align: ['left', 'center'].find((value) => options.includes(value)) ?? 'right',
      size: ['small', 'large'].find((value) => options.includes(value)) ?? '',
    };
  }

  /** Zet de gegevens in een ed-token, zoals markup() in app/blocks.php het opbouwt. */
  function writeImage(token, { path, alt, align, size }, base) {
    const options = [align, size].filter(Boolean).join(' ');
    token.setAttribute('contenteditable', 'false');
    token.setAttribute('data-src', `![${alt.replace(/[\\[\]]/g, '\\$&').replace(/\s+/g, ' ')}](${path}){${options}}`);
    const image = token.ownerDocument.createElement('img');
    image.src = `${base}/${path}`;
    image.alt = alt;
    const holder = token.ownerDocument.createElement('k-img');
    holder.className = ['k-img', `k-img--${align}`, size && `k-img--${size}`].filter(Boolean).join(' ');
    holder.append(image);
    token.textContent = '';
    token.append(holder);
    return token;
  }

  return { readImage, writeImage, parse, serialize, render, locate, apply, clear, selected, ranges, linkAt, replace, validLink };
})();
