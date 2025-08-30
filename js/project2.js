    document.addEventListener("DOMContentLoaded", () => {
    // Fast and smooth IntersectionObserver for sliding cards in
    const boxes = document.querySelectorAll('.project-box.alt-layout');
    const observer = new IntersectionObserver(
        (entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            obs.unobserve(entry.target);
            }
        });
        },
        { threshold: 0.18 }
    );
    boxes.forEach(box => observer.observe(box));

    // Slide layer effect for image reveal
    document.querySelectorAll('.project-image .layer').forEach(layer => {
        const parent = layer.closest('.project-box');
        if (!parent) return;
        const obs = new IntersectionObserver(
        (entries, obs2) => {
            entries.forEach(entry => {
            if (entry.isIntersecting) {
                layer.classList.add('slide-out');
                obs2.unobserve(layer);
            }
            });
        },
        { threshold: 0.18 }
        );
        obs.observe(parent);
    });

    // See More functionality
    const seeMoreBtn = document.getElementById('see-more-btn');
    if (seeMoreBtn) {
        seeMoreBtn.addEventListener('click', () => {
            document.querySelectorAll('.project-hidden').forEach(el => {
                el.classList.remove('project-hidden');
            });
            seeMoreBtn.style.display = 'none';
        });
    }

    });