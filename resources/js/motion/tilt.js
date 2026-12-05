// Public course cards: max +/-4deg tilt, reset on leave, transform only.

export function initTilt(signal) {
  if (!window.matchMedia('(pointer: fine)').matches) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  document.querySelectorAll('[data-tilt]').forEach((card) => {
    let frame = 0;
    let rx = 0;
    let ry = 0;

    const paint = () => {
      card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
      frame = 0;
    };

    card.addEventListener('pointermove', (event) => {
      const rect = card.getBoundingClientRect();
      rx = Math.max(-4, Math.min(4, -((event.clientY - rect.top) / rect.height - 0.5) * 8));
      ry = Math.max(-4, Math.min(4, ((event.clientX - rect.left) / rect.width - 0.5) * 8));
      if (!frame) frame = requestAnimationFrame(paint);
    }, { passive: true, signal });

    card.addEventListener('pointerleave', () => {
      rx = 0; ry = 0;
      if (!frame) frame = requestAnimationFrame(paint);
    }, { passive: true, signal });

    signal.addEventListener('abort', () => { if (frame) cancelAnimationFrame(frame); }, { once: true });
  });
}
