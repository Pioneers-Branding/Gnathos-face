<?php
$path_prefix = '';
$page_title = 'Travelling to Hyderabad for Jaw or Facial Surgery | Gnathos';
$page_description = 'Coming from Warangal, Vijayawada, Visakhapatnam or elsewhere for jaw, TMJ or facial surgery in Hyderabad? How to plan your visit, stay, insurance and follow-up.';
$canonical_url = 'https://gnathosface.com/travelling-for-treatment';
$page_type = 'WebPage';
$breadcrumbs = [['Home', '/'], ['Travelling for treatment', null]];
$cta_heading = 'Planning a trip to Hyderabad? Talk to us first.';
$cta_text = 'Tell us what you would like help with and where you are travelling from. A patient coordinator will call you back within one working day to plan your visit.';
$page_faqs = [
    ['q' => 'Can I get advice before travelling to Hyderabad?', 'a' => 'Yes. Call or WhatsApp us with a short description of the problem and where you are travelling from. A coordinator will tell you what to bring and how long to plan for. A diagnosis and treatment plan, however, need an examination in person.'],
    ['q' => 'How many days should I plan to stay?', 'a' => 'For a first consultation, plan for one to two days in case scans are needed. For surgery, the length of stay depends on the operation: some procedures are day-care, while jaw, joint or cancer surgery can need a hospital stay of several days and a few more days nearby before you travel home. We give you an estimate once your plan is made.'],
    ['q' => 'Will my health insurance work if I live in another state?', 'a' => 'Usually, yes. Cashless treatment depends on your insurer and the hospital network, not on the state you live in. Share your policy details while your surgery is being planned and the hospital insurance desk will request pre-authorisation.'],
    ['q' => 'Do I need to come back for follow-up?', 'a' => 'Some reviews must be in person, for example removing stitches or checking the bite after jaw surgery. Ask us at planning which visits are essential so you can book travel in advance, and which questions can be answered by phone.'],
    ['q' => 'What if I have a facial injury outside Hyderabad?', 'a' => 'Get emergency care locally first: call 108 or go to the nearest emergency department for breathing difficulty, heavy bleeding or a head injury. Once you are stable, call our 24/7 facial trauma line on +91 90006 66476 for advice on whether and when to travel.'],
];
include $path_prefix . 'header-include.php';
include $path_prefix . 'header.php';

