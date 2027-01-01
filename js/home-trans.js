document.addEventListener("DOMContentLoaded", () => {
const stayStill = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// --- 1. Intro photo: shown once it has fully loaded, so it never appears half drawn ---
const portrait = document.querySelector('.hero-portrait');
portrait.querySelector('img').decode().catch(() => {}).then(() => portrait.classList.add('is-ready'));

// --- 2. Glowing dots: each one travels along its line (data-path, or the line drawn just before it) ---
const orbitDots = [...document.querySelectorAll('.orbit-dot')].map(dot => {
  const picture = dot.previousElementSibling;
  const line = document.createElementNS('http://www.w3.org/2000/svg', 'path');
  line.setAttribute('d', dot.dataset.path || picture.querySelector('path').getAttribute('d'));
  const isLoop = line.getAttribute('d').endsWith('Z');
  const length = line.getTotalLength();
  const width = picture.getAttribute('width');
  const height = picture.getAttribute('height');
  const steps = Math.min(120, Math.max(40, Math.round(length / 9)));
  const frames = [];
  for (let i = 0; i <= steps; i++) {
    const point = line.getPointAtLength(length * i / steps);
    frames.push({
      transform: `translate(${point.x / width * 100}%, ${point.y / height * 100}%)`,
      opacity: isLoop ? 1 : Math.min(1, i / 5, (steps - i) / 5) // fades in and out at the ends of an open line
    });
  }
  const duration = dot.dataset.seconds * 1000;
  const travel = dot.animate(frames, { duration, iterations: Infinity });
  travel.currentTime = duration * dot.dataset.start; // starts where the design shows it
  if (stayStill) travel.pause();
  return { travel, part: dot.closest('section') };
});

// --- 3. Every part of the page rests while it is off screen (or only a strip of it is left behind the header) ---
const header = document.getElementById('header');
const restWatcher = new IntersectionObserver(entries => entries.forEach(({ target, isIntersecting }) => {
  target.classList.toggle('is-paused', !isIntersecting);
  if (stayStill) return;
  orbitDots.filter(dot => dot.part === target).forEach(({ travel }) => isIntersecting ? travel.play() : travel.pause());
}), { rootMargin: `-${header.offsetHeight}px 0px -40px` });
document.querySelectorAll('.hero, .section').forEach(part => restWatcher.observe(part));

// --- 4. Things fade up when they are scrolled to; those that appear together follow one after the other ---
const revealWatcher = new IntersectionObserver(entries => {
  entries.filter(entry => entry.isIntersecting).forEach(({ target }, i) => {
    target.style.setProperty('--wait', `${Math.min(i * .08, .8)}s`);
    target.classList.remove('is-waiting');
    revealWatcher.unobserve(target);
  });
}, { threshold: .12 });
document.querySelectorAll('.reveal').forEach(item => {
  item.classList.add('is-waiting');
  revealWatcher.observe(item);
});

// --- 5. The header is see-through while a part starts right behind it; otherwise it has a background ---
const parts = [...document.querySelectorAll('.hero, .section')];
let room = []; // how far each part can move up before its words reach the header
const updateHeader = () => header.classList.toggle('is-scrolled', !parts.some((part, i) => {
  const top = part.getBoundingClientRect().top;
  return top > -room[i] && top < 50; // nothing but the waves is behind the header then
}));
const measureRoom = () => {
  room = parts.map(part => Math.max(25, parseFloat(getComputedStyle(part).paddingTop) - header.offsetHeight - 14));
  updateHeader();
};
window.addEventListener('scroll', updateHeader, { passive: true });
window.addEventListener('resize', measureRoom);
measureRoom();
});
