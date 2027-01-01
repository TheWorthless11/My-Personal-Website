<?php
require __DIR__ . '/includes/auth.php'; // before any HTML, because it starts the session
require __DIR__ . '/includes/db.php';
$page_css = 'projectcss.css';
$pageTitle = "Projects";
include 'header.php';

$sql = "SELECT * FROM projects ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!-- Background: waves, stars and fireflies (css/maincss.css, "night sky"). It stays in place while the page scrolls. -->
<div class="section-bg page-bg" aria-hidden="true">
    <img class="section-light" src="sample/home/light-1.webp" width="438" height="224" alt="">
    <img class="corner-wave" src="sample/home/wave-1.webp" width="560" height="360" alt="">
    <img class="hill-left" src="sample/home/hill-1-left.webp" width="720" height="240" alt="">
    <img class="hill-right" src="sample/home/hill-1-right.webp" width="643" height="290" alt="">

    <i class="star" style="left: 63%; top: 17%; --size: 30; --speed: 4.7s; --start: -.6s; --roam: 21s"></i>
    <i class="star is-white" style="left: 95.5%; top: 24%; --size: 28; --speed: 6.7s; --start: -3.1s; --roam: 26s"></i>
    <i class="star" style="left: 4%; top: 52%; --size: 26; --speed: 5.2s; --start: -2.2s; --roam: 17s"></i>
    <i class="star is-white" style="left: 96%; top: 66%; --size: 22; --speed: 7.3s; --start: -5s; --roam: 24s"></i>

    <i class="firefly" style="left: 3%; top: 72%; --size: 9; --x: 90; --y: -110; --across: 13s; --up: 10s; --shine: 6.4s; --start: -5s"><i></i></i>
    <i class="firefly" style="left: 7%; top: 38%; --size: 7; --x: -60; --y: 90; --across: 10s; --up: 14s; --shine: 5.3s; --start: -8s"><i></i></i>
    <i class="firefly" style="left: 52%; top: 22%; --size: 8; --x: 140; --y: 60; --across: 17s; --up: 9s; --shine: 7.1s; --start: -2s"><i></i></i>
    <i class="firefly" style="left: 79%; top: 14%; --size: 7; --x: 80; --y: 70; --across: 12s; --up: 15s; --shine: 5.8s; --start: -12s"><i></i></i>
    <i class="firefly" style="left: 92%; top: 46%; --size: 11; --x: 70; --y: -90; --across: 11s; --up: 16s; --shine: 6.9s; --start: -7s"><i></i></i>
    <i class="firefly" style="left: 97%; top: 80%; --size: 7; --x: -70; --y: -60; --across: 9s; --up: 12s; --shine: 4.8s; --start: -3s"><i></i></i>
</div>

<!-- Things floating in the empty places -->
<div class="floaters" aria-hidden="true">
    <img class="floater float-braces" src="sample/home/braces.webp" width="150" height="130" alt="">
    <img class="floater float-hex" src="sample/home/hex.webp" width="230" height="249" alt="">
    <img class="floater float-planet" src="sample/home/planet.webp" width="272" height="272" alt="">
    <img class="floater float-code" src="sample/home/code.webp" width="170" height="130" alt="">
</div>

<div class="projects-intro">
    <!-- js/project.js lets both slide in -->
    <div class="intro-heading-wrap">
        <h1>
            <span>W</span>ork <span>I</span>’ve <br>
            <span>D</span>one <span>S</span>o <span>F</span>ar
        </h1>
    </div>
    <div class="logo-floating-container photo-ring">
        <img id="logomypic" src="sample/logomypic-contact.jpg" width="1144" height="1628" alt="Mahhia Kamal Mim">
        <i class="photo-dot" aria-hidden="true"></i>
    </div>
</div>

<?php if (isAdmin()): ?>
    <div class="project-actions-wrapper admin-actions">
        <a href="admin/messages.php" class="btn">Messages</a>
        <a href="logout.php" class="btn">Log out</a>
    </div>
<?php endif; ?>

<div class="projects-wrapper">
<?php
$i = 0;
while($row = $result->fetch()):
    $isRight = $i % 2 !== 0;
    $hiddenClass = $i >= 5 ? 'project-hidden' : '';
?>

    <div class="project-box alt-layout <?php echo $isRight ? 'right-img' : 'left-img'; ?> <?php echo $hiddenClass; ?>">
        <?php if (!$isRight): ?>
        <div class="project-image slide-from-left">
            <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Project Image">
            <div class="layer"></div>
        </div>
        <div class="project-description slide-from-right">
            <h2><?php echo htmlspecialchars($row['title']); ?></h2>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <div class="project-links">
                <?php if (!empty($row['more_link'])): ?>
                    <a href="<?php echo htmlspecialchars($row['more_link']); ?>" class="more-link" target="_blank">More</a>
                <?php endif; ?>
                <?php if (!empty($row['commits_link'])): ?>
                    <a href="<?php echo htmlspecialchars($row['commits_link']); ?>" class="more-link" target="_blank">My commits</a>
                <?php endif; ?>
            </div>
            <?php if (isAdmin()): ?>
                <div class="project-links-admin">
                    <a href="admin/edit_project.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                    <form method="post" action="admin/delete_project.php" onsubmit="return confirm('Delete this project? This cannot be undone.')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="project-description slide-from-left">
            <h2><?php echo htmlspecialchars($row['title']); ?></h2>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <div class="project-links">
                <?php if (!empty($row['more_link'])): ?>
                    <a href="<?php echo htmlspecialchars($row['more_link']); ?>" class="more-link" target="_blank">More</a>
                <?php endif; ?>
                <?php if (!empty($row['commits_link'])): ?>
                    <a href="<?php echo htmlspecialchars($row['commits_link']); ?>" class="more-link" target="_blank">My commits</a>
                <?php endif; ?>
            </div>
            <?php if (isAdmin()): ?>
                <div class="project-links-admin">
                    <a href="admin/edit_project.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                    <form method="post" action="admin/delete_project.php" onsubmit="return confirm('Delete this project? This cannot be undone.')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
        <div class="project-image slide-from-right">
            <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Project Image">
            <div class="layer"></div>
        </div>
        <?php endif; ?>
    </div>
<?php $i++; endwhile; ?>
<?php if ($i > 5): ?>
    <div class="project-actions-wrapper">
        <button id="see-more-btn" class="btn">See More</button>
        <?php if (isAdmin()): ?>
            <a href="admin/add_project.php" class="btn">Add New Project</a>
        <?php endif; ?>
    </div>
<?php elseif (isAdmin()): ?>
    <div class="project-actions-wrapper">
        <a href="admin/add_project.php" class="btn" id="addmoree">Add New Project</a>
    </div>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
