function setupMenu() {
  const menu = document.querySelector('#menu');
  const menuToggle = document.querySelector('.menu-toggle');
  const mobile = matchMedia('(max-width: 60rem)');

  function closeMenu() {
    menuToggle.setAttribute('aria-expanded', 'false');
    menu.hidden = mobile.matches;
    menuToggle.hidden = !mobile.matches;
  }

  document.addEventListener('click', event => {
    if (mobile.matches && !menu.contains(event.target) && !menuToggle.contains(event.target)) closeMenu();
  });
  closeMenu();
  mobile.addEventListener('change', closeMenu);
  menuToggle.addEventListener('click', () => {
    menu.hidden = !menu.hidden;
    menuToggle.setAttribute('aria-expanded', String(!menu.hidden));
  });
  menu.addEventListener('click', (event) => {
    if (event.target.closest('a') && mobile.matches) {
      closeMenu();
      menuToggle.focus({ preventScroll: true });
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && mobile.matches && !menu.hidden) {
      closeMenu();
      menuToggle.focus();
    }
  });

}

function setupGallery() {
  const filters = document.querySelector('.filters');
  const gallery = document.querySelector('.gallery-grid');
  const photos = gallery.querySelectorAll('[data-category]');

  filters.hidden = false;
  filters.addEventListener('click', (event) => {
    const selected = event.target.closest('button');
    if (!selected) return;

    for (const button of filters.querySelectorAll('button')) {
      button.setAttribute('aria-pressed', String(button === selected));
    }
    for (const photo of photos) {
      photo.hidden = selected.dataset.filter !== 'all' &&
        photo.dataset.category !== selected.dataset.filter;
    }
  });

  const dialog = document.querySelector('#photo');
  const enlargedPhoto = dialog.querySelector('img');
  const closePhoto = dialog.querySelector('.close-photo');
  const controls = dialog.querySelector('.photo-controls');
  let current = 0;
  let visible = [];
  function show(index) {
    current = (index + visible.length) % visible.length;
    const item = visible[current];
    enlargedPhoto.src = item.querySelector('a').href;
    enlargedPhoto.alt = item.querySelector('img').alt;
    controls.querySelector('span').textContent =
      item.querySelector('figcaption').textContent + '  ·  ' + (current + 1) + ' / ' + visible.length;
    controls.querySelectorAll('button').forEach(b => b.hidden = visible.length < 2);
  }
  controls.addEventListener('click', event => {
    const button = event.target.closest('[data-step]');
    if (button) show(current + Number(button.dataset.step));
  });
  dialog.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft') show(current - 1);
    if (event.key === 'ArrowRight') show(current + 1);
  });

  gallery.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (!link || !dialog.showModal || event.ctrlKey || event.metaKey ||
        event.shiftKey || event.altKey) return;

    event.preventDefault();
    visible = Array.from(photos).filter(photo => !photo.hidden);
    show(visible.indexOf(link.closest('figure')));
    dialog.showModal();
  });

  closePhoto.addEventListener('click', () => dialog.close());
}

setupMenu();
if (document.querySelector('.gallery-grid')) setupGallery();
document.querySelector('[data-demo-enquiry]')?.addEventListener('submit', (event) => event.preventDefault());

const header = document.querySelector('.site-header');
function updateHeader() {
  header.classList.toggle('scrolled', window.scrollY > 32);
}
updateHeader();
window.addEventListener('scroll', updateHeader, { passive: true });

function setupHistory(root) {
  const track = root.querySelector('.history-track');
  const slides = [...track.children];
  const rail = root.querySelector('.history-years');
  const years = [...rail.children];
  const controls = root.querySelector('.history-controls');
  const counter = controls.querySelector('span');
  let active = -1;
  function sync() {
    const index = Math.round(track.scrollLeft / track.clientWidth);
    if (!slides[index] || index === active) return;
    active = index;
    years.forEach((button, i) => {
      if (i === index) button.setAttribute('aria-current', 'step');
      else button.removeAttribute('aria-current');
    });
    counter.textContent = (index + 1) + ' / ' + slides.length;
    const year = years[index];
    rail.scrollLeft = year.offsetLeft - (rail.clientWidth - year.offsetWidth) / 2;
  }
  function go(index) {
    const next = (index + slides.length) % slides.length;
    track.scrollTo({ left: next * track.clientWidth });
  }
  controls.hidden = rail.hidden = false;
  years.forEach((button, index) => button.addEventListener('click', () => go(index)));
  controls.querySelectorAll('button').forEach(button => {
    button.addEventListener('click', () => go(active + Number(button.dataset.move)));
  });
  root.addEventListener('keydown', event => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
    const positions = { ArrowRight: active + 1, ArrowLeft: active - 1, Home: 0, End: slides.length - 1 };
    if (!Object.hasOwn(positions, event.key)) return;
    event.preventDefault();
    const next = (positions[event.key] + slides.length) % slides.length;
    if (rail.contains(event.target)) years[next].focus({ preventScroll: true });
    else if (event.target.closest('article')) track.focus({ preventScroll: true });
    go(next);
  });
  track.addEventListener('scroll', sync, { passive: true });
  track.addEventListener('focusin', event => {
    const slide = event.target.closest('article');
    if (slide) go(slides.indexOf(slide));
  });
  sync();
}

