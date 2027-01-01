<?php $pageTitle = "ContactMe"; // Optional: sets the <title> in header.php
$page_css = 'contactcss.css';
include 'header.php'; 
?>

<!-- Background: waves, stars and fireflies (css/maincss.css, "night sky"). It stays in place while the page scrolls. -->
<div class="section-bg page-bg" aria-hidden="true">
    <img class="section-light" src="sample/home/light-3.webp" width="438" height="224" alt="">
    <img class="corner-wave" src="sample/home/wave-3.webp" width="560" height="370" alt="">
    <img class="hill-left" src="sample/home/hill-3-left.webp" width="740" height="215" alt="">
    <img class="hill-right" src="sample/home/hill-3-right.webp" width="683" height="225" alt="">

    <i class="star is-white" style="left: 62%; top: 19%; --size: 27; --speed: 4.6s; --start: -1.7s; --roam: 20s"></i>
    <i class="star" style="left: 95.5%; top: 21%; --size: 30; --speed: 6.3s; --start: -3.8s; --roam: 25s"></i>
    <i class="star is-white" style="left: 5%; top: 47%; --size: 24; --speed: 5.5s; --start: -.4s; --roam: 18s"></i>
    <i class="star" style="left: 67%; top: 72%; --size: 24; --speed: 7.1s; --start: -4.9s; --roam: 23s"></i>

    <i class="firefly" style="left: 4%; top: 74%; --size: 9; --x: 100; --y: -110; --across: 13s; --up: 9s; --shine: 6.3s; --start: -4s"><i></i></i>
    <i class="firefly" style="left: 8%; top: 36%; --size: 7; --x: -70; --y: 80; --across: 10s; --up: 15s; --shine: 5.2s; --start: -9s"><i></i></i>
    <i class="firefly" style="left: 58%; top: 34%; --size: 8; --x: 120; --y: -60; --across: 16s; --up: 11s; --shine: 7.2s; --start: -2s"><i></i></i>
    <i class="firefly" style="left: 64%; top: 86%; --size: 9; --x: 90; --y: -120; --across: 14s; --up: 10s; --shine: 6.7s; --start: -7s"><i></i></i>
    <i class="firefly" style="left: 86%; top: 15%; --size: 7; --x: 80; --y: 60; --across: 12s; --up: 8s; --shine: 5.7s; --start: -11s"><i></i></i>
    <i class="firefly" style="left: 93%; top: 58%; --size: 11; --x: 60; --y: -100; --across: 11s; --up: 17s; --shine: 6.9s; --start: -6s"><i></i></i>
</div>

<!-- Things floating in the empty places -->
<div class="floaters" aria-hidden="true">
    <div class="floater float-plane">
        <svg viewBox="0 0 440 260"><path d="M9 240C13 212 32 187 60 175C90 162 132 170 174 134.5C196 115 203 90 200 76C196 59 174 57 165.5 81C156 67 132 68 130.5 89C130 110 152 126 174 134.5C225 156 278 138 317 104"/></svg>
        <img src="sample/home/plane.webp" width="186" height="138" alt="">
    </div>
    <img class="floater float-mail" src="sample/home/mail.webp" width="176" height="146" alt="">
    <img class="floater float-planet" src="sample/home/planet.webp" width="272" height="272" alt="">
