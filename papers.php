<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';
$site = load_site();
$papers = array_values(array_filter($site['papers'] ?? [], static fn($paper) => is_array($paper) && !empty($paper['title']) && safe_url((string) ($paper['url'] ?? ''))));
$schema = ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => 'BS Smart Challenge', 'description' => 'A/L Business Studies practice papers and Google Forms in Kiribathgoda'];
site_head($site, 'papers', 'BS Smart Challenge | A/L Business Studies Papers', 'BS Smart Challenge — A/L ව්‍යාපාර අධ්‍යයනය පුහුණු ප්‍රශ්න පත්‍ර හා Google Forms. කිරිබත්ගොඩ BS With Sasa.', $schema);
?>
<main>
  <section class="si-papers-hero"><div class="container"><span class="si-overline">A/L BUSINESS STUDIES · PRACTICE PAPERS</span><h1><?= esc((string) ($site['papers_title'] ?? 'BS Smart Challenge')) ?></h1><p><?= esc((string) ($site['papers_intro'] ?? '')) ?></p></div></section>
  <section class="si-papers-section section"><div class="container"><div class="si-section-head"><div><span class="si-overline">PAPERS / GOOGLE FORMS</span><h2>ඔබේ දැනුම පරීක්ෂා කරන්න</h2></div><p>ප්‍රශ්න පත්‍රය නව tab එකක විවෘත වේ.</p></div>
  <?php if ($papers): ?><div class="si-papers-grid"><?php foreach ($papers as $i => $paper): ?><article class="si-paper-card"><div class="si-paper-card-top"><span><?= esc((string) ($paper['year'] ?? 'BS')) ?></span><span>SMART CHALLENGE · <?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span></div><h3><?= esc((string) $paper['title']) ?></h3><?php if (!empty($paper['description'])): ?><p><?= esc((string) $paper['description']) ?></p><?php endif; ?><a href="<?= esc(safe_url((string) $paper['url'])) ?>" target="_blank" rel="noopener noreferrer">Paper එක අරඹන්න <span aria-hidden="true">↗</span></a></article><?php endforeach; ?></div>
  <?php else: ?><div class="si-papers-empty"><strong>අලුත් challenges ළඟදීම!</strong><p>නව ප්‍රශ්න පත්‍ර මෙහි පළ කරන තුරු පන්ති පිළිබඳ තොරතුරු බලන්න.</p><a class="button button-primary" href="classes.php">පන්ති බලන්න</a></div><?php endif; ?></div></section>
</main>
<?php site_footer($site); ?>
