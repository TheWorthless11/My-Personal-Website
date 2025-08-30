document.addEventListener("DOMContentLoaded", () => {  //This waits until the entire HTML is loaded,
    const ease = "power4.inOut";

    let tablinks = document.querySelectorAll(".tab-links");
    let tabcontents = document.querySelectorAll(".tab-contents");


     // Handle Tab Switching
    // Add event listeners dynamically
    tablinks.forEach(
        (link) => {
            link.addEventListener("click", (event) => {
                const tabname = event.currentTarget.getAttribute("data-tab");
                opentab(tabname, event);
            });
        });

    function opentab(tabname, event) {

        tablinks.forEach((link) => {
            link.classList.remove("active-link")
        });

        tabcontents.forEach((content) => {
            content.classList.remove("active-content")
        });

        event.currentTarget.classList.add("active-link");//event
        document.getElementById(tabname).classList.add("active-content");//tabnamae
    }

    // Typing Effect
    const element = document.querySelector("#element");

    if (element) {
        var typed = new Typed("#element", {
            strings: ["Computer Science Student", "Future Developer", "Problem Solver", "Passionate Learner", "Curious Mind", "Mystery Lover"],
            typeSpeed: 70,
            backSpeed: 70,
            backDelay: 1500,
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

    document.addEventListener("mousemove", (event) => {
        img.style.left = event.clientX + "px";
        img.style.top = event.clientY + "px";
    });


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



