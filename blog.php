<?php include 'includes/header.php'; ?>

<section class="page-header" style="padding-top: 120px;">
    <div class="container">
        <h1 class="gradient-text" style="font-size: 3.5rem;">Articles</h1>
        <p style="color: var(--text-dim); font-size: 1.1rem; margin-top: 1rem;">Insights, tutorials, and thoughts on
            technology.</p>
    </div>
</section>

<section class="blog">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2.5rem;">
            <?php
            $stmt = $pdo->query("SELECT * FROM articles WHERE status = 'published' ORDER BY published_at DESC");
            while ($post = $stmt->fetch()):
                ?>
                <article class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="project-tag">
                            <?php echo $post['category']; ?>
                        </span>
                        <small style="color: var(--text-dim);">
                            <?php echo date('M d, Y', strtotime($post['published_at'])); ?>
                        </small>
                    </div>
                    <h2><a href="article-view.php?slug=<?php echo $post['slug']; ?>"
                            style="color: inherit; text-decoration: none;">
                            <?php echo $post['title']; ?>
                        </a></h2>
                    <p style="color: var(--text-dim); margin-top: 1rem;">
                        <?php echo substr(strip_tags($post['content']), 0, 150); ?>...
                    </p>
                    <a href="article-view.php?slug=<?php echo $post['slug']; ?>"
                        style="display: inline-block; margin-top: 1.5rem; color: var(--primary); font-weight: 600; text-decoration: none;">
                        Read More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            <?php endwhile; ?>
            <?php if ($stmt->rowCount() == 0): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 5rem 0;">
                    <i class="fa-solid fa-pen-nib"
                        style="font-size: 3rem; color: var(--border); margin-bottom: 1.5rem;"></i>
                    <p style="color: var(--text-dim);">New articles coming soon.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>