// Verkleint een gekozen foto al in de browser, zodat ook grote telefoonfoto's te uploaden zijn.
// Lukt dat niet, dan gaat het bestand ongewijzigd naar de server, die zelf ook verkleint.
{
  const MAX_SIDE = 2000;

  async function shrink(file) {
    // De browser zet de foto hierbij rechtop.
    const image = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const scale = MAX_SIDE / Math.max(image.width, image.height);
    if (scale >= 1) return file;
    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1, Math.round(image.width * scale));
    canvas.height = Math.max(1, Math.round(image.height * scale));
    const context = canvas.getContext('2d');
    context.imageSmoothingQuality = 'high';
    context.drawImage(image, 0, 0, canvas.width, canvas.height);
    image.close();
    const blob = await new Promise((resolve) => canvas.toBlob(resolve, file.type, 0.9));
    if (!blob) return file;
    // Niet elke browser kan WebP maken; dan is het resultaat een PNG.
    const extension = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' }[blob.type];
    const name = `${file.name.replace(/\.[^.]*$/, '')}.${extension}`;
    return new File([blob], name, { type: blob.type });
  }

  document.addEventListener('change', async ({ target }) => {
    if (target.type !== 'file') return;
    const file = target.files[0];
    if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return;
    // Zolang de foto verkleind wordt, kan er niet geüpload worden.
    const buttons = target.closest('fieldset, form').querySelectorAll('[type="submit"], [data-upload]');
    for (const button of buttons) button.disabled = true;
    try {
      const small = await shrink(file);
      // Intussen kan een ander bestand gekozen zijn.
      if (small !== file && target.files[0] === file) {
        const transfer = new DataTransfer();
        transfer.items.add(small);
        target.files = transfer.files;
      }
    } catch (error) {
      console.warn('Foto niet verkleind:', error);
    } finally {
      for (const button of buttons) button.disabled = false;
    }
  });
}
