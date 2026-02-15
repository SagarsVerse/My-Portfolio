<?php
require_once 'includes/header.php';

$success = '';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM social_links WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    $success = "Link removed.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $platform = sanitize($_POST['platform_name']);
    $url = sanitize($_POST['url']);
    $icon = sanitize($_POST['icon_class']);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE social_links SET platform_name = ?, url = ?, icon_class = ? WHERE id = ?");
        $stmt->execute([$platform, $url, $icon, $id]);
        $success = "Link updated.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO social_links (platform_name, url, icon_class) VALUES (?, ?, ?)");
        $stmt->execute([$platform, $url, $icon]);
        $success = "Link added.";
    }
}

$edit_sl = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM social_links WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_sl = $stmt->fetch();
}
?>

<div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 2rem;">
    <div class="card">
        <h3>
            <?php echo $edit_sl ? 'Edit Social Link' : 'Add Social Link'; ?>
        </h3>
        <form method="POST" style="margin-top: 1.5rem;">
            <?php if ($edit_sl): ?><input type="hidden" name="id" value="<?php echo $edit_sl['id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Platform Name</label>
                <input type="text" name="platform_name" class="form-control" placeholder="GitHub, LinkedIn" required
                    value="<?php echo $edit_sl['platform_name'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>URL</label>
                <input type="url" name="url" class="form-control" placeholder="https://..." required
                    value="<?php echo $edit_sl['url'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>FontAwesome Icon Class</label>
                <input type="text" name="icon_class" class="form-control" placeholder="fa-brands fa-github"
                    value="<?php echo $edit_sl['icon_class'] ?? ''; ?>">
                <small style="color: var(--text-dim);">Example: fa-brands fa-github, fa-brands fa-linkedin</small>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Link</button>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Platform</th>
                    <th>URL</th>
                    <th>Icon</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM social_links");
                while ($l = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <?php echo $l['platform_name']; ?>
                        </td>
                        <td><a href="<?php echo $l['url']; ?>" target="_blank" style="color: var(--primary);">
                                <?php echo $l['url']; ?>
                            </a></td>
                        <td><i class="<?php echo $l['icon_class']; ?>"></i></td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $l['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $l['id']; ?>" class="action-btn btn-delete"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>