import '../css/app.css';

// Progressive enhancement only. All content and controls work without this file.
document.documentElement.classList.add('js');

// Navigation drawers: open, Escape to close, focus restoration.
document.querySelectorAll('[data-drawer-open]').forEach((trigger) => {
  trigger.addEventListener('click', () => {
    const drawer = document.getElementById(trigger.getAttribute('aria-controls'));
    if (!drawer) return;
    drawer.showModal?.();
    trigger.setAttribute('aria-expanded', 'true');
    drawer.addEventListener('close', () => {
      trigger.setAttribute('aria-expanded', 'false');
      trigger.focus();
    }, { once: true });
  });
});

document.querySelectorAll('[data-drawer-close]').forEach((button) => {
  button.addEventListener('click', () => button.closest('dialog')?.close());
});

document.querySelectorAll('dialog').forEach((dialog) => {
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
});

// Pause/play persistent decorative motion.
const effectsToggle = document.querySelector('[data-effects-toggle]');
if (effectsToggle) {
  effectsToggle.addEventListener('click', () => {
    const paused = document.documentElement.dataset.effects === 'paused';
    document.documentElement.dataset.effects = paused ? 'running' : 'paused';
    effectsToggle.setAttribute('aria-pressed', String(!paused));
    effectsToggle.textContent = paused ? 'Pause Effects' : 'Play Effects';
  });
}

if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  document.querySelectorAll('.motion-reveal').forEach((node) => observer.observe(node));
}
