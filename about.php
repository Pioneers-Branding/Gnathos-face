<?php
$path_prefix = '';
$page_title = 'About Gnathos Facial | Maxillofacial Surgeons, Gachibowli';
$page_description = 'Gnathos Facial is an oral and maxillofacial surgery practice in Gachibowli, Hyderabad, founded in 2004. Meet the surgeons, hospitals and how we work.';
$canonical_url = 'https://gnathosface.com/about';
$page_type = 'AboutPage';
$breadcrumbs = [['Home', '/'], ['About', null]];
include $path_prefix . 'header-include.php';
include $path_prefix . 'header.php';

$gna_principles = [
    ['Examination before advice', 'No plan is made over the phone. Every recommendation follows a history, an examination and — only when it will change the decision — imaging.'],
    ['Conservative care first', 'Many jaw, joint and facial problems improve without an operation. Surgery is discussed when simpler measures have not worked or are unlikely to.'],
    ['Written plans and estimates', 'If you need a procedure, you receive a written explanation of what it involves, the expected recovery, the risks and an itemised estimate.'],
    ['Hospital-grade safety', 'Operations take place only in NABH-accredited hospitals with full anaesthesia, ICU and emergency support — never in a standalone clinic.'],
    ['Honest expectations', 'Results and recovery vary from person to person. We explain what is realistic for you and do not promise outcomes.'],
    ['Your data, your consent', 'Health details you share are used only to arrange your care, in line with the Digital Personal Data Protection Act, 2023.'],
];
?>
<section class="border-b gna-rule">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 pt-8 md:pt-12 pb-14 md:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-end">
    <div class="lg:col-span-7">
      <p class="gna-eyebrow text-steel mb-4">About the practice · Est. 2004</p>
      <h1 class="gna-serif gna-h2-lg text-navy mb-5">A focused oral &amp; maxillofacial surgery practice in Hyderabad</h1>
      <p class="text-[16px] md:text-[17px] leading-[1.7] text-slate max-w-2xl">Gnathos Facial treats problems of the face, the jaws and the jaw joint. Two consultant surgeons see patients at our clinic in Gachibowli and operate at NABH-accredited hospitals across Hyderabad.</p>
    </div>
    <dl class="lg:col-span-5 grid grid-cols-2 gap-x-6 gap-y-6 border-t lg:border-t-0 lg:border-l gna-rule pt-8 lg:pt-0 lg:pl-10">
      <div><dt class="gna-eyebrow text-slate mb-2">Years operating</dt><dd class="gna-serif gna-stat text-navy">20<sup class="text-[16px] text-steel">+</sup></dd></div>
      <div><dt class="gna-eyebrow text-slate mb-2">Procedures</dt><dd class="gna-serif gna-stat text-navy">5,000<sup class="text-[16px] text-steel">+</sup></dd></div>
      <div><dt class="gna-eyebrow text-slate mb-2">Publications</dt><dd class="gna-serif gna-stat text-navy">15<sup class="text-[16px] text-steel">+</sup></dd></div>
      <div><dt class="gna-eyebrow text-slate mb-2">Consultant surgeons</dt><dd class="gna-serif gna-stat text-navy">2</dd></div>
    </dl>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-story">
  <div class="lg:col-span-4">
    <p class="gna-eyebrow text-steel mb-3">Our story</p>
    <h2 id="h-story" class="gna-serif gna-h2 text-navy">Why a narrow focus</h2>
  </div>
  <div class="lg:col-span-8 text-[16px] leading-[1.75] text-slate space-y-5 max-w-3xl">
    <p class="gna-serif text-[22px] md:text-[25px] leading-[1.45] text-navy">Dr. Suresh P.L. founded Gnathos in Hyderabad in 2004 after a decade of tertiary-care academic maxillofacial surgery. The practice has never expanded into adjacent specialties.</p>
    <p>The choice was deliberate: stay focused on the face, the jaws and the joint in front of the ear. That covers jaw-joint (TMJ) disorders, corrective jaw surgery, facial injuries, mouth cancer and its reconstruction, cysts and tumours of the jaws, sleep apnea surgery, nasal surgery and selected facial aesthetic procedures.</p>
    <p>Dr. Navatha Mortha joined as a second consultant surgeon in 2018, extending the practice&rsquo;s work in TMJ arthroscopy and orthognathic surgery. Both surgeons operate at hospitals across Hyderabad, publish in peer-reviewed journals and see complex cases referred from across Telangana and Andhra Pradesh.</p>
  </div>
</section>

