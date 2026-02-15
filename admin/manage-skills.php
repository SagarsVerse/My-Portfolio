<?php
require_once 'includes/header.php';

$success = '';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    $success = "Skill removed.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $name = sanitize($_POST['skill_name']);
    $proficiency = (int) $_POST['proficiency'];
    $category = sanitize($_POST['category']);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE skills SET skill_name = ?, proficiency = ?, category = ? WHERE id = ?");
        $stmt->execute([$name, $proficiency, $category, $id]);
        $success = "Skill updated.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO skills (skill_name, proficiency, category) VALUES (?, ?, ?)");
        $stmt->execute([$name, $proficiency, $category]);
        $success = "Skill added.";
    }
}

$edit_sk = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_sk = $stmt->fetch();
}
?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <div class="card">
        <h3>
            <?php echo $edit_sk ? 'Edit Skill' : 'Add Skill'; ?>
        </h3>
        <form method="POST" style="margin-top: 1.5rem;">
            <?php if ($edit_sk): ?><input type="hidden" name="id" value="<?php echo $edit_sk['id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Skill Name</label>
                <input type="text" name="skill_name" class="form-control" required
                    value="<?php echo $edit_sk['skill_name'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Proficiency (%)</label>
                <input type="number" name="proficiency" class="form-control" min="0" max="100"
                    value="<?php echo $edit_sk['proficiency'] ?? '80'; ?>">
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" class="form-control" placeholder="Languages / Frameworks"
                    value="<?php echo $edit_sk['category'] ?? ''; ?>">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <?php echo $edit_sk ? 'Update' : 'Add'; ?> Skill
            </button>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Category</th>
                    <th>Proficiency</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM skills ORDER BY category, proficiency DESC");
                while ($s = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <?php echo $s['skill_name']; ?>
                        </td>
                        <td>
                            <?php echo $s['category']; ?>
                        </td>
                        <td>
                            <div
                                style="width: 100px; height: 6px; background: var(--border); border-radius: 3px; overflow: hidden;">
                                <div
                                    style="width: <?php echo $s['proficiency']; ?>%; height: 100%; background: var(--primary);">
                                </div>
                            </div>
                        </td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $s['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $s['id']; ?>" class="action-btn btn-delete"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>