document.addEventListener("DOMContentLoaded", () => { 
// Animate logo/profile from left
const profileImg = document.getElementById("about-profile");
if (profileImg) setTimeout(() => profileImg.classList.add("animate-in"), 200);

// Animate heading from right
const aboutHeading = document.querySelector(".sub-title");
if (aboutHeading) setTimeout(() => aboutHeading.classList.add("animate-in"), 600);

// About paragraph: word-by-word animation (safe for existing spans)
const aboutPara = document.querySelector('.about-me-para');

if (aboutPara && !aboutPara.querySelector('.about-word')) {
  // 1) Collect ONLY real text nodes (skip nodes already inside .about-word)
  const walker = document.createTreeWalker(
    aboutPara,
    NodeFilter.SHOW_TEXT,
    {
      acceptNode(node) {
        if (!node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;            // skip pure whitespace
        if (node.parentElement && node.parentElement.closest('.about-word')) {
          return NodeFilter.FILTER_REJECT;                                      // don't re-wrap
        }
        return NodeFilter.FILTER_ACCEPT;
      }
    }
  );

  const textNodes = [];
  while (walker.nextNode()) textNodes.push(walker.currentNode);

  // 2) For each text node, split by spaces and wrap words
  textNodes.forEach(node => {
    const frag = document.createDocumentFragment();
    node.nodeValue.split(/(\s+)/).filter(Boolean).forEach(token => {
      if (/^\s+$/.test(token)) {
        frag.appendChild(document.createTextNode(token));                        // keep spaces
      } else {
        const span = document.createElement('span');
        span.className = 'about-word';
        span.textContent = token;                                               // keep text, no HTML injection
        span.style.opacity = 0;                                                 // start hidden
        span.style.transition = 'opacity .35s ease';
        frag.appendChild(span);
      }
    });
    node.parentNode.replaceChild(frag, node);
  });

  // 3) Animate words in sequence (after the DOM has painted)
  const words = aboutPara.querySelectorAll('.about-word');
  requestAnimationFrame(() => {
    words.forEach((word, idx) => {
      setTimeout(() => { word.style.opacity = 1; }, 200 + idx * 80);
    });
  });
}


// Fade-in tab-contents when scrolled into view
const tabContentsEls = document.querySelectorAll('.tab-contents');
const tabObserver = new IntersectionObserver(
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
tabContentsEls.forEach(tab => tabObserver.observe(tab));

const tabBtns = document.querySelectorAll('.tab-links');
tabBtns.forEach((btn, idx) => {
  setTimeout(() => {
    btn.classList.add('tab-appear');
  }, 200 + idx * 180); // 180ms stagger, adjust as you like
});


});