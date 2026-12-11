<?php
declare(strict_types=1);
header('Content-Type: application/xml; charset=UTF-8');
$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
if (!preg_match('/^[a-z0-9.-]+(?::[0-9]{1,5})?$/', $host)) { http_response_code(400); exit; }
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$base = ($https ? 'https://' : 'http://') . $host . rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')), '/\\') . '/';
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach (['', 'about.php', 'classes.php', 'papers.php', 'contact.php'] as $page) echo '<url><loc>' . htmlspecialchars($base . $page, ENT_XML1, 'UTF-8') . '</loc></url>';
echo '</urlset>';
