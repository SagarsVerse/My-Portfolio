<?php
require_once 'includes/header.php';

// Fetch Stats
$stats = [
    'projects' => $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
    'articles' => $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn(),
    'messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn(),
    'videos' => $pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn(),
    'notices' => $pdo->query("SELECT COUNT(*) FROM notices WHERE is_active = 1")->fetchColumn(),
    'ads' => $pdo->query("SELECT COUNT(*) FROM sponsored_ads")->fetchColumn()
];
?>

<div class="stats-grid"
    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
    <div class="stat-card">
        <h4>Total Projects</h4>
        <div class="value">
            <?php echo $stats['projects']; ?>
        </div>
    </div>
    <div class="stat-card">
        <h4>Published Articles</h4>
        <div class="value">
            <?php echo $stats['articles']; ?>
        </div>
    </div>
    <div class="stat-card">
        <h4>New Messages</h4>
        <div class="value" style="color: var(--primary);">
            <?php echo $stats['messages']; ?>
        </div>
    </div>
    <div class="stat-card">
        <h4>Demo Videos</h4>
        <div class="value"><?php echo $stats['videos']; ?></div>
    </div>
    <div class="stat-card">
        <h4>Active Notices</h4>
        <div class="value" style="color: var(--accent);"><?php echo $stats['notices']; ?></div>
    </div>
    <div class="stat-card">
        <h4>Ad Campaigns</h4>
        <div class="value"><?php echo $stats['ads']; ?></div>
    </div>
</div>

<div class="admin-table-container">
    <div style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 1.1rem;">Recent Contact Messages</h3>
        <a href="manage-messages.php" style="color: var(--primary); font-size: 0.85rem; text-decoration: none;">View
            All</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
            while ($msg = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?php echo $msg['name']; ?>
                    </td>
                    <td>
                        <?php echo $msg['subject']; ?>
                    </td>
                    <td>
                        <?php echo date('M d, Y', strtotime($msg['created_at'])); ?>
                    </td>
                    <td>
                        <span
                            style="padding: 0.2rem 0.6rem; border-radius: 2rem; font-size: 0.75rem; <?php echo $msg['is_read'] ? 'background: rgba(16, 185, 129, 0.1); color: var(--accent); border: 1px solid var(--accent);' : 'background: rgba(59, 130, 246, 0.1); color: var(--primary); border: 1px solid var(--primary);'; ?>">
                            <?php echo $msg['is_read'] ? 'Read' : 'New'; ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($stats['messages'] == 0 && $stats['projects'] == 0): ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--text-dim); padding: 3rem;">No recent messages
                        found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>