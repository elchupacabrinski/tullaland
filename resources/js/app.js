/**
 * Standard-Vite-Asset-Import (Sage-Default)
 * Damit werden alle Bilder/Fonts vom Bundler erkannt
 */
import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

/**
 * Eigene UI-Module importieren
 */
import initNav from './nav';
import initLenis from './lenis';
import initScrollEffects from './scroll-effects';

document.addEventListener('DOMContentLoaded', () => {
  initNav();
  initLenis();
  initScrollEffects();
});
