<?php include 'includes/header.php'; ?>
<!-- Hero Section -->
<section class="hero">
    <div id="hero-slider" class="hero-slider">
        <?php
        $bg_type = get_setting('hero_bg_type') ?: 'none';
        if ($bg_type === 'image' && get_setting('hero_bg_image')): ?>
            <div class="hero-slide active" style="background-image: url('<?php echo get_setting('hero_bg_image'); ?>'); transform: scale(1);"></div>
        <?php elseif ($bg_type === 'video' && get_setting('hero_bg_video')): ?>
            <video autoplay muted loop playsinline poster="<?php echo get_setting('hero_bg_poster'); ?>" class="hero-video-bg">
                <source src="<?php echo get_setting('hero_bg_video'); ?>" type="video/mp4">
            </video>
        <?php else: ?>
            <?php
            try {
                $stmt = $pdo->query("SELECT thumbnail FROM videos WHERE thumbnail IS NOT NULL AND thumbnail != '' AND is_active = 1 LIMIT 5");
                $thumbs = $stmt->fetchAll(PDO::FETCH_COLUMN);
                if ($thumbs):
                    foreach ($thumbs as $index => $thumb):
                        ?>
                        <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>"
                            style="background-image: url('<?php echo $thumb; ?>');"></div>
                        <?php
                    endforeach;
                endif;
            } catch (PDOException $e) { }
            ?>
        <?php endif; ?>
    </div>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content fade-in" style="text-align: center; margin: 0 auto;">
            <div class="hero-badge">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Computer Science & IT Student</span>
            </div>
            <h1>Developing the <span class="gradient-text">Future of Tech</span></h1>
            <p style="margin-left: auto; margin-right: auto;"><?php echo get_setting('tagline'); ?></p>
            <div class="hero-btns" style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="projects.php" class="btn btn-primary">
                    View My Work
                </a>
                <a href="<?php echo get_setting('resume_path') ?: '#'; ?>" class="btn btn-outline" target="_blank">
                    Download CV
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slides = document.querySelectorAll('.hero-slide');
        if (slides.length > 1) {
            let currentSlide = 0;
            setInterval(() => {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }, 5000);
        }
    });
</script>

