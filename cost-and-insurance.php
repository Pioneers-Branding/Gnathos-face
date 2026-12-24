<?php
$path_prefix = '';
require_once __DIR__ . '/includes/config.php';
$page_title = 'Maxillofacial Surgery Cost, Insurance & EMI | Hyderabad';
$page_description = 'What maxillofacial treatment costs depend on, which procedures insurance usually covers, how cashless and EMI work, and how to get a written estimate.';
$canonical_url = 'https://gnathosface.com/cost-and-insurance';
$page_type = 'WebPage';
$breadcrumbs = [['Home', '/'], ['Cost, insurance & EMI', null]];
$hide_footer_cta = true; // this page carries its own estimate form
$page_faqs = [
    ['q' => 'Can you tell me the cost of my surgery over the phone?', 'a' => 'Only a very rough range, and often not even that. The cost depends on the exact procedure, the hospital, the room category and how long you stay, which can only be decided after an examination and any scans you need. After your consultation you receive a written, itemised estimate.'],
    ['q' => 'What is the consultation fee?', 'a' => 'The consultation fee is confirmed when you book your appointment. Ask the coordinator when you call or message us.'],
    ['q' => 'Does health insurance cover maxillofacial surgery?', 'a' => 'Surgery that treats a medical problem — such as a facial fracture, a jaw cyst or tumour, oral cancer, a locked jaw joint, sleep apnea or a jaw deformity that affects chewing or breathing — is often covered, subject to your policy terms, waiting periods and pre-authorisation. Purely cosmetic procedures are usually excluded. Out-patient items such as splints and braces are often not covered.'],
    ['q' => 'Which insurers offer cashless treatment?', 'a' => 'Cashless treatment is available with ' . implode(', ', GNA_INSURERS) . ', subject to policy terms and pre-authorisation at the partner hospital. If your insurer or third-party administrator (TPA) is not listed, ask us — reimbursement may still be possible.'],
    ['q' => 'Is EMI available for surgery?', 'a' => GNA_EMI_TEXT . ' The lender makes the final decision and may ask for identity and income documents.'],
    ['q' => 'I was injured in an accident. Do I sort out insurance first?', 'a' => 'No. Treatment comes first. Call the 24/7 facial trauma line, or 108 for a life-threatening emergency. The hospital insurance desk can start the cashless request alongside your care. Keep any police or medico-legal paperwork, as some insurers ask for it.'],
];
include $path_prefix . 'header-include.php';
include $path_prefix . 'header.php';

