<?php
require_once 'includes/header.php';

// Self-healing: Upgrade table structure individually
try {
    // Check if table exists
    $pdo->query("SELECT 1 FROM videos LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() == '42S02') { // Table missing
        $pdo->exec("CREATE TABLE videos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            thumbnail VARCHAR(255),
            description TEXT,
            video_url VARCHAR(255),
            local_video VARCHAR(255),
            video_type ENUM('youtube', 'local') DEFAULT 'youtube',
            external_link VARCHAR(255),
            is_active BOOLEAN DEFAULT TRUE,
            is_sponsored BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
}

// Ensure each column exists
$columns_to_check = [
    'thumbnail' => "ALTER TABLE videos ADD COLUMN thumbnail VARCHAR(255) AFTER title",
    'local_video' => "ALTER TABLE videos ADD COLUMN local_video VARCHAR(255) AFTER video_url",
    'video_type' => "ALTER TABLE videos ADD COLUMN video_type ENUM('youtube', 'local') DEFAULT 'youtube' AFTER local_video",
    'is_sponsored' => "ALTER TABLE videos ADD COLUMN is_sponsored BOOLEAN DEFAULT FALSE AFTER is_active",
    'external_link' => "ALTER TABLE videos ADD COLUMN external_link VARCHAR(255) AFTER video_url"
];

foreach ($columns_to_check as $column => $sql) {
    try {
        $pdo->query("SELECT $column FROM videos LIMIT 1");
    } catch (PDOException $e) {
        if ($e->getCode() == '42S22') { // Column missing
            $pdo->exec($sql);
        }
    }
}

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Video deleted successfully.";
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;
    $title = sanitize($_POST['title']);
    $description = $_POST['description'];
    $video_type = sanitize($_POST['video_type']);
    $video_url = sanitize($_POST['video_url']);
    $external_link = sanitize($_POST['external_link']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $is_sponsored = isset($_POST['is_sponsored']) ? 1 : 0;

    // Handle Thumbnail Upload
    $thumbnail = $_POST['current_thumbnail'] ?? '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
        $thumb_dir = '../uploads/thumbnails/';
        if (!is_dir($thumb_dir)) {
            mkdir($thumb_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $filename = 'thumb_' . time() . '.' . $ext;
        $target = $thumb_dir . $filename;
        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target)) {
            $thumbnail = 'uploads/thumbnails/' . $filename;
        }
    }

    // Handle Local Video Upload
    $local_video = $_POST['current_local_video'] ?? '';
    if ($video_type === 'local' && isset($_FILES['local_video_file']) && $_FILES['local_video_file']['error'] === 0) {
        $upload_dir = '../uploads/videos/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['local_video_file']['name'], PATHINFO_EXTENSION);
        $filename = 'vid_' . time() . '.' . $ext;
        $target = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['local_video_file']['tmp_name'], $target)) {
            $local_video = 'uploads/videos/' . $filename;
        }
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE videos SET title = ?, thumbnail = ?, description = ?, video_url = ?, local_video = ?, video_type = ?, external_link = ?, is_active = ?, is_sponsored = ? WHERE id = ?");
        $stmt->execute([$title, $thumbnail, $description, $video_url, $local_video, $video_type, $external_link, $is_active, $is_sponsored, $id]);
        $success = "Video updated successfully.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO videos (title, thumbnail, description, video_url, local_video, video_type, external_link, is_active, is_sponsored) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $thumbnail, $description, $video_url, $local_video, $video_type, $external_link, $is_active, $is_sponsored]);
        $success = "Video added successfully.";
    }
}

