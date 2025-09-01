// Animation for contact.php page

document.addEventListener("DOMContentLoaded", function () {
    // Utility function to add animation when element is in viewport
    function revealOnScroll(element, animationClass, delay = 0) {
        function reveal() {
            const rect = element.getBoundingClientRect();
            const viewHeight = Math.max(document.documentElement.clientHeight, window.innerHeight);
            if (rect.top < viewHeight - 60) {
                setTimeout(() => {
                    element.classList.add(animationClass, "animate-active");
                }, delay);
                window.removeEventListener("scroll", reveal);
            }
        }
        window.addEventListener("scroll", reveal);
        reveal();
    }

    // Animate letsbuild
    const letsbuild = document.querySelector(".letsbuild");
    if (letsbuild) {
        letsbuild.classList.add("animate-from-left-init");
        setTimeout(() => {
            letsbuild.classList.add("animate-from-left");
        }, 400); // Delay for effect
    }

    // Animate logo-left
    const logoLeft = document.querySelector(".logo-left");
    if (logoLeft) {
        logoLeft.classList.add("animate-from-left-init");
        setTimeout(() => {
            logoLeft.classList.add("animate-from-left");
        }, 800);
    }

    // Animate logo-right
    const logoRight = document.querySelector(".logo-right");
    if (logoRight) {
        logoRight.classList.add("animate-from-right-init");
        setTimeout(() => {
            logoRight.classList.add("animate-from-right");
        }, 400);
    }

    // Animate heading "Great Together"
    const heading = document.querySelector(".heading");
    if (heading) {
        heading.classList.add("animate-fade-up-init");
        setTimeout(() => {
            heading.classList.add("animate-fade-up");
        }, 900);
    }

    // Animate form fields sequentially on scroll
    const formGroups = document.querySelectorAll(".form-group");
    formGroups.forEach((group, i) => {
        group.classList.add("animate-fade-up-init");
        revealOnScroll(group, "animate-fade-up", i * 200);
    });

    // Animate submit button (from bottom)
    const submitBtn = document.getElementById("submitBtn");
    if (submitBtn) {
        submitBtn.classList.add("animate-from-bottom-init");
revealOnScroll(submitBtn, "animate-from-bottom", 400);
    }

    // Socials container from right
    const socialAcContainer = document.querySelector(".social-ac-container");
    if (socialAcContainer) {
        socialAcContainer.classList.add("animate-from-right-init");
        revealOnScroll(socialAcContainer, "animate-from-right", 200);
    }

    // Contact container: ONLY fade in on scroll (no translate)
    const contactAcContainer = document.querySelector(".contact-ac-container");
    if (contactAcContainer) {
        contactAcContainer.classList.add("fade-init");
        function revealContact() {
            const rect = contactAcContainer.getBoundingClientRect();
            const viewHeight = Math.max(document.documentElement.clientHeight, window.innerHeight);
            if (rect.top < viewHeight - 60) {
                contactAcContainer.classList.add("fade-in");
                window.removeEventListener("scroll", revealContact);
            }
        }
        window.addEventListener("scroll", revealContact);
        revealContact(); // in case it's already visible
    }
    // Optional: Add a temporary class for "pressed" effect
const getInTouchBtn = document.querySelector('.submitbtn');
if(getInTouchBtn) {
  getInTouchBtn.addEventListener('click', function() {
    getInTouchBtn.classList.add('pressed');
    setTimeout(() => getInTouchBtn.classList.remove('pressed'), 180);
  });
}

const form = document.getElementById("contactForm");
if (form) {
  form.addEventListener("submit", function(e) {
    // Optionally: e.preventDefault(); // remove if you want normal submit
    setTimeout(() => {
      // For each form-group, remove 'filled' if input/textarea is empty
      form.querySelectorAll(".form-group").forEach(group => {
        const field = group.querySelector("input, textarea");
        if (field && field.value.trim() === "") {
          group.classList.remove("filled");
        }
      });
    }, 150); // allow any form reset to take effect, or adjust as needed
  });
}

});