<section class="bg-[#F3EEE4] border-y gna-rule" aria-labelledby="h-surgeons">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20">
    <p class="gna-eyebrow text-steel mb-3">Our surgeons</p>
    <h2 id="h-surgeons" class="gna-serif gna-h2 text-navy mb-10">Two consultants, one way of working</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
      <?php foreach ($GNA_DOCTORS as $d): ?>
      <a href="<?= $d['url'] ?>" class="gna-card overflow-hidden flex flex-col sm:flex-row">
        <span class="sm:w-[42%] aspect-[4/5] sm:aspect-auto bg-[var(--warm-deep)] overflow-hidden block shrink-0">
          <img src="<?= $d['photo'] ?>" alt="Portrait of <?= gna_e($d['name']) ?>" width="300" height="335" loading="lazy" decoding="async" class="w-full h-full object-cover" style="object-position:center 20%"/>
        </span>
        <span class="p-6 md:p-7 flex flex-col">
          <span class="gna-serif text-[28px] leading-tight text-navy mb-1"><?= gna_e($d['name']) ?></span>
          <span class="text-[13px] font-semibold text-navy mb-1"><?= gna_e($d['creds']) ?></span>
          <span class="text-[12.5px] text-slate mb-4"><?= gna_e($d['role']) ?></span>
          <span class="text-[14px] leading-[1.6] text-[#3d4652] grow"><?= gna_e($d['bio']) ?></span>
          <span class="mt-5 text-[12px] font-semibold text-steel">View full profile →</span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20" aria-labelledby="h-how">
  <p class="gna-eyebrow text-steel mb-3">How we work</p>
  <h2 id="h-how" class="gna-serif gna-h2 text-navy mb-10">What you can expect from us</h2>
  <ol class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-8">
    <?php foreach ($gna_principles as $i => [$t, $d]): ?>
    <li class="border-t-2 border-steel pt-5">
      <p class="gna-eyebrow text-steel mb-2"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></p>
      <h3 class="gna-serif text-[24px] leading-tight text-navy mb-2"><?= gna_e($t) ?></h3>
      <p class="text-[14.5px] leading-[1.65] text-slate"><?= gna_e($d) ?></p>
    </li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="bg-white border-y gna-rule" aria-labelledby="h-where">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10">
    <div class="lg:col-span-4">
      <p class="gna-eyebrow text-steel mb-3">Where we work</p>
      <h2 id="h-where" class="gna-serif gna-h2 text-navy mb-4">Clinic in Gachibowli, surgery at NABH-accredited hospitals</h2>
      <p class="text-[15px] leading-[1.7] text-slate">Consultations and follow-up reviews take place at the clinic. Operations are carried out in hospital so that full anaesthesia, ICU and emergency backup are always available.</p>
    </div>
    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="border gna-rule rounded-md p-6 bg-[#F8F5EF] sm:col-span-2">
        <p class="gna-eyebrow text-slate mb-2">Clinic</p>
        <p class="text-[15px] leading-[1.7] text-navy"><strong class="font-semibold">Gnathos Facial</strong>, Cabin No. 214, Regency Prime, Jayabheri Pine Valley, Gachibowli, Hyderabad 500032</p>
        <p class="text-[13.5px] text-slate mt-2">Mon–Thu 8:00–17:00 · Fri 8:00–13:00 · Sat–Sun facial trauma only · <a class="underline underline-offset-2" href="/maxillofacial-surgeon-gachibowli">Directions &amp; areas served</a></p>
      </div>
      <?php foreach ([['CARE Hospitals', 'HITEC City — primary hospital'], ['KIMS Hospitals', 'Operating privileges'], ['Apollo Spectra', 'Operating privileges'], ['Yashoda Hospitals', 'Operating privileges']] as [$h, $n]): ?>
      <div class="border gna-rule rounded-md p-5">
        <p class="gna-serif text-[22px] text-navy leading-tight"><?= $h ?></p>
        <p class="text-[13px] text-slate mt-1"><?= $n ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 md:grid-cols-3 gap-4" aria-label="Useful links">
  <a href="/cost-and-insurance" class="gna-card p-6 flex flex-col"><span class="gna-eyebrow text-steel mb-3">Before you book</span><span class="gna-serif text-[23px] leading-snug text-navy grow">Cost, insurance &amp; EMI</span><span class="mt-4 text-[12px] font-semibold text-steel">Read →</span></a>
  <a href="/travelling-for-treatment" class="gna-card p-6 flex flex-col"><span class="gna-eyebrow text-steel mb-3">From outside Hyderabad</span><span class="gna-serif text-[23px] leading-snug text-navy grow">Planning a visit from another town</span><span class="mt-4 text-[12px] font-semibold text-steel">Read →</span></a>
  <a href="/blogs/" class="gna-card p-6 flex flex-col"><span class="gna-eyebrow text-steel mb-3">Written by our surgeons</span><span class="gna-serif text-[23px] leading-snug text-navy grow">Patient guides</span><span class="mt-4 text-[12px] font-semibold text-steel">Browse →</span></a>
</section>
<?php include $path_prefix . 'footer.php'; ?>
