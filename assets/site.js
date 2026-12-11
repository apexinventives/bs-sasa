const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav-links');
menuButton?.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  menuButton.setAttribute('aria-expanded', String(open));
  menuButton.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
});
nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
  nav.classList.remove('open');
  menuButton?.setAttribute('aria-expanded', 'false');
}));
const track = document.querySelector('.slide-track');
const slides = [...document.querySelectorAll('.slide')];
const progress = document.querySelector('.slider-progress span');
let index = 0;
function visibleSlides() { return window.innerWidth <= 700 ? 1 : 2; }
function moveSlider(direction) {
  if (!track || !slides.length || !progress) return;
  index = Math.max(0, Math.min(index + direction, Math.max(0, slides.length - visibleSlides())));
  const gap = 20;
  track.style.transform = `translateX(-${index * (slides[0].getBoundingClientRect().width + gap)}px)`;
  progress.style.transform = `translateX(${index * 100}%)`;
}
document.querySelector('.slider-prev')?.addEventListener('click', () => moveSlider(-1));
document.querySelector('.slider-next')?.addEventListener('click', () => moveSlider(1));
window.addEventListener('resize', () => { index = 0; moveSlider(0); });

const promoCarousel = document.querySelector('.promotion-carousel');
const promoSlides = [...document.querySelectorAll('.promotion-slide')];
const promoDots = [...document.querySelectorAll('.promotion-dots button')];
let promoIndex = 0;
let promoTimer;
function showPromotion(next) {
  if (!promoSlides.length) return;
  promoIndex = (next + promoSlides.length) % promoSlides.length;
  promoSlides.forEach((slide, i) => {
    const active = i === promoIndex;
    slide.classList.toggle('is-active', active);
    slide.setAttribute('aria-hidden', String(!active));
    slide.querySelector('a')?.setAttribute('tabindex', active ? '0' : '-1');
  });
  promoDots.forEach((dot, i) => {
    dot.classList.toggle('active', i === promoIndex);
    dot.setAttribute('aria-current', String(i === promoIndex));
  });
}
function stopPromotionTimer() { clearInterval(promoTimer); }
function startPromotionTimer() {
  stopPromotionTimer();
  if (promoSlides.length > 1 && !document.hidden) promoTimer = setInterval(() => showPromotion(promoIndex + 1), 5000);
}
document.querySelector('.promotion-prev')?.addEventListener('click', () => { showPromotion(promoIndex - 1); startPromotionTimer(); });
document.querySelector('.promotion-next')?.addEventListener('click', () => { showPromotion(promoIndex + 1); startPromotionTimer(); });
promoDots.forEach(dot => dot.addEventListener('click', () => { showPromotion(Number(dot.dataset.slide)); startPromotionTimer(); }));
promoCarousel?.addEventListener('mouseenter', stopPromotionTimer);
promoCarousel?.addEventListener('mouseleave', startPromotionTimer);
promoCarousel?.addEventListener('focusin', stopPromotionTimer);
promoCarousel?.addEventListener('focusout', () => setTimeout(() => { if (!promoCarousel.contains(document.activeElement)) startPromotionTimer(); }, 0));
document.addEventListener('visibilitychange', startPromotionTimer);
showPromotion(0);
startPromotionTimer();

const galleryWindow = document.querySelector('.si-gallery-window');
const galleryTrack = document.querySelector('.si-gallery-track');
const galleryCards = [...document.querySelectorAll('.si-gallery-card')];
const galleryProgress = document.querySelector('.si-gallery-progress span');
let galleryIndex = 0;
let galleryTimer;
function galleryVisibleCount() { return window.innerWidth <= 700 ? 1 : window.innerWidth <= 900 ? 2 : 3; }
function showGallery(next) {
  if (!galleryTrack || !galleryCards.length) return;
  const visible = galleryVisibleCount();
  const max = Math.max(0, galleryCards.length - visible);
  galleryIndex = next > max ? 0 : next < 0 ? max : next;
  const gap = window.innerWidth <= 700 ? 12 : 16;
  const width = galleryCards[0].getBoundingClientRect().width;
  galleryTrack.style.transform = `translateX(-${galleryIndex * (width + gap)}px)`;
  if (galleryProgress) galleryProgress.style.width = `${Math.min(100, (galleryIndex + visible) / galleryCards.length * 100)}%`;
  galleryCards.forEach((card, i) => card.querySelector('a')?.setAttribute('tabindex', i >= galleryIndex && i < galleryIndex + visible ? '0' : '-1'));
}
function stopGalleryTimer() { clearInterval(galleryTimer); }
function startGalleryTimer() {
  stopGalleryTimer();
  if (galleryCards.length > galleryVisibleCount() && !document.hidden) galleryTimer = setInterval(() => showGallery(galleryIndex + 1), 4300);
}
document.querySelector('.si-gallery-prev')?.addEventListener('click', () => { showGallery(galleryIndex - 1); startGalleryTimer(); });
document.querySelector('.si-gallery-next')?.addEventListener('click', () => { showGallery(galleryIndex + 1); startGalleryTimer(); });
galleryWindow?.addEventListener('mouseenter', stopGalleryTimer);
galleryWindow?.addEventListener('mouseleave', startGalleryTimer);
galleryWindow?.addEventListener('focusin', stopGalleryTimer);
galleryWindow?.addEventListener('focusout', () => setTimeout(() => { if (!galleryWindow.contains(document.activeElement)) startGalleryTimer(); }, 0));
window.addEventListener('resize', () => { showGallery(0); startGalleryTimer(); });
document.addEventListener('visibilitychange', startGalleryTimer);
showGallery(0);
startGalleryTimer();

const trustBar = document.querySelector('.si-trust');
if (trustBar) window.setTimeout(() => trustBar.classList.add('is-shining'), 5000);
