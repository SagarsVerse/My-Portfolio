<?php
require_once 'includes/header.php';

$success = '';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM timeline_updates WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    $success = "Update deleted.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $title = sanitize($_POST['title']);
    $content = $_POST['content'];
    $event_date = $_POST['event_date'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE timeline_updates SET title = ?, content = ?, event_date = ? WHERE id = ?");
        $stmt->execute([$title, $content, $event_date, $id]);
        $success = "Timeline updated.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO timeline_updates (title, content, event_date) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $event_date]);
        $success = "Timeline update added.";
    }
}

$edit_up = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM timeline_updates WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_up = $stmt->fetch();
}
?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <div class="card">
        <h3>
            <?php echo $edit_up ? 'Edit Milestone' : 'Add Milestone'; ?>
        </h3>
        <form method="POST" style="margin-top: 1.5rem;">
            <?php if ($edit_up): ?><input type="hidden" name="id" value="<?php echo $edit_up['id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required
                    value="<?php echo $edit_up['title'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="event_date" class="form-control" required
                    value="<?php echo $edit_up['event_date'] ?? date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Brief Description</label>
                <textarea name="content" class="form-control"
                    rows="3"><?php echo $edit_up['content'] ?? ''; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Milestone</button>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Milestone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM timeline_updates ORDER BY event_date DESC");
                while ($u = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <?php echo date('M Y', strtotime($u['event_date'])); ?>
                        </td>
                        <td>
                            <strong>
                                <?php echo $u['title']; ?>
                            </strong><br>
                            <small style="color: var(--text-dim);">
                                <?php echo $u['content']; ?>
                            </small>
                        </td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $u['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $u['id']; ?>" class="action-btn btn-delete"
                                onclick="return confirm('Delete this update?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>