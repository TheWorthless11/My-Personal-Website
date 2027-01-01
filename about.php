<?php $pageTitle = "AboutMe"; // Optional: sets the <title> in header.php
$page_css = 'aboutcss.css';
include 'header.php'; 
?>

<!-- Background: waves, stars and fireflies (css/maincss.css, "night sky"). It stays in place while the page scrolls. -->
<div class="section-bg page-bg" aria-hidden="true">
    <img class="section-light" src="sample/home/light-2.webp" width="438" height="224" alt="">
    <img class="corner-wave" src="sample/home/wave-2.webp" width="560" height="380" alt="">
    <img class="hill-left" src="sample/home/hill-2-left.webp" width="800" height="290" alt="">
    <img class="hill-right" src="sample/home/hill-2-right.webp" width="433" height="240" alt="">

    <i class="star" style="left: 31%; top: 16%; --size: 30; --speed: 5.1s; --start: -2.7s; --roam: 23s"></i>
    <i class="star is-white" style="left: 96.5%; top: 41%; --size: 27; --speed: 6.9s; --start: -4s; --roam: 28s"></i>
    <i class="star" style="left: 4.5%; top: 66%; --size: 22; --speed: 4.3s; --start: -1.2s; --roam: 17s"></i>
    <i class="star is-white" style="left: 29%; top: 86%; --size: 24; --speed: 6.1s; --start: -5.2s; --roam: 21s"></i>

    <i class="firefly" style="left: 8%; top: 80%; --size: 9; --x: 110; --y: -90; --across: 13s; --up: 9s; --shine: 6.3s; --start: -4s"><i></i></i>
    <i class="firefly" style="left: 27%; top: 62%; --size: 7; --x: -80; --y: 70; --across: 11s; --up: 15s; --shine: 5.2s; --start: -9s"><i></i></i>
    <i class="firefly" style="left: 47%; top: 90%; --size: 8; --x: 130; --y: -50; --across: 17s; --up: 10s; --shine: 7.4s; --start: -2s"><i></i></i>
    <i class="firefly" style="left: 71%; top: 15%; --size: 7; --x: 90; --y: 50; --across: 14s; --up: 8s; --shine: 5.9s; --start: -11s"><i></i></i>
    <i class="firefly" style="left: 88%; top: 72%; --size: 11; --x: 70; --y: -120; --across: 12s; --up: 16s; --shine: 6.8s; --start: -6s"><i></i></i>
    <i class="firefly" style="left: 96%; top: 52%; --size: 7; --x: -60; --y: 80; --across: 9s; --up: 13s; --shine: 4.9s; --start: -3s"><i></i></i>
</div>

<!-- Things floating in the empty places -->
<div class="floaters" aria-hidden="true">
    <img class="floater float-code" src="sample/home/code.webp" width="170" height="130" alt="">
    <img class="floater float-planet" src="sample/home/planet.webp" width="272" height="272" alt="">
</div>


<div class="about-row">

    <div class="about-col-1">
        <!-- js/about-trans.js lets it slide in -->
        <div id="about-profile" class="photo-ring">
            <img src="sample/aboutphoto.jpg" width="2248" height="3000" alt="Mahhia Kamal Mim">
            <i class="photo-dot" aria-hidden="true"></i>
        </div>
    </div>

    <div class="about-col-2">
        <div class="section-head sub-title">
            <div class="title-ring" aria-hidden="true">
                <img src="sample/home/ring.webp" width="540" height="139" alt="">
                <i class="star is-white" style="left: 89%; top: 11%; --size: 34; --speed: 6.1s; --start: -2.9s"></i>
            </div>
            <h1><span>A</span>bout <span>M</span>e</h1>
            <div class="title-line" aria-hidden="true"><i class="star"></i></div>
        </div>

        <p class="about-me-para">
  Hello! I am <span class="color-purple">Mahhia Kamal Mim</span>, a passionate
  <span class="color-purple">Computer Science undergraduate</span> from
  <span class="color-purple">Bangladesh</span>. I am currently pursuing my Bachelor’s degree at
  Khulna University of Engineering Technology (<span class="color-purple">KUET</span>), where I am
  developing a strong foundation in programming, algorithms, and advanced computing concepts.
</p>

        <div class="tab-titles">
            <button class="tab-links spark-button" data-tab="skills">Skills
                <?php include 'star.php'; ?>
            </button>

            <button class="tab-links spark-button" data-tab="experience">Experience
                <?php include 'star.php'; ?>
            </button>

            <button class="tab-links spark-button" data-tab="education">Education
                <?php include 'star.php'; ?>
            </button>
        </div>

        <!-- script.js shows one of these when its button is pressed -->
        <div class="tab-contents active-content" id="skills">
            <ul>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7 2 12l5 5M17 7l5 5-5 5M14.2 4.5 9.8 19.5"/></svg>
                    <h2>Programming languages</h2>
                    <p class="chips"><span>C</span> <span>C++</span> <span>Java</span> <span>JavaScript</span></p>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 4.5h19v15h-19ZM2.5 9h19M5.5 6.8h.1M8.3 6.8h.1"/></svg>
                    <h2>Web development</h2>
                    <p class="chips"><span>Web App development</span></p>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2.5h10a1.5 1.5 0 0 1 1.5 1.5v16a1.5 1.5 0 0 1-1.5 1.5H7A1.5 1.5 0 0 1 5.5 20V4A1.5 1.5 0 0 1 7 2.5ZM10.5 18.5h3"/></svg>
                    <h2>App development</h2>
                    <p class="chips"><span>Building Android Apps</span></p>
                </li>
            </ul>
        </div>

        <div class="tab-contents" id="experience">
            <ul>
                <li>No Experience</li>
            </ul>
        </div>

        <div class="tab-contents" id="education">
            <ul class="timeline">
                <li><h2>2021</h2> <p>HSC From ACC</p></li>
                <li><h2>2019</h2> <p>SSC from DCGPSC</p></li>
                <li><h2>2016</h2> <p>JSC from DCGPSC</p></li>
            </ul>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
