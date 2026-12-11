<?php
declare(strict_types=1);
require_once __DIR__ . '/site.php';
function esc(string $text): string { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function site_head(array $site, string $page, string $title, string $description, array $schema): void {
    $form = safe_url((string) ($site['form_url'] ?? ''));
    $links = ['whatsapp' => 'WhatsApp', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok'];
    $socials = [];
    foreach ($links as $key => $label) {
        $url = safe_url((string) ($site['social_links'][$key] ?? ''));
        if ($url) $socials[] = ['label' => $label, 'url' => $url];
    }
    ?>
<!doctype html><html lang="si"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/svg+xml" href="assets/favicon.svg"><meta name="theme-color" content="#103d2b"><title><?= esc($title) ?></title><meta name="description" content="<?= esc($description) ?>"><meta name="robots" content="index,follow"><meta property="og:type" content="website"><meta property="og:title" content="<?= esc($title) ?>"><meta property="og:description" content="<?= esc($description) ?>"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&family=Noto+Sans+Sinhala:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"><link rel="stylesheet" href="assets/sinhala.css"><?php if ($page === 'about'): ?><link rel="stylesheet" href="assets/about.css"><?php endif; ?><script src="assets/site.js" defer></script><script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script></head><body class="public-site">
<?php if (trim((string) $site['top_message']) !== '' || $socials): ?><div class="top-strip"><div class="container top-inner"><?php if (trim((string) $site['top_message']) !== ''): ?><span class="top-message"><?= esc((string) $site['top_message']) ?></span><?php endif; ?><?php if ($socials): ?><nav class="social-links" aria-label="Social media"><?php foreach ($socials as $social): ?><a href="<?= esc($social['url']) ?>" target="_blank" rel="noopener noreferrer"><?= esc($social['label']) ?></a><?php endforeach; ?></nav><?php endif; ?></div></div><?php endif; ?>
<header class="site-header"><div class="container nav-wrap"><a class="brand" href="index.php"><span class="brand-mark">BS</span><span><?= esc((string) $site['teacher']) ?><small>ව්‍යාපාර අධ්‍යයනය</small></span></a><button class="menu-toggle" aria-label="මෙනුව විවෘත කරන්න" aria-expanded="false" aria-controls="nav-links">☰</button><nav class="nav-links" id="nav-links" aria-label="ප්‍රධාන මෙනුව"><a href="index.php" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>Home</a><a href="about.php" <?= $page === 'about' ? 'aria-current="page"' : '' ?>>අප ගැන</a><a href="classes.php" <?= $page === 'classes' ? 'aria-current="page"' : '' ?>>පන්ති හා කාලසටහන</a><a href="papers.php" <?= $page === 'papers' ? 'aria-current="page"' : '' ?>>BS Smart Challenge</a><a href="contact.php" <?= $page === 'contact' ? 'aria-current="page"' : '' ?>>සම්බන්ධ වන්න</a><a class="nav-cta" href="<?= esc($form ?: 'contact.php') ?>" <?= $form ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>පන්තියට එක්වන්න</a></nav></div></header>
<?php
}
function site_footer(array $site): void {
    $phone = preg_replace('/[^0-9+]/', '', (string) $site['class_phone']);
    $whatsapp = safe_url((string) ($site['social_links']['whatsapp'] ?? ''));
    $map = safe_url((string) ($site['map_url'] ?? ''));
    $socials = [];
    foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok'] as $key => $label) {
        $url = safe_url((string) ($site['social_links'][$key] ?? ''));
        if ($url) $socials[] = ['label' => $label, 'url' => $url];
    }
    ?>
<footer class="footer"><div class="container footer-callout"><div><span>BS WITH SASA · KIRIBATHGODA</span><h2>ඔබේ BS ගමන අදම අරඹන්න.</h2><p>පන්ති, වේලාවන් හෝ Smart Challenge ගැන විමසන්න.</p></div><a href="<?= esc($whatsapp ?: 'contact.php') ?>" <?= $whatsapp ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>WhatsApp මඟින් විමසන්න <span aria-hidden="true">↗</span></a></div><div class="container footer-main"><div class="footer-about"><a class="brand brand-footer" href="index.php"><span class="brand-mark">BS</span><span><?= esc((string) $site['teacher']) ?><small>ව්‍යාපාර අධ්‍යයනය</small></span></a><p>කිරිබත්ගොඩ උසස් පෙළ ව්‍යාපාර අධ්‍යයනය විශේෂ කණ්ඩායම් පන්ති. සරල පැහැදිලි කිරීම්, ප්‍රශ්න පත්‍ර සහ විශ්වාසයෙන් ඉදිරියට යන ඉගෙනුම.</p><div class="footer-socials"><?php if ($whatsapp): ?><a href="<?= esc($whatsapp) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a><?php endif; ?><?php foreach ($socials as $social): ?><a href="<?= esc($social['url']) ?>" target="_blank" rel="noopener noreferrer"><?= esc($social['label']) ?></a><?php endforeach; ?></div></div><div><h3>ගවේෂණය කරන්න</h3><nav class="footer-links" aria-label="Footer navigation"><a href="index.php">මුල් පිටුව</a><a href="about.php">අප ගැන</a><a href="classes.php">පන්ති හා කාලසටහන</a><a href="papers.php">BS Smart Challenge</a><a href="contact.php">සම්බන්ධ වන්න</a></nav></div><div><h3>ඉගෙනුම</h3><div class="footer-links"><a href="classes.php">2027 A/L · BS</a><a href="classes.php">2028 A/L · BS</a><a href="classes.php">2029 A/L · BS</a><a href="papers.php">පුහුණු ප්‍රශ්න පත්‍ර</a></div></div><div><h3>අපව හමුවන්න</h3><a class="footer-phone" href="tel:<?= esc($phone) ?>"><?= esc((string) $site['class_phone']) ?></a><p class="footer-address">Maxicon Old Institute<br><?= esc((string) $site['institute_address']) ?></p><?php if ($map): ?><a class="footer-map" href="<?= esc($map) ?>" target="_blank" rel="noopener noreferrer">Google Maps මඟ පෙන්වීම ↗</a><?php endif; ?></div></div><div class="container footer-bottom"><span>© <?= date('Y') ?> <?= esc((string) $site['teacher']) ?>. සියලු හිමිකම් ඇවිරිණි.</span><span>BS With Sasa · කිරිබත්ගොඩ</span><a href="admin.php">පරිපාලක</a></div></footer>
<?php if (!empty($site['snow_enabled'])): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Snowstorm/20131208/snowstorm-min.js"></script>
<script>if (window.snowStorm) { snowStorm.excludeMobile = false; snowStorm.flakesMax = 60; snowStorm.flakesMaxActive = 30; snowStorm.animationInterval = 45; snowStorm.snowStick = false; snowStorm.followMouse = false; snowStorm.usePositionFixed = true; snowStorm.className = 'site-snowflake'; if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) snowStorm.stop(); }</script>
<?php endif; ?>
</body></html>
<?php
}
