<?php
declare(strict_types=1);
header('X-Robots-Tag: noindex, nofollow');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
define('ADMIN_PAGE', true);
require __DIR__ . '/site.php';
const PASSWORD_FILE = __DIR__ . '/data/admin-password.txt';
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function cut_text(mixed $value, int $max): string { return mb_substr(trim((string) $value), 0, $max); }
function admin_redirect(string $section, string $message = 'saved'): never { header('Location: admin.php?section=' . rawurlencode($section) . '&status=' . rawurlencode($message)); exit; }
$sections = ['dashboard' => 'දළ විශ්ලේෂණය', 'content' => 'පිටු අන්තර්ගතය', 'about' => 'අප ගැන', 'classes' => 'පන්ති හා කාලසටහන', 'papers' => 'BS Smart Challenge', 'promotions' => 'ප්‍රවර්ධන රූප', 'highlights' => 'විශේෂතා', 'links' => 'සබැඳි හා සමාජ මාධ්‍ය', 'contact' => 'සම්බන්ධතා', 'account' => 'ගිණුම'];
$section = (string) ($_GET['section'] ?? 'dashboard');
if (!isset($sections[$section])) $section = 'dashboard';
$site = load_site(); $error = ''; $setup = !is_file(PASSWORD_FILE);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals((string) $_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid request.'); }
    $action = (string) ($_POST['action'] ?? '');
    if ($setup && $action === 'setup') {
        $password = (string) ($_POST['password'] ?? '');
        if (strlen($password) < 10) $error = 'අවම වශයෙන් අක්ෂර 10ක මුරපදයක් යොදන්න.';
        else {
            if (!is_dir(__DIR__ . '/data')) mkdir(__DIR__ . '/data', 0750, true);
            if (file_put_contents(PASSWORD_FILE, password_hash($password, PASSWORD_DEFAULT), LOCK_EX) === false) $error = 'මුරපදය සුරැකීමට නොහැකි විය.';
            else { session_regenerate_id(true); $_SESSION['admin'] = true; admin_redirect('dashboard', 'welcome'); }
        }
    } elseif (!$setup && $action === 'login') {
        $hash = trim((string) file_get_contents(PASSWORD_FILE));
        if (password_verify((string) ($_POST['password'] ?? ''), $hash)) { session_regenerate_id(true); $_SESSION['admin'] = true; admin_redirect('dashboard', 'welcome'); }
        else $error = 'මුරපදය වැරදියි.';
    } elseif (!empty($_SESSION['admin']) && $action === 'logout') {
        $_SESSION = []; session_destroy(); header('Location: admin.php'); exit;
    } elseif (!empty($_SESSION['admin'])) {
        $target = (string) ($_POST['section'] ?? $section);
        if (!isset($sections[$target])) $target = 'dashboard';
        if ($action === 'save_content') {
            $site['teacher'] = cut_text($_POST['teacher'] ?? '', 80);
            $site['tagline'] = cut_text($_POST['tagline'] ?? '', 400);
            $site['about'] = cut_text($_POST['about'] ?? '', 1200);
            $site['top_message'] = cut_text($_POST['top_message'] ?? '', 180);
            $site['snow_enabled'] = !empty($_POST['snow_enabled']);
            foreach (array_keys(defaults()['content']) as $key) $site['content'][$key] = cut_text($_POST['content'][$key] ?? '', 300);
            if ($site['teacher'] === '') $error = 'ගුරුවරයාගේ නම ඇතුළත් කරන්න.';
        } elseif ($action === 'save_about') {
            $site['about_page']['title'] = cut_text($_POST['about_title'] ?? '', 120);
            $site['about_page']['lead'] = cut_text($_POST['about_lead'] ?? '', 800);
            $site['about_page']['story'] = cut_text($_POST['about_story'] ?? '', 3000);
            $site['about_page']['teaching'] = cut_text($_POST['about_teaching'] ?? '', 3000);
            if ($site['about_page']['title'] === '') $error = 'අප ගැන පිටුවේ මාතෘකාව ඇතුළත් කරන්න.';
        } elseif ($action === 'save_classes') {
            $rows = [];
            foreach ((array) ($_POST['class_name'] ?? []) as $i => $name) {
                $name = cut_text($name, 80);
                if ($name === '') continue;
                $rows[] = ['year' => cut_text($_POST['class_year'][$i] ?? '', 20), 'name' => $name, 'schedule' => cut_text($_POST['class_schedule'][$i] ?? '', 120), 'detail' => cut_text($_POST['class_detail'][$i] ?? '', 250)];
                if (count($rows) >= 30) break;
            }
            $site['class_groups'] = $rows;
        } elseif ($action === 'save_papers') {
            $site['papers_title'] = cut_text($_POST['papers_title'] ?? '', 100);
            $site['papers_intro'] = cut_text($_POST['papers_intro'] ?? '', 400);
            if ($site['papers_title'] === '') $error = 'Paper පිටුවේ මාතෘකාව ඇතුළත් කරන්න.';
            $rows = [];
            foreach ((array) ($_POST['paper_title'] ?? []) as $i => $title) {
                $title = cut_text($title, 100);
                $url = trim((string) ($_POST['paper_url'][$i] ?? ''));
                if ($title === '' && $url === '') continue;
                if ($title === '' || !safe_url($url)) { $error = 'සෑම paper එකකටම නමක් සහ නිවැරදි URL එකක් ඇතුළත් කරන්න.'; break; }
                $paperId = (string) ($_POST['paper_id'][$i] ?? '');
                if (!preg_match('/^[a-f0-9]{16,32}$/', $paperId)) $paperId = bin2hex(random_bytes(16));
                $rows[] = ['id' => $paperId, 'year' => cut_text($_POST['paper_year'][$i] ?? '', 20), 'title' => $title, 'description' => cut_text($_POST['paper_description'][$i] ?? '', 250), 'url' => $url];
                if (count($rows) >= 30) break;
            }
            if ($error === '') $site['papers'] = $rows;
        } elseif ($action === 'save_highlights') {
            $rows = [];
            foreach ((array) ($_POST['highlight_title'] ?? []) as $i => $title) {
                $title = cut_text($title, 100);
                if ($title === '') continue;
                $rows[] = ['title' => $title, 'description' => cut_text($_POST['highlight_description'][$i] ?? '', 300)];
                if (count($rows) >= 12) break;
            }
            $site['slides'] = $rows;
        } elseif ($action === 'save_links') {
            $form = trim((string) ($_POST['form_url'] ?? ''));
            if ($form !== '' && !safe_url($form)) $error = 'නිවැරදි Google Form URL එකක් යොදන්න.';
            $site['form_url'] = $form;
            foreach (['whatsapp', 'facebook', 'instagram', 'tiktok'] as $network) {
                $url = trim((string) ($_POST['social_links'][$network] ?? ''));
                if ($url !== '' && !safe_url($url)) $error = ucfirst($network) . ' සබැඳිය නිවැරදි නැත.';
                $site['social_links'][$network] = $url;
            }
        } elseif ($action === 'save_contact') {
            $site['class_phone'] = cut_text($_POST['class_phone'] ?? '', 40);
            $site['institute_phone'] = cut_text($_POST['institute_phone'] ?? '', 40);
            $site['institute_address'] = cut_text($_POST['institute_address'] ?? '', 200);
            $map = trim((string) ($_POST['map_url'] ?? ''));
            if ($map !== '' && !safe_url($map)) $error = 'නිවැරදි Google Maps සබැඳියක් යොදන්න.';
            $site['map_url'] = $map;
        } elseif ($action === 'save_gallery') {
            $gallery = []; $deleteFiles = []; $addedFiles = [];
            foreach ($site['gallery'] as $item) {
                $id = (string) ($item['id'] ?? '');
                $image = (string) ($item['image'] ?? '');
                if (!preg_match('/^[a-f0-9]{32}$/', $id) || !preg_match('~^uploads/gallery/[a-f0-9]{32}\.(jpg|png|webp|gif)$~', $image)) continue;
                if (!empty($_POST['gallery_delete'][$id])) { $deleteFiles[] = $image; continue; }
                $link = trim((string) ($_POST['gallery_link'][$id] ?? ''));
                if ($link !== '' && !safe_url($link)) $error = 'Square slider link is invalid.';
                $gallery[] = ['id' => $id, 'image' => $image, 'link' => $link];
            }
            $uploads = $_FILES['gallery_images'] ?? null;
            if ($error === '' && $uploads && is_array($uploads['error'] ?? null)) {
                $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
                foreach ($uploads['error'] as $i => $uploadError) {
                    if ($uploadError === UPLOAD_ERR_NO_FILE) continue;
                    if ($uploadError !== UPLOAD_ERR_OK || ($uploads['size'][$i] ?? 0) > 5 * 1024 * 1024) { $error = 'Each image must be under 5 MB.'; break; }
                    if (count($gallery) >= 12) { $error = 'The square slider supports up to 12 images.'; break; }
                    $tmp = (string) ($uploads['tmp_name'][$i] ?? '');
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
                    if (!isset($extensions[$mime]) || !getimagesize($tmp)) { $error = 'Upload JPG, PNG, WebP or GIF images.'; break; }
                    $dir = __DIR__ . '/uploads/gallery';
                    if (!is_dir($dir) && !mkdir($dir, 0755, true)) { $error = 'Could not create the gallery folder.'; break; }
                    $id = bin2hex(random_bytes(16)); $name = $id . '.' . $extensions[$mime];
                    $path = $dir . '/' . $name;
                    if (!move_uploaded_file($tmp, $path)) { $error = 'Could not save an image.'; break; }
                    $addedFiles[] = $path;
                    $gallery[] = ['id' => $id, 'image' => 'uploads/gallery/' . $name, 'link' => ''];
                }
            }
            if ($error === '') $site['gallery'] = $gallery;
            else foreach ($addedFiles as $file) @unlink($file);
        } elseif ($action === 'save_promotions') {
            $promotions = []; $deleteFiles = [];
            foreach ($site['promotions'] as $promo) {
                $id = (string) ($promo['id'] ?? '');
                if (!preg_match('/^[a-f0-9]{32}$/', $id)) continue;
                if (!empty($_POST['promotion_delete'][$id])) { $deleteFiles[] = (string) $promo['image']; continue; }
                $link = trim((string) ($_POST['promotion_link'][$id] ?? ''));
                if ($link !== '' && !safe_url($link)) $error = 'ප්‍රවර්ධන රූපයේ සබැඳිය නිවැරදි නැත.';
                $promotions[] = ['id' => $id, 'image' => $promo['image'], 'link' => $link];
            }
            $newLink = trim((string) ($_POST['new_promotion_link'] ?? ''));
            if ($newLink !== '' && !safe_url($newLink)) $error = 'අලුත් රූපයේ සබැඳිය නිවැරදි නැත.';
            $upload = $_FILES['promotion_image'] ?? null;
            if ($error === '' && $upload && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) $error = '5 MB ට අඩු රූපයක් තෝරන්න.';
                elseif (count($promotions) >= 10) $error = 'උපරිම රූප 10ක් පමණක් තැබිය හැක.';
                else {
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
                    if (!isset($extensions[$mime]) || !getimagesize($upload['tmp_name'])) $error = 'JPG, PNG, WebP හෝ GIF රූපයක් යොදන්න.';
                    else {
                        $dir = __DIR__ . '/uploads/promotions';
                        if (!is_dir($dir) && !mkdir($dir, 0755, true)) $error = 'රූප ගොනුව සෑදීමට නොහැකි විය.';
                        else {
                            $id = bin2hex(random_bytes(16)); $name = $id . '.' . $extensions[$mime];
                            if (!move_uploaded_file($upload['tmp_name'], $dir . '/' . $name)) $error = 'රූපය සුරැකීමට නොහැකි විය.';
                            else $promotions[] = ['id' => $id, 'image' => 'uploads/promotions/' . $name, 'link' => $newLink];
                        }
                    }
                }
            }
            if ($error === '') $site['promotions'] = $promotions;
        } elseif ($action === 'change_password') {
            $hash = trim((string) file_get_contents(PASSWORD_FILE));
            $current = (string) ($_POST['current_password'] ?? ''); $new = (string) ($_POST['new_password'] ?? '');
            if (!password_verify($current, $hash)) $error = 'දැනට ඇති මුරපදය වැරදියි.';
            elseif (strlen($new) < 10) $error = 'නව මුරපදය අක්ෂර 10ක් හෝ ඊට වැඩි විය යුතුයි.';
            elseif ($new !== (string) ($_POST['confirm_password'] ?? '')) $error = 'නව මුරපද දෙක නොගැළපේ.';
            elseif (file_put_contents(PASSWORD_FILE, password_hash($new, PASSWORD_DEFAULT), LOCK_EX) === false) $error = 'මුරපදය සුරැකීමට නොහැකි විය.';
            else { session_regenerate_id(true); admin_redirect('account'); }
        } else $error = 'හඳුනා නොගත් ක්‍රියාවකි.';
        if ($error === '' && $action !== 'change_password') {
            if (!save_site($site)) {
                if ($action === 'save_gallery') foreach ($addedFiles as $file) @unlink($file);
                $error = 'වෙනස්කම් සුරැකීමට නොහැකි විය. ගොනු අවසර පරීක්ෂා කරන්න.';
            }
            else {
                if ($action === 'save_promotions') foreach ($deleteFiles as $file) if (preg_match('~^uploads/promotions/[a-f0-9]{32}\.(jpg|png|webp|gif)$~', $file)) @unlink(__DIR__ . '/' . $file);
                if ($action === 'save_gallery') foreach ($deleteFiles as $file) if (preg_match('~^uploads/gallery/[a-f0-9]{32}\.(jpg|png|webp|gif)$~', $file)) @unlink(__DIR__ . '/' . $file);
                admin_redirect($target);
            }
        }
    }
}
$site = load_site();
$status = (string) ($_GET['status'] ?? '');
?><!doctype html><html lang="si"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/svg+xml" href="assets/favicon.svg"><title><?= h($sections[$section]) ?> | BS Admin</title><meta name="robots" content="noindex,nofollow"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&family=Noto+Sans+Sinhala:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/admin.css"><script src="assets/admin.js" defer></script></head><body>
<?php if ($setup || empty($_SESSION['admin'])): ?><main class="auth-shell"><div class="auth-brand"><span>BS</span><strong><?= h((string) $site['teacher']) ?></strong><small>පරිපාලක පුවරුව</small></div><div class="auth-panel"><span class="admin-eyebrow">CONTENT MANAGEMENT</span><h1><?= $setup ? 'පරිපාලක ගිණුම සකසන්න' : 'නැවත සාදරයෙන් පිළිගනිමු' ?></h1><p><?= $setup ? 'අඩවියේ අන්තර්ගතය කළමනාකරණය කිරීමට ආරක්ෂිත මුරපදයක් සාදන්න.' : 'අඩවියේ පන්ති, රූප, සබැඳි හා සම්බන්ධතා වෙනස් කිරීමට පිවිසෙන්න.' ?></p><?php if ($error): ?><div class="admin-alert error" role="alert"><?= h($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="<?= $setup ? 'setup' : 'login' ?>"><label for="password">මුරපදය</label><input id="password" name="password" type="password" minlength="<?= $setup ? '10' : '1' ?>" autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>" required><?php if ($setup): ?><small>අවම අක්ෂර 10ක්</small><?php endif; ?><button class="admin-primary" type="submit"><?= $setup ? 'ගිණුම සාදන්න' : 'පිවිසෙන්න' ?></button></form><a class="auth-back" href="index.php">← වෙබ් අඩවියට</a></div></main>
<?php else: ?><div class="admin-layout"><aside class="admin-sidebar"><a class="admin-logo" href="admin.php"><span>BS</span><div><strong><?= h((string) $site['teacher']) ?></strong><small>CONTROL PANEL</small></div></a><div class="sidebar-label">කළමනාකරණය</div><nav aria-label="පරිපාලක මෙනුව"><?php foreach ($sections as $key => $label): ?><a href="admin.php?section=<?= h($key) ?>" class="<?= $section === $key ? 'active' : '' ?>"><span class="nav-icon"><?= ['dashboard'=>'▦','content'=>'▤','about'=>'A','classes'=>'▦','papers'=>'P','promotions'=>'▧','highlights'=>'✦','links'=>'↗','contact'=>'☎','account'=>'⚙'][$key] ?></span><?= h($label) ?></a><?php endforeach; ?></nav><div class="sidebar-bottom"><a href="index.php" target="_blank" rel="noopener noreferrer">↗ වෙබ් අඩවිය බලන්න</a><form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="logout"><button type="submit">⏻ ඉවත් වන්න</button></form></div></aside><div class="admin-workspace"><header class="admin-topbar"><button class="admin-menu-toggle" type="button" aria-label="මෙනුව විවෘත කරන්න">☰</button><div><span>අන්තර්ගත කළමනාකරණය</span><strong><?= h($sections[$section]) ?></strong></div><div class="admin-user"><span>SF</span>පරිපාලක</div></header><main class="admin-content"><div class="admin-page-heading"><div><span class="admin-eyebrow">SASANDA FERNANDO / BS</span><h1><?= h($sections[$section]) ?></h1></div><a class="admin-visit" href="<?= $section === 'about' ? 'about.php' : ($section === 'classes' ? 'classes.php' : ($section === 'papers' ? 'papers.php' : ($section === 'contact' ? 'contact.php' : 'index.php'))) ?>" target="_blank" rel="noopener noreferrer">↗ අඩවිය බලන්න</a></div><?php if ($status): ?><div class="admin-alert success" role="status"><?= $status === 'welcome' ? 'ඔබ සාර්ථකව පිවිසුණා.' : 'වෙනස්කම් සාර්ථකව සුරැකිණි.' ?></div><?php endif; ?><?php if ($error): ?><div class="admin-alert error" role="alert"><?= h($error) ?></div><?php endif; ?>
<?php if ($section === 'dashboard'): ?><div class="stats-grid"><div><span>පන්ති</span><strong><?= count(array_filter($site['class_groups'], fn($g) => trim((string) ($g['name'] ?? '')) !== '')) ?></strong><small>සක්‍රීය කාලසටහන්</small></div><div><span>ප්‍රවර්ධන රූප</span><strong><?= count($site['gallery']) + count($site['promotions']) ?></strong><small>Square + promotion sliders</small></div><div><span>විශේෂතා</span><strong><?= count($site['slides']) ?></strong><small>Homeේ cards</small></div><div><span>ලියාපදිංචිය</span><strong class="stat-word"><?= safe_url((string) $site['form_url']) ? 'සක්‍රීය' : 'සබැඳිය නැත' ?></strong><small>Google Form සබැඳිය</small></div></div><div class="dashboard-grid"><section class="admin-panel"><div class="panel-head"><div><h2>පන්ති කාලසටහන</h2><p>දැනට පෙන්වන පන්ති</p></div><a href="admin.php?section=classes">සංස්කරණය ↗</a></div><div class="table-wrap"><table class="admin-table"><thead><tr><th>වසර</th><th>පන්තිය</th><th>දිනය හා වේලාව</th></tr></thead><tbody><?php foreach (array_slice($site['class_groups'],0,6) as $group): ?><tr><td><span class="year-pill"><?= h((string) $group['year']) ?></span></td><td><?= h((string) $group['name']) ?></td><td><?= h((string) $group['schedule']) ?></td></tr><?php endforeach; ?></tbody></table></div></section><section class="admin-panel quick-panel"><div class="panel-head"><div><h2>ඉක්මන් සබැඳි</h2><p>නිතර වෙනස් කරන කොටස්</p></div></div><a href="admin.php?section=content">Homeේ අන්තර්ගතය <span>↗</span></a><a href="admin.php?section=promotions">අලුත් පුවරුවක් එක් කරන්න <span>↗</span></a><a href="admin.php?section=links">Google Form සබැඳිය <span>↗</span></a><a href="admin.php?section=contact">දුරකථන හා ස්ථානය <span>↗</span></a></section></div>
<?php elseif ($section === 'content'): ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_content"><input type="hidden" name="section" value="content"><?php include __DIR__ . '/admin-season.php'; ?><section class="admin-panel"><div class="panel-head"><div><h2>Homeේ අන්තර්ගතය</h2><p>නම, ප්‍රධාන පණිවිඩය හා ගුරුවරයාගේ හැඳින්වීම.</p></div></div><div class="form-grid"><div class="full"><label for="teacher">ගුරුවරයාගේ නම</label><input id="teacher" name="teacher" value="<?= h((string) $site['teacher']) ?>" maxlength="80" required></div><div class="full"><label for="top_message">ඉහළ තීරුවේ පණිවිඩය <small>හිස් කළොත් ඉවත් වේ</small></label><input id="top_message" name="top_message" value="<?= h((string) $site['top_message']) ?>" maxlength="180"></div><div class="full"><label for="home_eyebrow">Hero කෙටි හැඳින්වීම</label><input id="home_eyebrow" name="content[home_eyebrow]" value="<?= h((string) $site['content']['home_eyebrow']) ?>"></div><div class="full"><label for="home_title">Homeේ ප්‍රධාන මාතෘකාව</label><input id="home_title" name="content[home_title]" value="<?= h((string) $site['content']['home_title']) ?>"></div><div class="full"><label for="tagline">Hero විස්තරය</label><textarea id="tagline" name="tagline" rows="3"><?= h((string) $site['tagline']) ?></textarea></div><div class="full"><label for="about">ගුරුවරයා / විශේෂ කණ්ඩායම පිළිබඳ විස්තරය</label><textarea id="about" name="about" rows="5"><?= h((string) $site['about']) ?></textarea></div></div></section><section class="admin-panel"><div class="panel-head"><div><h2>පිටු මාතෘකා</h2><p>Home, පන්ති පිටුව සහ සම්බන්ධතා පිටුවේ ප්‍රධාන වචන.</p></div></div><div class="form-grid"><?php foreach (['hero_card_name'=>'Hero card ගුරුවරයාගේ නම','hero_card_qualification'=>'Hero card සුදුසුකම','home_promo_title'=>'ප්‍රවර්ධන කොටසේ මාතෘකාව','home_intro_title'=>'පන්ති cards මාතෘකාව','home_cta_title'=>'අවසාන ඇරයුම','classes_title'=>'පන්ති පිටුවේ මාතෘකාව','classes_intro'=>'පන්ති පිටුවේ විස්තරය','contact_title'=>'සම්බන්ධතා පිටුවේ මාතෘකාව','contact_intro'=>'සම්බන්ධතා පිටුවේ විස්තරය','contact_cta_title'=>'සම්බන්ධතා පිටුවේ අවසාන මාතෘකාව'] as $key => $label): ?><div class="full"><label for="<?= h($key) ?>"><?= h($label) ?></label><textarea id="<?= h($key) ?>" name="content[<?= h($key) ?>]" rows="<?= str_contains($key,'intro') ? 3 : 2 ?>"><?= h((string) $site['content'][$key]) ?></textarea></div><?php endforeach; ?></div></section><div class="form-actions"><button class="admin-primary" type="submit">වෙනස්කම් සුරකින්න</button></div></form>
<?php elseif ($section === 'about'): ?><?php include __DIR__ . '/admin-about.php'; ?>
<?php elseif ($section === 'classes'): ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_classes"><input type="hidden" name="section" value="classes"><section class="admin-panel"><div class="panel-head"><div><h2>පන්ති ලැයිස්තුව</h2><p>පන්ති එකතු කරන්න, වේලා වෙනස් කරන්න, හෝ පේළිය ඉවත් කරන්න.</p></div><button class="admin-secondary" type="button" data-add-row="class-rows">+ පන්තියක් එක් කරන්න</button></div><div class="table-wrap"><table class="admin-table admin-edit-table"><thead><tr><th>වසර</th><th>පන්තියේ නම</th><th>දිනය හා වේලාව</th><th>කෙටි විස්තරය</th><th></th></tr></thead><tbody id="class-rows"><?php foreach ($site['class_groups'] as $group): ?><tr><td><input name="class_year[]" value="<?= h((string) $group['year']) ?>" maxlength="20" aria-label="වසර"></td><td><input name="class_name[]" value="<?= h((string) $group['name']) ?>" maxlength="80" aria-label="පන්තියේ නම"></td><td><input name="class_schedule[]" value="<?= h((string) $group['schedule']) ?>" maxlength="120" aria-label="දිනය හා වේලාව"></td><td><input name="class_detail[]" value="<?= h((string) $group['detail']) ?>" maxlength="250" aria-label="කෙටි විස්තරය"></td><td><button class="row-delete" type="button" data-remove-row aria-label="පන්තිය ඉවත් කරන්න">×</button></td></tr><?php endforeach; ?></tbody></table></div><p class="panel-note">ඉවත් කළ පන්ති Save කළ පසු අඩවියෙන් ඉවත් වේ. උපරිම පන්ති 30ක්.</p></section><div class="form-actions"><button class="admin-primary" type="submit">කාලසටහන සුරකින්න</button></div></form><template id="class-row-template"><tr><td><input name="class_year[]" placeholder="2029" maxlength="20" aria-label="වසර"></td><td><input name="class_name[]" placeholder="පන්තියේ නම" maxlength="80" aria-label="පන්තියේ නම"></td><td><input name="class_schedule[]" placeholder="දිනය · වේලාව" maxlength="120" aria-label="දිනය හා වේලාව"></td><td><input name="class_detail[]" placeholder="කෙටි විස්තරය" maxlength="250" aria-label="කෙටි විස්තරය"></td><td><button class="row-delete" type="button" data-remove-row aria-label="පන්තිය ඉවත් කරන්න">×</button></td></tr></template>
<?php elseif ($section === 'papers'): ?><?php include __DIR__ . '/admin-papers.php'; ?>
<?php elseif ($section === 'promotions'): ?><?php include __DIR__ . '/admin-gallery.php'; ?><form method="post" enctype="multipart/form-data" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_promotions"><input type="hidden" name="section" value="promotions"><section class="admin-panel"><div class="panel-head"><div><h2>Slider රූප</h2><p>Homeේ ස්වයංක්‍රීයව මාරුවන ප්‍රවර්ධන පුවරු.</p></div></div><?php if (!$site['promotions']): ?><div class="empty-state">තවම රූප නැත. පහතින් රූපයක් එක් කළ විට එය slider එකේ පෙන්වයි.</div><?php else: ?><div class="promo-list"><?php foreach ($site['promotions'] as $i => $promo): $id=(string)($promo['id']??''); if (!preg_match('/^[a-f0-9]{32}$/',$id)) continue; ?><div class="promo-item"><img src="<?= h((string) $promo['image']) ?>" alt="පුවරුව <?= $i + 1 ?>"><div><strong>පුවරුව <?= $i + 1 ?></strong><label for="promo-<?= h($id) ?>">Click කළ විට විවෘත වන සබැඳිය</label><input id="promo-<?= h($id) ?>" type="url" name="promotion_link[<?= h($id) ?>]" value="<?= h((string) ($promo['link'] ?? '')) ?>" placeholder="https://..."><label class="check-line"><input type="checkbox" name="promotion_delete[<?= h($id) ?>]" value="1"> රූපය ඉවත් කරන්න</label></div></div><?php endforeach; ?></div><?php endif; ?></section><section class="admin-panel"><div class="panel-head"><div><h2>අලුත් රූපයක් එක් කරන්න</h2><p>Leaflet එක upload කරන්න. Link එකක් දුන්නොත් click කිරීමෙන් නව tab එකක විවෘත වේ.</p></div></div><div class="form-grid"><div class="full"><label for="promotion_image">රූප ගොනුව</label><input id="promotion_image" type="file" name="promotion_image" accept="image/jpeg,image/png,image/webp,image/gif"><small>JPG, PNG, WebP, GIF · උපරිම 5 MB · උපරිම රූප 10ක්</small></div><div class="full"><label for="new_promotion_link">Click-through සබැඳිය <small>විකල්ප</small></label><input id="new_promotion_link" type="url" name="new_promotion_link" placeholder="https://..."></div></div></section><div class="form-actions"><button class="admin-primary" type="submit">Slider සුරකින්න</button></div></form>
<?php elseif ($section === 'highlights'): ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_highlights"><input type="hidden" name="section" value="highlights"><section class="admin-panel"><div class="panel-head"><div><h2>Homeේ විශේෂතා</h2><p>පන්ති විශේෂතා cards එකතු කරන්න හෝ ඉවත් කරන්න.</p></div><button class="admin-secondary" type="button" data-add-row="highlight-rows">+ විශේෂතාවක් එක් කරන්න</button></div><div class="table-wrap"><table class="admin-table admin-edit-table"><thead><tr><th>මාතෘකාව</th><th>විස්තරය</th><th></th></tr></thead><tbody id="highlight-rows"><?php foreach ($site['slides'] as $slide): ?><tr><td><input name="highlight_title[]" value="<?= h((string) $slide['title']) ?>" maxlength="100" aria-label="මාතෘකාව"></td><td><input name="highlight_description[]" value="<?= h((string) $slide['description']) ?>" maxlength="300" aria-label="විස්තරය"></td><td><button class="row-delete" type="button" data-remove-row aria-label="විශේෂතාව ඉවත් කරන්න">×</button></td></tr><?php endforeach; ?></tbody></table></div><p class="panel-note">උපරිම විශේෂතා 12ක්.</p></section><div class="form-actions"><button class="admin-primary" type="submit">විශේෂතා සුරකින්න</button></div></form><template id="highlight-row-template"><tr><td><input name="highlight_title[]" placeholder="මාතෘකාව" maxlength="100" aria-label="මාතෘකාව"></td><td><input name="highlight_description[]" placeholder="කෙටි විස්තරය" maxlength="300" aria-label="විස්තරය"></td><td><button class="row-delete" type="button" data-remove-row aria-label="විශේෂතාව ඉවත් කරන්න">×</button></td></tr></template>
<?php elseif ($section === 'links'): ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_links"><input type="hidden" name="section" value="links"><section class="admin-panel"><div class="panel-head"><div><h2>ලියාපදිංචි කිරීම</h2><p>මෙම සබැඳිය සියලු ලියාපදිංචි හා පන්තියට එක්වන්න බොත්තම්වලට යෙදේ.</p></div></div><label for="form_url">WhatsApp හෝ Google Form URL</label><input id="form_url" type="url" name="form_url" value="<?= h((string) $site['form_url']) ?>" placeholder="https://wa.me/94762301022"></section><section class="admin-panel"><div class="panel-head"><div><h2>සමාජ මාධ්‍ය</h2><p>සබැඳියක් හිස් කළොත් එම බොත්තම අඩවියේ නොපෙනේ.</p></div></div><div class="form-grid"><?php foreach (['whatsapp'=>'WhatsApp','facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok'] as $key=>$label): ?><div><label for="social-<?= h($key) ?>"><?= h($label) ?></label><input id="social-<?= h($key) ?>" type="url" name="social_links[<?= h($key) ?>]" value="<?= h((string) ($site['social_links'][$key] ?? '')) ?>" placeholder="https://..."></div><?php endforeach; ?></div></section><div class="form-actions"><button class="admin-primary" type="submit">සබැඳි සුරකින්න</button></div></form>
<?php elseif ($section === 'contact'): ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_contact"><input type="hidden" name="section" value="contact"><section class="admin-panel"><div class="panel-head"><div><h2>දුරකථන හා ස්ථානය</h2><p>සම්බන්ධතා පිටුවේ දර්ශනය වන විස්තර.</p></div></div><div class="form-grid"><div><label for="class_phone">පන්ති දුරකථන අංකය</label><input id="class_phone" name="class_phone" value="<?= h((string) $site['class_phone']) ?>"></div><div><label for="institute_phone">ආයතනික දුරකථන අංකය</label><input id="institute_phone" name="institute_phone" value="<?= h((string) $site['institute_phone']) ?>"></div><div class="full"><label for="institute_address">ආයතනයේ ලිපිනය</label><input id="institute_address" name="institute_address" value="<?= h((string) $site['institute_address']) ?>"></div><div class="full"><label for="map_url">Maxicon Old Google Maps සබැඳිය</label><input id="map_url" type="url" name="map_url" value="<?= h((string) $site['map_url']) ?>"></div></div></section><div class="form-actions"><button class="admin-primary" type="submit">සම්බන්ධතා සුරකින්න</button></div></form>
<?php elseif ($section === 'account'): ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="change_password"><input type="hidden" name="section" value="account"><section class="admin-panel account-panel"><div class="panel-head"><div><h2>මුරපදය වෙනස් කරන්න</h2><p>ඔබේ admin ගිණුම ආරක්ෂිතව තබාගන්න.</p></div></div><label for="current_password">දැනට ඇති මුරපදය</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required><label for="new_password">නව මුරපදය</label><input id="new_password" type="password" name="new_password" minlength="10" autocomplete="new-password" required><label for="confirm_password">නව මුරපදය නැවත</label><input id="confirm_password" type="password" name="confirm_password" minlength="10" autocomplete="new-password" required><small>අවම වශයෙන් අක්ෂර 10ක් යොදන්න.</small></section><div class="form-actions"><button class="admin-primary" type="submit">මුරපදය වෙනස් කරන්න</button></div></form>
<?php endif; ?></main></div></div><?php endif; ?></body></html>
