document.addEventListener("DOMContentLoaded", () => {
// --- 1. Glow image from right ---
const glow = document.querySelector('.glow-img');
if (glow) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      glow.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(glow);
}

// --- 2. My Projects title from left ---
const projectTitle = document.querySelector('#projects .sub-title');
if (projectTitle) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      projectTitle.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(projectTitle);
}

// --- 3. Skills title from right ---
const skillTitle = document.querySelector('#skill .sub-title');
if (skillTitle) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      skillTitle.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(skillTitle);
}

// --- 4. Connect with me title/logo from right ---
const connectTitleRow = document.querySelector('.contact_head_div_row');
if (connectTitleRow) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      connectTitleRow.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(connectTitleRow);
}

const connectHeading2 = document.querySelector('.contact_heading2');
if (connectHeading2) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      connectHeading2.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(connectHeading2);
}

// --- 5. Projects alternate bottom/top, staggered ---
const projects = document.querySelectorAll('.project');
projects.forEach((proj, idx) => {
  // Alternate bottom/top
  if (idx % 2 === 1) proj.classList.add('project-from-top');
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      setTimeout(() => proj.classList.add('animate-in'), idx * 120);
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(proj);
});

// --- 6. See more button from bottom ---
const seeMore = document.querySelector('.see-more');
if (seeMore) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      setTimeout(() => seeMore.classList.add('animate-in'), 100);
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(seeMore);
}

// --- 7. Programming heading in/out ---
const progHead = document.querySelector('.chakra-petch-light-italic.programming-heading');
if (progHead) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      progHead.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(progHead);
}
const progHeadEnd = document.querySelector('.chakra-petch-light-italic.programming-heading-end');
if (progHeadEnd) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      progHeadEnd.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(progHeadEnd);
}

// Gmail & WhatsApp buttons from bottom, staggered
const contactBtns = document.querySelectorAll('.contact-info-button');
if (contactBtns.length) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      contactBtns.forEach((btn, idx) => {
        setTimeout(() => btn.classList.add('animate-in'), idx * 160);
      });
      obs.disconnect();
    }
  }, {threshold: 0.1}).observe(contactBtns[0]);
}

// Get in Touch button from left
const getInTouch = document.querySelector('.submitbtn');
if (getInTouch) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      getInTouch.classList.add('animate-in');
      obs.disconnect();
    }
  }, {threshold: 0.2}).observe(getInTouch);
}

// Honeycomb fade in one by one
const honeyCells = document.querySelectorAll('.honeycomb-cell');
if (honeyCells.length) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      honeyCells.forEach((cell, idx) => {
        setTimeout(() => cell.classList.add('animate-in'), idx * 110);
      });
      obs.disconnect();
    }
  }, {threshold: 0.15}).observe(honeyCells[0]);
}

// --- 8. Socials at bottom, one by one from left ---
const socials = document.querySelectorAll('.last-social-icons .social-icons a');
if (socials.length) {
  new IntersectionObserver(([entry], obs) => {
    if (entry.isIntersecting) {
      socials.forEach((icon, idx) => {
        setTimeout(() => icon.classList.add('animate-in'), idx * 120);
      });
      obs.disconnect();
    }
  }, {threshold: 0.1}).observe(socials[0]);
}

// Optional: Add a temporary class for "pressed" effect
const getInTouchBtn = document.querySelector('.submitbtn');
if(getInTouchBtn) {
  getInTouchBtn.addEventListener('click', function() {
    getInTouchBtn.classList.add('pressed');
    setTimeout(() => getInTouchBtn.classList.remove('pressed'), 180);
  });
}


});