<!-- Projects Preview -->
<section id="projects">
    <div class="container">
        <div style="text-align: center; margin-bottom: 6rem;">
            <h2 style="font-size: 3.5rem; margin-bottom: 1.5rem;">Selected <span
                    class="gradient-text">Architectures</span></h2>
            <p style="color: var(--text-dim); max-width: 600px; margin: 0 auto;">Building products that define
                industries through clean code and scalable design.</p>
        </div>

        <div class="projects-grid">
            <?php
            try { // Added try block
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3");
                while ($project = $stmt->fetch()):
                    ?>
                    <div class="card project-card fade-in">
                        <div class="project-img-wrapper">
                            <img src="<?php echo $project['image_path'] ?: 'assets/images/project-placeholder.jpg'; ?>"
                                alt="<?php echo $project['title']; ?>" class="project-img">
                        </div>
                        <div class="project-info">
                            <div class="project-tags" style="display: flex; gap: 0.75rem; margin-bottom: 1.5rem;">
                                <?php
                                $tags = explode(',', $project['tech_stack']);
                                foreach ($tags as $tag):
                                    ?>
                                    <span
                                        style="font-size: 0.7rem; font-weight: 700; color: var(--primary-bright); background: rgba(139, 92, 246, 0.1); padding: 0.4rem 0.8rem; border-radius: 100px; text-transform: uppercase;"><?php echo trim($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <h3 style="font-size: 1.75rem; margin-bottom: 1rem;"><?php echo $project['title']; ?></h3>
                            <p style="color: var(--text-dim); font-size: 1rem; line-height: 1.7; margin-bottom: 2.5rem;">
                                <?php echo substr(strip_tags($project['description']), 0, 120); ?>...
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <a href="<?php echo $project['demo_link']; ?>" target="_blank"
                                    style="color: var(--text-main); font-weight: 700; text-decoration: none;">Launch Prototype
                                    <i class="fa-solid fa-arrow-right" style="margin-left: 0.5rem;"></i></a>
                                <a href="<?php echo $project['github_link']; ?>" target="_blank"
                                    style="color: var(--text-dim); font-size: 1.25rem;"><i class="fa-brands fa-github"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile;
            } catch (\Throwable $e) {
            }
            ?>
        </div>
    </div>
</section>

<!-- Featured Videos -->
<section id="videos"
    style="background: rgba(255, 255, 255, 0.02); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 6rem;">
            <h2 style="font-size: 3rem; margin-bottom: 1.5rem;">Tech <span class="gradient-text">Demonstrations</span>
            </h2>
            <p style="color: var(--text-dim); max-width: 600px; margin: 0 auto;">Deep dives into system architectures
                and experimental engineering projects.</p>
        </div>

        <div class="video-grid">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM videos WHERE is_active = 1 ORDER BY created_at DESC");
                $videos = $stmt->fetchAll();
                if ($videos):
                    foreach ($videos as $video):
                        ?>
                        <div class="video-card fade-in" style="position: relative;">
                            <?php if (isset($video['is_sponsored']) && $video['is_sponsored']): ?>
                                <span
                                    style="position: absolute; top: 1rem; right: 1rem; z-index: 10; background: rgba(59, 130, 246, 0.9); backdrop-filter: blur(4px); color: white; padding: 0.3rem 0.7rem; border-radius: 6px; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.05em; pointer-events: none;">SPONSORED</span>
                            <?php endif; ?>
                            <div class="video-wrapper">
                                <?php if (isset($video['video_type']) && $video['video_type'] === 'local' && !empty($video['local_video'])): ?>
                                    <video controls style="width:100%; height:100%; background:#000;">
                                        <source src="<?php echo $video['local_video']; ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php else: ?>
                                    <iframe src="<?php echo $video['video_url']; ?>" allowfullscreen></iframe>
                                <?php endif; ?>
                            </div>
                            <div style="padding: 1.5rem;">
                                <h4 style="margin-bottom: 0.5rem;"><?php echo $video['title']; ?></h4>
                                <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1rem;">
                                    <?php echo $video['description']; ?>
                                </p>
                                <?php if (isset($video['external_link']) && $video['external_link']): ?>
                                    <a href="<?php echo $video['external_link']; ?>" target="_blank"
                                        style="color: var(--primary); text-decoration: none; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                                        Visit Platform <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.7rem;"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    endforeach;
                else:
                    ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 4rem; opacity: 0.5;">
                        <i class="fa-solid fa-video-slash" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <p>New demonstrations coming soon.</p>
                    </div>
                <?php endif;
            } catch (\Throwable $e) { ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 4rem; opacity: 0.5;">
                    <i class="fa-solid fa-video-slash" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <p>New demonstrations coming soon.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" style="background: hsla(var(--h-bg), var(--s-bg), 6%, 1);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 5rem;">
            <h2 style="font-size: 3rem;">Technical <span class="gradient-text">Mastery</span></h2>
            <p style="color: var(--text-dim); margin-top: 1rem;">Tools and technologies I use to bring ideas to life.
            </p>
        </div>
        <div class="skills-grid">
            <?php
            $stmt = $pdo->query("SELECT * FROM skills ORDER BY category, proficiency DESC");
            while ($skill = $stmt->fetch()):
                ?>
                <div class="skill-tag fade-in">
                    <?php echo $skill['skill_name']; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="cta">
    <div class="container">
        <div class="card fade-in"
            style="background: linear-gradient(135deg, var(--bg-card), hsla(240, 10%, 12%, 1)); border-color: var(--primary); text-align: center; padding: 5rem 2rem;">
            <h2 style="font-size: 3.5rem; margin-bottom: 1.5rem;">Ready to <span class="gradient-text">Build
                    Something?</span></h2>
            <p
                style="color: var(--text-dim); font-size: 1.25rem; margin-bottom: 3.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                I'm always looking for new challenges and interesting projects to work on. Let's see how I can help you.
            </p>
            <div style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="contact.php" class="btn btn-primary">Start a Conversation</a>
                <a href="<?php echo get_setting('email'); ?>" class="btn btn-outline">Copy Email</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>