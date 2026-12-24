<?php
/**
 * Surgeon profile layout. A page sets:
 *   $gna_doc_key  'suresh' | 'navatha'
 *   $gna_profile  ['eyebrow', 'h1', 'lede', 'about' => [paragraphs], 'facts' => [[label, value]],
 *                  'focus' => [[title, url, text]], 'faqs' => [[q, a]]]
 * plus the usual $page_title / $page_description, then includes this file (it includes header + footer).
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/blog-registry.php';

$gna_pdoc   = $GNA_DOCTORS[$gna_doc_key];
$gna_other = $GNA_DOCTORS[$gna_doc_key === 'suresh' ? 'navatha' : 'suresh'];

$canonical_url    = GNA_SITE_URL . $gna_pdoc['url'];
$page_type        = 'ProfilePage';
$page_main_entity = $gna_pdoc['id'];
$og_image         = GNA_SITE_URL . $gna_pdoc['photo'];
$breadcrumbs      = [['Home', '/'], ['About', '/about'], [$gna_pdoc['name'], null]];
$page_faqs        = array_map(fn($f) => ['q' => $f[0], 'a' => $f[1]], $gna_profile['faqs']);
$cta_heading      = 'Book a consultation with ' . $gna_pdoc['name'] . '.';
$cta_text         = 'Consultations are held at our clinic in Gachibowli, Hyderabad. Tell us what you would like help with and a patient coordinator will call you back within one working day.';

// Guides this surgeon wrote or reviewed (auto-discovered)
$gna_written  = array_values(array_filter(gna_blog_posts(), fn($p) => ($p['author'] ?? '') === $gna_doc_key));
$gna_reviewed = array_values(array_filter(gna_blog_posts(), fn($p) => ($p['reviewer'] ?? '') === $gna_doc_key && ($p['author'] ?? '') !== $gna_doc_key));

include GNA_ROOT . '/header-include.php';
include GNA_ROOT . '/header.php';
$gna_wa_doc = gna_wa('Hello Gnathos team, I would like to book a consultation with ' . $gna_pdoc['name'] . '.');
?>
<section class="border-b gna-rule">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 pt-8 md:pt-12 pb-14 md:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
    <div class="lg:col-span-4">
      <div class="aspect-[4/5] max-w-[360px] rounded-md overflow-hidden border gna-rule bg-[var(--warm-deep)]">
        <img src="<?= $gna_pdoc['photo'] ?>" alt="Portrait of <?= gna_e($gna_pdoc['name']) ?>, oral and maxillofacial surgeon in Hyderabad" width="300" height="335" fetchpriority="high" decoding="async" class="w-full h-full object-cover" style="object-position:center 20%"/>
      </div>
    </div>
    <div class="lg:col-span-8">
      <p class="gna-eyebrow text-steel mb-4"><?= gna_e($gna_profile['eyebrow']) ?></p>
      <h1 class="gna-serif gna-h2-lg text-navy mb-3"><?= gna_e($gna_pdoc['name']) ?></h1>
      <p class="text-[15px] font-semibold text-navy mb-1"><?= gna_e($gna_pdoc['creds']) ?></p>
      <p class="text-[14px] text-slate mb-6"><?= gna_e($gna_pdoc['role']) ?>, Gnathos Facial, Hyderabad</p>
      <p class="text-[16px] md:text-[17px] leading-[1.7] text-slate mb-8 max-w-2xl"><?= gna_e($gna_profile['lede']) ?></p>
      <dl class="grid grid-cols-2 md:grid-cols-4 gap-x-6 gap-y-5 border-y gna-rule py-6 mb-8">
        <?php foreach ($gna_profile['facts'] as [$label, $value]): ?>
        <div><dt class="gna-eyebrow text-slate mb-1.5"><?= gna_e($label) ?></dt><dd class="text-[14.5px] text-navy font-medium leading-snug"><?= gna_e($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <div class="flex flex-col sm:flex-row flex-wrap gap-3">
        <a href="/book-appointment" class="gna-btn gna-btn-primary" data-gna-track="book">Book a consultation</a>
        <a href="<?= gna_e($gna_wa_doc) ?>" target="_blank" rel="noopener" class="gna-btn gna-btn-whatsapp">WhatsApp</a>
        <a href="tel:<?= GNA_PHONE ?>" class="gna-btn gna-btn-outline" data-gna-track="call">Call <?= GNA_PHONE_DISP ?></a>
      </div>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-about">
  <div class="lg:col-span-4">
    <p class="gna-eyebrow text-steel mb-3">Profile</p>
    <h2 id="h-about" class="gna-serif gna-h2 text-navy">About <?= gna_e($gna_pdoc['short']) ?></h2>
  </div>
  <div class="lg:col-span-8 text-[16px] leading-[1.75] text-slate space-y-5 max-w-3xl">
    <?php foreach ($gna_profile['about'] as $para): ?><p><?= $para ?></p><?php endforeach; ?>
    <p class="text-[13.5px]">Third-party profile: <?php foreach ($gna_pdoc['sameAs'] as $i => $u): ?><a href="<?= gna_e($u) ?>" target="_blank" rel="noopener" class="underline underline-offset-2 text-navy">CARE Hospitals, HITEC City</a><?php endforeach; ?>.</p>
  </div>
</section>

<section class="bg-white border-y gna-rule" aria-labelledby="h-focus">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20">
    <p class="gna-eyebrow text-steel mb-3">Clinical focus</p>
    <h2 id="h-focus" class="gna-serif gna-h2 text-navy mb-8">Conditions and procedures</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php foreach ($gna_profile['focus'] as [$t, $u, $d]): ?>
      <a href="<?= $u ?>" class="gna-card p-6 flex flex-col">
        <span class="gna-serif text-[23px] leading-tight text-navy mb-2"><?= gna_e($t) ?></span>
        <span class="text-[14px] leading-[1.6] text-slate grow"><?= gna_e($d) ?></span>
        <span class="mt-4 text-[12px] font-semibold text-steel">Learn more →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-where">
  <div class="lg:col-span-4">
    <p class="gna-eyebrow text-steel mb-3">Where to see <?= gna_e($gna_pdoc['short']) ?></p>
    <h2 id="h-where" class="gna-serif gna-h2 text-navy">Clinic and hospitals</h2>
  </div>
  <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white border gna-rule rounded-md p-6">
      <p class="gna-eyebrow text-slate mb-3">Consultations</p>
      <address class="not-italic text-[15px] leading-[1.7] text-navy mb-4"><strong class="font-semibold">Gnathos Facial</strong><br/>Cabin No. 214, Regency Prime<br/>Jayabheri Pine Valley, Gachibowli<br/>Hyderabad 500032</address>
      <p class="text-[13.5px] text-slate mb-4">Mon–Thu 8:00–17:00 · Fri 8:00–13:00<br/>Sat–Sun: facial trauma only</p>
      <a href="<?= gna_e(GNA_DIRECTIONS) ?>" target="_blank" rel="noopener" class="text-[13px] font-semibold text-steel underline underline-offset-2" data-gna-track="directions">Get directions →</a>
    </div>
    <div class="bg-white border gna-rule rounded-md p-6">
      <p class="gna-eyebrow text-slate mb-3">Surgery</p>
      <p class="text-[15px] leading-[1.7] text-navy mb-3"><strong class="font-semibold">CARE Hospitals, HITEC City</strong> — primary hospital</p>
      <p class="text-[14px] leading-[1.65] text-slate">Additional operating privileges at KIMS, Apollo Spectra and Yashoda Hospitals (NABH-accredited), chosen according to the procedure and your insurance. <a href="/cost-and-insurance" class="underline underline-offset-2">Cost, insurance &amp; EMI</a>.</p>
    </div>
  </div>
</section>

<?php if ($gna_written || $gna_reviewed): ?>
<section class="bg-[#F3EEE4] border-y gna-rule" aria-labelledby="h-guides">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-8">
      <div>
        <p class="gna-eyebrow text-steel mb-3">Patient guides</p>
        <h2 id="h-guides" class="gna-serif gna-h2 text-navy">Written by <?= gna_e($gna_pdoc['short']) ?></h2>
      </div>
      <p class="text-[13.5px] text-slate"><?= count($gna_written) ?> guides written · <?= count($gna_reviewed) ?> medically reviewed</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php foreach (array_slice($gna_written ?: $gna_reviewed, 0, 9) as $g): ?>
      <a href="<?= gna_e($g['url']) ?>" class="gna-card p-6 flex flex-col">
        <span class="gna-eyebrow text-steel mb-3"><?= gna_e($g['category']) ?> · <?= (int)$g['read_minutes'] ?> min</span>
        <span class="gna-serif text-[21px] leading-snug text-navy grow"><?= gna_e($g['title']) ?></span>
        <span class="mt-4 text-[12px] font-semibold text-steel">Read guide →</span>
      </a>
      <?php endforeach; ?>
    </div>
    <a href="/blogs/" class="inline-block mt-6 text-[13px] font-semibold text-navy underline underline-offset-2">All patient guides</a>
  </div>
</section>
<?php endif; ?>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-faq">
  <div class="lg:col-span-4">
    <p class="gna-eyebrow text-steel mb-3">Before you book</p>
    <h2 id="h-faq" class="gna-serif gna-h2 text-navy">Common questions</h2>
  </div>
  <div class="lg:col-span-8 divide-y divide-[var(--hairline)] border-y gna-rule">
    <?php foreach ($page_faqs as $f): ?>
    <details class="group">
      <summary class="flex items-start justify-between gap-6 py-5"><h3 class="gna-serif text-[21px] leading-snug text-navy font-medium m-0"><?= gna_e($f['q']) ?></h3><span class="text-steel text-xl leading-none transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary>
      <p class="pb-5 pr-8 text-[15.5px] leading-[1.7] text-slate"><?= gna_e($f['a']) ?></p>
    </details>
    <?php endforeach; ?>
  </div>
</section>

<section class="border-t gna-rule bg-white" aria-label="The other consultant">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-10 flex flex-col sm:flex-row sm:items-center gap-5">
    <img src="<?= $gna_other['photo'] ?>" alt="" width="64" height="64" loading="lazy" class="w-16 h-16 rounded-full object-cover border gna-rule" style="object-position:center 20%"/>
    <p class="text-[15px] text-slate grow">Also at Gnathos Facial: <a href="<?= $gna_other['url'] ?>" class="font-semibold text-navy underline underline-offset-2"><?= gna_e($gna_other['name']) ?>, MDS</a> — <?= gna_e(strtolower($gna_other['role'][0]) . substr($gna_other['role'], 1)) ?>.</p>
    <a href="/about" class="text-[13px] font-semibold text-steel underline underline-offset-2 shrink-0">About the practice →</a>
  </div>
</section>
<?php include GNA_ROOT . '/footer.php'; ?>
