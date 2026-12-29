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
