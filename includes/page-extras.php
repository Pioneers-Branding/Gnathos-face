<?php
/**
 * Rendered by footer.php on treatment / condition / symptom pages (any page that sets $cta_topic
 * and is not an article):
 *   1. "More on this topic" — hub-and-spoke internal links from the site catalogue. A pillar page lists
 *      all of its spokes; a spoke links up to its pillar(s) and across to 8 siblings (rotating, so every
 *      spoke receives links from several siblings instead of only from the /conditions hub).
 *   2. Who treats you (E-E-A-T) + topic-matched patient guides.
 */
require_once __DIR__ . '/blog-registry.php';
require_once __DIR__ . '/catalog.php';
$gna_guides = gna_related_guides($cta_topic ?? '', $canonical_url ?? '', $page_about ?? '');

// ── Find this page's cluster ──
$gna_here = rtrim(parse_url($canonical_url ?? '', PHP_URL_PATH) ?? '', '/');
$gna_cluster = null; $gna_is_pillar = false; $gna_spokes = [];
foreach ($GNA_CATALOG as $gna_grp) {
    $gna_pages = gna_catalog_pages($gna_grp['folder'], $gna_grp['extra']);
    $gna_main_urls = array_map(fn($m) => $m[1], $gna_grp['main']);
    $gna_in_spokes = in_array($gna_here, array_map(fn($p) => $p[1], $gna_pages), true);
    if (in_array($gna_here, $gna_main_urls, true) || $gna_in_spokes) {
        $gna_cluster = $gna_grp; $gna_spokes = $gna_pages;
        $gna_is_pillar = in_array($gna_here, $gna_main_urls, true) && !$gna_in_spokes;
        break;
    }
}
$gna_links = [];
if ($gna_cluster) {
    if ($gna_is_pillar) {
        $gna_links = $gna_spokes;
    } else {
        $gna_urls = array_map(fn($p) => $p[1], $gna_spokes);
        $gna_pos = array_search($gna_here, $gna_urls, true);
        $gna_n = count($gna_spokes);
        for ($i = 1; $i < $gna_n && count($gna_links) < 8; $i++) $gna_links[] = $gna_spokes[($gna_pos + $i) % $gna_n];
    }
    $gna_pillars = array_values(array_filter($gna_cluster['main'], fn($m) => $m[1] !== $gna_here));
}
?>
<?php if ($gna_cluster && ($gna_links || $gna_pillars)): ?>
<section class="border-t gna-rule bg-white gna-no-print" aria-labelledby="gna-cluster-title">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-12 md:py-14">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-7">
      <div>
        <p class="gna-eyebrow text-steel mb-2"><?= $gna_is_pillar ? 'Symptoms &amp; related pages' : 'More on this topic' ?></p>
        <h2 id="gna-cluster-title" class="gna-serif text-[28px] md:text-[30px] leading-[1.1] text-navy"><?= gna_e($gna_cluster['title']) ?></h2>
      </div>
      <a href="/conditions#<?= gna_e($gna_cluster['id']) ?>" class="text-[13px] font-semibold text-steel underline underline-offset-2 shrink-0">All conditions we treat →</a>
    </div>
    <?php if (!empty($gna_pillars)): ?>
    <div class="flex flex-wrap gap-2 mb-5">
      <?php foreach ($gna_pillars as [$l, $u]): ?>
      <a href="<?= gna_e($u) ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-navy text-white text-[13.5px] font-semibold hover:bg-steel"><?= gna_e($l) ?> <span aria-hidden="true">→</span></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($gna_links): ?>
    <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-1 text-[14.5px]">
      <?php foreach ($gna_links as [$l, $u]): ?>
      <li><a href="<?= gna_e($u) ?>" class="block py-2 border-b gna-rule-soft text-navy hover:text-steel"><?= gna_e($l) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="border-t gna-rule bg-[#F3EEE4] gna-no-print" aria-labelledby="gna-extras-title">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
    <div class="lg:col-span-5">
      <p class="gna-eyebrow text-steel mb-3">Your surgeons</p>
      <h2 id="gna-extras-title" class="gna-serif text-[30px] leading-[1.1] text-navy mb-6">Consultant oral &amp; maxillofacial surgeons</h2>
      <ul class="space-y-4">
        <?php foreach ($GNA_DOCTORS as $d): ?>
        <li class="flex gap-4 items-start bg-white border gna-rule rounded-md p-4">
          <img src="<?= $d['photo'] ?>" alt="<?= gna_e($d['name']) ?>" width="64" height="64" loading="lazy" decoding="async" class="w-16 h-16 rounded-full object-cover border gna-rule shrink-0" style="object-position:center 20%"/>
          <div>
            <p class="font-semibold text-navy text-[15px]"><a href="<?= $d['url'] ?>" class="hover:text-steel"><?= gna_e($d['name']) ?>, MDS</a></p>
            <p class="text-[12.5px] text-slate mb-1.5"><?= gna_e($d['role']) ?></p>
            <p class="text-[13px] leading-[1.55] text-[#3d4652]"><?= gna_e($d['bio']) ?></p>
            <a href="<?= $d['url'] ?>" class="inline-block mt-2 text-[12.5px] font-semibold text-steel underline underline-offset-2">View profile →</a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <p class="text-[12.5px] text-slate mt-4">Surgery is performed at NABH-accredited partner hospitals in Hyderabad (CARE Hospitals, KIMS, Apollo Spectra, Yashoda). <a href="/cost-and-insurance" class="underline underline-offset-2">Cost, insurance &amp; EMI</a>.</p>
    </div>
    <?php if ($gna_guides): ?>
    <div class="lg:col-span-7">
      <p class="gna-eyebrow text-steel mb-3">Patient guides on this topic</p>
      <h2 class="gna-serif text-[30px] leading-[1.1] text-navy mb-6">Read before your consultation</h2>
      <ul class="space-y-3">
        <?php foreach ($gna_guides as $g): ?>
        <li>
          <a href="<?= gna_e($g['url']) ?>" class="gna-card flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6 p-5">
            <span class="flex-1">
              <span class="gna-eyebrow text-steel block mb-1.5"><?= gna_e($g['category']) ?> · <?= (int)$g['read_minutes'] ?> min</span>
              <span class="gna-serif text-[21px] leading-snug text-navy block"><?= gna_e($g['title']) ?></span>
            </span>
            <span class="text-[12px] font-semibold text-steel whitespace-nowrap">Read guide →</span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <a href="/blogs/" class="inline-block mt-5 text-[13px] font-semibold text-navy underline underline-offset-2">All patient guides</a>
    </div>
    <?php endif; ?>
  </div>
</section>
