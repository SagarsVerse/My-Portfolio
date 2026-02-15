<?php
// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

try {
    // Fetch active notices for this page
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE is_active = 1 AND FIND_IN_SET(?, target_pages) ORDER BY created_at DESC");
    $stmt->execute([$current_page]);
    $active_notices = $stmt->fetchAll();

    if ($active_notices):
        ?>
        <div class="container notice-container">
            <?php foreach ($active_notices as $notice):
                $icon = 'fa-info-circle';
                if ($notice['type'] === 'success')
                    $icon = 'fa-check-circle';
                if ($notice['type'] === 'warning')
                    $icon = 'fa-triangle-exclamation';
                if ($notice['type'] === 'alert')
                    $icon = 'fa-circle-exclamation';
                ?>
                <div class="notice-card notice-<?php echo $notice['type']; ?>">
                    <div class="notice-icon">
                        <i class="fa-solid <?php echo $icon; ?>"></i>
                    </div>
                    <div class="notice-content">
                        <?php if ($notice['title']): ?>
                            <div class="notice-title">
                                <?php echo $notice['title']; ?>
                            </div>
                        <?php endif; ?>
                        <div class="notice-text">
                            <?php echo $notice['message']; ?>
                        </div>
                        <?php if ($notice['link']): ?>
                            <a href="<?php echo $notice['link']; ?>" class="notice-link">
                                Take Action <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php
    endif;
} catch (\Throwable $e) {
    // Fail silently in production
}
?>