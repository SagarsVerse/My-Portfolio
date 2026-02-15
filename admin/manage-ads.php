<?php
require_once 'includes/header.php';

// Self-healing: Create table or add missing columns
try {
    $pdo->query("SELECT target_page FROM sponsored_ads LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S02') { // Table not found
        $pdo->exec("CREATE TABLE sponsored_ads (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ad_title VARCHAR(255) NOT NULL,
            ad_image VARCHAR(255),
            ad_link VARCHAR(255),
            position ENUM('header', 'footer', 'sidebar') NOT NULL,
            target_page VARCHAR(50) DEFAULT 'all',
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    } elseif ($e->getCode() == '42S22') { // Column not found
        // Add target_page column
        try {
            $pdo->query("SELECT target_page FROM sponsored_ads LIMIT 1");
        } catch (PDOException $ex) {
            $pdo->exec("ALTER TABLE sponsored_ads ADD COLUMN target_page VARCHAR(50) DEFAULT 'all' AFTER position");
        }
        // Add ad_image column (older update)
        try {
            $pdo->query("SELECT ad_image FROM sponsored_ads LIMIT 1");
        } catch (PDOException $ex) {
            $pdo->exec("ALTER TABLE sponsored_ads ADD COLUMN ad_image VARCHAR(255) AFTER ad_title");
        }
    }
}

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM sponsored_ads WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Ad banner deleted successfully.";
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $ad_title = sanitize($_POST['ad_title']);
    $ad_link = sanitize($_POST['ad_link']);
    $position = sanitize($_POST['position']);
    $target_page = sanitize($_POST['target_page']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Handle Image Upload
    $ad_image = $_POST['current_image'] ?? '';
    if (isset($_FILES['ad_image']) && $_FILES['ad_image']['error'] === 0) {
        $upload_dir = '../uploads/ads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['ad_image']['name'], PATHINFO_EXTENSION);
        $filename = 'ad_' . time() . '.' . $ext;
        $target = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['ad_image']['tmp_name'], $target)) {
            $ad_image = 'uploads/ads/' . $filename;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE sponsored_ads SET ad_title = ?, ad_image = ?, ad_link = ?, position = ?, target_page = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$ad_title, $ad_image, $ad_link, $position, $target_page, $is_active, $id]);
        $success = "Ad banner updated successfully.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO sponsored_ads (ad_title, ad_image, ad_link, position, target_page, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$ad_title, $ad_image, $ad_link, $position, $target_page, $is_active]);
        $success = "Ad banner added successfully.";
    }
}

// Get Ad for editing
$edit_ad = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM sponsored_ads WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_ad = $stmt->fetch();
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
            <?php echo $edit_ad ? 'Edit Sponsored Ad' : 'Add New Ad Banner'; ?>
        </h3>
        <form method="POST" enctype="multipart/form-data" style="margin-top: 1.5rem;">
            <?php if ($edit_ad): ?>
                <input type="hidden" name="id" value="<?php echo $edit_ad['id']; ?>">
                <input type="hidden" name="current_image" value="<?php echo $edit_ad['ad_image']; ?>">
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>Ad Title (Internal Reference)</label>
                    <input type="text" name="ad_title" class="form-control" required
                        value="<?php echo $edit_ad['ad_title'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <select name="position" class="form-control" required>
                        <option value="header" <?php echo ($edit_ad['position'] ?? '') === 'header' ? 'selected' : ''; ?>>
                            Header (Top)</option>
                        <option value="footer" <?php echo ($edit_ad['position'] ?? '') === 'footer' ? 'selected' : ''; ?>>
                            Footer (Bottom)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Display On Page</label>
                    <select name="target_page" class="form-control" required>
                        <option value="all" <?php echo ($edit_ad['target_page'] ?? '') === 'all' ? 'selected' : ''; ?>>All
                            Pages</option>
                        <option value="index.php" <?php echo ($edit_ad['target_page'] ?? '') === 'index.php' ? 'selected' : ''; ?>>Home Page</option>
                        <option value="about.php" <?php echo ($edit_ad['target_page'] ?? '') === 'about.php' ? 'selected' : ''; ?>>About Page</option>
                        <option value="projects.php" <?php echo ($edit_ad['target_page'] ?? '') === 'projects.php' ? 'selected' : ''; ?>>Projects Page</option>
                        <option value="blog.php" <?php echo ($edit_ad['target_page'] ?? '') === 'blog.php' ? 'selected' : ''; ?>>Blog Page</option>
                        <option value="contact.php" <?php echo ($edit_ad['target_page'] ?? '') === 'contact.php' ? 'selected' : ''; ?>>Contact Page</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Banner Image (Recommended: 1200x150 for Header, 800x100 for Footer)</label>
                <input type="file" name="ad_image" class="form-control">
                <?php if ($edit_ad && $edit_ad['ad_image']): ?>
                    <img src="../<?php echo $edit_ad['ad_image']; ?>" alt="Preview"
                        style="max-height: 50px; margin-top: 10px; border-radius: 4px;">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Target URL (Ad Link)</label>
                <input type="url" name="ad_link" class="form-control" required placeholder="https://external-site.com"
                    value="<?php echo $edit_ad['ad_link'] ?? ''; ?>">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 1rem;">
                <input type="checkbox" name="is_active" id="is_active" <?php echo ($edit_ad['is_active'] ?? 1) ? 'checked' : ''; ?>>
                <label for="is_active" style="margin-bottom: 0;">Active (Displayed on Site)</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $edit_ad ? 'Update' : 'Add'; ?> Ad Banner
            </button>
            <?php if ($edit_ad): ?>
                <a href="manage-ads.php" class="btn btn-outline" style="margin-left: 1rem;">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Position</th>
                    <th>Target Page</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM sponsored_ads ORDER BY position, created_at DESC");
                while ($ad = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <?php if (isset($ad['ad_image']) && $ad['ad_image']): ?>
                                <img src="../<?php echo $ad['ad_image']; ?>" alt="Ad" style="height: 30px; border-radius: 2px;">
                            <?php else: ?>
                                <span style="font-size: 0.7rem; opacity: 0.5;">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo $ad['ad_title']; ?>
                        </td>
                        <td style="text-transform: capitalize;">
                            <?php echo $ad['position']; ?>
                        </td>
                        <td>
                            <span style="font-size: 0.75rem; color: var(--text-dim);">
                                <?php
                                $p = $ad['target_page'] ?? 'all';
                                echo ($p === 'all') ? 'Global (All)' : ucfirst(str_replace('.php', '', $p));
                                ?>
                            </span>
                        </td>
                        <td><span style="color: <?php echo $ad['is_active'] ? 'var(--accent)' : '#ef4444'; ?>">
                                <?php echo $ad['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span></td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $ad['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $ad['id']; ?>" class="action-btn btn-delete"
                                onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('page-title').innerText = 'Manage Sponsored Ads';
    document.getElementById('nav-ads')?.classList.add('active');
</script>

<?php include 'includes/footer.php'; ?>