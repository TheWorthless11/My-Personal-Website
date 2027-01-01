document.addEventListener("DOMContentLoaded", () => {  //This waits until the entire HTML is loaded,
    const ease = "power4.inOut";
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    const tablinks = document.querySelectorAll('.tab-links');
const tabcontents = document.querySelectorAll('.tab-contents');

// Hide all tab contents by default
tabcontents.forEach(tab => {
  tab.classList.remove('active-content');
  tab.style.display = 'none';
});

tablinks.forEach(link => {
  link.addEventListener('click', function() {
    // Remove active/visible from all
    tablinks.forEach(l => l.classList.remove('active-link'));
    tabcontents.forEach(tc => {
      tc.classList.remove('active-content');
      tc.style.display = 'none';
      // Reset li animation state
      tc.querySelectorAll('li').forEach(li => li.classList.remove('animated'));
    });

    // Make clicked tab active
    link.classList.add('active-link');
    const tabname = link.getAttribute('data-tab');
    const content = document.getElementById(tabname);
    if (content) {
      content.classList.add('active-content');
      content.style.display = 'block';
      // Animate each li with a stagger
      const items = content.querySelectorAll('li');
      items.forEach((li, idx) => {
        li.classList.remove('animated');
        setTimeout(() => li.classList.add('animated'), 150 + idx * 120);
      });
    }
  });
});

    // Typing Effect
    const element = document.querySelector("#element");

    if (element && !reduceMotion) {
        // Starts from the words already on the page ("Creative Developer"), then loops through these too.
        var typed = new Typed("#element", {
            strings: ["Problem Solver", "Passionate Learner", "Curious Mind", "Mystery Lover"],
            startDelay: 4500,
            typeSpeed: 80,
            backSpeed: 45,
            backDelay: 2600,
            loop: true

        });

    }





    //-----------------------------------------------------------------------page transition-------------------------

    document.querySelectorAll(".trans").forEach(
        (link) => {

            link.addEventListener("click",
                (event) => {

                    event.preventDefault(); //This stops the link from navigating immediately, because i want to run my animation first.

                    const href = link.getAttribute("href");

                    if (reduceMotion) {
                        window.location.href = href;
                        return;
                    }



                    if (href && !href.startsWith("#") && href !== window.location.pathname) { //1.If there's actually an href 2.It’s not an internal anchor like #section 3.It’s not the current page already
                        animateTransition().then(
                            () => {
                                window.location.href = href;
                            });
                    }

                });
        });


    revealTransition().then(() => {
        gsap.set(".block", { visibility: "hidden" });
    });


    function revealTransition() {//exit
        return new Promise((resolve) => {
            gsap.set(".block", { scaleY: 1 });
            gsap.to(".block", {
                scaleY: 0,
                duration: 1,
                stagger: {
                    each: 0.1,
                    from: "start",
                    grid: "auto",
                    axis: "x",
                },

                ease: ease,
                onComplete: resolve,

            });
        });
    }



    function animateTransition() {//enter
        return new Promise((resolve) => {
            gsap.set(".block", { visibility: "visible", scaleY: 0 });
            gsap.to(".block", {
                scaleY: 1,
                duration: 1,
                stagger: {
                    each: 0.1,
                    from: "start",
                    grid: "auto",
                    axis: "x",
                },

                ease: ease,
                onComplete: resolve,

            });
        });
    }

    const inputs = document.querySelectorAll('.form-group input');

    inputs.forEach(input => {
        // Set initial state on page load
        if (input.value.trim() !== "") {
            input.parentElement.classList.add('filled');
        }

        // Listen for input events
        input.addEventListener('input', () => {
            if (input.value.trim() !== "") {
                input.parentElement.classList.add('filled');
            } else {
                input.parentElement.classList.remove('filled');
            }
        });
    });



    // for hover image of about page

   
    const img = document.getElementById("hover-img");

    if (img) {
        document.addEventListener("mousemove", (event) => {
            img.style.left = event.clientX + "px";
            img.style.top = event.clientY + "px";
        });
    }


   // For sparkling button

    const buttons = document.querySelectorAll(".spark-button");

    buttons.forEach(button => {
        button.addEventListener("click", () => {
            // Remove active class from all buttons
            buttons.forEach(btn => btn.classList.remove("active" ,"active1","no-hover"));

            // Add active class to the clicked button
            button.classList.add("active","active1","no-hover");

             setTimeout(() => {
            button.classList.remove("active1");
        }, 1500);
        });
    });

    
});



