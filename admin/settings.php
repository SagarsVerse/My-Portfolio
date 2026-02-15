<?php
require_once 'includes/header.php';

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'submit' && $key !== 'resume_file') {
            set_setting($key, $value);
        }
    }

    // Handle Resume Upload
    // Handle Resume Upload
    if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] === 0) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $file_name = "Resume_Sagar_Damor_" . time() . ".pdf";
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['resume_file']['tmp_name'], $target_file)) {
            set_setting('resume_path', "uploads/" . $file_name);
        }
    }

    // Handle Hero Background Image
    if (isset($_FILES['hero_bg_image']) && $_FILES['hero_bg_image']['error'] === 0) {
        $target_dir = "../uploads/hero/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['hero_bg_image']['name'], PATHINFO_EXTENSION);
        $file_name = "hero_bg_img_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['hero_bg_image']['tmp_name'], $target_dir . $file_name)) {
            set_setting('hero_bg_image', "uploads/hero/" . $file_name);
        }
    }

    // Handle Hero Background Video
    if (isset($_FILES['hero_bg_video']) && $_FILES['hero_bg_video']['error'] === 0) {
        $target_dir = "../uploads/hero/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['hero_bg_video']['name'], PATHINFO_EXTENSION);
        $file_name = "hero_bg_vid_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['hero_bg_video']['tmp_name'], $target_dir . $file_name)) {
            set_setting('hero_bg_video', "uploads/hero/" . $file_name);
        }
    }

    // Handle Hero Video Poster
    if (isset($_FILES['hero_bg_poster']) && $_FILES['hero_bg_poster']['error'] === 0) {
        $target_dir = "../uploads/hero/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['hero_bg_poster']['name'], PATHINFO_EXTENSION);
        $file_name = "hero_bg_poster_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['hero_bg_poster']['tmp_name'], $target_dir . $file_name)) {
            set_setting('hero_bg_poster', "uploads/hero/" . $file_name);
        }
    }

    // Handle Contact Background Image
    if (isset($_FILES['contact_bg_image']) && $_FILES['contact_bg_image']['error'] === 0) {
        $target_dir = "../uploads/contact/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['contact_bg_image']['name'], PATHINFO_EXTENSION);
        $file_name = "contact_bg_img_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['contact_bg_image']['tmp_name'], $target_dir . $file_name)) {
            set_setting('contact_bg_image', "uploads/contact/" . $file_name);
        }
    }

    // Handle Contact Background Video
    if (isset($_FILES['contact_bg_video']) && $_FILES['contact_bg_video']['error'] === 0) {
        $target_dir = "../uploads/contact/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['contact_bg_video']['name'], PATHINFO_EXTENSION);
        $file_name = "contact_bg_vid_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['contact_bg_video']['tmp_name'], $target_dir . $file_name)) {
            set_setting('contact_bg_video', "uploads/contact/" . $file_name);
        }
    }

    // Handle Contact Video Poster
    if (isset($_FILES['contact_bg_poster']) && $_FILES['contact_bg_poster']['error'] === 0) {
        $target_dir = "../uploads/contact/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['contact_bg_poster']['name'], PATHINFO_EXTENSION);
        $file_name = "contact_bg_poster_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['contact_bg_poster']['tmp_name'], $target_dir . $file_name)) {
            set_setting('contact_bg_poster', "uploads/contact/" . $file_name);
        }
    }

    // Handle About Background Image
    if (isset($_FILES['about_bg_image']) && $_FILES['about_bg_image']['error'] === 0) {
        $target_dir = "../uploads/about/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['about_bg_image']['name'], PATHINFO_EXTENSION);
        $file_name = "about_bg_img_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['about_bg_image']['tmp_name'], $target_dir . $file_name)) {
            set_setting('about_bg_image', "uploads/about/" . $file_name);
        }
    }

    // Handle About Background Video
    if (isset($_FILES['about_bg_video']) && $_FILES['about_bg_video']['error'] === 0) {
        $target_dir = "../uploads/about/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['about_bg_video']['name'], PATHINFO_EXTENSION);
        $file_name = "about_bg_vid_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['about_bg_video']['tmp_name'], $target_dir . $file_name)) {
            set_setting('about_bg_video', "uploads/about/" . $file_name);
        }
    }

    // Handle About Video Poster
    if (isset($_FILES['about_bg_poster']) && $_FILES['about_bg_poster']['error'] === 0) {
        $target_dir = "../uploads/about/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['about_bg_poster']['name'], PATHINFO_EXTENSION);
        $file_name = "about_bg_poster_" . time() . ".$ext";
        if (move_uploaded_file($_FILES['about_bg_poster']['tmp_name'], $target_dir . $file_name)) {
            set_setting('about_bg_poster', "uploads/about/" . $file_name);
        }
    }

    $success = "Settings updated successfully.";
}