// Get Video for editing
$edit_video = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit_video = $stmt->fetch();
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
            <?php echo $edit_video ? 'Edit Video' : 'Add New Video'; ?>
        </h3>
        <form method="POST" enctype="multipart/form-data" style="margin-top: 1.5rem;">
            <?php if ($edit_video): ?>
                <input type="hidden" name="id" value="<?php echo $edit_video['id']; ?>">
                <input type="hidden" name="current_local_video" value="<?php echo $edit_video['local_video'] ?? ''; ?>">
                <input type="hidden" name="current_thumbnail" value="<?php echo $edit_video['thumbnail'] ?? ''; ?>">
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>Video Title</label>
                    <input type="text" name="title" class="form-control" required
                        value="<?php echo $edit_video['title'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Thumbnail Image (Used for Hero BG)</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    <?php if ($edit_video && !empty($edit_video['thumbnail'])): ?>
                        <img src="../<?php echo $edit_video['thumbnail']; ?>"
                            style="height: 40px; margin-top: 5px; border-radius: 4px;">
                    <?php endif; ?>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label>Video Source Type</label>
                    <select name="video_type" class="form-control" onchange="toggleVideoSource(this.value)">
                        <option value="youtube" <?php echo ($edit_video['video_type'] ?? '') === 'youtube' ? 'selected' : ''; ?>>YouTube Embed</option>
                        <option value="local" <?php echo ($edit_video['video_type'] ?? '') === 'local' ? 'selected' : ''; ?>>Upload from Device</option>
                    </select>
                </div>
            </div>

            <div id="youtube_source"
                style="display: <?php echo ($edit_video['video_type'] ?? 'youtube') === 'youtube' ? 'block' : 'none'; ?>;">
                <div class="form-group">
                    <label>YouTube Embed URL</label>
                    <input type="url" name="video_url" class="form-control"
                        placeholder="https://www.youtube.com/embed/..."
                        value="<?php echo $edit_video['video_url'] ?? ''; ?>">
                </div>
            </div>

            <div id="local_source"
                style="display: <?php echo ($edit_video['video_type'] ?? '') === 'local' ? 'block' : 'none'; ?>;">
                <div class="form-group">
                    <label>Upload Video File (MP4/WebM)</label>
                    <input type="file" name="local_video_file" class="form-control" accept="video/*">
                    <?php if ($edit_video && !empty($edit_video['local_video'])): ?>
                        <p style="font-size: 0.8rem; color: var(--accent); margin-top: 0.5rem;"><i
                                class="fa-solid fa-file-video"></i> Current:
                            <?php echo basename($edit_video['local_video']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label>External Platform Link (Optional - e.g. GitHub/Project Demo)</label>
                <input type="url" name="external_link" class="form-control" placeholder="https://github.com/..."
                    value="<?php echo $edit_video['external_link'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <textarea name="description" class="form-control"
                    rows="3"><?php echo $edit_video['description'] ?? ''; ?></textarea>
            </div>

            <div class="form-group" style="display: flex; gap: 2rem; align-items: center;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <input type="checkbox" name="is_active" id="is_active" <?php echo ($edit_video['is_active'] ?? 1) ? 'checked' : ''; ?>>
                    <label for="is_active" style="margin-bottom: 0;">Visible on Website</label>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <input type="checkbox" name="is_sponsored" id="is_sponsored" <?php echo ($edit_video['is_sponsored'] ?? 0) ? 'checked' : ''; ?>>
                    <label for="is_sponsored" style="margin-bottom: 0; color: var(--primary);">Mark as Sponsored</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $edit_video ? 'Update' : 'Add'; ?> Video
            </button>
            <?php if ($edit_video): ?>
                <a href="manage-videos.php" class="btn btn-outline" style="margin-left: 1rem;">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM videos ORDER BY created_at DESC");
                while ($v = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <?php echo $v['title']; ?>
                        </td>
                        <td><small>
                                <?php echo $v['video_url']; ?>
                            </small></td>
                        <td><span style="color: <?php echo $v['is_active'] ? 'var(--accent)' : '#ef4444'; ?>">
                                <?php echo $v['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span></td>
                        <td>
                            <?php if ($v['is_sponsored']): ?>
                                <span
                                    style="background: rgba(59, 130, 246, 0.1); color: var(--primary); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.7rem; font-weight: 700;">SPONSORED</span>
                            <?php else: ?>
                                <span style="opacity: 0.5; font-size: 0.7rem;">Regular</span>
                            <?php endif; ?>
                        </td>
                        <td class="action-btns">
                            <a href="?edit=<?php echo $v['id']; ?>" class="action-btn btn-edit"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?delete=<?php echo $v['id']; ?>" class="action-btn btn-delete"
                                onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('page-title').innerText = 'Manage Videos';
    document.getElementById('nav-videos')?.classList.add('active');

    function toggleVideoSource(type) {
        document.getElementById('youtube_source').style.display = type === 'youtube' ? 'block' : 'none';
        document.getElementById('local_source').style.display = type === 'local' ? 'block' : 'none';
    }
</script>

<?php include 'includes/footer.php'; ?>