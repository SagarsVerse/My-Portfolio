<?php
require_once 'includes/header.php';

$success = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    $success = "Article deleted.";
}

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $title = sanitize($_POST['title']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $content = $_POST['content'];
    $category = sanitize($_POST['category']);
    $status = $_POST['status'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE articles SET title = ?, slug = ?, content = ?, category = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $slug, $content, $category, $status, $id]);
        $success = "Article updated.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO articles (title, slug, content, category, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $content, $category, $status]);
        $success = "Article published.";
    }
}

$edit_art = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_art = $stmt->fetch();
}
?>

<div style="display: flex; flex-direction: column; gap: 2rem;">
    <?php if ($success): ?>
        <div class="success-msg">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>
            <?php echo $edit_art ? 'Edit Article' : 'Write New Article'; ?>
        </h3>
        <form method="POST" style="margin-top: 1.5rem;">
            <?php if ($edit_art): ?><input type="hidden" name="id" value="<?php echo $edit_art['id']; ?>">
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required
                        value="<?php echo $edit_art['title'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control"
                        value="<?php echo $edit_art['category'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="draft" <?php echo ($edit_art['status'] ?? '') == 'draft' ? 'selected' : ''; ?>>Draft
                        </option>
                        <option value="published" <?php echo ($edit_art['status'] ?? '') == 'published' ? 'selected' : ''; ?>>Published</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Content (HTML supported)</label>
                <textarea name="content" class="form-control" rows="10"
                    required><?php echo $edit_art['content'] ?? ''; ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $edit_art ? 'Update' : 'Publish'; ?>
            </button>
            <?php if ($edit_art): ?><a href="manage-articles.php" class="btn btn-outline"
                    style="margin-left: 1rem;">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
                while ($a = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <?php echo $a['title']; ?>
                        </td>
                        <td>
                            <?php echo $a['category']; ?>
                        </td>
                        <td>
                            <?php echo $a['status']; ?>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($a['created_at'])); ?>
                        </td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $a['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $a['id']; ?>" class="action-btn btn-delete"
                                onclick="return confirm('Delete this article?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>