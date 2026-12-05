// Magnetic CTAs: the hit area stays still; only the inner label moves, max 6px.

export function initMagnetic(signal) {
  if (!window.matchMedia('(pointer: fine)').matches) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  document.querySelectorAll('[data-magnetic]').forEach((button) => {
    const inner = document.createElement('span');
    inner.className = 'magnetic__inner';
    while (button.firstChild) inner.appendChild(button.firstChild);
    button.appendChild(inner);

    let frame = 0;
    let x = 0;
    let y = 0;

    const paint = () => {
      inner.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0)`;
      frame = 0;
    };

    button.addEventListener('pointermove', (event) => {
      const rect = button.getBoundingClientRect();
      x = Math.max(-6, Math.min(6, ((event.clientX - rect.left) / rect.width - 0.5) * 12));
      y = Math.max(-6, Math.min(6, ((event.clientY - rect.top) / rect.height - 0.5) * 12));
      if (!frame) frame = requestAnimationFrame(paint);
    }, { passive: true, signal });

    button.addEventListener('pointerleave', () => {
      x = 0; y = 0;
      if (!frame) frame = requestAnimationFrame(paint);
    }, { passive: true, signal });

    signal.addEventListener('abort', () => { if (frame) cancelAnimationFrame(frame); }, { once: true });
  });
}
