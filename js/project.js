    document.addEventListener("DOMContentLoaded", () => {
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Fast and smooth IntersectionObserver for sliding cards in
    const boxes = document.querySelectorAll('.project-box.alt-layout');
    const observer = new IntersectionObserver(
        (entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            obs.unobserve(entry.target);
            if (!calm) revealPicture(entry.target.querySelector('.project-image'));
            }
        });
        },
        { threshold: 0.18 }
    );
    boxes.forEach(box => observer.observe(box));

    // Picture reveal: a bright flash, then six grey pieces slide in and join, then the colour comes back.
    // The pieces and the timing are in css/projectcss.css ("Picture reveal").
    const curtainOpen = new Promise(done => {
        // after 1.1 seconds the page curtain (script.js) covers no picture any more
        window.gsap ? gsap.delayedCall(1.1, done) : done();
    });
    let playing = Promise.resolve(); // the reveal that runs now

    async function revealPicture(picture) {
        const img = picture.querySelector('img');
        const cardIsIn = new Promise(done => setTimeout(done, 700)); // the card itself fades in first

        picture.classList.add('revealing'); // hides the picture
        try {
            await img.decode();
        } catch {
            picture.classList.remove('revealing'); // the picture is missing, so there is nothing to play
            return;
        }
        await playing; // laying these pieces would make the running one stutter

        const reveal = document.createElement('div');
        reveal.className = 'picture-reveal';
        reveal.setAttribute('aria-hidden', 'true');
        reveal.style.setProperty('--picture', `url("${img.src}")`);
        reveal.innerHTML = '<div class="picture-flash"></div><div class="picture-shards"></div>';
        const [flash, shards] = reveal.children;
        flash.append(img.cloneNode());
        for (let i = 0; i < 6; i++) shards.append(img.cloneNode());
        picture.append(reveal);

        await Promise.all([curtainOpen, cardIsIn]);
        await halfOnScreen(picture);
        await steadyFrames();

        reveal.classList.add('play');
        playing = Promise.allSettled(reveal.getAnimations().map(animation => animation.finished));
        await playing;
        reveal.remove();
        picture.classList.remove('revealing');
    }

    // Done as soon as at least half of the picture is on screen
    const halfOnScreen = picture => new Promise(done => {
        new IntersectionObserver((entries, obs) => {
            if (!entries.some(entry => entry.isIntersecting)) return;
            obs.disconnect();
            done();
        }, { threshold: 0.5 }).observe(picture);
    });

    // On a first visit the browser is still busy at times, and would skip the flash. Done as soon as five frames in a
    // row come in time, but never later than after one second
    const steadyFrames = () => new Promise(done => {
        const start = performance.now();
        let last = start;
        let inTime = 0;
        requestAnimationFrame(function check(now) {
            inTime = now - last < 40 ? inTime + 1 : 0;
            last = now;
            inTime === 5 || now - start > 1000 ? done() : requestAnimationFrame(check);
        });
    });

    // See More functionality
    const seeMoreBtn = document.getElementById('see-more-btn');
    if (seeMoreBtn) {

// Animate See More button from bottom when in viewport
const seeMoreObserver = new IntersectionObserver(
    (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                seeMoreBtn.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.2 }
);
seeMoreObserver.observe(seeMoreBtn);

        seeMoreBtn.addEventListener('click', () => {
            document.querySelectorAll('.project-hidden').forEach(el => {
                el.classList.remove('project-hidden');
            });
            seeMoreBtn.style.display = 'none';
        });
    }

    const headingWrap = document.querySelector('.projects-intro .intro-heading-wrap');
  if (headingWrap) {
    setTimeout(() => headingWrap.classList.add('animate-in'), 150);
  }

  // Animate logo from right
  const logo = document.querySelector('.logo-floating-container');
  if (logo) {
    setTimeout(() => logo.classList.add('animate-in'), 500);
  }


    });