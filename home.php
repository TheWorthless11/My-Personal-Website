<?php $pageTitle = "Home";
$page_css = 'homecss.css';
include 'header.php'; 
?>

<!-- ------------------------------------------- Intro --------------------------------------------
     The soft shapes (waves, glows, orbit lines, stars) are small pictures in sample/home.
     css/homecss.css puts them in place and makes them drift. The fireflies are in css/fireflies.css. -->
<section class="hero" data-menu="home.php">

    <div class="hero-bg" aria-hidden="true">
        <i class="glow-top"></i>
        <i class="glow-left"></i>
        <i class="glow-middle"></i>
        <div class="wave-top"><img src="sample/home/wave-top.webp" alt=""></div>
        <img class="wave-left" src="sample/home/wave-left.webp" alt="">
        <img class="wave-right" src="sample/home/wave-right.webp" alt="">

        <i class="firefly" style="left: 3.5%; top: 50%; --size: 9; --x: 70; --y: -110; --across: 13s; --up: 10s; --shine: 6.4s; --start: -5s"><i></i></i>
        <i class="firefly" style="left: 49%; top: 20%; --size: 8; --x: -90; --y: 70; --across: 15s; --up: 9s; --shine: 7.1s; --start: -2s"><i></i></i>
        <i class="firefly" style="left: 33%; top: 73%; --size: 9; --x: 130; --y: -60; --across: 17s; --up: 11s; --shine: 6.7s; --start: -8s"><i></i></i>
        <i class="firefly" style="left: 94.5%; top: 22%; --size: 7; --x: -40; --y: 100; --across: 10s; --up: 14s; --shine: 5.3s; --start: -11s"><i></i></i>
        <i class="firefly" style="left: 66%; top: 78%; --size: 8; --x: -110; --y: -50; --across: 14s; --up: 8s; --shine: 5.9s; --start: -4s"><i></i></i>
        <i class="firefly" style="left: 96%; top: 60%; --size: 10; --x: -50; --y: -90; --across: 11s; --up: 16s; --shine: 6.9s; --start: -7s"><i></i></i>
    </div>

    <div class="hero-stage">

        <div class="hero-text">
            <p class="hero-hello">Hello, I’m</p>
            <h1 class="hero-name"><span>M</span>ahhia <span>K</span>amal <span>M</span>im<svg class="name-spark" viewBox="0 0 37 38" aria-hidden="true"><path d="M3 18.5 6.5 1.5"/><path d="M13 25 28.5 9.5"/><path d="M18 35.5 36 33"/></svg></h1>
            <p class="hero-role">
                <span>Computer Science Student</span>
                <i class="role-dot" aria-hidden="true"></i>
                <!-- script.js types other words here after a few seconds -->
                <span class="role-typed"><span id="element">Creative Developer</span></span>
            </p>

            <div class="social-icons">
                <a href="https://www.facebook.com/share/192PJmujub/?mibextid=qi2Omg" aria-label="Facebook"><i class="fa-brands fa-square-facebook"></i></a>
                <a href="https://x.com/KarenoSubete?t=QBDepp5E-uNLbfFpm7lBfQ&s=09" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="https://www.instagram.com/sheldonjoshua11?igsh=dDh6MmRzd2FuaWs4" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.linkedin.com/in/mahhia-mim-b6a25a23a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://github.com/TheWorthless11" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="https://discord.gg/GEaxn9vQ" aria-label="Discord"><i class="fa-brands fa-discord"></i></a>
            </div>

            <a href="about.php" class="pill-btn trans">More About Me
                <svg viewBox="0 0 20 16" aria-hidden="true"><path d="M1 8h17.5M12 1.5 18.5 8 12 14.5"/></svg></a>
        </div>

        <div class="hero-visual">
            <!-- js/home-trans.js moves each dot along data-path, which follows the line in the picture -->
            <div class="orbit orbit-1" aria-hidden="true">
                <img src="sample/home/orbit-1.webp" width="305" height="150" alt="">
                <i class="orbit-dot" data-seconds="17" data-start=".59" data-path="M10 140C39 104 84 74 126 55C168 36 207 23 263 15C274 13 285 12 295 11"></i>
            </div>
            <div class="orbit orbit-2" aria-hidden="true">
                <img src="sample/home/orbit-2.webp" width="493" height="223" alt="">
                <i class="orbit-dot" data-seconds="23" data-start=".66" data-path="M10 209C16 209 21 209 26 209C105 213 204 200 276 171C348 143 427 103 483 10"></i>
            </div>

            <div class="hero-portrait">
                <i class="photo-glow" aria-hidden="true"></i>
                <img src="sample/bg.png" width="1708" height="2101" alt="Portrait of Mahhia Kamal Mim" fetchpriority="high">
            </div>

            <ul class="hero-labels" aria-label="What I do">
                <li class="label-coding"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7 2 12l5 5M17 7l5 5-5 5M14.2 4.5 9.8 19.5"/></svg>Coding</span></li>
                <li class="label-research"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 9.5 4.7L12 12.4 2.5 7.7ZM2.5 12.2l9.5 4.7 9.5-4.7M2.5 16.7l9.5 4.7 9.5-4.7"/></svg>Research</span></li>
                <li class="label-design"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20.5 6.2 12 16.4 2.8l4.3 4.3-9.3 10.1ZM6.2 12l5.2 5.2M12.5 21H21"/></svg>Design</span></li>
                <li class="label-build"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6h12v12H6ZM9 2.5V6M12 2.5V6M15 2.5V6M9 18v3.5M12 18v3.5M15 18v3.5M2.5 9H6M2.5 12H6M2.5 15H6M18 9h3.5M18 12h3.5M18 15h3.5"/></svg>Build</span></li>
            </ul>

            <i class="star star-2" aria-hidden="true"></i>
            <i class="star star-3" aria-hidden="true"></i>
            <i class="star star-4" aria-hidden="true"></i>
        </div>

        <i class="star star-1" aria-hidden="true"></i>
    </div>

    <a class="scroll-cue" href="#projects" aria-label="Scroll down to my projects">
        <span class="scroll-mouse"></span>
        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M1.5 1.5 8 7.5l6.5-6"/><path d="M1.5 8.5 8 14.5l6.5-6"/></svg>
    </a>
