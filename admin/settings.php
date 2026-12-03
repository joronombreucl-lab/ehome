<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-layout.php';
$s = get_settings();
render_admin_header('Website Content & Settings', 'settings');
?>
<form action="../actions/settings.php" method="post" enctype="multipart/form-data" class="styled-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="update_settings">

    <section class="admin-panel">
        <h2>Branding &amp; Homepage Banner</h2>
        <div class="form-row-2">
            <div class="form-group"><label>Website Name</label><input type="text" name="settings[site_name]" value="<?= e($s['site_name'] ?? '') ?>"></div>
            <div class="form-group"><label>Currency Symbol</label><input type="text" name="settings[currency_symbol]" value="<?= e($s['currency_symbol'] ?? '₱') ?>"></div>
        </div>
        <div class="form-group"><label>Announcement Bar Text</label><input type="text" name="settings[announcement_text]" value="<?= e($s['announcement_text'] ?? '') ?>"></div>
        <div class="form-group"><label>Hero Title</label><input type="text" name="settings[hero_title]" value="<?= e($s['hero_title'] ?? '') ?>"></div>
        <div class="form-group"><label>Hero Subtitle</label><textarea name="settings[hero_subtitle]" rows="2"><?= e($s['hero_subtitle'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Homepage Hero Banner Image (Optional)</label><input type="file" name="hero_image" accept=".jpg,.jpeg,.png,.webp"></div>
    </section>

    <section class="admin-panel">
        <h2>About Us Content</h2>
        <div class="form-group"><label>About Headline</label><input type="text" name="settings[about_headline]" value="<?= e($s['about_headline'] ?? '') ?>"></div>
        <div class="form-group"><label>Company Intro</label><textarea name="settings[about_intro]" rows="3"><?= e($s['about_intro'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Company Background</label><textarea name="settings[about_body]" rows="4"><?= e($s['about_body'] ?? '') ?></textarea></div>
        <div class="form-row-2">
            <div class="form-group"><label>Mission Statement</label><textarea name="settings[about_mission]" rows="3"><?= e($s['about_mission'] ?? '') ?></textarea></div>
            <div class="form-group"><label>Vision Statement</label><textarea name="settings[about_vision]" rows="3"><?= e($s['about_vision'] ?? '') ?></textarea></div>
        </div>
    </section>

    <section class="admin-panel">
        <h2>Verified Contact Details</h2>
        <div class="form-row-2">
            <div class="form-group"><label>Business Address</label><textarea name="settings[contact_address]" rows="2"><?= e($s['contact_address'] ?? '') ?></textarea></div>
            <div class="form-group"><label>Phone Numbers</label><textarea name="settings[contact_phone]" rows="2"><?= e($s['contact_phone'] ?? '') ?></textarea></div>
        </div>
        <div class="form-row-2">
            <div class="form-group"><label>Email Address</label><input type="email" name="settings[contact_email]" value="<?= e($s['contact_email'] ?? '') ?>"></div>
            <div class="form-group"><label>Business Hours</label><input type="text" name="settings[contact_hours]" value="<?= e($s['contact_hours'] ?? '') ?>"></div>
        </div>
        <div class="form-group"><label>Google Maps Embed URL (https://www.google.com/maps/embed?...)</label><input type="url" name="settings[contact_map_embed]" value="<?= e($s['contact_map_embed'] ?? '') ?>"></div>
        <button type="submit" class="btn btn-primary">Save All Settings</button>
    </section>
</form>

<section class="admin-panel">
    <h2>Change Admin Password</h2>
    <form action="../actions/settings.php" method="post" class="styled-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="change_password">
        <div class="form-row-3">
            <div class="form-group"><label>Current Password</label><input type="password" name="current_password" required></div>
            <div class="form-group"><label>New Password (min 8 chars)</label><input type="password" name="new_password" required minlength="8"></div>
            <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password" required minlength="8"></div>
        </div>
        <button type="submit" class="btn btn-outline">Update Password</button>
    </form>
</section>
<?php render_admin_footer(); ?>