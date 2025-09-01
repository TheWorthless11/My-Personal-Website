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