<?php
include 'includes/header.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? AND status = 'published'");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    echo '<div class="container" style="padding: 10rem 0; text-align: center;"><h1>Article not found.</h1><a href="blog.php">Back to Blog</a></div>';
    include 'includes/footer.php';
    exit();
}
?>

<section class="article-view" style="padding-top: 140px; padding-bottom: 6rem;">
    <div class="container" style="max-width: 800px;">
        <div style="margin-bottom: 2rem;">
            <a href="blog.php" style="color: var(--text-dim); text-decoration: none;"><i
                    class="fa-solid fa-arrow-left"></i> Back to Blog</a>
        </div>

        <span class="project-tag" style="margin-bottom: 1.5rem; display: inline-block;">
            <?php echo $post['category']; ?>
        </span>
        <h1 style="font-size: 3rem; line-height: 1.1; margin-bottom: 1.5rem;">
            <?php echo $post['title']; ?>
        </h1>

        <div
            style="display: flex; align-items: center; gap: 1rem; color: var(--text-dim); margin-bottom: 4rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border);">
            <i class="fa-solid fa-calendar"></i>
            <?php echo date('F d, Y', strtotime($post['published_at'] ?: $post['created_at'])); ?>
            <span style="opacity: 0.3;">|</span>
            <i class="fa-solid fa-clock"></i>
            <?php echo ceil(str_word_count(strip_tags($post['content'])) / 200); ?> min read
        </div>

        <div class="article-content" style="font-size: 1.15rem; line-height: 1.8; color: #e5e7eb;">
            <?php echo $post['content']; // Note: In production, use a markdown parser or controlled HTML ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>