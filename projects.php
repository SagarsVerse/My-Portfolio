<?php include 'includes/header.php'; ?>

<section class="page-header" style="padding-top: 120px;">
    <div class="container">
        <h1 class="gradient-text" style="font-size: 3.5rem;">My Projects</h1>
        <p style="color: var(--text-dim); font-size: 1.1rem; margin-top: 1rem;">A collection of my work in software
            development, AI, and more.</p>
    </div>
</section>

<section class="projects">
    <div class="container">
        <div class="projects-grid">
            <?php
            $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
            while ($project = $stmt->fetch()):
                ?>
                <div class="card project-card">
                    <img src="<?php echo $project['image_path'] ?: 'assets/images/project-placeholder.jpg'; ?>"
                        alt="<?php echo $project['title']; ?>" class="project-img">
                    <div class="project-info">
                        <div class="project-tags">
                            <?php
                            $tags = explode(',', $project['tech_stack']);
                            foreach ($tags as $tag):
                                ?>
                                <span class="project-tag">
                                    <?php echo trim($tag); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <h3>
                            <?php echo $project['title']; ?>
                        </h3>
                        <p>
                            <?php echo $project['description']; ?>
                        </p>
                        <div class="project-links" style="margin-top: 2rem; display: flex; gap: 1.5rem;">
                            <a href="<?php echo $project['github_link']; ?>" target="_blank" class="btn btn-outline"
                                style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                                <i class="fa-brands fa-github"></i> Repository
                            </a>
                            <?php if ($project['demo_link']): ?>
                                <a href="<?php echo $project['demo_link']; ?>" target="_blank" class="btn btn-primary"
                                    style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                                    <i class="fa-solid fa-external-link"></i> Live Demo
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>