$gna_plan = [
    ['Call or WhatsApp first', 'Describe the problem briefly and tell us where you are travelling from. We will suggest the earliest suitable appointment and what to bring.'],
    ['Gather your records', 'Previous X-rays, CBCT, CT or MRI scans (the images, not only the reports), biopsy reports, a list of medicines and your insurance details.'],
    ['First consultation', 'Examination and discussion of options at our Gachibowli clinic. If scans are needed, we try to arrange them during the same trip.'],
    ['Your written plan', 'If treatment is recommended you receive a written plan and an itemised estimate, so you can decide at home with your family.'],
    ['Surgery and stay', 'Surgery takes place at an NABH-accredited partner hospital. Plan to stay nearby for a few days after discharge before travelling home.'],
    ['Follow-up', 'We agree which reviews must be in person and plan them around your travel.'],
];
$gna_wa_travel = gna_wa('Hello Gnathos team, I am travelling to Hyderabad for treatment and would like to plan a consultation.');
?>
<section class="border-b gna-rule">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 pt-8 md:pt-12 pb-14 md:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
    <div class="lg:col-span-7">
      <p class="gna-eyebrow text-steel mb-4">Patients from outside Hyderabad</p>
      <h1 class="gna-serif gna-h2-lg text-navy mb-5">Travelling to Hyderabad for jaw or facial surgery</h1>
      <p class="text-[16px] md:text-[17px] leading-[1.7] text-slate mb-8 max-w-2xl">Many of our patients come from other towns in Telangana and Andhra Pradesh for jaw-joint (TMJ) treatment, corrective jaw surgery, facial fracture repair and oral cancer surgery. A little planning keeps the number of trips — and the time away from home — to a minimum.</p>
      <div class="flex flex-col sm:flex-row flex-wrap gap-3">
        <a href="<?= gna_e($gna_wa_travel) ?>" target="_blank" rel="noopener" class="gna-btn gna-btn-whatsapp">Plan your visit on WhatsApp</a>
        <a href="tel:<?= GNA_PHONE ?>" class="gna-btn gna-btn-outline" data-gna-track="call">Call <?= GNA_PHONE_DISP ?></a>
      </div>
    </div>
    <aside class="lg:col-span-5 bg-white border gna-rule rounded-md p-6 md:p-8" aria-label="Patients travel to us from">
      <p class="gna-eyebrow text-steel mb-4">Patients regularly travel to us from</p>
      <ul class="flex flex-wrap gap-2 mb-5">
        <?php foreach (GNA_REGIONAL as $t): ?><li class="px-3 py-1.5 border gna-rule rounded-full text-[13px] text-navy bg-[#F8F5EF]"><?= gna_e($t) ?></li><?php endforeach; ?>
      </ul>
      <p class="text-[13.5px] leading-[1.6] text-slate">…and from across Hyderabad and Secunderabad. Consultations are held at our clinic in Gachibowli, in the city&rsquo;s western IT corridor.</p>
    </aside>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20" aria-labelledby="h-plan">
  <p class="gna-eyebrow text-steel mb-3">Step by step</p>
  <h2 id="h-plan" class="gna-serif gna-h2 text-navy mb-10">How to plan your treatment from another town</h2>
  <ol class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-8">
    <?php foreach ($gna_plan as $i => [$t, $d]): ?>
    <li class="border-t-2 border-steel pt-5">
      <p class="gna-eyebrow text-steel mb-2">Step <?= $i + 1 ?></p>
      <h3 class="gna-serif text-[24px] leading-tight text-navy mb-2"><?= gna_e($t) ?></h3>
      <p class="text-[14.5px] leading-[1.65] text-slate"><?= gna_e($d) ?></p>
    </li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="bg-white border-y gna-rule" aria-labelledby="h-getting">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10">
    <div class="lg:col-span-4">
      <p class="gna-eyebrow text-steel mb-3">Getting here</p>
      <h2 id="h-getting" class="gna-serif gna-h2 text-navy mb-4">Reaching the Gachibowli clinic</h2>
      <p class="text-[15px] leading-[1.7] text-slate mb-5">Regency Prime, Jayabheri Pine Valley, Gachibowli, Hyderabad 500032. Allow extra time at peak hours — west Hyderabad traffic is heaviest on weekday mornings and evenings.</p>
      <a href="<?= gna_e(GNA_DIRECTIONS) ?>" target="_blank" rel="noopener" class="gna-btn gna-btn-primary" data-gna-track="directions">Get directions</a>
    </div>
    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4 text-[14.5px] leading-[1.65]">
      <div class="border gna-rule rounded-md p-5 bg-[#F8F5EF]"><p class="font-semibold text-navy mb-1">By air</p><p class="text-slate">From Rajiv Gandhi International Airport (Shamshabad), the Outer Ring Road leads to Gachibowli; allow about an hour by taxi, longer at peak times.</p></div>
      <div class="border gna-rule rounded-md p-5 bg-[#F8F5EF]"><p class="font-semibold text-navy mb-1">By train</p><p class="text-slate">Lingampally is the closest major station to Gachibowli. From Secunderabad, Hyderabad (Nampally) or Kacheguda, allow an hour or more by road.</p></div>
      <div class="border gna-rule rounded-md p-5 bg-[#F8F5EF]"><p class="font-semibold text-navy mb-1">By road</p><p class="text-slate">Gachibowli is on the western side of the city, close to the Outer Ring Road. Parking is available at Regency Prime.</p></div>
      <div class="border gna-rule rounded-md p-5 bg-[#F8F5EF]"><p class="font-semibold text-navy mb-1">Where to stay</p><p class="text-slate">Gachibowli, Kondapur and HITEC City have many hotels and serviced apartments. After surgery, staying near your hospital makes follow-up visits easier.</p></div>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20" aria-labelledby="h-common">
  <p class="gna-eyebrow text-steel mb-3">Common reasons patients travel</p>
  <h2 id="h-common" class="gna-serif gna-h2 text-navy mb-8">Treatments people travel for</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <?php foreach ([['TMJ arthroscopy', '/tmj-arthroscopy', 'For locked or painful jaw joints not helped by conservative care.'], ['Corrective jaw surgery', '/orthognathic-surgery', 'Single or double jaw surgery, planned with your orthodontist.'], ['Facial fracture repair', '/facial-injuries', 'Jaw, cheekbone, eye-socket and nasal fractures.'], ['Oral cancer surgery', '/oral-cancer-treatment', 'Surgery and reconstruction for mouth cancers.']] as [$t, $u, $d]): ?>
    <a href="<?= $u ?>" class="gna-card p-6 flex flex-col"><span class="gna-serif text-[23px] leading-tight text-navy mb-2"><?= $t ?></span><span class="text-[14px] leading-[1.6] text-slate grow"><?= $d ?></span><span class="mt-4 text-[12px] font-semibold text-steel">Learn more →</span></a>
    <?php endforeach; ?>
  </div>
  <p class="text-[14.5px] text-slate mt-8">Questions about cost or insurance? See <a href="/cost-and-insurance" class="underline underline-offset-2 text-navy font-medium">cost, insurance &amp; EMI</a>.</p>
</section>

<section class="bg-white border-y gna-rule">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-faq">
    <div class="lg:col-span-4">
      <p class="gna-eyebrow text-steel mb-3">Before you travel</p>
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
  </div>
</section>
<?php include $path_prefix . 'footer.php'; ?>
