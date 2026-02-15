<?php
include 'includes/header.php';

$msg_sent = false;
$msg_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $msg_sent = true;
        } else {
            $msg_error = "Failed to send message. Please try again.";
        }
    } else {
        $msg_error = "Please fill in all required fields.";
    }
}
?>

<!-- Premium Header -->
<section class="page-header"
    style="padding-top: 160px; padding-bottom: 6rem; position: relative; overflow: hidden; background: #050508;">
    <div id="contact-bg-container" class="hero-slider" style="z-index: 0;">
        <?php
        $c_bg_type = get_setting('contact_bg_type') ?: 'none';
        if ($c_bg_type === 'image' && get_setting('contact_bg_image')): ?>
            <div class="hero-slide active"
                style="background-image: url('<?php echo get_setting('contact_bg_image'); ?>'); transform: scale(1.05); filter: brightness(0.7) blur(2px);">
            </div>
        <?php elseif ($c_bg_type === 'video' && get_setting('contact_bg_video')): ?>
            <video autoplay muted loop playsinline poster="<?php echo get_setting('contact_bg_poster'); ?>"
                class="hero-video-bg" style="filter: brightness(0.6);">
                <source src="<?php echo get_setting('contact_bg_video'); ?>" type="video/mp4">
            </video>
        <?php else: ?>
            <div class="hero-glow" style="position: absolute; top: -20%; right: -10%; opacity: 0.15; z-index: 1;"></div>
        <?php endif; ?>
    </div>

    <!-- Cinematic Overlay Layers -->
    <div class="hero-overlay"
        style="z-index: 1; background: radial-gradient(circle at 30% 50%, rgba(10, 10, 15, 0.4) 0%, rgba(5, 5, 8, 0.95) 100%);">
    </div>
    <div
        style="position: absolute; bottom: 0; left: 0; width: 100%; height: 150px; background: linear-gradient(to top, #050508, transparent); z-index: 2;">
    </div>

    <div class="container" style="position: relative; z-index: 3;">
        <div class="fade-in" style="max-width: 850px;">
            <div
                style="display: inline-flex; align-items: center; gap: 0.8rem; background: rgba(59, 130, 246, 0.15); backdrop-filter: blur(10px); padding: 0.6rem 1.4rem; border-radius: 100px; color: var(--primary-bright); font-size: 0.8rem; font-weight: 800; margin-bottom: 2.5rem; border: 1px solid rgba(59, 130, 246, 0.3); text-transform: uppercase; letter-spacing: 0.15em;">
                <i class="fa-solid fa-satellite-dish" style="font-size: 0.9rem;"></i>
                <span>Establish Connection</span>
            </div>
            <h1 class="gradient-text"
                style="font-size: 5rem; line-height: 1.05; margin-bottom: 1.5rem; text-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                Let's Build the <br><span style="color: white;">Next Project</span></h1>
            <p
                style="color: rgba(255, 255, 255, 0.8); font-size: 1.35rem; line-height: 1.6; max-width: 650px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                Have a visionary project or an experimental idea? I'm currently open for collaborations and high-impact
                engineering opportunities.</p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">

            <!-- Contact Info Column -->
            <div class="contact-info-column fade-in">
                <div class="contact-label-card">
                    <div class="contact-icon-box">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Direct Email</h4>
                        <p><?php echo get_setting('email'); ?></p>
                    </div>
                </div>

                <div class="contact-label-card" style="transition-delay: 0.1s;">
                    <div class="contact-icon-box"
                        style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); box-shadow: 0 10px 20px rgba(139, 92, 246, 0.2);">
                        <i class="fa-solid fa-location-arrow"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Global Location</h4>
                        <p>Gujarat, India (Remote & Hybrid)</p>
                    </div>
                </div>

                <div style="margin-top: 2rem;">
                    <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; opacity: 0.8;">Sync with Socials</h3>
                    <div style="display: flex; gap: 1rem;">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM social_links");
                        while ($link = $stmt->fetch()):
                            ?>
                            <a href="<?php echo $link['url']; ?>" target="_blank" class="contact-label-card"
                                style="padding: 1.25rem; width: auto; min-width: 60px; justify-content: center; backdrop-filter: none;">
                                <i class="<?php echo $link['icon_class']; ?>"
                                    style="font-size: 1.2rem; color: var(--primary);"></i>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form Column -->
            <div class="glass-form-container fade-in" style="transition-delay: 0.2s;">
                <?php if ($msg_sent): ?>
                    <div style="text-align: center; padding: 4rem 0;" class="fade-in">
                        <div
                            style="width: 100px; height: 100px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; border: 2px solid var(--accent);">
                            <i class="fa-solid fa-check" style="font-size: 3rem; color: var(--accent);"></i>
                        </div>
                        <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Protocol Complete</h2>
                        <p style="color: var(--text-dim); font-size: 1.1rem; margin-bottom: 2.5rem;">Transmission received.
                            I'll parse your message and respond shortly.</p>
                        <a href="contact.php" class="btn btn-outline">Send Another Transmission</a>
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <?php if ($msg_error): ?>
                            <div
                                style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 10px; padding: 1rem; color: #ef4444; margin-bottom: 2rem; font-size: 0.9rem;">
                                <i class="fa-solid fa-circle-exclamation" style="margin-right: 0.5rem;"></i>
                                <?php echo $msg_error; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="premium-input-group">
                                <label>Codename / Name</label>
                                <input type="text" name="name" class="premium-input" placeholder="e.g. Satoshi Nakamoto"
                                    required>
                            </div>
                            <div class="premium-input-group">
                                <label>Secure Email</label>
                                <input type="email" name="email" class="premium-input" placeholder="e.g. hello@domain.com"
                                    required>
                            </div>
                        </div>

                        <div class="premium-input-group">
                            <label>Mission Subject</label>
                            <input type="text" name="subject" class="premium-input"
                                placeholder="The topic of our discussion">
                        </div>

                        <div class="premium-input-group">
                            <label>The Message Packet</label>
                            <textarea name="message" class="premium-input" rows="6"
                                placeholder="Describe your vision or inquiry in detail..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary"
                            style="width: 100%; height: 60px; justify-content: center; font-size: 1.1rem; border-radius: 15px; box-shadow: 0 20px 40px rgba(59, 130, 246, 0.2);">
                            Execute Send <i class="fa-solid fa-bolt" style="margin-left: 0.8rem; font-size: 0.9rem;"></i>
                        </button>
                    </form>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>