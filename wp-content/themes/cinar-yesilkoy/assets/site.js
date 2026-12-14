function setupMenu() {
  const menu = document.querySelector('#menu');
  const menuToggle = document.querySelector('.menu-toggle');
  const mobile = matchMedia('(max-width: 46rem)');

  function closeMenu() {
    menuToggle.setAttribute('aria-expanded', 'false');
    menu.hidden = mobile.matches;
    menuToggle.hidden = !mobile.matches;
  }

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
  const closePhoto = dialog.querySelector('button');

  gallery.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (!link || !dialog.showModal || event.ctrlKey || event.metaKey ||
        event.shiftKey || event.altKey) return;

    event.preventDefault();
    enlargedPhoto.src = link.href;
    enlargedPhoto.alt = link.querySelector('img').alt;
    dialog.showModal();
  });

  closePhoto.addEventListener('click', () => dialog.close());
}

setupMenu();
if (document.querySelector('.gallery-grid')) setupGallery();
document.querySelector('[data-demo-enquiry]')?.addEventListener('submit', (event) => event.preventDefault());
