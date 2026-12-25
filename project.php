<?php
$page_css = 'projectcss.css';
$pageTitle = "Projects";
include 'header.php';
include 'includes/db.php';
include 'includes/auth.php';

$sql = "SELECT * FROM projects ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="projects-intro intro-has-floating-logo">
<div class="intro-heading-wrap">
<h1>
    <span>W</span>ork <span>I</span>’ve <br>
    <span>D</span>one <span>S</span>o <span>F</span>ar
</h1>
<div class="logo-floating-container">
    <img id="logomypic" src="sample/logomypic-contact.jpg" alt="Logo">
</div>
</div>
</div>

<div class="projects-wrapper">
<?php
$i = 0;
$total = $result->num_rows;
while($row = $result->fetch_assoc()):
    $isRight = $i % 2 !== 0;
    $hiddenClass = $i >= 5 ? 'project-hidden' : '';
?>

    <div class="project-box alt-layout <?php echo $isRight ? 'right-img' : 'left-img'; ?> <?php echo $hiddenClass; ?>">
        <?php if (!$isRight): ?>
        <div class="project-image slide-from-left">
            <img src="<?php echo $row['image_path']; ?>" alt="Project Image">
            <div class="layer"></div>
        </div>
        <div class="project-description slide-from-right">
            <h2><?php echo $row['title']; ?></h2>
            <p><?php echo $row['description']; ?></p>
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
                    <a href="admin/delete_project.php?id=<?php echo $row['id']; ?>" class="btn">Delete</a>
                </div>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="project-description slide-from-left">
            <h2><?php echo $row['title']; ?></h2>
            <p><?php echo $row['description']; ?></p>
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
                    <a href="admin/delete_project.php?id=<?php echo $row['id']; ?>" class="btn">Delete</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="project-image slide-from-right">
            <img src="<?php echo $row['image_path']; ?>" alt="Project Image">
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
