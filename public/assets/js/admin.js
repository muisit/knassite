// Vensters in het beheer: een knop met data-dialog opent het, data-close sluit het.
for (const button of document.querySelectorAll('[data-dialog]')) {
  button.addEventListener('click', () => document.getElementById(button.dataset.dialog).showModal());
}
for (const dialog of document.querySelectorAll('dialog')) {
  for (const button of dialog.querySelectorAll('[data-close]')) {
    button.addEventListener('click', () => dialog.close());
  }
  if ('open' in dialog.dataset) dialog.showModal();
}

// De mappenboom: wat iemand dichtklapt, blijft dicht op de volgende pagina.
const closed = new Set(JSON.parse(localStorage.getItem('knas-folders-closed') || '[]'));
for (const button of document.querySelectorAll('[data-folder]')) {
  const id = button.dataset.folder;
  const list = document.getElementById(`folder-${id}`);
  const show = (open) => {
    button.setAttribute('aria-expanded', String(open));
    list.hidden = !open;
  };
  // De map die openstaat, mag niet verstopt zitten in een dichtgeklapte.
  show(!closed.has(id) || list.querySelector('[aria-current]') !== null);
  button.addEventListener('click', () => {
    const open = list.hidden;
    show(open);
    if (open) closed.delete(id);
    else closed.add(id);
    localStorage.setItem('knas-folders-closed', JSON.stringify([...closed]));
  });
}

// Bestanden naar een map slepen. Loslaten vult hetzelfde formulier in als de knop Verplaatsen.
const move = document.querySelector('button[name="op"][value="move"]');
if (move) {
  const boxes = [...move.form.querySelectorAll('input[name="ids[]"]')];
  let dragged = [];
  let opening = 0;

  for (const box of boxes) {
    const row = box.closest('tr');
    row.addEventListener('dragstart', (event) => {
      // Een aangevinkte regel neemt de andere aangevinkte mee; anders gaat alleen deze.
      dragged = box.checked ? boxes.filter((other) => other.checked) : [box];
      event.dataTransfer.effectAllowed = 'move';
      event.dataTransfer.setData('text/plain', dragged.map((other) => other.value).join(','));
      if (dragged.length > 1) {
        const label = Object.assign(document.createElement('div'), { className: 'drag-label', textContent: `${dragged.length} bestanden` });
        document.body.append(label);
        event.dataTransfer.setDragImage(label, -12, -12);
        setTimeout(() => label.remove());
      }
      for (const other of dragged) other.closest('tr').classList.add('dragging');
    });
    row.addEventListener('dragend', () => {
      for (const other of dragged) other.closest('tr').classList.remove('dragging');
      dragged = [];
    });
  }

  for (const folder of document.querySelectorAll('[data-drop]')) {
    // De geopende map is geen doel: daar staan de bestanden al.
    const accepts = () => dragged.length > 0 && !folder.hasAttribute('aria-current');
    const leave = () => {
      folder.classList.remove('drop');
      clearTimeout(opening);
    };
    folder.addEventListener('dragenter', (event) => {
      if (!accepts() || folder.contains(event.relatedTarget)) return;
      event.preventDefault();
      // Even boven een dichtgeklapte map blijven klapt haar open.
      const toggle = folder.parentElement.querySelector('[aria-expanded="false"]');
      if (toggle) opening = setTimeout(() => toggle.click(), 700);
    });
    folder.addEventListener('dragover', (event) => {
      if (!accepts()) return;
      event.preventDefault();
      event.dataTransfer.dropEffect = 'move';
      folder.classList.add('drop');
    });
    folder.addEventListener('dragleave', (event) => {
      if (!folder.contains(event.relatedTarget)) leave();
    });
    folder.addEventListener('drop', (event) => {
      if (!accepts()) return;
      event.preventDefault();
      leave();
      for (const box of boxes) box.checked = dragged.includes(box);
      move.form.elements.target.value = folder.dataset.drop;
      move.form.requestSubmit(move);
    });
  }
}

// Bij een keuzelijst met data-preview toont de miniatuur meteen de gekozen foto.
for (const select of document.querySelectorAll('select[data-preview]')) {
  select.addEventListener('change', () => {
    const image = document.getElementById(select.dataset.preview);
    const src = select.selectedOptions[0].dataset.src;
    if (image && src) image.src = src;
  });
}

// Een gekozen foto wordt meteen opgeslagen.
for (const select of document.querySelectorAll('select[data-save]')) {
  const cell = select.closest('.choice');
  const shown = cell.querySelector('input[type="hidden"]');
  const status = cell.querySelector('.status');
  // Snel na elkaar kiezen: de verzoeken gaan op volgorde, zodat de laatste keuze wint.
  let queue = Promise.resolve();

  select.addEventListener('change', () => {
    const choice = select.value;
    queue = queue.then(async () => {
      const data = new FormData();
      // Het eerste verborgen veld van het formulier is het CSRF-token.
      const token = select.form.querySelector('input[type="hidden"]');
      data.set(token.name, token.value);
      data.set('op', 'choose');
      data.set(select.name, choice);
      data.set(shown.name, shown.value);
      status.textContent = 'Opslaan…';
      try {
        // Na een verlopen sessie komt er een inlogpagina terug: dat is geen JSON en dus niet opgeslagen.
        const response = await fetch(select.form.action, { method: 'POST', body: data });
        if (!response.ok || !(await response.json()).saved) throw new Error();
        shown.value = choice;
        status.textContent = 'Opgeslagen';
        // De eigen foto van het bericht is geen eigen keuze.
        cell.closest('tr').querySelector('.hand').hidden = choice === '';
      } catch {
        status.textContent = 'Niet opgeslagen. Ververs de pagina.';
      }
    });
  });
}

// Tekstverwerker voor de lokale versie van een bericht. Zonder script blijft het tekstveld met HTML staan.
const editor = document.querySelector('.editor');
if (editor) {
  const area = editor.querySelector('.editor-area');
  const field = document.getElementById('article');
  editor.hidden = false;
  field.hidden = true;
  document.execCommand('defaultParagraphSeparator', false, 'p');
  document.execCommand('styleWithCSS', false, false);
  const sync = () => { field.value = area.innerHTML; };
  area.addEventListener('input', sync);
  field.form.addEventListener('submit', sync);

  area.addEventListener('paste', (event) => {
    event.preventDefault();
    document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
  });
  // Een link in de tekst openen zou het bewerken onderbreken.
  area.addEventListener('click', (event) => { if (event.target.closest('a')) event.preventDefault(); });

  for (const button of editor.querySelectorAll('[data-command]')) {
    // De selectie in de tekst moet blijven bestaan.
    button.addEventListener('mousedown', (event) => event.preventDefault());
    button.addEventListener('click', () => {
      const { command } = button.dataset;
      let { value } = button.dataset;
      area.focus();
      if (command === 'createLink') {
        value = window.prompt('Adres van de link (https://…, mailto:… of /pagina)')?.trim();
        if (!value) return;
      }
      document.execCommand(command, false, value);
      sync();
    });
  }
}
