    const checkbox = document.getElementById('checkbox');
    const nav = document.querySelector('nav');

    checkbox.addEventListener('change', () => {
        if (checkbox.checked) {
            nav.classList.remove('menu-close');
            nav.classList.add('menu-open');
        } else {
            nav.classList.remove('menu-open');
            nav.classList.add('menu-close');
        }
    });

    // The glowing line under the menu rests on the current page and slides to the link you point at.
    const menu = document.querySelector('.nav-menu-wrapper');
    const underline = menu.querySelector('.nav-underline');
    let restingLink = menu.querySelector('[aria-current]');

    function slideUnderline(link) {
        if (!link) {
            underline.style.opacity = 0;
            return;
        }
        const left = link.getBoundingClientRect().left - menu.getBoundingClientRect().left;
        underline.style.opacity = 1;
        underline.style.transform = `translateX(${left}px) scaleX(${link.offsetWidth / 100})`; // the line is 100px wide
    }

    menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('pointerenter', () => slideUnderline(link));
        link.addEventListener('focus', () => slideUnderline(link));
    });
    const rest = () => slideUnderline(restingLink);
    menu.addEventListener('pointerleave', rest);
    menu.addEventListener('focusout', rest);
    new ResizeObserver(rest).observe(menu); // also when the font has loaded and the words get wider

    // On About, Projects and Contact the header gets its dark background as soon as the page is scrolled
    // (the home page does this part by part, in home-trans.js).
    const header = document.getElementById('header');
    if (!document.querySelector('.hero')) {
        const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 20);
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }

    // On the home page it also follows the part in the middle of the screen (data-menu in home.php).
    const partWatcher = new IntersectionObserver(entries => {
        const part = entries.find(entry => entry.isIntersecting);
        if (!part) return;
        restingLink = menu.querySelector(`a[href="${part.target.dataset.menu}"]`);
        rest();
    }, { rootMargin: '-50% 0px' });
    document.querySelectorAll('[data-menu]').forEach(part => partWatcher.observe(part));
