// Menu mobile
const toggle = document.getElementById('menu-toggle');
const panel = document.getElementById('mobile-menu');

if (toggle && panel) {
    toggle.addEventListener('click', () => {
        const isHidden = panel.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!isHidden));
    });
}

// Submenu (dropdown) di menu mobile
document.querySelectorAll('[data-submenu-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const target = document.getElementById(button.dataset.submenuToggle);
        if (!target) return;
        const isHidden = target.classList.toggle('hidden');
        button.setAttribute('aria-expanded', String(!isHidden));
        button.querySelector('svg')?.classList.toggle('rotate-180', !isHidden);
    });
});

// Dropdown desktop: bisa dibuka lewat keyboard / sentuhan
document.querySelectorAll('[data-dropdown]').forEach((wrapper) => {
    const trigger = wrapper.querySelector('[data-dropdown-trigger]');
    trigger?.addEventListener('click', (event) => {
        if (trigger.getAttribute('href') === '#') {
            event.preventDefault();
            const open = wrapper.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', String(open));
        }
    });
    document.addEventListener('click', (event) => {
        if (!wrapper.contains(event.target)) {
            wrapper.classList.remove('is-open');
            trigger?.setAttribute('aria-expanded', 'false');
        }
    });
});

// Hitung mundur menuju hari acara
document.querySelectorAll('[data-countdown]').forEach((el) => {
    const target = new Date(el.dataset.countdown).getTime();
    if (Number.isNaN(target)) return;

    const cells = {
        days: el.querySelector('[data-unit="days"]'),
        hours: el.querySelector('[data-unit="hours"]'),
        minutes: el.querySelector('[data-unit="minutes"]'),
        seconds: el.querySelector('[data-unit="seconds"]'),
    };
    const pad = (n) => String(n).padStart(2, '0');

    const tick = () => {
        const diff = Math.max(0, target - Date.now());
        const seconds = Math.floor(diff / 1000);
        cells.days.textContent = Math.floor(seconds / 86400);
        cells.hours.textContent = pad(Math.floor((seconds % 86400) / 3600));
        cells.minutes.textContent = pad(Math.floor((seconds % 3600) / 60));
        cells.seconds.textContent = pad(seconds % 60);
    };

    tick();
    setInterval(tick, 1000);
});
