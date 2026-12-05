import '../css/app.css';
import { initReveals } from './motion/reveals.js';
import { initMagnetic } from './motion/magnetic.js';
import { initCursor } from './motion/cursor.js';
import { initTilt } from './motion/tilt.js';
import { initParallax } from './motion/parallax.js';
import { initKnowledgeSculpture } from './three/knowledge-sculpture.js';
import { createIcons, LayoutDashboard, BookOpen, Users, ClipboardList, Mail, UserRound, LogOut, Layers, Compass, Search } from 'lucide';

createIcons({ icons: { LayoutDashboard, BookOpen, Users, ClipboardList, Mail, UserRound, LogOut, Layers, Compass, Search } });

// Progressive enhancement only. Content and controls work without this file.
// Every listener shares one AbortController so effects can be removed cleanly.
const controller = new AbortController();
const { signal } = controller;

initReveals(signal);
initMagnetic(signal);
initCursor(signal);
initTilt(signal);
initParallax(signal);
initKnowledgeSculpture(signal);

// Navigation drawers: open, Escape to close, focus back to trigger.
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
  }, { signal });
});

document.querySelectorAll('[data-drawer-close]').forEach((button) => {
  button.addEventListener('click', () => button.closest('dialog')?.close(), { signal });
});

document.querySelectorAll('dialog').forEach((dialog) => {
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  }, { signal });
});

// Pause/play persistent decorative motion (brand marquee, float).
const effectsToggle = document.querySelector('[data-effects-toggle]');
if (effectsToggle) {
  effectsToggle.addEventListener('click', () => {
    const paused = document.documentElement.dataset.effects === 'paused';
    document.documentElement.dataset.effects = paused ? 'running' : 'paused';
    effectsToggle.setAttribute('aria-pressed', String(!paused));
    effectsToggle.textContent = paused ? 'Pause Effects' : 'Play Effects';
  }, { signal });
}

if (import.meta.hot) import.meta.hot.dispose(() => controller.abort());