// Fetch all settings
$stmt = $pdo->query("SELECT * FROM settings");
$current_settings = [];
while ($row = $stmt->fetch()) {
    $current_settings[$row['config_key']] = $row['config_value'];
}
?>

<div style="max-width: 800px;">
    <?php if ($success): ?>
        <div class="success-msg" style="margin-bottom: 2rem;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="card"
            style="margin-bottom: 2rem; border-color: <?php echo (($current_settings['maintenance_mode'] ?? 'off') === 'on') ? '#ef4444' : 'var(--border)'; ?>;">
            <h3>Site Status & Visibility</h3>
            <div style="margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Maintenance Mode</label>
                    <select name="maintenance_mode" class="form-control" style="background: rgba(255,255,255,0.05);">
                        <option value="off" <?php echo (($current_settings['maintenance_mode'] ?? 'off') === 'off') ? 'selected' : ''; ?>>OFF - Site is Live</option>
                        <option value="on" <?php echo (($current_settings['maintenance_mode'] ?? 'off') === 'on') ? 'selected' : ''; ?>>ON - Under Maintenance</option>
                    </select>
                    <small style="color: var(--text-dim); margin-top: 0.5rem; display: block;">
                        When active, visitors will see a maintenance page. Admins can still access the dashboard.
                    </small>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <h3>Hero Background Media</h3>
            <div style="margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Background Type</label>
                    <select name="hero_bg_type" class="form-control" onchange="toggleHeroBgFields(this.value)"
                        style="background: rgba(255,255,255,0.05);">
                        <option value="none" <?php echo (($current_settings['hero_bg_type'] ?? 'none') === 'none') ? 'selected' : ''; ?>>None / Dynamic Slider</option>
                        <option value="image" <?php echo (($current_settings['hero_bg_type'] ?? 'none') === 'image') ? 'selected' : ''; ?>>Static Image</option>
                        <option value="video" <?php echo (($current_settings['hero_bg_type'] ?? 'none') === 'video') ? 'selected' : ''; ?>>Cinematic Video</option>
                    </select>
                </div>

                <div id="hero_image_field"
                    style="display: <?php echo (($current_settings['hero_bg_type'] ?? 'none') === 'image') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Hero Background Image</label>
                        <input type="file" name="hero_bg_image" class="form-control" accept="image/*">
                        <?php if (!empty($current_settings['hero_bg_image'])): ?>
                            <small style="color: var(--accent);">Current:
                                <?php echo $current_settings['hero_bg_image']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="hero_video_fields"
                    style="display: <?php echo (($current_settings['hero_bg_type'] ?? 'none') === 'video') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Hero Background Video (MP4/WebM)</label>
                        <input type="file" name="hero_bg_video" class="form-control" accept="video/*">
                        <?php if (!empty($current_settings['hero_bg_video'])): ?>
                            <small style="color: var(--accent);">Current:
                                <?php echo $current_settings['hero_bg_video']; ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Video Poster Image (Fallback)</label>
                        <input type="file" name="hero_bg_poster" class="form-control" accept="image/*">
                        <?php if (!empty($current_settings['hero_bg_poster'])): ?>
                            <small style="color: var(--accent);">Current:
                                <?php echo $current_settings['hero_bg_poster']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <div class="card" style="margin-bottom: 2rem;">
            <h3>Contact Background Media</h3>
            <div style="margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Background Type</label>
                    <select name="contact_bg_type" class="form-control" onchange="toggleContactBgFields(this.value)" style="background: rgba(255,255,255,0.05);">
                        <option value="none" <?php echo (($current_settings['contact_bg_type'] ?? 'none') === 'none') ? 'selected' : ''; ?>>None / Default</option>
                        <option value="image" <?php echo (($current_settings['contact_bg_type'] ?? 'none') === 'image') ? 'selected' : ''; ?>>Static Image</option>
                        <option value="video" <?php echo (($current_settings['contact_bg_type'] ?? 'none') === 'video') ? 'selected' : ''; ?>>Cinematic Video</option>
                    </select>
                </div>

                <div id="contact_image_field" style="display: <?php echo (($current_settings['contact_bg_type'] ?? 'none') === 'image') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Contact Background Image</label>
                        <input type="file" name="contact_bg_image" class="form-control" accept="image/*">
                        <?php if (!empty($current_settings['contact_bg_image'])): ?>
                            <small style="color: var(--accent);">Current: <?php echo $current_settings['contact_bg_image']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="contact_video_fields" style="display: <?php echo (($current_settings['contact_bg_type'] ?? 'none') === 'video') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Contact Background Video (MP4/WebM)</label>
                        <input type="file" name="contact_bg_video" class="form-control" accept="video/*">
                        <?php if (!empty($current_settings['contact_bg_video'])): ?>
                            <small style="color: var(--accent);">Current: <?php echo $current_settings['contact_bg_video']; ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Video Poster Image (Fallback)</label>
                        <input type="file" name="contact_bg_poster" class="form-control" accept="image/*">
                        <?php if (!empty($current_settings['contact_bg_poster'])): ?>
                            <small style="color: var(--accent);">Current: <?php echo $current_settings['contact_bg_poster']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <h3>About Background Media</h3>
            <div style="margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Background Type</label>
                    <select name="about_bg_type" class="form-control" onchange="toggleAboutBgFields(this.value)" style="background: rgba(255,255,255,0.05);">
                        <option value="none" <?php echo (($current_settings['about_bg_type'] ?? 'none') === 'none') ? 'selected' : ''; ?>>None / Default</option>
                        <option value="image" <?php echo (($current_settings['about_bg_type'] ?? 'none') === 'image') ? 'selected' : ''; ?>>Static Image</option>
                        <option value="video" <?php echo (($current_settings['about_bg_type'] ?? 'none') === 'video') ? 'selected' : ''; ?>>Cinematic Video</option>
                    </select>
                </div>

                <div id="about_image_field" style="display: <?php echo (($current_settings['about_bg_type'] ?? 'none') === 'image') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>About Background Image</label>
                        <input type="file" name="about_bg_image" class="form-control" accept="image/*">
                        <?php if (!empty($current_settings['about_bg_image'])): ?>
                            <small style="color: var(--accent);">Current: <?php echo $current_settings['about_bg_image']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="about_video_fields" style="display: <?php echo (($current_settings['about_bg_type'] ?? 'none') === 'video') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>About Background Video (MP4/WebM)</label>
                        <input type="file" name="about_bg_video" class="form-control" accept="video/*">
                        <?php if (!empty($current_settings['about_bg_video'])): ?>
                            <small style="color: var(--accent);">Current: <?php echo $current_settings['about_bg_video']; ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Video Poster Image (Fallback)</label>
                        <input type="file" name="about_bg_poster" class="form-control" accept="image/*">
                        <?php if (!empty($current_settings['about_bg_poster'])): ?>
                            <small style="color: var(--accent);">Current: <?php echo $current_settings['about_bg_poster']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <h3>Identity & Hero Content</h3>
            <div style="margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Display Name</label>
                    <input type="text" name="display_name" class="form-control"
                        value="<?php echo $current_settings['display_name'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Professional Role</label>
                    <input type="text" name="role" class="form-control"
                        value="<?php echo $current_settings['role'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Hero Tagline</label>
                    <textarea name="tagline" class="form-control"
                        rows="2"><?php echo $current_settings['tagline'] ?? ''; ?></textarea>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <h3>About Me Content</h3>
            <div class="form-group" style="margin-top: 1.5rem;">
                <label>About Me (Bio)</label>
                <textarea name="about_me" class="form-control"
                    rows="6"><?php echo $current_settings['about_me'] ?? ''; ?></textarea>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <h3>Resume & Documents</h3>
            <div class="form-group" style="margin-top: 1.5rem;">
                <label>Update Resume (PDF)</label>
                <input type="file" name="resume_file" class="form-control" accept=".pdf">
                <?php if (!empty($current_settings['resume_path'])): ?>
                    <small style="color: var(--accent);">Current:
                        <?php echo $current_settings['resume_path']; ?>
                    </small>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Save All Settings</button>
    </form>
</div>

<script>
    function toggleHeroBgFields(type) {
        document.getElementById('hero_image_field').style.display = type === 'image' ? 'block' : 'none';
        document.getElementById('hero_video_fields').style.display = type === 'video' ? 'block' : 'none';
    }
    function toggleContactBgFields(type) {
        document.getElementById('contact_image_field').style.display = type === 'image' ? 'block' : 'none';
        document.getElementById('contact_video_fields').style.display = type === 'video' ? 'block' : 'none';
    }
    function toggleAboutBgFields(type) {
        document.getElementById('about_image_field').style.display = type === 'image' ? 'block' : 'none';
        document.getElementById('about_video_fields').style.display = type === 'video' ? 'block' : 'none';
    }
</script>

<?php include 'includes/footer.php'; ?>