$gna_pay_for = [
    ['Consultation', 'Examination, discussion of options and a written plan. The fee is confirmed when you book.'],
    ['Investigations', 'Only what will change the plan — dental X-ray (OPG), CBCT or CT, MRI for the jaw joint, a sleep study, a biopsy or blood tests.'],
    ['Hospital &amp; surgery', 'Surgeon and anaesthetist, operating theatre, room category, nursing and length of stay at the NABH-accredited hospital.'],
    ['Implants &amp; materials', 'Titanium plates and screws, 3D-printed surgical splints, grafts or other materials your operation needs.'],
    ['Aftercare', 'Medicines, follow-up reviews and physiotherapy. Orthodontic treatment around jaw surgery is billed separately by the orthodontist.'],
];
$gna_costs = [
    ['TMJ disorders', 'Splint and physiotherapy (out-patient) vs. arthrocentesis, arthroscopy or open joint surgery; imaging such as MRI.', 'Hospital procedures are often covered when medically necessary; splints are usually out-patient costs.', '/blogs/tmj-treatment-cost-and-insurance-hyderabad/', 'TMJ cost guide'],
    ['Jaw surgery', 'Single or double jaw, chin surgery, 3D planning and splints, plates and screws, hospital stay.', 'Often covered when it corrects a functional problem (chewing, speech, breathing); braces usually are not.', '/blogs/jaw-surgery-cost-factors-hyderabad/', 'Jaw surgery cost guide'],
    ['Facial fractures', 'Number and site of fractures, plates, emergency admission and any ICU care.', 'Usually covered as accident treatment, subject to policy terms; medico-legal papers may be requested.', '/facial-trauma-emergency-hyderabad', '24/7 facial trauma'],
    ['Nose surgery', 'Functional (septoplasty) vs. cosmetic, first or revision surgery, cartilage grafts.', 'Septoplasty and post-injury repair may be covered; cosmetic rhinoplasty usually is not.', '/blogs/rhinoplasty-cost-hyderabad/', 'Rhinoplasty cost guide'],
    ['Oral cancer', 'Extent of surgery, neck dissection, reconstruction (flaps), ICU stay and further treatment.', 'Usually covered, subject to policy terms and pre-authorisation.', '/blogs/oral-cancer-surgery-and-reconstruction-guide/', 'Surgery &amp; reconstruction'],
    ['Cysts &amp; tumours', 'Size and site, bone grafting or reconstruction, laboratory (histopathology) tests.', 'Usually covered when treatment is in hospital.', '/cyst-and-tumors-treatment', 'Cyst &amp; tumour surgery'],
    ['Sleep apnea', 'Sleep study, oral appliance or airway / jaw advancement surgery.', 'Surgery is often covered when a sleep study confirms the diagnosis; appliances usually are not.', '/osa-treatment', 'Sleep apnea surgery'],
    ['Cosmetic procedures', 'Procedure type and extent; product and quantity for injectables.', 'Usually not covered by health insurance.', '/cosmetic-facial-surgery-treatment', 'Cosmetic procedures'],
];
$gna_steps = [
    ['Share your policy details', 'Bring your insurance card, policy number and photo ID to the consultation, or send them when your surgery is being planned.'],
    ['Pre-authorisation', 'The hospital insurance desk sends the surgeon\'s notes and the estimate to your insurer or TPA and requests cashless approval.'],
    ['Approval', 'The insurer confirms what it will pay. Timelines depend on your insurer and the rules set by IRDAI; we keep you updated.'],
    ['Surgery &amp; discharge', 'The approved amount is settled directly with the hospital. You pay only items your policy does not cover, such as co-payments, non-medical items or a room upgrade.'],
];
$gna_wa_est = gna_wa('Hello Gnathos team, I would like to understand the likely cost and insurance cover for my treatment.');
?>
<section class="border-b gna-rule">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 pt-8 md:pt-12 pb-14 md:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
    <div class="lg:col-span-7">
      <p class="gna-eyebrow text-steel mb-4">Patient information</p>
      <h1 class="gna-serif gna-h2-lg text-navy mb-5">Cost, insurance &amp; EMI for maxillofacial treatment in Hyderabad</h1>
      <p class="text-[16px] md:text-[17px] leading-[1.7] text-slate mb-8 max-w-2xl">There is no fixed price list for surgery, because no two treatment plans are the same. This page explains what you pay for, what changes the cost, which treatments insurance usually covers, how cashless and EMI work — and how to get a written estimate before you decide.</p>
      <div class="flex flex-col sm:flex-row flex-wrap gap-3">
        <a href="#estimate" class="gna-btn gna-btn-primary">Ask for an estimate</a>
        <a href="<?= gna_e($gna_wa_est) ?>" target="_blank" rel="noopener" class="gna-btn gna-btn-whatsapp">WhatsApp us</a>
        <a href="tel:<?= GNA_PHONE ?>" class="gna-btn gna-btn-outline" data-gna-track="call">Call <?= GNA_PHONE_DISP ?></a>
      </div>
    </div>
    <aside class="lg:col-span-5 bg-white border gna-rule rounded-md p-6 md:p-8" aria-label="At a glance">
      <p class="gna-eyebrow text-steel mb-5">At a glance</p>
      <dl class="space-y-4 text-[14.5px] leading-[1.55]">
        <div><dt class="font-semibold text-navy">Consultation fee</dt><dd class="text-slate">Confirmed when you book.</dd></div>
        <div><dt class="font-semibold text-navy">Surgical estimate</dt><dd class="text-slate">Given in writing after examination and planning.</dd></div>
        <div><dt class="font-semibold text-navy">Cashless insurance</dt><dd class="text-slate"><?= gna_e(implode(' · ', GNA_INSURERS)) ?> — subject to policy terms and pre-authorisation.</dd></div>
        <div><dt class="font-semibold text-navy">EMI</dt><dd class="text-slate"><?= gna_e(GNA_EMI_TEXT) ?></dd></div>
      </dl>
    </aside>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20" aria-labelledby="h-payfor">
  <p class="gna-eyebrow text-steel mb-3">Where the money goes</p>
  <h2 id="h-payfor" class="gna-serif gna-h2 text-navy mb-10">What you pay for</h2>
  <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
    <?php foreach ($gna_pay_for as $i => [$t, $d]): ?>
    <li class="border-t-2 border-steel pt-5">
      <p class="gna-eyebrow text-steel mb-2"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></p>
      <h3 class="gna-serif text-[23px] leading-tight text-navy mb-2"><?= $t ?></h3>
      <p class="text-[14px] leading-[1.6] text-slate"><?= $d ?></p>
    </li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="bg-white border-y gna-rule" aria-labelledby="h-bytreat">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20">
    <p class="gna-eyebrow text-steel mb-3">By treatment</p>
    <h2 id="h-bytreat" class="gna-serif gna-h2 text-navy mb-3">What changes the cost — and what insurance usually covers</h2>
    <p class="text-[15px] leading-[1.7] text-slate mb-8 max-w-3xl">A general guide only. Cover always depends on your policy wording, waiting periods, sub-limits and the insurer&rsquo;s pre-authorisation decision.</p>
    <div class="overflow-x-auto -mx-4 md:mx-0">
      <table class="w-full min-w-[760px] text-left text-[14px] leading-[1.55] border-collapse">
        <thead>
          <tr class="border-b-2 border-navy">
            <th scope="col" class="py-3 pr-4 gna-eyebrow text-navy w-[16%]">Treatment</th>
            <th scope="col" class="py-3 pr-4 gna-eyebrow text-navy w-[36%]">Main cost drivers</th>
            <th scope="col" class="py-3 pr-4 gna-eyebrow text-navy w-[32%]">Insurance (typical position)</th>
            <th scope="col" class="py-3 gna-eyebrow text-navy w-[16%]">Read more</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($gna_costs as [$t, $drivers, $ins, $u, $l]): ?>
          <tr class="border-b gna-rule align-top">
            <th scope="row" class="py-4 pr-4 font-semibold text-navy"><?= $t ?></th>
            <td class="py-4 pr-4 text-slate"><?= $drivers ?></td>
            <td class="py-4 pr-4 text-slate"><?= $ins ?></td>
            <td class="py-4"><a href="<?= $u ?>" class="text-steel font-semibold underline underline-offset-2"><?= $l ?></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-cashless">
  <div class="lg:col-span-4">
    <p class="gna-eyebrow text-steel mb-3">Health insurance</p>
    <h2 id="h-cashless" class="gna-serif gna-h2 text-navy mb-4">How cashless treatment works</h2>
    <p class="text-[15px] leading-[1.7] text-slate mb-4">Cashless treatment is available with <?= gna_e(implode(', ', GNA_INSURERS)) ?> at our partner hospitals, subject to policy terms and pre-authorisation.</p>
    <p class="text-[15px] leading-[1.7] text-slate">If you have a different insurer, a TPA card, or an employer or government scheme, tell us before your surgery is booked. We will check whether the planned hospital is in your network, or whether you will need to claim reimbursement afterwards.</p>
  </div>
  <ol class="lg:col-span-8 space-y-4">
    <?php foreach ($gna_steps as $i => [$t, $d]): ?>
    <li class="flex gap-5 bg-white border gna-rule rounded-md p-5 md:p-6">
      <span class="gna-serif text-[30px] leading-none text-steel w-8 shrink-0"><?= $i + 1 ?></span>
      <span><span class="block font-semibold text-navy text-[16px] mb-1"><?= $t ?></span><span class="block text-[14.5px] leading-[1.65] text-slate"><?= $d ?></span></span>
    </li>
    <?php endforeach; ?>
    <li class="text-[14px] leading-[1.65] text-slate pl-1"><strong class="text-navy">What to bring:</strong> insurance card or policy number, photo ID, previous reports and scans, and — after an accident — any police or medico-legal papers you were given.</li>
  </ol>