</div>

            <div class="row-contact">
                <div class="contact-left">


                    <h1 class="heading">
                        <div class="logo-header-wrapper">
                            <div class="logo-container logo-left">
                                <img class="logo-left-img" id="logomypic" src="sample/logomypic-contact.jpg" />
                            </div>
                            <span class="letsbuild">
                                <span class="color-purple">L</span>et's <span class="color-purple">B</span>uild
                                <span class="color-purple">S</span>omething
                            </span>
                        </div>
                        <span class="color-purple">G</span>reat <span class="color-purple">T</span>ogether
                    </h1>


                    <form id="contactForm" action="database.php" method="post" >
                        <ul>
                            <li class="form-group">
                                <label for="name">What's your name?</label><br />
                                <input type="text" id="name" name="name" placeholder="Your name" autocomplete="name" required />
                            </li>

                            <li class="form-group">
                                <label for="email">What's your E-mail?</label><br />
                                <input type="email" id="email" name="email" placeholder="example@gmail.com" autocomplete="email" required />
                            </li>

                            <li class="form-group">
                                <label for="service">What services are you looking for?</label><br />
                                <input type="text" id="service" name="service"
                                    placeholder="e.g. Web Design, App Design etc" autocomplete="off" required />
                            </li>

                            <li class="form-group">
                                <label for="message">Your message</label><br />
                                <textarea id="message" name="message" placeholder="Write your message"
                                    rows="7" required></textarea>
                            </li>
                        </ul>

                        <!-- Spam trap: hidden from people, filled in by bots -->
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <label for="website">Leave this empty</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" />
                        </div>

                        <div class="button-line">
                        <div class="line"></div>
                        <button type="submit" class="btn submitbtn" id="submitBtn">Send it</button>
                    </div>
                    
                    </form>

                    
                </div>

                <!-- ppppppppppppp -->

                <div class="contact-right">
                    <div class="logo-container logo-right">
                        <img id="logomypic" src="sample/logomypic-contact.jpg" />
                    </div>

                    <div class="smallScreen-contacts-in-row">



                        <div class="social-ac-container ">
                            <div class="social">
                                <p class="barlow-condensed-thin">S</p>
                                <p class="barlow-condensed-thin">O</p>
                                <p class="barlow-condensed-thin">C</p>
                                <p class="barlow-condensed-thin">I</p>
                                <p class="barlow-condensed-thin">A</p>
                                <p class="barlow-condensed-thin">L</p>
                                <p class="barlow-condensed-thin">S</p>
                            </div>

                            <div class="socials-ac">
                                <a href="https://www.facebook.com/share/192PJmujub/?mibextid=qi2Omg">Facebook</a> <br>
                                <a href="https://x.com/KarenoSubete?t=QBDepp5E-uNLbfFpm7lBfQ&s=09">Twitter</a> <br>

                                <a
                                    href="https://www.linkedin.com/in/mahhia-mim-b6a25a23a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app">Linkedin</a>
                                <br>
                                <a href="https://github.com/TheWorthless11">Github</a>

                            </div>
                        </div>

                        <div class="contact-ac-container ">
                            <div class="contact">
                                <p class="barlow-condensed-thin">C</p>
                                <p class="barlow-condensed-thin">O</p>
                                <p class="barlow-condensed-thin">N</p>
                                <p class="barlow-condensed-thin">T</p>
                                <p class="barlow-condensed-thin">A</p>
                                <p class="barlow-condensed-thin">C</p>
                                <p class="barlow-condensed-thin">T</p>
                                <!-- <p class="barlow-condensed-thin">S</p> -->
                            </div>

                            <div class="contact-info">
                                <p>
                                    <i class="fa-solid fa-envelope"></i><a class="email"
                                        href="mailto:mahhiamim@gmail.com">mahhiamim@gmail.com</a>
                                </p> <br>
                                <p>
                                    <i class="fa-brands fa-whatsapp"></i><a class="whatsapp" href="https://wa.me/8801970396814" target="_blank" rel="noopener">Whatsapp</a>
                                </p> <br>
                                <p>
                                    <i class="fa-brands fa-telegram"></i><a href="https://t.me/+8801970396814" target="_blank" rel="noopener">Telegram</a>
                                </p>

                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- new div end-->

<!-- Cookie Consent Banner -->
<div class="cookie-wrapper " data-cookie-delay="2000" hidden>
<img src="sample/cookie-512.png" alt="">
<div class="cookie-content">
<header>Cookies Consent</header>
<p>This portfolio uses essential cookies to function and to save your preferences. No third-party tracking.</p>

<div class="cookie-buttons">
    <button id="cookie-accept" class="cookie-item">Accept</button>
    <button id="cookie-decline" class="cookie-item">Decline</button>
</div>
</div>
</div>





            <?php include 'footer.php'; ?>

