// Scroll parallax: max 16px travel, one passive listener, one rAF per frame.

export function initParallax(signal) {
  if (!window.matchMedia('(pointer: fine)').matches) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const nodes = [...document.querySelectorAll('[data-parallax]')];
  if (!nodes.length) return;

  let frame = 0;

  const paint = () => {
    const viewport = window.innerHeight;
    nodes.forEach((node) => {
      const rect = node.getBoundingClientRect();
      if (rect.bottom < 0 || rect.top > viewport) return;
      const progress = (rect.top + rect.height / 2 - viewport / 2) / viewport;
      const offset = Math.max(-16, Math.min(16, progress * -16));
      node.style.transform = `translate3d(0, ${offset.toFixed(2)}px, 0)`;
    });
    frame = 0;
  };

  window.addEventListener('scroll', () => {
    if (!frame) frame = requestAnimationFrame(paint);
  }, { passive: true, signal });

  paint();
  signal.addEventListener('abort', () => { if (frame) cancelAnimationFrame(frame); }, { once: true });
}
