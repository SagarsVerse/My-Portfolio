<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo get_setting('site_title'); ?>
    </title>
    <meta name="description"
        content="Portfolio of <?php echo get_setting('display_name'); ?> - <?php echo get_setting('role'); ?>">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <div class="container nav-content">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-graduation-cap" style="color: var(--primary);"></i>
                <span><?php echo get_setting('display_name'); ?></span>
            </a>
            <?php $current = basename($_SERVER['PHP_SELF']); ?>
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo $current == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="about.php" class="<?php echo $current == 'about.php' ? 'active' : ''; ?>">About</a></li>
                <li><a href="projects.php"
                        class="<?php echo $current == 'projects.php' ? 'active' : ''; ?>">Projects</a></li>
                <li><a href="blog.php" class="<?php echo $current == 'blog.php' ? 'active' : ''; ?>">Articles</a></li>
                <li><a href="contact.php"
                        class="btn btn-primary <?php echo $current == 'contact.php' ? 'active' : ''; ?>"
                        style="padding: 0.6rem 1.2rem; font-size: 0.9rem;">Contact Me</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="admin/dashboard.php">Admin</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <?php
    try {
        $current_page = basename($_SERVER['PHP_SELF']);
        $stmt = $pdo->prepare("SELECT * FROM sponsored_ads WHERE position = 'header' AND is_active = 1 AND (target_page = 'all' OR target_page = ?) ORDER BY (target_page = ?) DESC LIMIT 1");
        $stmt->execute([$current_page, $current_page]);
        $ad = $stmt->fetch();
        if ($ad):
            ?>
            <div class="container" style="margin-top: 100px; margin-bottom: -60px;">
                <a href="<?php echo $ad['ad_link']; ?>" target="_blank" class="ad-banner ad-header-banner"
                    style="text-decoration: none;">
                    <?php if (isset($ad['ad_image']) && $ad['ad_image']): ?>
                        <img src="<?php echo $ad['ad_image']; ?>" alt="Advertisement">
                    <?php else: ?>
                        <span><?php echo $ad['ad_title']; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <?php
        endif;
    } catch (\Throwable $e) {
    }
    ?>

    <main>
        <?php include 'notices.php'; ?>