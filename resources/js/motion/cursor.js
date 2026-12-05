// Decorative cursor ring and damped mouse-follow for selected artwork.
// Native cursor is retained; the ring is pointer-events:none and aria-hidden.

export function initCursor(signal) {
  if (!window.matchMedia('(pointer: fine)').matches) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (window.matchMedia('(max-width: 1023px)').matches) return;

  const ring = document.createElement('span');
  ring.className = 'nexora-cursor';
  ring.setAttribute('aria-hidden', 'true');
  document.body.appendChild(ring);

  const followers = [...document.querySelectorAll('[data-mouse-follow], [data-image-move]')].map((element) => ({
    element,
    limit: element.hasAttribute('data-mouse-follow') ? 6 : 8,
    current: { x: 0, y: 0 },
    target: { x: 0, y: 0 },
  }));

  let pointer = { x: -100, y: -100 };
  let frame = 0;

  const paint = () => {
    ring.style.transform = `translate3d(${pointer.x}px, ${pointer.y}px, 0)`;
    followers.forEach((item) => {
      item.current.x += (item.target.x - item.current.x) * 0.12;
      item.current.y += (item.target.y - item.current.y) * 0.12;
      const rx = (item.current.y / item.limit) * 6;
      const ry = -(item.current.x / item.limit) * 6;
      item.element.style.transform = `translate3d(${item.current.x.toFixed(2)}px, ${item.current.y.toFixed(2)}px, 0) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
    });
    if (followers.some((item) => Math.abs(item.target.x - item.current.x) > 0.1 || Math.abs(item.target.y - item.current.y) > 0.1)) {
      frame = requestAnimationFrame(paint);
    } else {
      frame = 0;
    }
  };

  document.addEventListener('pointermove', (event) => {
    pointer = { x: event.clientX - 8, y: event.clientY - 8 };
    followers.forEach((item) => {
      const rect = item.element.getBoundingClientRect();
      item.target.x = Math.max(-item.limit, Math.min(item.limit, ((event.clientX - rect.left) / rect.width - 0.5) * item.limit * 2));
      item.target.y = Math.max(-item.limit, Math.min(item.limit, ((event.clientY - rect.top) / rect.height - 0.5) * item.limit * 2));
    });
    if (!frame) frame = requestAnimationFrame(paint);
  }, { passive: true, signal });

  signal.addEventListener('abort', () => {
    if (frame) cancelAnimationFrame(frame);
    ring.remove();
  }, { once: true });
}
