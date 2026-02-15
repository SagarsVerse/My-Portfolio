<?php include 'includes/header.php'; ?>

<!-- Cinematic About Header -->
<section class="page-header"
    style="padding-top: 160px; padding-bottom: 8rem; position: relative; overflow: hidden; background: #050508;">
    <div id="about-bg-container" class="hero-slider" style="z-index: 0;">
        <?php
        $a_bg_type = get_setting('about_bg_type') ?: 'none';
        if ($a_bg_type === 'image' && get_setting('about_bg_image')): ?>
            <div class="hero-slide active"
                style="background-image: url('<?php echo get_setting('about_bg_image'); ?>'); transform: scale(1.05); filter: brightness(0.6) blur(3px);">
            </div>
        <?php elseif ($a_bg_type === 'video' && get_setting('about_bg_video')): ?>
            <video autoplay muted loop playsinline poster="<?php echo get_setting('about_bg_poster'); ?>"
                class="hero-video-bg" style="filter: brightness(0.5);">
                <source src="<?php echo get_setting('about_bg_video'); ?>" type="video/mp4">
            </video>
        <?php else: ?>
            <div class="hero-glow" style="position: absolute; top: -20%; right: -10%; opacity: 0.2; z-index: 1;"></div>
        <?php endif; ?>
    </div>

    <!-- Cinematic Overlay Layers -->
    <div class="hero-overlay"
        style="z-index: 1; background: radial-gradient(circle at 30% 50%, rgba(10, 10, 15, 0.3) 0%, rgba(5, 5, 8, 0.95) 100%);">
    </div>
    <div
        style="position: absolute; bottom: 0; left: 0; width: 100%; height: 200px; background: linear-gradient(to top, #050508, transparent); z-index: 2;">
    </div>

    <div class="container" style="position: relative; z-index: 3;">
        <div class="fade-in" style="max-width: 850px;">
            <div
                style="display: inline-flex; align-items: center; gap: 0.8rem; background: rgba(59, 130, 246, 0.15); backdrop-filter: blur(10px); padding: 0.6rem 1.4rem; border-radius: 100px; color: var(--primary-bright); font-size: 0.8rem; font-weight: 800; margin-bottom: 2.5rem; border: 1px solid rgba(59, 130, 246, 0.3); text-transform: uppercase; letter-spacing: 0.15em;">
                <i class="fa-solid fa-user-gear" style="font-size: 0.9rem;"></i>
                <span>Engineer Persona</span>
            </div>
            <h1 class="gradient-text"
                style="font-size: 5.5rem; line-height: 1; margin-bottom: 1.5rem; text-shadow: 0 10px 40px rgba(0,0,0,0.6);">
                Decoding the <br><span style="color: white;">Journey</span></h1>
            <p
                style="color: rgba(255, 255, 255, 0.85); font-size: 1.4rem; line-height: 1.6; max-width: 650px; text-shadow: 0 2px 15px rgba(0,0,0,0.4);">
                A chronicle of technical evolution, creative problem solving, and the relentless pursuit of engineering
                excellence.</p>
        </div>
    </div>
</section>

