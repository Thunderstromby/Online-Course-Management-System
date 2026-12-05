// Scroll reveals and text reveals. Content is never hidden when scripts fail.

export function initReveals(signal) {
  const nodes = [...document.querySelectorAll('.motion-reveal, [data-text-reveal]')];
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!('IntersectionObserver' in window) || reduced) {
    nodes.forEach((node) => node.classList.add('is-visible', 'is-revealed'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const target = entry.target;
      const items = [...target.querySelectorAll('[data-reveal-item]')];
      items.forEach((item, index) => {
        item.style.transitionDelay = `${Math.min(index * 60, 240)}ms`;
      });
      target.classList.add('is-visible', 'is-revealed');
      observer.unobserve(target);
    });
  }, { threshold: 0.15 });

  nodes.forEach((node) => observer.observe(node));
  document.documentElement.classList.add('motion-ready');
  signal.addEventListener('abort', () => observer.disconnect(), { once: true });
}
