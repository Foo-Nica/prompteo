// Prompteo - petits comportements sans framework
document.addEventListener('click', async (event) => {
  const copy = event.target.closest('[data-copy]');
  if (copy) {
    const source = document.getElementById(copy.dataset.copy);
    const text = source ? source.innerText : copy.dataset.text;
    try {
      await navigator.clipboard.writeText(text);
    } catch (error) {
      const area = document.createElement('textarea');
      area.value = text;
      document.body.appendChild(area);
      area.select();
      document.execCommand('copy');
      area.remove();
    }
    const label = copy.textContent;
    copy.textContent = 'Copié !';
    setTimeout(() => { copy.textContent = label; }, 1800);
    return;
  }

  const fill = event.target.closest('[data-fill]');
  if (fill) {
    const target = document.getElementById(fill.dataset.fill);
    if (target) {
      target.value = fill.dataset.value;
      target.focus();
    }
    fill.parentElement.querySelectorAll('[data-fill]').forEach((chip) => chip.classList.toggle('is-on', chip === fill));
    return;
  }

  const reveal = event.target.closest('[data-reveal]');
  if (reveal) {
    document.querySelectorAll(reveal.dataset.reveal).forEach((el) => el.classList.remove('is-hidden'));
    reveal.remove();
  }
});

if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}
