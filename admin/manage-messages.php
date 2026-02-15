<?php
require_once 'includes/header.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
}

if (isset($_GET['read'])) {
    $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([(int) $_GET['read']]);
}

$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<div class="admin-table-container">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>From</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $m): ?>
                <tr style="<?php echo !$m['is_read'] ? 'background: rgba(59, 130, 246, 0.03); font-weight: 500;' : ''; ?>">
                    <td style="white-space: nowrap;">
                        <?php echo date('M d, H:i', strtotime($m['created_at'])); ?>
                    </td>
                    <td>
                        <?php echo $m['name']; ?><br>
                        <small style="color: var(--text-dim);">
                            <?php echo $m['email']; ?>
                        </small>
                    </td>
                    <td>
                        <?php echo $m['subject']; ?>
                    </td>
                    <td>
                        <div style="max-width: 300px; font-size: 0.85rem; color: var(--text-dim);">
                            <?php echo nl2br($m['message']); ?>
                        </div>
                    </td>
                    <td class="action-btns">
                        <?php if (!$m['is_read']): ?>
                            <a href="?read=<?php echo $m['id']; ?>" class="action-btn btn-edit" title="Mark as Read"><i
                                    class="fa-solid fa-check"></i></a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $m['id']; ?>" class="action-btn btn-delete"
                            onclick="return confirm('Delete message?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>