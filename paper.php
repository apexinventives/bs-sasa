<?php
declare(strict_types=1);
require __DIR__ . '/site.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
$id = (string) ($_GET['id'] ?? '');
if (!preg_match('/^[a-f0-9]{16,32}$/', $id)) { http_response_code(404); exit('Paper not found.'); }
$site = load_site();
$target = '';
foreach (($site['papers'] ?? []) as $paper) {
    if (is_array($paper) && paper_id($paper) === $id) {
        $target = safe_url((string) ($paper['url'] ?? ''));
        break;
    }
}
if ($target === '') { http_response_code(404); exit('Paper not found.'); }
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $path = __DIR__ . '/data/paper-clicks.json';
    $handle = fopen($path, 'c+');
    if ($handle !== false) {
        if (flock($handle, LOCK_EX)) {
            $current = json_decode((string) stream_get_contents($handle), true);
            if (!is_array($current)) $current = [];
            $current[$id] = max(0, (int) ($current[$id] ?? 0)) + 1;
            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, (string) json_encode($current, JSON_PRETTY_PRINT));
            fflush($handle);
            flock($handle, LOCK_UN);
        }
        fclose($handle);
    }
}
header('Location: ' . $target, true, 302);
exit;
