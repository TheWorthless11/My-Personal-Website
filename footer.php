
<!-- new div -->





</div> <!-- end of container -->

<div class="copyright">
        <p class="outline-text"> &copy; codebyMahhia. All rights reserved. </p>
    </div>

</div> <!-- end of main wrapper-->






<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script> <!-- for transition  -->
<script src="https://kit.fontawesome.com/c6a6eac7a5.js" crossorigin="anonymous"></script> <!-- for Font  -->

<?php if ($pageTitle === "Home"): ?>
<script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script><!-- for typing animation -->
<script src="js/home-trans.js"></script>
<?php endif; ?>



<script src="script.js"></script>
<script src="glowing-button.js"></script>
<script src="js/project.js"></script>


<?php if ($pageTitle === "ContactMe"): ?>
<script src="js/contact.js"></script>
<script src="js/cookie.js"></script>
<script src="js/contact-anim.js" defer></script>

<?php endif; ?>

<?php if ($pageTitle === "AboutMe"): ?>
<script src="js/about-trans.js"></script>
<?php endif; ?>


<script src="js/sidemenu.js"></script>

</body>

</html>