</section>

<!-- ------------------------------------------- Projects -------------------------------------------
     data-menu names the menu link that the glowing line moves to while this part is on screen.
     "reveal" makes an element fade up when it is scrolled to (js/home-trans.js). -->
<section class="section projects" id="projects" data-menu="project.php">

    <div class="section-bg" aria-hidden="true">
        <img class="section-light" src="sample/home/light-1.webp" width="438" height="224" alt="" loading="lazy">
        <img class="corner-wave" src="sample/home/wave-1.webp" width="560" height="360" alt="" loading="lazy">
        <img class="hill-left" src="sample/home/hill-1-left.webp" width="720" height="240" alt="" loading="lazy">
        <img class="hill-right" src="sample/home/hill-1-right.webp" width="643" height="290" alt="" loading="lazy">
        <i class="star" style="left: 30%; top: 18.7%; --speed: 4.3s; --start: -.6s; --roam: 21s"></i>
        <i class="star" style="left: 91.5%; top: 25.8%; --speed: 6.7s; --start: -3.1s; --roam: 26s"></i>
        <i class="star" style="left: 29.9%; top: 88.4%; --speed: 5.2s; --start: -2.2s; --roam: 17s"></i>

        <i class="firefly" style="left: 4%; top: 47%; --size: 9; --x: 30; --y: -120; --across: 12s; --up: 15s; --shine: 6.3s; --start: -6s"><i></i></i>
        <i class="firefly" style="left: 21%; top: min(19%, 250 * var(--s)); --size: 7; --x: -90; --y: 40; --across: 11s; --up: 9s; --shine: 5.4s; --start: -9s"><i></i></i>
        <i class="firefly" style="left: 72%; top: min(15%, 145 * var(--s)); --size: 8; --x: 120; --y: 60; --across: 16s; --up: 10s; --shine: 7.2s; --start: -3s"><i></i></i>
        <i class="firefly" style="left: 96%; top: 62%; --size: 10; --x: -20; --y: 110; --across: 9s; --up: 13s; --shine: 6.6s; --start: -12s"><i></i></i>
        <i class="firefly" style="left: 66%; top: 91%; --size: 8; --x: 150; --y: -30; --across: 14s; --up: 8s; --shine: 5.8s; --start: -5s"><i></i></i>
    </div>

    <div class="section-head reveal">
        <div class="title-ring" aria-hidden="true">
            <img src="sample/home/ring.webp" width="540" height="139" alt="" loading="lazy">
            <i class="star" style="left: 97%; top: 17%; --size: 36; --speed: 5.6s; --start: -1.4s"></i>
        </div>
        <h2><span>M</span><em>y</em> <span>P</span>rojects</h2>
        <div class="title-line" aria-hidden="true"><i class="star"></i></div>
    </div>

    <ul class="cards">
        <li class="reveal">
            <a class="card" href="https://github.com/TheWorthless11/upside-down-chase" target="_blank" rel="noopener">
                <span class="card-pic is-photo"><img src="sample/projects/upside-down.jpg" width="1280" height="960" alt="" loading="lazy"></span>
                <span class="card-kind"><i class="fa-solid fa-gamepad"></i>Game Dev</span>
                <h3>Upside Down: Tactical Escape</h3>
                <p>A maze escape game where AI plays both sides.</p>
                <span class="card-tags"><span>Python</span> <span>Pygame</span> <span>Game AI</span></span>
                <span class="card-go"><svg viewBox="0 0 20 16" aria-hidden="true"><path d="M1 8h17.5M12 1.5 18.5 8 12 14.5"/></svg></span>
            </a>
        </li>
        <li class="reveal">
            <a class="card" href="https://github.com/TheWorthless11/inventory-management" target="_blank" rel="noopener">
                <span class="card-pic"><img src="sample/projects/inventory.png" width="1280" height="960" alt="" loading="lazy"></span>
                <span class="card-kind"><i class="fa-solid fa-cube"></i>Software</span>
                <h3>Inventory Management System</h3>
                <p>A Spring Boot web app for managing products and categories.</p>
                <span class="card-tags"><span>Java</span> <span>Spring Boot</span> <span>Docker</span></span>
                <span class="card-go"><svg viewBox="0 0 20 16" aria-hidden="true"><path d="M1 8h17.5M12 1.5 18.5 8 12 14.5"/></svg></span>
            </a>
        </li>
        <li class="reveal">
            <a class="card" href="https://github.com/TheWorthless11/space-mission-language" target="_blank" rel="noopener">
                <span class="card-pic"><img src="sample/projects/sml.png" width="1280" height="960" alt="" loading="lazy"></span>
                <span class="card-kind"><i class="fa-solid fa-rocket"></i>Tool</span>
                <h3>Space Mission Language</h3>
                <p>A small programming language with its own compiler.</p>
                <span class="card-tags"><span>C++</span> <span>Flex</span> <span>Bison</span></span>
                <span class="card-go"><svg viewBox="0 0 20 16" aria-hidden="true"><path d="M1 8h17.5M12 1.5 18.5 8 12 14.5"/></svg></span>
            </a>
        </li>
        <li class="reveal">
            <a class="card" href="https://github.com/TheWorthless11/Hayat_Hadiah" target="_blank" rel="noopener">
                <span class="card-pic"><img src="sample/projects/hayat-hadiah.png" width="1280" height="960" alt="" loading="lazy"></span>
                <span class="card-kind"><i class="fa-solid fa-moon"></i>Lifestyle</span>
                <h3>Hayat Hadiah</h3>
                <p>An Islamic lifestyle web app built with Laravel.</p>
                <span class="card-tags"><span>Laravel</span> <span>PHP</span></span>
                <span class="card-go"><svg viewBox="0 0 20 16" aria-hidden="true"><path d="M1 8h17.5M12 1.5 18.5 8 12 14.5"/></svg></span>
            </a>
        </li>
    </ul>

    <div class="see-more reveal">
        <a href="project.php" class="pill-btn trans">See more
            <svg viewBox="0 0 20 16" aria-hidden="true"><path d="M1 8h17.5M12 1.5 18.5 8 12 14.5"/></svg></a>
    </div>
