<?php
require_once 'includes/header.php';

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Project deleted successfully.";
    }
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $title = sanitize($_POST['title']);
    $description = $_POST['description'];
    $tech_stack = sanitize($_POST['tech_stack']);
    $github_link = sanitize($_POST['github_link']);
    $demo_link = sanitize($_POST['demo_link']);

    // Image Upload
    $image_path = $_POST['existing_image'] ?? '';
    if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === 0) {
        $target_dir = "../uploads/projects/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $file_ext = pathinfo($_FILES['project_image']['name'], PATHINFO_EXTENSION);
        $file_name = time() . '_' . uniqid() . '.' . $file_ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['project_image']['tmp_name'], $target_file)) {
            $image_path = "uploads/projects/" . $file_name;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, tech_stack = ?, github_link = ?, demo_link = ?, image_path = ? WHERE id = ?");
        $stmt->execute([$title, $description, $tech_stack, $github_link, $demo_link, $image_path, $id]);
        $success = "Project updated successfully.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, tech_stack, github_link, demo_link, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $tech_stack, $github_link, $demo_link, $image_path]);
        $success = "Project added successfully.";
    }
}

// Get Project for editing
$edit_project = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_project = $stmt->fetch();
}
?>

<div style="display: flex; flex-direction: column; gap: 2rem;">
    <?php if ($success): ?>
        <div class="success-msg"
            style="padding: 1rem; background: rgba(16, 185, 129, 0.1); color: var(--accent); border: 1px solid var(--accent); border-radius: 0.5rem;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <!-- Form Section -->
    <div class="card">
        <h3>
            <?php echo $edit_project ? 'Edit Project' : 'Add New Project'; ?>
        </h3>
        <form method="POST" enctype="multipart/form-data" style="margin-top: 1.5rem;">
            <?php if ($edit_project): ?>
                <input type="hidden" name="id" value="<?php echo $edit_project['id']; ?>">
                <input type="hidden" name="existing_image" value="<?php echo $edit_project['image_path']; ?>">
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>Project Title</label>
                    <input type="text" name="title" class="form-control" required
                        value="<?php echo $edit_project['title'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Tech Stack (comma separated)</label>
                    <input type="text" name="tech_stack" class="form-control" placeholder="React, Node.js, PHP"
                        value="<?php echo $edit_project['tech_stack'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"
                    required><?php echo $edit_project['description'] ?? ''; ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>GitHub Link</label>
                    <input type="url" name="github_link" class="form-control"
                        value="<?php echo $edit_project['github_link'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Demo Link</label>
                    <input type="url" name="demo_link" class="form-control"
                        value="<?php echo $edit_project['demo_link'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Project Image</label>
                <input type="file" name="project_image" class="form-control">
                <?php if ($edit_project && $edit_project['image_path']): ?>
                    <small style="color: var(--text-dim);">Current:
                        <?php echo $edit_project['image_path']; ?>
                    </small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $edit_project ? 'Update' : 'Add'; ?> Project
            </button>
            <?php if ($edit_project): ?>
                <a href="manage-projects.php" class="btn btn-outline" style="margin-left: 1rem;">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Table Section -->
    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Tech Stack</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
                while ($p = $stmt->fetch()):
                    ?>
                    <tr>
                        <td><img src="../<?php echo $p['image_path'] ?: 'assets/images/project-placeholder.jpg'; ?>"
                                width="50" style="border-radius: 4px;"></td>
                        <td>
                            <?php echo $p['title']; ?>
                        </td>
                        <td>
                            <?php echo $p['tech_stack']; ?>
                        </td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $p['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $p['id']; ?>" class="action-btn btn-delete"
                                onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>