<section class="about-content" style="padding-bottom: 8rem; margin-top: -4rem; position: relative; z-index: 5;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 5rem; align-items: start;">

            <div class="bio-column fade-in">
                <!-- Premium Bio Card -->
                <div class="glass-form-container"
                    style="padding: 4rem; margin-bottom: 5rem; border-radius: 40px; background: rgba(255,255,255,0.01);">
                    <div
                        style="font-size: 1.25rem; color: rgba(255,255,255,0.8); line-height: 1.8; letter-spacing: 0.01em;">
                        <?php echo nl2br(get_setting('about_me')); ?>
                    </div>
                </div>

                <!-- Timeline Section -->
                <div style="margin-top: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 4rem;">
                        <h2 style="font-size: 3rem; margin: 0;">Timeline</h2>
                        <div
                            style="flex: 1; height: 1px; background: linear-gradient(to right, var(--primary), transparent);">
                        </div>
                    </div>

                    <div class="timeline" style="position: relative; padding-left: 20px;">
                        <div
                            style="position: absolute; left: 0; top: 0; bottom: 0; width: 2px; background: linear-gradient(to bottom, var(--primary) 0%, rgba(59, 130, 246, 0.1) 100%);">
                        </div>

                        <?php
                        $stmt = $pdo->query("SELECT * FROM timeline_updates ORDER BY event_date DESC");
                        while ($event = $stmt->fetch()):
                            ?>
                            <div class="timeline-item"
                                style="position: relative; padding-left: 3rem; padding-bottom: 5rem;">
                                <!-- Timeline Orb -->
                                <div
                                    style="position: absolute; left: -9px; top: 5px; width: 20px; height: 20px; background: #050508; border: 3px solid var(--primary); border-radius: 50%; box-shadow: 0 0 15px rgba(59, 130, 246, 0.4); z-index: 2;">
                                </div>

                                <div class="timeline-card card"
                                    style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 2.5rem; border-radius: 25px; transition: all 0.4s ease; transform: translateZ(0);">
                                    <div
                                        style="font-size: 0.85rem; color: var(--primary); font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fa-regular fa-calendar-check"></i>
                                        <?php echo date('M Y', strtotime($event['event_date'])); ?>
                                    </div>
                                    <h3 style="font-size: 1.75rem; color: white; margin-bottom: 1rem;">
                                        <?php echo $event['title']; ?></h3>
                                    <div style="color: rgba(255,255,255,0.6); font-size: 1.1rem; line-height: 1.7;">
                                        <?php echo $event['content']; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="sidebar fade-in" style="position: sticky; top: 120px; transition-delay: 0.2s;">
                <div class="glass-form-container" style="padding: 3rem; border-radius: 30px;">
                    <div style="text-align: center; margin-bottom: 2.5rem;">
                        <div
                            style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 15px 30px rgba(59, 130, 246, 0.3);">
                            <i class="fa-solid fa-address-card" style="font-size: 2.5rem; color: white;"></i>
                        </div>
                        <h3 style="font-size: 1.5rem;">Vitals & Assets</h3>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 3rem;">
                        <div
                            style="display: flex; align-items: center; gap: 1.2rem; background: rgba(255,255,255,0.03); padding: 1.25rem; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
                            <i class="fa-solid fa-envelope" style="color: var(--primary); font-size: 1.2rem;"></i>
                            <div style="font-size: 1rem; color: rgba(255,255,255,0.7);">
                                <?php echo get_setting('email'); ?></div>
                        </div>
                        <div
                            style="display: flex; align-items: center; gap: 1.2rem; background: rgba(255,255,255,0.03); padding: 1.25rem; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary); font-size: 1.2rem;"></i>
                            <div style="font-size: 1rem; color: rgba(255,255,255,0.7);">Gujarat, India</div>
                        </div>
                    </div>

                    <a href="<?php echo get_setting('resume_path'); ?>" target="_blank" class="btn btn-primary"
                        style="width: 100%; height: 65px; justify-content: center; font-size: 1.1rem; border-radius: 15px; box-shadow: 0 15px 30px rgba(59, 130, 246, 0.2);">
                        Obtain CV <i class="fa-solid fa-file-arrow-down" style="margin-left: 0.8rem;"></i>
                    </a>

                    <div style="margin-top: 3rem;">
                        <h4
                            style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.4); margin-bottom: 1.5rem; text-align: center;">
                            Social Encryption</h4>
                        <div style="display: flex; justify-content: center; gap: 1rem;">
                            <?php
                            $stmt = $pdo->query("SELECT * FROM social_links");
                            while ($link = $stmt->fetch()):
                                ?>
                                <a href="<?php echo $link['url']; ?>" target="_blank"
                                    style="width: 50px; height: 50px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.2rem; transition: all 0.3s ease;">
                                    <i class="<?php echo $link['icon_class']; ?>"></i>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>