</section>

<!-- ------------------------------------------- Skills ------------------------------------------- -->
<section class="section skills" id="skill" data-menu="">

    <div class="section-bg" aria-hidden="true">
        <img class="section-light" src="sample/home/light-2.webp" width="438" height="224" alt="" loading="lazy">
        <img class="corner-wave" src="sample/home/wave-2.webp" width="560" height="380" alt="" loading="lazy">
        <img class="hill-left" src="sample/home/hill-2-left.webp" width="800" height="290" alt="" loading="lazy">
        <img class="hill-right" src="sample/home/hill-2-right.webp" width="433" height="240" alt="" loading="lazy">
        <i class="star" style="left: 27.8%; top: 24.6%; --size: 28; --speed: 5.1s; --start: -2.7s; --roam: 23s"></i>
        <i class="star" style="left: 19.5%; top: 55%; --size: 20; --speed: 3.9s; --start: -1.2s; --roam: 16s"></i>
        <i class="star is-white" style="left: 91.6%; top: 39%; --size: 29; --speed: 6.9s; --start: -4s; --roam: 28s"></i>

        <i class="firefly" style="left: 5%; top: 62%; --size: 9; --x: 90; --y: -90; --across: 13s; --up: 10s; --shine: 6.5s; --start: -4s"><i></i></i>
        <i class="firefly" style="left: 12%; top: 20%; --size: 7; --x: -60; --y: 50; --across: 10s; --up: 14s; --shine: 5.2s; --start: -10s"><i></i></i>
        <i class="firefly" style="left: 78%; top: 17%; --size: 8; --x: 110; --y: 50; --across: 15s; --up: 9s; --shine: 7s; --start: -2s"><i></i></i>
        <i class="firefly" style="left: 88%; top: 60%; --size: 10; --x: 70; --y: -90; --across: 11s; --up: 16s; --shine: 6.8s; --start: -7s"><i></i></i>
        <i class="firefly" style="left: 30%; top: 93%; --size: 8; --x: 120; --y: -40; --across: 17s; --up: 8s; --shine: 5.7s; --start: -13s"><i></i></i>
    </div>

    <div class="section-head reveal">
        <div class="title-ring" aria-hidden="true">
            <img src="sample/home/ring.webp" width="540" height="139" alt="" loading="lazy">
            <i class="star is-white" style="left: 88%; top: 11%; --size: 36; --speed: 6.1s; --start: -2.9s"></i>
        </div>
        <h2><span>S</span>kills</h2>
        <div class="title-line" aria-hidden="true"><i class="star"></i></div>
    </div>

    <h3 class="code-tag reveal"><span class="code-word"><b>&lt;</b>Programming<b>&gt;</b></span><i class="code-dot"></i></h3>

    <div class="skill-board">
        <!-- the dot travels around the line and passes behind the hexagons -->
        <div class="skill-orbit reveal" aria-hidden="true">
            <img src="sample/home/orbit.webp" width="1217" height="352" alt="" loading="lazy">
            <i class="orbit-dot" data-seconds="64" data-start=".062" data-path="M14.4 251.2A598.8 144.3 -7.21 1 0 1202.6 100.8A598.8 144.3 -7.21 1 0 14.4 251.2Z"></i>
            <i class="star is-white" style="left: 88%; top: 60.3%; --size: 35; --speed: 7.4s; --start: -5s"></i>
        </div>

        <ul class="honeycomb">
            <li class="reveal"><div class="hex" style="--float: 6.4s"><div class="hex-face"><img src="imageforhoneycomb/c.svg" width="110" height="108" alt="">C<br>Programming</div></div></li>
            <li class="reveal"><div class="hex" style="--float: 7.9s"><div class="hex-face"><img src="imageforhoneycomb/c++.svg" width="110" height="108" alt="">C++<br>Programming</div>
                <i class="sparks" aria-hidden="true"><svg viewBox="0 0 48 46"><path d="M5.5 3 3.5 28"/><path d="M33 10 15 34"/><path d="M44 33 22 43"/></svg></i></div></li>
            <li class="reveal"><div class="hex" style="--float: 5.7s"><div class="hex-face"><img src="imageforhoneycomb/java.svg" width="110" height="108" alt="">Java<br>Programming</div></div></li>
            <li class="reveal"><div class="hex" style="--float: 8.3s"><div class="hex-face"><img src="imageforhoneycomb/html5.svg" width="110" height="108" alt="">HTML</div></div></li>
            <li class="reveal"><div class="hex" style="--float: 7.2s"><div class="hex-face"><img src="imageforhoneycomb/css.svg" width="110" height="108" alt="">CSS</div></div></li>
            <li class="reveal"><div class="hex" style="--float: 6s"><div class="hex-face"><img src="imageforhoneycomb/js.svg" width="110" height="108" alt="">JavaScript<br>Programming</div></div></li>
            <li class="reveal"><div class="hex" style="--float: 8.8s"><div class="hex-face"><img src="imageforhoneycomb/python.svg" width="110" height="108" alt="">Python<br>Programming</div></div></li>
        </ul>
    </div>

    <p class="code-tag code-end reveal" aria-hidden="true"><i class="code-dot"></i><span class="code-word"><b>&lt;/</b>Programming<b>&gt;</b></span></p>
