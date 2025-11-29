import Lenis from '@studio-freight/lenis';

export default function initLenis() {
  const lenis = new Lenis({ smoothWheel: true, lerp: 0.07 });
  function raf(t) { lenis.raf(t); requestAnimationFrame(raf); }
  requestAnimationFrame(raf);

  // anchor-fix: Lenis + hash-links
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      const el = document.querySelector(id);
      if (el) { e.preventDefault(); lenis.scrollTo(el, { offset: -64 }); }
    });
  });
}
