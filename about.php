<?php $pageTitle = "AboutMe"; // Optional: sets the <title> in header.php
$page_css = 'aboutcss.css';
include 'header.php'; 
?>




<div class="about-row">


        <div class="about-col-1">
        <img id="about-profile" src="sample/aboutphoto.jpg">
        </div>


        <div class="about-col-2">
        <h1 class="sub-title"><span class="color-purple">A</span>bout  <span class="color-purple">M</span>e</h1>

        <p class="about-me-para">
  Hello! I am <span class="color-purple">Mahhia Kamal Mim</span>, a passionate
  <span class="color-purple">Computer Science undergraduate</span> from
  <span class="color-purple">Bangladesh</span>. I am currently pursuing my Bachelor’s degree at
  Khulna University of Engineering Technology (<span class="color-purple">KUET</span>), where I am
  developing a strong foundation in programming, algorithms, and advanced computing concepts.
</p>

    
    <div class="tab-titles">

    <button class="tab-links spark-button   " data-tab="skills">Skills
            
                <?php 
                        include 'star.php'; 
                ?>
    </button>

            
    <button class="tab-links spark-button" data-tab="experience">Experience

            <?php 
                        include 'star.php'; 
                ?>
            

    </button>

    <button class="tab-links spark-button" data-tab="education">Education
            
            <?php 
                        include 'star.php'; 
                ?>


    </button>

        </div>

                <div class="tab-contents active-content" id="skills">
            <ul>
                <li> <span>Pogramming language</span><br>
                C <br> C++ <br> Java <br> Java Script
            </li>
            <br>
            <li><span>Web development</span> <br> Web App development</li> <br>
            <li><span>App development</span> <br> Building Android Apps</li>
        </ul>
        </div>

                    <div class="tab-contents " id="experience">
            <ul>
            <li>No Experience</li>
            </ul>
        </div>

                    <div class="tab-contents" id="education">
            <ul>
            <li><span>2021</span> <br> HSC From ACC</li>
            <li><span>2019</span><br> SSC from DCGPSC</li>
            <li><span>2016</span> <br> JSC from DCGPSC</li>
        </ul>
        </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>