</section>

<!-- ------------------------------------------- Contact ------------------------------------------- -->
<section class="section contact" id="contact" data-menu="contact.php">

    <div class="section-bg" aria-hidden="true">
        <img class="section-light" src="sample/home/light-3.webp" width="438" height="224" alt="" loading="lazy">
        <img class="corner-wave" src="sample/home/wave-3.webp" width="560" height="370" alt="" loading="lazy">
        <img class="planet" src="sample/home/planet.webp" width="272" height="272" alt="" loading="lazy">
        <img class="hill-left" src="sample/home/hill-3-left.webp" width="740" height="215" alt="" loading="lazy">
        <img class="hill-right" src="sample/home/hill-3-right.webp" width="683" height="225" alt="" loading="lazy">
        <i class="star is-white" style="left: 58.8%; top: 23.7%; --size: 27; --speed: 4.6s; --start: -1.7s; --roam: 20s"></i>
        <i class="star is-white" style="left: 86.5%; top: 37.7%; --size: 24; --speed: 6.3s; --start: -3.8s; --roam: 25s"></i>
        <i class="star is-white" style="left: 7.8%; top: 40.1%; --size: 24; --speed: 5.5s; --start: -.4s; --roam: 18s"></i>

        <i class="firefly" style="left: 6%; top: 64%; --size: 10; --x: 60; --y: -100; --across: 12s; --up: 15s; --shine: 6.9s; --start: -5s"><i></i></i>
        <i class="firefly" style="left: 50%; top: 16%; --size: 7; --x: 70; --y: 50; --across: 14s; --up: 9s; --shine: 5.5s; --start: -11s"><i></i></i>
        <i class="firefly" style="left: 90%; top: 58%; --size: 9; --x: 50; --y: 110; --across: 10s; --up: 13s; --shine: 6.2s; --start: -3s"><i></i></i>
        <i class="firefly" style="left: 22%; top: 86%; --size: 8; --x: -80; --y: -70; --across: 16s; --up: 11s; --shine: 7.3s; --start: -8s"><i></i></i>
        <i class="firefly" style="left: 76%; top: 84%; --size: 8; --x: 110; --y: -50; --across: 13s; --up: 8s; --shine: 5.9s; --start: -6s"><i></i></i>
    </div>

    <div class="contact-body">
        <div class="contact-head">
            <div class="contact-photo photo-ring reveal">
                <img src="sample/logomypic-contact.jpg" width="1144" height="1628" alt="Mahhia Kamal Mim" loading="lazy">
                <i class="photo-dot" aria-hidden="true"></i>
            </div>

            <h2 class="reveal"><span>C</span>onnect<br><span>W</span>ith <em>M</em>e
                <i class="sparks" aria-hidden="true"><svg viewBox="0 0 50 54"><path d="M8 3 3 23"/><path d="M28.5 11 12 29"/><path d="M42 25.5 19 38.5"/><path d="M22 47.5 47 51"/></svg></i></h2>

            <!-- the paper plane opens the contact form -->
            <div class="plane-scene reveal">
                <svg class="plane-trail" viewBox="0 0 440 260" width="440" height="260" aria-hidden="true"><path d="M9 240C13 212 32 187 60 175C90 162 132 170 174 134.5C196 115 203 90 200 76C196 59 174 57 165.5 81C156 67 132 68 130.5 89C130 110 152 126 174 134.5C225 156 278 138 317 104"/></svg>
                <i class="orbit-dot" data-seconds="12" data-start=".36" aria-hidden="true"></i>
                <a class="plane trans" href="contact.php" title="Send me a message" aria-label="Send me a message"><img src="sample/home/plane.webp" width="186" height="138" alt="" loading="lazy"></a>
            </div>
        </div>

        <p class="contact-line reveal">Let’s collaborate, discuss ideas, or just say hello!
            <i class="heart" aria-hidden="true"><svg viewBox="0 0 28 26"><path d="M14 24C8 19 2 14 2 8.3 2 4.7 4.7 2 8 2c2.5 0 4.8 1.5 6 4 1.2-2.5 3.5-4 6-4 3.3 0 6 2.7 6 6.3C26 14 20 19 14 24Z"/></svg></i></p>

        <div class="contact-info">
            <div class="reveal">
                <a class="contact-info-button" href="mailto:mahhiamim@gmail.com">
                    <i class="contact-icon"><svg viewBox="0 0 58 42" aria-hidden="true"><rect width="58" height="42" rx="5.5"/><path d="M7 7.5 26 23.5q3 2.5 6 0L51 7.5M7 34.5 20 22M51 34.5 38 22"/></svg></i>
                    <span class="contact-text"><strong>Email</strong> mahhiamim@gmail.com</span>
                    <i class="fa-solid fa-arrow-up-right-from-square contact-open"></i>
                </a>
            </div>
            <div class="reveal">
                <a class="contact-info-button" href="https://wa.me/8801920143968?text=Hello%20I%20saw%20your%20portfolio!" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp contact-icon"></i>
                    <span class="contact-text"><strong>WhatsApp</strong> Chat with me directly</span>
                    <i class="fa-solid fa-arrow-up-right-from-square contact-open"></i>
                </a>
            </div>
        </div>

        <h3 class="find-me reveal">Find Me On</h3>

        <div class="social-icons">
            <span class="reveal"><a href="https://www.facebook.com/share/192PJmujub/?mibextid=qi2Omg" aria-label="Facebook"><i class="fa-brands fa-square-facebook"></i></a></span>
            <span class="reveal"><a href="https://x.com/KarenoSubete?t=QBDepp5E-uNLbfFpm7lBfQ&s=09" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a></span>
            <span class="reveal"><a href="https://www.instagram.com/sheldonjoshua11?igsh=dDh6MmRzd2FuaWs4" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></span>
            <span class="reveal"><a href="https://www.linkedin.com/in/mahhia-mim-b6a25a23a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></span>
            <span class="reveal"><a href="https://github.com/TheWorthless11" aria-label="GitHub"><i class="fa-brands fa-github"></i></a></span>
            <span class="reveal"><a href="https://discord.gg/GEaxn9vQ" aria-label="Discord"><i class="fa-brands fa-discord"></i></a></span>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>