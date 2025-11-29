import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export default function initScrollEffects() {
  // Reveal-Animationen
  document.querySelectorAll('[data-reveal]').forEach((el) => {
    gsap.fromTo(
      el,
      { y: 24, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 0.8,
        ease: 'power2.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 85%',
        },
      },
    );
  });

  // Parallax für Deko-Blobs
  document.querySelectorAll('[data-parallax]').forEach((el) => {
    gsap.to(el, {
      yPercent: gsap.utils.random(-20, -8),
      scrollTrigger: {
        trigger: el,
        scrub: true,
      },
    });
  });

  // Shrink-Header (ohne GSAP, einfach per Klassenwechsel)
  const headerInner = document.querySelector('.site-header-inner');
  const logo = document.querySelector('.site-logo');
  const shrinkOffset = 80; // ab wie vielen Pixeln der Header schrumpft

  if (headerInner && logo) {
    const onScroll = () => {
      if (window.scrollY > shrinkOffset) {
        headerInner.classList.remove('h-20');
        headerInner.classList.add('h-14');

        logo.classList.remove('max-h-10');
        logo.classList.add('max-h-8');
      } else {
        headerInner.classList.remove('h-14');
        headerInner.classList.add('h-20');

        logo.classList.remove('max-h-8');
        logo.classList.add('max-h-10');
      }
    };

    // direkt beim Laden einmal ausführen
    onScroll();

    // auf Scroll reagieren
    window.addEventListener('scroll', onScroll, { passive: true });
  }
}
