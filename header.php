<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title><?php echo $pageTitle; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Balthazar&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/cookie-banner.css">
<link rel="stylesheet" href="css/maincss.css">
<link rel="stylesheet" href="css/fireflies.css">
<link rel="stylesheet" href="css/<?php echo $page_css; ?>">
</head>

<body>
<div class="transition">
<div class="transition-row row-1">
    <div class="block"></div>
    <div class="block"></div>
    <div class="block"></div>
    <div class="block"></div>
    <div class="block"></div>
</div>
<div class="transition-row row-2">
    <div class="block"></div>
    <div class="block"></div>
    <div class="block"></div>
    <div class="block"></div>
    <div class="block"></div>
</div>
</div>



    <!-------------------------------------- navigation------------------------ -->
    <header id="header">

        <a href="login.php" class="logo-link" title="Login">
        <img src="sample/logo.png" class="logo" alt="Logo" />
    </a>

    <!-- <img src="sample/logo.png" class="logo" /> -->

    <input type="checkbox" id="checkbox">
    <label for="checkbox" class="bars">
    <i class="fa-solid fa-bars menu_bar "></i>
    <i class="fa-solid fa-xmark fa-lg cancel_bar"></i>
    </label>

    <nav>
    <div class="social-nav Navigation_title">
        <p class="barlow-condensed-thin">NAVIGATION</p>
    </div>
    <div class="nav-menu-wrapper">
        <ul>
        <li style="--i: 1"><a href="home.php" class="trans"<?php if ($pageTitle === "Home") echo ' aria-current="page"'; ?>>Home</a></li>
        <li style="--i: 2"><a href="about.php" class="trans"<?php if ($pageTitle === "AboutMe") echo ' aria-current="page"'; ?>>About</a></li>
        <li style="--i: 3"><a href="project.php" class="trans"<?php if ($pageTitle === "Projects") echo ' aria-current="page"'; ?>>Projects</a></li>
        <li style="--i: 4"><a href="contact.php" class="trans"<?php if ($pageTitle === "ContactMe") echo ' aria-current="page"'; ?>>Contact</a></li>
        </ul>
        <span class="nav-underline" aria-hidden="true"></span>
    </div>

    <div class="social-acs-container-nav">
        <div class="social-nav Social_title">
        <p class="barlow-condensed-thin">SOCIALS</p>
        </div>

        <div class="socials-acs-nav">
        <a href="https://www.facebook.com/share/192PJmujub/?mibextid=qi2Omg">Facebook</a> <br>
        <a href="https://x.com/KarenoSubete?t=QBDepp5E-uNLbfFpm7lBfQ&s=09">Twitter</a> <br>
        <a
            href="https://www.linkedin.com/in/mahhia-mim-b6a25a23a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app">Linkedin</a>
        <br>
        <a href="https://github.com/TheWorthless11">Github</a>
        </div>
    </div>
    </nav>
</header>

<!--------------------------------------------------- about----------------------------- -->

<div class="main-wrapper">




<div class="container">