</section>

<section id="estimate" class="gna-cta-band gna-on-dark scroll-mt-28" aria-labelledby="h-estimate">
  <div class="max-w-[1280px] mx-auto px-4 md:px-8 py-16 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
    <div class="lg:col-span-6">
      <p class="gna-eyebrow text-[#a9cbd9] mb-4">Written estimate</p>
      <h2 id="h-estimate" class="gna-serif gna-h2 text-white mb-5">Ask for an estimate you can rely on.</h2>
      <p class="text-[15px] md:text-[16px] leading-[1.7] text-white/80 max-w-xl mb-6">After your consultation and any scans, you receive an itemised estimate: the procedure, the hospital and room category, expected length of stay, implants and materials, and what your insurance is likely to pay. Leave your details and a coordinator will call you to arrange the consultation.</p>
      <ul class="text-[14px] text-white/80 space-y-2 mb-8">
        <li>— No obligation to go ahead with treatment</li>
        <li>— Insurance and EMI questions answered before you decide</li>
        <li>— Second opinions on a plan from another hospital are welcome</li>
      </ul>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="tel:<?= GNA_PHONE ?>" class="gna-btn gna-btn-light" data-gna-track="call">Call <?= GNA_PHONE_DISP ?></a>
        <a href="<?= gna_e($gna_wa_est) ?>" target="_blank" rel="noopener" class="gna-btn gna-btn-ghost-light">WhatsApp</a>
      </div>
    </div>
    <div class="lg:col-span-6 bg-white/[0.04] border border-white/15 rounded-md p-6 md:p-8">
      <?php $form_variant = 'compact'; $form_topic = ''; $form_on_dark = true; include __DIR__ . '/includes/lead-form.php'; ?>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 md:px-8 py-14 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10" aria-labelledby="h-faq">
  <div class="lg:col-span-4">
    <p class="gna-eyebrow text-steel mb-3">Questions</p>
    <h2 id="h-faq" class="gna-serif gna-h2 text-navy">Cost &amp; insurance FAQs</h2>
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
<?php include $path_prefix . 'footer.php'; ?>
