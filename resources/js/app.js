document.documentElement.classList.add('js');

const header = document.querySelector('[data-header]');
const navigation = document.querySelector('#main-nav');
const toggle = document.querySelector('.nav-toggle');
const links = Array.from(navigation.querySelectorAll('[data-nav]'));
const sections = links
    .map((link) => document.getElementById(link.dataset.nav))
    .filter(Boolean);

function setNavigation(open) {
    navigation.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute(
        'aria-label',
        open ? 'Close navigation' : 'Open navigation',
    );
}

toggle.addEventListener('click', () =>
    setNavigation(toggle.getAttribute('aria-expanded') === 'false'),
);
navigation.addEventListener('click', (event) => {
    if (event.target.closest('a')) setNavigation(false);
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && navigation.classList.contains('open')) {
        setNavigation(false);
        toggle.focus();
    }
});
document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) setNavigation(false);
});
matchMedia('(min-width: 761px)').addEventListener('change', () =>
    setNavigation(false),
);

let frame = 0;
function updateHeader() {
    frame = 0;
    header.classList.toggle('scrolled', window.scrollY > 12);
    const threshold =
        header.offsetHeight + Math.min(window.innerHeight * 0.22, 140);
    const current = sections.findLast(
        (section) => section.getBoundingClientRect().top <= threshold,
    );
    links.forEach((link) => {
        if (link.dataset.nav === current?.id)
            link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
    });
}
function scheduleHeaderUpdate() {
    if (!frame) frame = requestAnimationFrame(updateHeader);
}
window.addEventListener('scroll', scheduleHeaderUpdate, { passive: true });
window.addEventListener('resize', scheduleHeaderUpdate);
updateHeader();

const filters = document.querySelector('.menu-filters');
if (filters) {
    const buttons = [...filters.querySelectorAll('button')];
    const panels = [...document.querySelectorAll('[data-category]')];
    function selectCategory(category) {
        buttons.forEach((button) =>
            button.setAttribute(
                'aria-pressed',
                String(button.dataset.filter === category),
            ),
        );
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.category !== category;
        });
        scheduleHeaderUpdate();
    }
    filters.addEventListener('click', (event) => {
        const button = event.target.closest('[data-filter]');
        if (button) selectCategory(button.dataset.filter);
    });
    selectCategory(buttons[0].dataset.filter);
    filters.hidden = false;
}

const galleryLinks = [...document.querySelectorAll('[data-gallery]')];
const dialog = document.querySelector('.lightbox');
if (dialog && typeof dialog.showModal === 'function') {
    const photo = dialog.querySelector('.lightbox-image');
    const title = dialog.querySelector('#lightbox-title');
    const position = dialog.querySelector('[data-photo-position]');
    let selected = 0;
    function selectPhoto(index) {
        selected = (index + galleryLinks.length) % galleryLinks.length;
        const link = galleryLinks[selected];
        photo.src = link.href;
        photo.alt = link.querySelector('img').alt;
        title.textContent = link.dataset.caption;
        position.textContent = selected + 1 + ' / ' + galleryLinks.length;
    }
    galleryLinks.forEach((link, index) =>
        link.addEventListener('click', (event) => {
            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            )
                return;
            event.preventDefault();
            selectPhoto(index);
            dialog.showModal();
        }),
    );
    dialog
        .querySelector('[data-close]')
        .addEventListener('click', () => dialog.close());
    dialog
        .querySelector('[data-previous]')
        .addEventListener('click', () => selectPhoto(selected - 1));
    dialog
        .querySelector('[data-next]')
        .addEventListener('click', () => selectPhoto(selected + 1));
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') selectPhoto(selected - 1);
        if (event.key === 'ArrowRight') selectPhoto(selected + 1);
    });
    dialog.addEventListener('click', (event) => {
        const box = dialog.getBoundingClientRect();
        if (
            event.target === dialog &&
            (event.clientX < box.left ||
                event.clientX > box.right ||
                event.clientY < box.top ||
                event.clientY > box.bottom)
        )
            dialog.close();
    });
}

if (
    'IntersectionObserver' in window &&
    !matchMedia('(prefers-reduced-motion: reduce)').matches
) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 },
    );
    document
        .querySelectorAll('.reveal')
        .forEach((element) => observer.observe(element));
}
