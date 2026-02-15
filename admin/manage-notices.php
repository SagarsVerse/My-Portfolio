<?php
require_once 'includes/header.php';

// Self-healing: Create table if missing
try {
    $pdo->query("SELECT 1 FROM notices LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S02') {
        $pdo->exec("CREATE TABLE notices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255),
            message TEXT NOT NULL,
            type ENUM('info', 'success', 'warning', 'alert') DEFAULT 'info',
            link VARCHAR(255),
            is_active BOOLEAN DEFAULT TRUE,
            target_pages TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
}

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Notice deleted successfully.";
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $title = sanitize($_POST['title']);
    $message = $_POST['message'];
    $type = sanitize($_POST['type']);
    $link = sanitize($_POST['link']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $target_pages = isset($_POST['target_pages']) ? implode(',', $_POST['target_pages']) : '';

    if ($id) {
        $stmt = $pdo->prepare("UPDATE notices SET title = ?, message = ?, type = ?, link = ?, is_active = ?, target_pages = ? WHERE id = ?");
        $stmt->execute([$title, $message, $type, $link, $is_active, $target_pages, $id]);
        $success = "Notice updated successfully.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO notices (title, message, type, link, is_active, target_pages) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $message, $type, $link, $is_active, $target_pages]);
        $success = "Notice added successfully.";
    }
}

// Get Notice for editing
$edit_notice = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_notice = $stmt->fetch();
}
?>

<div style="display: flex; flex-direction: column; gap: 2rem;">
    <?php if ($success): ?>
        <div class="success-msg"
            style="padding: 1rem; background: rgba(16, 185, 129, 0.1); color: var(--accent); border: 1px solid var(--accent); border-radius: 0.5rem;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>
            <?php echo $edit_notice ? 'Edit Notice' : 'Add New Notice'; ?>
        </h3>
        <form method="POST" style="margin-top: 1.5rem;">
            <?php if ($edit_notice): ?>
                <input type="hidden" name="id" value="<?php echo $edit_notice['id']; ?>">
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>Notice Title (Optional)</label>
                    <input type="text" name="title" class="form-control"
                        value="<?php echo $edit_notice['title'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Notice Type</label>
                    <select name="type" class="form-control" required>
                        <option value="info" <?php echo ($edit_notice['type'] ?? '') === 'info' ? 'selected' : ''; ?>>Info
                            (Blue)</option>
                        <option value="success" <?php echo ($edit_notice['type'] ?? '') === 'success' ? 'selected' : ''; ?>>Success (Green)</option>
                        <option value="warning" <?php echo ($edit_notice['type'] ?? '') === 'warning' ? 'selected' : ''; ?>>Warning (Yellow)</option>
                        <option value="alert" <?php echo ($edit_notice['type'] ?? '') === 'alert' ? 'selected' : ''; ?>>
                            Alert (Red)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Message Content</label>
                <textarea name="message" class="form-control" rows="3"
                    required><?php echo $edit_notice['message'] ?? ''; ?></textarea>
            </div>

            <div class="form-group">
                <label>Target Pages (Where to show?)</label>
                <div
                    style="display: flex; gap: 1.5rem; flex-wrap: wrap; margin-top: 0.75rem; background: rgba(255,255,255,0.02); padding: 1rem; border-radius: 0.75rem;">
                    <?php
                    $available_pages = ['index.php' => 'Home', 'projects.php' => 'Projects', 'about.php' => 'About', 'blog.php' => 'Articles', 'contact.php' => 'Contact'];
                    $selected_pages = isset($edit_notice['target_pages']) ? explode(',', $edit_notice['target_pages']) : [];
                    foreach ($available_pages as $file => $label):
                        ?>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="target_pages[]" value="<?php echo $file; ?>" <?php echo in_array($file, $selected_pages) ? 'checked' : ''; ?>>
                            <?php echo $label; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label>Call to Action Link (Optional)</label>
                <input type="url" name="link" class="form-control" placeholder="https://..."
                    value="<?php echo $edit_notice['link'] ?? ''; ?>">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                <input type="checkbox" name="is_active" id="is_active" <?php echo ($edit_notice['is_active'] ?? 1) ? 'checked' : ''; ?>>
                <label for="is_active" style="margin-bottom: 0;">Notice Active</label>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_notice ? 'Update' : 'Publish'; ?> Notice
                </button>
                <?php if ($edit_notice): ?>
                    <a href="manage-notices.php" class="btn btn-outline" style="margin-left: 1rem;">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Content</th>
                    <th>Target Pages</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC");
                while ($n = $stmt->fetch()):
                    $pages = explode(',', $n['target_pages']);
                    $page_labels = [];
                    foreach ($pages as $p) {
                        if (isset($available_pages[$p]))
                            $page_labels[] = $available_pages[$p];
                    }
                    ?>
                    <tr>
                        <td>
                            <span style="display: flex; align-items: center; gap: 0.5rem; text-transform: capitalize;">
                                <i class="fa-solid fa-circle" style="color: <?php
                                echo $n['type'] === 'info' ? 'var(--primary)' :
                                    ($n['type'] === 'success' ? 'var(--accent)' :
                                        ($n['type'] === 'warning' ? '#f59e0b' : '#ef4444'));
                                ?>; font-size: 0.6rem;"></i>
                                <?php echo $n['type']; ?>
                            </span>
                        </td>
                        <td>
                            <div style="max-width: 300px;">
                                <strong>
                                    <?php echo $n['title']; ?>
                                </strong>
                                <p style="font-size: 0.85rem; color: var(--text-dim); margin-top: 0.25rem;">
                                    <?php echo substr($n['message'], 0, 80); ?>...
                                </p>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                <?php foreach ($page_labels as $lbl): ?>
                                    <span
                                        style="background: rgba(255,255,255,0.05); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem;">
                                        <?php echo $lbl; ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td>
                            <span
                                style="color: <?php echo $n['is_active'] ? 'var(--accent)' : '#ef4444'; ?>; font-weight: 600;">
                                <?php echo $n['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $n['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $n['id']; ?>" class="action-btn btn-delete"
                                onclick="return confirm('Delete this notice?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('page-title').innerText = 'Notice Board Management';
    document.getElementById('nav-notices')?.classList.add('active');
</script>

<?php include 'includes/footer.php'; ?>