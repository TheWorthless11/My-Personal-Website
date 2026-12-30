<?php $pageTitle = "ContactMe"; // Optional: sets the <title> in header.php
$page_css = 'contactcss.css';
include 'header.php'; 
?>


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