document.querySelectorAll('.chronicle').forEach(setupHistory);

function setupAmenities(root) {
  const track = root.querySelector('.amenities-track');
  const controls = root.querySelector('.amenities-actions');
  const auto = controls.querySelector('[data-auto]');
  const counter = controls.querySelector('.amenities-count');
  const cards = [...track.children];
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  let positions = [];
  let current = 0;
  let playing = !motion.matches;
  let visible = false;
  let timer;

  function sync() {
    current = positions.reduce((best, x, i) =>
      Math.abs(x - track.scrollLeft) < Math.abs(positions[best] - track.scrollLeft) ? i : best, 0);
    counter.textContent = (current + 1) + ' / ' + positions.length;
    controls.style.setProperty('--seen', (current + 1) * 100 / positions.length + '%');
  }

  function go(index) {
    const next = (index + positions.length) % positions.length;
    track.scrollTo({ left: positions[next], behavior: motion.matches ? 'instant' : 'smooth' });
  }

  function schedule() {
    clearInterval(timer);
    auto.setAttribute('aria-pressed', String(playing));
    if (playing && visible && !document.hidden && !controls.hidden && !track.matches(':hover')) {
      timer = setInterval(() => go(current + 1), 4000);
    }
  }

  function stop() {
    playing = false;
    schedule();
  }

  function measure() {
    const end = track.scrollWidth - track.clientWidth;
    positions = [...new Set(cards.map(card => {
      const offset = card.offsetLeft - cards[0].offsetLeft;
      return offset >= end - 1 ? end : offset;
    }))];
    controls.hidden = end <= 1;
    sync();
    schedule();
  }

  track.addEventListener('scroll', sync, { passive: true });
  track.addEventListener('pointerenter', schedule);
  track.addEventListener('pointerleave', schedule);
  track.addEventListener('pointerdown', stop);
  track.addEventListener('wheel', event => { if (event.deltaX) stop(); }, { passive: true });
  root.addEventListener('focusin', event => {
    if (event.target !== auto || event.target.matches(':focus-visible')) stop();
  });
  auto.addEventListener('click', () => {
    playing = !playing;
    schedule();
  });
  controls.querySelectorAll('[data-dir]').forEach(button => {
    button.addEventListener('click', () => {
      stop();
      sync();
      go(current + Number(button.dataset.dir));
    });
  });
  track.addEventListener('keydown', event => {
    if (event.altKey || event.ctrlKey || event.metaKey) return;
    sync();
    const targets = { ArrowLeft: current - 1, ArrowRight: current + 1, Home: 0, End: positions.length - 1 };
    if (!Object.hasOwn(targets, event.key)) return;
    event.preventDefault();
    stop();
    go(targets[event.key]);
  });
  motion.addEventListener('change', stop);
  document.addEventListener('visibilitychange', schedule);
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting && entry.intersectionRatio >= .35;
    schedule();
  }, { threshold: [0, .35] }).observe(track);
  new ResizeObserver(measure).observe(track);
  root.classList.add('ready');
  measure();
}

document.querySelectorAll('.amenities').forEach(setupAmenities);

// Carry the current section across language changes without forwarding form data.
const languageLink = document.querySelector('.cinar-language');
if (languageLink) {
  const preserveSection = () => {
    languageLink.hash = /^#[a-z0-9-]+$/i.test(location.hash) ? location.hash : '';
  };
  preserveSection();
  window.addEventListener('hashchange', preserveSection);
}
