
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
<?php endif; ?>



<script src="script.js"></script>
<script src="glowing-button.js"></script>
<script src="js/project2.js"></script>

<!-------------------------------------------------------------------------- for side menu--------------------------------- -->
<script>
    const checkbox = document.getElementById('checkbox');
    const nav = document.querySelector('nav');

    checkbox.addEventListener('change', () => {
        if (checkbox.checked) {
            nav.classList.remove('menu-close');
            nav.classList.add('menu-open');
        } else {
            nav.classList.remove('menu-open');
            nav.classList.add('menu-close');
        }
    });
</script>
<!-------------------------------------------------------------------------------------------------------------------------------  -->
</body>

</html>