</main>
<?php
try {
    $current_page = basename($_SERVER['PHP_SELF']);
    $stmt = $pdo->prepare("SELECT * FROM sponsored_ads WHERE position = 'footer' AND is_active = 1 AND (target_page = 'all' OR target_page = ?) ORDER BY (target_page = ?) DESC LIMIT 1");
    $stmt->execute([$current_page, $current_page]);
    $ad = $stmt->fetch();
    if ($ad):
        ?>
        <div class="container" style="margin-top: 4rem; margin-bottom: 4rem;">
            <a href="<?php echo $ad['ad_link']; ?>" target="_blank" class="ad-banner ad-footer-banner"
                style="border-style: solid; text-decoration: none;">
                <?php if (isset($ad['ad_image']) && $ad['ad_image']): ?>
                    <img src="<?php echo $ad['ad_image']; ?>" alt="Advertisement">
                <?php else: ?>
                    <div style="text-align: center; padding: 1.5rem;">
                        <p style="font-weight: 700; margin-bottom: 0.5rem;"><?php echo $ad['ad_title']; ?></p>
                        <p style="opacity: 0.7; font-size: 0.75rem;">Click to visit our partner</p>
                    </div>
                <?php endif; ?>
            </a>
        </div>
        <?php
    endif;
} catch (\Throwable $e) {
} ?>

<footer>
    <div class="container">
        <!-- New Footer CTA -->
        <div class="footer-top-cta fade-in">
            <div class="footer-cta-text">
                <h2 class="gradient-text">Ready to launch your vision?</h2>
                <p>I'm currently accepting new projects and collaborations.</p>
            </div>
            <a href="contact.php" class="btn btn-primary" style="height: 60px; padding: 0 2.5rem; border-radius: 15px;">
                Start a Discussion <i class="fa-solid fa-arrow-right" style="margin-left: 0.8rem;"></i>
            </a>
        </div>

        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="logo">
                    <i class="fa-solid fa-square-binary" style="color: var(--primary);"></i>
                    <span><?php echo get_setting('display_name'); ?></span>
                </a>
                <p>
                    Architecting digital experiences with precision, scalability, and a focus on future-ready
                    technologies.
                </p>
            </div>

            <div>
                <h4 class="footer-heading">Navigation</h4>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fa-solid fa-chevron-right"
                                style="font-size: 0.7rem; opacity: 0.5;"></i> Home</a></li>
                    <li><a href="about.php"><i class="fa-solid fa-chevron-right"
                                style="font-size: 0.7rem; opacity: 0.5;"></i> About</a></li>
                    <li><a href="projects.php"><i class="fa-solid fa-chevron-right"
                                style="font-size: 0.7rem; opacity: 0.5;"></i> Projects</a></li>
                    <li><a href="blog.php"><i class="fa-solid fa-chevron-right"
                                style="font-size: 0.7rem; opacity: 0.5;"></i> Articles</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">System</h4>
                <ul class="footer-links">
                    <li><a href="privacy.php"><i class="fa-solid fa-shield-halved"
                                style="font-size: 0.7rem; opacity: 0.5;"></i> Privacy</a></li>
                    <li><a href="manual.php"><i class="fa-solid fa-book" style="font-size: 0.7rem; opacity: 0.5;"></i>
                            Docs</a></li>
                    <li><a href="admin/login.php"><i class="fa-solid fa-lock"
                                style="font-size: 0.7rem; opacity: 0.5;"></i> Terminal</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4 class="footer-heading">Global Office</h4>
                <div class="footer-contact-item">
                    <i class="fa-solid fa-envelope-open"></i>
                    <div class="footer-contact-text">
                        <h5>Direct Transmission</h5>
                        <p><?php echo get_setting('email'); ?></p>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <i class="fa-solid fa-location-crosshairs"></i>
                    <div class="footer-contact-text">
                        <h5>Base of Operations</h5>
                        <p>Gujarat, India (Remote Capable)</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>
                &copy; <?php echo date('Y'); ?> <?php echo get_setting('display_name'); ?>. Distributed under MIT
                License.
            </p>
            <div class="social-links">
                <?php
                $stmt = $pdo->query("SELECT * FROM social_links");
                while ($link = $stmt->fetch()):
                    ?>
                    <a href="<?php echo $link['url']; ?>" target="_blank" class="social-link"
                        title="<?php echo $link['platform_name']; ?>">
                        <i class="<?php echo $link['icon_class']; ?>"></i>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</footer>
<script src="assets/js/main.js"></script>
</body>

</html>