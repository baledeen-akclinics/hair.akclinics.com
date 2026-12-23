<?php
/**
 * AK Clinics — BRAND landing page  (GS_BRAND_Defence campaign)
 * URL:  https://hair.akclinics.com/landing/hair-transplant/ak-clinics
 * Optional: ?city=ludhiana | delhi | bangalore  -> preselects that clinic, swaps phone/WhatsApp, puts that clinic first.
 *
 * Built from the same sections + CSS classes as the live candidacy/cost pages (assets/style.css?v=2),
 * so it looks identical. Replaces brand-clinic.php and ludhiana-locations.php — ship only this file.
 *
 * Controller sets (same names as the other templates):
 * @var string $brand_city      '' (default) | 'ludhiana' | 'delhi' | 'bangalore'  — from ?city=, whitelist it
 * @var array  $seo             title / description / canonical
 * @var string $asset_base      https://hair.akclinics.com/landing/hair-transplant/
 * @var string $css_url         $asset_base.'assets/style.css?v=2'
 * @var string $script_url      $asset_base.'assets/script.js'
 * @var string $submit_url      https://hair.akclinics.com/submit-lead
 * @var string $thanks_url      https://hair.akclinics.com/thank-you
 * @var string $page_type       'hair-transplant-brand'
 * @var string $location_slug   $brand_city ?: 'all'
 * @var string|int|null $campaign_id   CRM lead_source id for this page (live pages use e.g. 170)
 * @var string $source_id
 * @var string $service         'Hair transplant'
 * @var string $landing_page    canonical URL
 * @var array  $clinic_options  ['delhi'=>['city_api'=>'Delhi','label'=>'Delhi'], 'bangalore'=>['city_api'=>'Bangalore','label'=>'Bengaluru'], 'ludhiana'=>['city_api'=>'Ludhiana','label'=>'Ludhiana']]
 *
 * TRACKING: the Google Ads form conversion fires ONLY from landing-forms.js / landing-calculator.js on a successful
 * submit. Call / WhatsApp / Directions use akTrack(), which never returns false (the live pages' `return
 * gtag_report_conversion();` cancels the tap). Paste separate conversion labels into AKC_CLICK_CONVERSIONS to
 * count taps in Google Ads.
 */

$img = rtrim($asset_base, '/') . '/image/';

$cities = [
  'ludhiana'  => ['name' => 'Ludhiana',  'tel' => '+917087045805', 'tel_display' => '+91 70870 45805', 'wa' => 'https://wa.me/917087045805'],
  'delhi'     => ['name' => 'Delhi',     'tel' => '+917087046120', 'tel_display' => '+91 70870 46120', 'wa' => 'https://wa.me/917087046120'],
  'bangalore' => ['name' => 'Bangalore', 'tel' => '+917087001629', 'tel_display' => '+91 70870 01629', 'wa' => 'https://wa.akclinics.com/AKC1285'],
];
// Default (no ?city=): main number (override via .env BRAND_MAIN_PHONE / BRAND_MAIN_PHONE_DISPLAY)
// + the WhatsApp shortlink used on the live pages.
$mainPhone        = preg_replace('/\D+/', '', (string) env('BRAND_MAIN_PHONE', '9779944207'));
$mainPhoneDisplay = (string) env('BRAND_MAIN_PHONE_DISPLAY', '+91 97799 44207');
$default = ['name' => '', 'tel' => '+91' . substr($mainPhone, -10), 'tel_display' => $mainPhoneDisplay, 'wa' => 'https://wa.akclinics.com/AKC1285'];

$sel   = isset($cities[$brand_city ?? '']) ? $brand_city : '';
$cur   = $sel ? $cities[$sel] : $default;
$track = $sel ? $cities[$sel]['name'] : 'all';

/* Clinic directory. Rows with an empty value are NOT shown on the page, so only fill what is confirmed.
   photo   : file in /landing/hair-transplant/image/ (landscape, ~1200x800 .webp). Empty = branded placeholder panel.
   hours   : e.g. 'Mon–Sat, 10am–7pm'            ⚠️ CONFIRM per clinic
   services: e.g. 'Consultation, hair transplant procedures and follow-ups'   ⚠️ CONFIRM per clinic
   parking : e.g. 'Parking available'            ⚠️ CONFIRM per clinic */
$clinics = [
  ['id' => 'ldh-sarabha', 'city' => 'ludhiana', 'area' => 'Sarabha Nagar',
   'address' => '51-E, Sarabha Nagar, Opp Kipps Market, Ludhiana, Punjab 141001',
   'maps' => 'https://www.google.com/maps/search/?api=1&query=AK+Clinics+51-E+Sarabha+Nagar+Ludhiana+141001',
   'photo' => 'ludhiana-sarabha-nagar.webp', 'hours' => '', 'services' => '', 'parking' => ''],
  ['id' => 'ldh-aggar', 'city' => 'ludhiana', 'area' => 'Aggar Nagar',
   'address' => '60, Canal Rd, South End, Aggar Nagar, Ludhiana, Punjab 141012',
   'maps' => 'https://www.google.com/maps/search/?api=1&query=AK+Clinics+60+Canal+Road+Aggar+Nagar+Ludhiana+141012',
   'photo' => 'ludhiana-aggar-nagar.webp', 'hours' => '', 'services' => '', 'parking' => ''],
  ['id' => 'del-gk1', 'city' => 'delhi', 'area' => 'Greater Kailash-1',
   'address' => 'M-20, GK-I, Near M Block Market, Delhi 110048',
   'maps' => 'https://www.google.com/maps/search/?api=1&query=AK+Clinics+M-20+Greater+Kailash+1+New+Delhi+110048',
   'photo' => 'delhi-clinic.webp', 'hours' => '', 'services' => '', 'parking' => ''],
  ['id' => 'blr-indiranagar', 'city' => 'bangalore', 'area' => 'Indiranagar',
   'address' => '149, 10th Cross Rd, Indiranagar, Bengaluru 560038',
   'maps' => 'https://www.google.com/maps/search/?api=1&query=AK+Clinics+100+Feet+Road+Indiranagar+Bengaluru',
   'photo' => 'bangalore-indiranagar.webp', 'hours' => '', 'services' => '', 'parking' => ''],
];
$activeCity = $sel ?: 'ludhiana';
$byCity = [];
foreach ($clinics as $c) { $byCity[$c['city']][] = $c; }

// Responsive <picture> helper — fixes the broken srcset on the live pages (",,,">" + stray URL text)
function ak_pic($base, $name, $alt, $w = 740, $h = 908) {
  $s = [];
  foreach ([360, 740, 980, 1080] as $size) { $s[] = $base . $name . '-' . $size . '.webp ' . $size . 'w'; }
  return '<picture><source type="image/webp" srcset="' . esc(implode(', ', $s), 'attr') . '" sizes="(max-width: 480px) 360px, (max-width: 1024px) 740px, (max-width: 1440px) 980px, 1080px">'
       . '<img src="' . esc($base . $name . '-740.webp', 'attr') . '" alt="' . esc($alt, 'attr') . '" loading="lazy" decoding="async" width="' . $w . '" height="' . $h . '"></picture>';
}
$chev = '<svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="#111" stroke-width="2" /></svg>';
$waIcon = '<svg class="wa-icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.89 9.88m8.41-18.3A11.81 11.81 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.48-8.41"/></svg>';
$tc = fn($name) => esc(json_encode($name), 'attr'); // safe JS string inside onclick
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($seo['title']) ?></title>
  <meta name="description" content="<?= esc($seo['description'], 'attr') ?>">
  <link rel="canonical" href="<?= esc($seo['canonical']) ?>" />

  <style>
    html{box-sizing:border-box}
    *,*:before,*:after{box-sizing:inherit}
    body{margin:0;background:#fff;color:#0f172a;
         font:400 16px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
    img{max-width:100%;height:auto;display:block}
    a{color:inherit;text-decoration:none}
    h1{font-size:28px;font-weight:800;line-height:1.2;margin:12px 0 8px}
    h2{font-size:22px;font-weight:700;margin:10px 0 6px}
    h3{font-size:18px;font-weight:700;margin:10px 0 6px}
    p{margin:8px 0}
    .container{max-width:1040px;margin:0 auto;padding:12px 16px}
    .hero{padding:16px 16px 20px}
    .form-card{background:#fff;border:1px solid #e6e8ee;border-radius:12px;padding:12px;box-shadow:0 8px 24px rgba(2,8,20,.06)}
    .input, select{width:100%;padding:12px;border:1px solid #d9dee8;border-radius:10px}
    .fonts-loaded body{font-family:"Inter",system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
    .fonts-loaded h1,.fonts-loaded h2,.fonts-loaded h3{letter-spacing:-.01em}
    /* brand-page additions (only new elements; everything else uses style.css) */
    .official-tag{display:block;font-size:18px;font-weight:700;letter-spacing:.02em;color:#fd7e14;margin-top:6px}
    .quick-actions{display:flex;flex-wrap:wrap;gap:10px;margin:14px 0 4px}
    .qa-btn{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;padding:11px 16px;border-radius:10px;border:1px solid #e6e8ee;background:#fff;color:#0f172a}
    .qa-btn.call{background:#0f172a;border-color:#0f172a;color:#fff}
    .qa-btn.wa{background:#1fa855;border-color:#1fa855;color:#fff}
    .qa-btn .wa-icon{width:18px;height:18px}
    .qa-btn.primary{background:var(--brand,#fd7e14);border-color:var(--brand,#fd7e14);color:#fff;font-size:16px;padding:13px 22px}
    @media (max-width:720px){.qa-btn.primary{display:flex;justify-content:center;width:100%}}
    .form-fine{font-size:12px;color:#64748b;margin:10px 2px 0}
    /* Our Clinics — city tabs + one feature panel */
    .cl-tabs{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin:18px 0 16px}
    .cl-tab{font:inherit;font-weight:700;font-size:15px;padding:9px 18px;border-radius:999px;border:1px solid #e6e8ee;background:#fff;color:#0f172a;cursor:pointer}
    .cl-tab[aria-selected="true"]{background:var(--brand,#fd7e14);border-color:var(--brand,#fd7e14);color:#fff}
    .cl-panel{display:grid;grid-template-columns:1.1fr 1fr;background:#fff;border:1px solid #e6e8ee;border-radius:18px;overflow:hidden;box-shadow:0 10px 28px rgba(2,8,20,.06)}
    .cl-panel[hidden]{display:none}
    .cl-media{position:relative;min-height:320px;background:#eef1f6}
    .cl-media img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
    .cl-media.ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;background:linear-gradient(135deg,#fd7e14,#d9650a);color:#fff;text-align:center;padding:24px}
    .cl-media.ph .brand-badge{width:56px;height:56px;font-size:22px;background:#fff;color:#d9650a;border-radius:14px;display:flex;align-items:center;justify-content:center;font-weight:800}
    .cl-media.ph strong{font-size:22px}
    .cl-media.ph span{font-size:14px;opacity:.9}
    .cl-body{padding:26px}
    .cl-branches{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px}
    .cl-branch{font:inherit;font-weight:700;font-size:13px;padding:6px 12px;border-radius:8px;border:0;background:#f1f3f7;color:#475467;cursor:pointer}
    .cl-branch[aria-pressed="true"]{background:#fff1e6;color:#d9650a}
    .cl-city{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--brand,#fd7e14);margin:0 0 4px}
    .cl-body h3{font-size:22px;margin:0 0 14px}
    .cl-row{display:flex;gap:10px;align-items:flex-start;font-size:15px;color:#475467;margin:0 0 10px}
    .cl-row svg{flex-shrink:0;width:18px;height:18px;margin-top:2px;color:var(--brand,#fd7e14)}
    .cl-dir{display:inline-block;font-weight:700;font-size:14px;color:#0a67a3;margin:4px 0 18px}
    .cl-cta{display:inline-block;font:inherit;font-weight:700;font-size:16px;padding:13px 26px;border-radius:10px;border:0;background:var(--brand,#fd7e14);color:#fff;cursor:pointer}
    .cl-cta:hover,.cl-cta:focus-visible{filter:brightness(.95)}
    @media (max-width:820px){
      .cl-panel{grid-template-columns:1fr}
      .cl-media{min-height:200px}
      .cl-body{padding:20px}
      .cl-body h3{font-size:20px}
      .cl-cta{display:block;width:100%;text-align:center}
    }
    /* Clinic booking popup (reuses the hero form #lead_otp — one form, one tracking path) */
    .ak-modal{position:fixed;inset:0;z-index:1000;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,.55)}
    .ak-modal.open{display:flex}
    .ak-modal-box{position:relative;width:100%;max-width:420px;max-height:calc(100vh - 32px);overflow:auto;background:#fff;border-radius:14px;padding:22px 18px 18px;box-shadow:0 20px 50px rgba(2,8,20,.25)}
    .ak-modal-box h3{margin:0 0 4px;padding-right:28px}
    .ak-modal-box .sub{margin:0 0 14px;font-size:14px;color:var(--muted,#667085)}
    .ak-modal-close{position:absolute;top:10px;right:12px;border:0;background:none;font-size:26px;line-height:1;color:#64748b;cursor:pointer}
    body.ak-modal-on{overflow:hidden}
  </style>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" media="print" onload="this.media='all'" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>

  <link rel="stylesheet" href="https://unpkg.com/swiper@9/swiper-bundle.min.css" media="print" onload="this.media='all'">
  <link rel="preload" href="<?= esc($css_url) ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link rel="stylesheet" href="<?= esc($css_url) ?>"></noscript>

  <script>
    if ('fonts' in document) { document.fonts.ready.then(function(){ document.documentElement.classList.add('fonts-loaded'); }); }
  </script>

  <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
  <script defer src="https://www.googletagmanager.com/gtag/js?id=G-LV9XNCGB6Q"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }
    (function initAnalytics(){
      function runConfig(){
        var baseCfg = { send_page_view: false, transport_type: 'beacon' };
        gtag('js', new Date());
        gtag('config', 'AW-1014342854', baseCfg);
        gtag('config', 'G-LV9XNCGB6Q', baseCfg);
        gtag('config', 'G-1C8G5MSX42', baseCfg);
        window.addEventListener('load', function(){ gtag('event', 'page_view'); }, { once: true });
      }
      if ('requestIdleCallback' in window) { requestIdleCallback(runConfig, { timeout: 3000 }); } else { setTimeout(runConfig, 1500); }
    })();
  </script>
  <script>
  /* Form-lead conversion — called by landing-forms.js / landing-calculator.js on SUCCESSFUL submit only. Never attach to buttons. */
  function gtag_report_conversion(url) {
    gtag('event', 'conversion', { 'send_to': 'AW-1014342854/vP56COnJqXMQxsnW4wM' });
    return false;
  }
  /* Button taps. Returns nothing, so tel: / WhatsApp / Maps always open.
     To count taps in Google Ads, create separate conversion actions and paste their send_to labels below. */
  var AKC_CLICK_CONVERSIONS = { call: '', whatsapp: '', directions: '' };
  function akTrack(kind, city) {
    try {
      gtag('event', 'lp_click', { click_type: kind, clinic_city: city, page_type: <?= json_encode($page_type) ?>, transport_type: 'beacon' });
      if (AKC_CLICK_CONVERSIONS[kind]) { gtag('event', 'conversion', { send_to: AKC_CLICK_CONVERSIONS[kind], transport_type: 'beacon' }); }
    } catch (e) {}
  }
  </script>
</head>

<body class="push-bottom">

    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div>AK Clinics<?= $sel ? ' ' . esc($cur['name']) : '' ?> · Founded by Dr Kapil Dua &amp; Dr Aman Dua</div>
            <div><a href="tel:<?= esc($cur['tel'], 'attr') ?>" onclick="akTrack('call', <?= $tc($track) ?>)">Call: <?= esc($cur['tel_display']) ?></a></div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container row">
            <div class="brand"><img src="<?= esc($img) ?>ak-logo.svg" alt="AK Clinics" width="143" height="40" style="height:40px;width:auto;display:block"></div>
            <nav class="nav" aria-label="Primary">
                <a href="#clinics">Clinics</a><a href="#results">Results</a><a href="#treatments">Treatments</a><a href="#doctors">Doctors</a><a href="#testimonials">Patient Stories</a><a href="#faq">FAQ</a>
            </nav>
            <a class="cta-btn" href="#assessment">Book Consultation</a>
            <button id="hamb" class="hamburger"><span></span></button>
        </div>
        <nav id="mnav" class="mnav">
            <a href="#clinics" onclick="toggleMenu(false)">Clinics</a>
            <a href="#results" onclick="toggleMenu(false)">Results</a>
            <a href="#treatments" onclick="toggleMenu(false)">Treatments</a>
            <a href="#doctors" onclick="toggleMenu(false)">Doctors</a>
            <a href="#testimonials" onclick="toggleMenu(false)">Patient Stories</a>
            <a href="#faq" onclick="toggleMenu(false)">FAQ</a>
            <a href="#assessment" onclick="toggleMenu(false)" style="color:#fd7e14;font-weight:800">Book Consultation</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="container hero-wrap">
            <div>
                <span class="official-tag">AK Clinics · Since 2008</span>
                <h1>Hair Transplant Clinics in India: Ludhiana, Delhi &amp; Bangalore</h1>
                <p>Book a hair transplant consultation at your nearest AK Clinics. Founded in 2008 by Dr Kapil Dua and Dr Aman Dua, with four clinics following the same clinical protocols.</p>
                <ul class="hero-list">
                    <li>Founded by Dr Kapil Dua &amp; Dr Aman Dua</li>
                    <li>Trademarked Bio-FUE technique</li>
                    <li>5,000+ procedures performed</li>
                    <li>4 clinics: Ludhiana (2), Delhi &amp; Bangalore</li>
                    <li>Hair transplant from ₹60,000 onwards, confirmed after your assessment</li>
                </ul>
                <div class="quick-actions">
                    <a class="qa-btn primary" href="#clinics" onclick="akTrack('find_clinic', <?= $tc($track) ?>)">Find Your Nearest Clinic →</a>
                </div>
            </div>
            <aside class="form-card" id="assessment">
                <h3>Book Your Consultation</h3>
                <form id="lead_otp" style="display:grid;gap:12px">
                    <input type="hidden" name="lp_url" value="<?= esc(base_url()) ?>" />
                    <input type="hidden" name="lead_source" value="<?= esc($campaign_id ?? $source_id, 'attr') ?>">
                    <input type="hidden" name="page_type" value="<?= esc($page_type, 'attr') ?>">
                    <input type="hidden" name="location_slug" value="<?= esc($location_slug, 'attr') ?>">
                    <input type="hidden" name="service" value="<?= esc($service, 'attr') ?>">
                    <input type="hidden" name="paid_lead" value="yes">
                    <input type="hidden" name="utm_source" value="">
                    <input type="hidden" name="utm_medium" value="">
                    <input type="hidden" name="utm_campaign" value="">
                    <input type="hidden" name="utm_content" value="">
                    <input type="hidden" name="utm_term" value="">
                    <input type="hidden" name="gclid" value="">
                    <input type="hidden" name="fbclid" value="">
                    <input type="hidden" name="first_touch_source" value="">
                    <input type="hidden" name="first_touch_medium" value="">
                    <input type="hidden" name="first_touch_channel" value="">
                    <input type="hidden" name="first_touch_campaign" value="">
                    <input type="hidden" name="first_touch_referrer" value="">
                    <input type="hidden" name="first_touch_landing_page" value="">
                    <input type="hidden" name="first_touch_at" value="">
                    <input type="hidden" name="last_touch_source" value="">
                    <input type="hidden" name="last_touch_medium" value="">
                    <input type="hidden" name="last_touch_channel" value="">
                    <input type="hidden" name="last_touch_campaign" value="">
                    <input type="hidden" name="last_touch_referrer" value="">
                    <input type="hidden" name="last_touch_landing_page" value="">
                    <input type="hidden" name="last_touch_at" value="">
                    <input type="hidden" name="page_url" value="<?= esc($landing_page) ?>">

                    <input class="input" placeholder="Enter Name" name="name">
                    <label id="name-error" class="error" for="name"></label>

                    <input class="input" type="tel" placeholder="Enter Phone Number" name="mobile_no" minlength="10" maxlength="10" oninput='this.value=this.value.replace(/[^0-9]/g,"")'>
                    <label id="mobile_no-error" class="error" for="mobile_no"></label>

                    <input class="input" placeholder="Enter Email" name="email">

                    <select id="city" name="cliniccity" class="input">
                        <option value="">Clinic Location</option>
                        <?php foreach ($clinic_options as $slug => $opt): ?>
                        <option value="<?= esc($opt['city_api'], 'attr') ?>" <?= $sel === $slug ? 'selected' : '' ?>><?= esc($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label class="consent-label" style="display:flex;gap:8px;align-items:flex-start;font-size:13px;line-height:1.4;cursor:pointer;color:#444">
                        <input type="checkbox" name="contact_consent" value="1" required style="margin-top:3px;flex-shrink:0">
                        <span>I agree to be contacted by AK Clinics via call, SMS, WhatsApp, or email regarding my enquiry.</span>
                    </label>
                    <label id="contact_consent-error" class="error contact-consent-error" for="contact_consent" style="display:none"></label>

                    <button type="submit" class="btn-primary">Submit Now<i class="fas fa-arrow-right"></i></button>
                </form>
                <p class="form-fine">Consultations are paid. Our team will tell you the consultation charge before booking your slot.</p>
            </aside>
        </div>
        <div class="ticker">
            <div class="container">
                <div class="t-track">
                    <div class="t-item"><span class="t-icon">✔</span>Founded in 2008 by Dr Kapil Dua &amp; Dr Aman Dua</div>
                    <div class="t-item"><span class="t-icon">✔</span>Trademarked Bio-FUE Technique</div>
                    <div class="t-item"><span class="t-icon">✔</span>Doctor-Led Assessment</div>
                    <div class="t-item"><span class="t-icon">✔</span>Follow-Ups from Week 1 to Month 12</div>
                    <div class="t-item"><span class="t-icon">✔</span>4 Clinics in Ludhiana, Delhi &amp; Bangalore</div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS STRIP (verified figures only) -->
    <section class="section" id="stats" style="padding:28px 0">
        <div class="container">
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;text-align:center">
                <div><div style="font-size:28px;font-weight:800;color:var(--brand)">2008</div><div style="color:var(--muted);font-size:14px">Founded</div></div>
                <div><div style="font-size:28px;font-weight:800;color:var(--brand)">5,000+</div><div style="color:var(--muted);font-size:14px">Procedures Performed</div></div>
                <div><div style="font-size:28px;font-weight:800;color:var(--brand)">4</div><div style="color:var(--muted);font-size:14px">Clinics</div></div>
                <div><div style="font-size:28px;font-weight:800;color:var(--brand)">3</div><div style="color:var(--muted);font-size:14px">Cities</div></div>
            </div>
        </div>
    </section>
    <style>@media (max-width:720px){#stats .container>div{grid-template-columns:repeat(2,1fr)!important}}</style>

    <!-- CLINICS — city tabs + one feature panel. All 4 panels are in the HTML (good for SEO); JS only shows/hides. -->
    <?php
      $ico = [
        'pin'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.1-7-11a7 7 0 1 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>',
        'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'steth' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 3v6a4 4 0 0 0 8 0V3"/><path d="M10 13v3a5 5 0 0 0 10 0v-2"/><circle cx="20" cy="12" r="2"/></svg>',
        'car'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 16V11l2-5h10l2 5v5"/><path d="M3 16h18v3H3z"/><circle cx="7.5" cy="16" r="1.5"/><circle cx="16.5" cy="16" r="1.5"/></svg>',
      ];
    ?>
    <section class="section" id="clinics" style="background:#f8f9fb">
        <div class="container">
            <h2 class="section-title" style="text-align:center;margin:0 0 6px">Our Clinics</h2>
            <p class="lead" style="text-align:center">Choose your city and book a consultation. Our team will call you to confirm a time.</p>

            <div class="cl-tabs" role="tablist" aria-label="Choose your city">
                <?php foreach ($byCity as $cityKey => $list): ?>
                <button type="button" class="cl-tab" role="tab" data-city="<?= esc($cityKey, 'attr') ?>"
                        aria-selected="<?= $cityKey === $activeCity ? 'true' : 'false' ?>"><?= esc($cities[$cityKey]['name']) ?></button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($byCity as $cityKey => $list): foreach ($list as $i => $c):
                $ci  = $cities[$cityKey];
                $api = $clinic_options[$cityKey]['city_api'] ?? $ci['name'];
                $show = ($cityKey === $activeCity && $i === 0); ?>
            <div class="cl-panel" role="tabpanel" data-city="<?= esc($cityKey, 'attr') ?>" data-id="<?= esc($c['id'], 'attr') ?>"<?= $show ? '' : ' hidden' ?>>
                <?php if (!empty($c['photo'])): ?>
                <div class="cl-media"><img src="<?= esc($img . $c['photo'], 'attr') ?>" alt="AK Clinics <?= esc($c['area'], 'attr') ?>, <?= esc($ci['name'], 'attr') ?>" loading="lazy" decoding="async"></div>
                <?php else: ?>
                <div class="cl-media ph"><div class="brand-badge">AK</div><strong>AK Clinics <?= esc($c['area']) ?></strong><span><?= esc($ci['name']) ?></span></div>
                <?php endif; ?>
                <div class="cl-body">
                    <?php if (count($list) > 1): ?>
                    <div class="cl-branches">
                        <?php foreach ($list as $b): ?>
                        <button type="button" class="cl-branch" data-target="<?= esc($b['id'], 'attr') ?>" aria-pressed="<?= $b['id'] === $c['id'] ? 'true' : 'false' ?>"><?= esc($b['area']) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="cl-city"><?= esc($ci['name']) ?></p>
                    <?php endif; ?>
                    <h3>AK Clinics, <?= esc($c['area']) ?></h3>
                    <div class="cl-row"><?= $ico['pin'] ?><span><?= esc($c['address']) ?></span></div>
                    <?php if (!empty($c['hours'])): ?><div class="cl-row"><?= $ico['clock'] ?><span><?= esc($c['hours']) ?></span></div><?php endif; ?>
                    <?php if (!empty($c['services'])): ?><div class="cl-row"><?= $ico['steth'] ?><span><?= esc($c['services']) ?></span></div><?php endif; ?>
                    <?php if (!empty($c['parking'])): ?><div class="cl-row"><?= $ico['car'] ?><span><?= esc($c['parking']) ?></span></div><?php endif; ?>
                    <a class="cl-dir" href="<?= esc($c['maps'], 'attr') ?>" target="_blank" rel="noopener" onclick="akTrack('directions', <?= $tc($ci['name']) ?>)">Get directions →</a><br>
                    <button type="button" class="cl-cta js-book-clinic" data-city="<?= esc($api, 'attr') ?>"
                            data-clinic="<?= esc('AK Clinics ' . $c['area'] . ', ' . $ci['name'], 'attr') ?>">Book at <?= esc($c['area']) ?></button>
                </div>
            </div>
            <?php endforeach; endforeach; ?>
        </div>
    </section>
    <script>
    (function(){
      var tabs = document.querySelectorAll('.cl-tab'), panels = document.querySelectorAll('.cl-panel');
      function show(id){ panels.forEach(function(p){ p.hidden = p.getAttribute('data-id') !== id; }); }
      tabs.forEach(function(t){
        t.addEventListener('click', function(){
          tabs.forEach(function(x){ x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
          var first = document.querySelector('.cl-panel[data-city="' + t.getAttribute('data-city') + '"]');
          if (first) show(first.getAttribute('data-id'));
        });
      });
      document.querySelectorAll('.cl-branch').forEach(function(b){
        b.addEventListener('click', function(){ show(b.getAttribute('data-target')); });
      });
    })();
    </script>

    <!-- Tabs / RESULTS -->
    <section class="section" id="results">
        <div class="container">
            <div class="section-head"><h2 class="section-title">Patient Results at AK Clinics</h2></div>
            <p class="lead">Since 2008 • 5,000+ procedures • Trademarked Bio-FUE technique. Individual results vary.</p>

            <div class="tabbar">
                <button class="pill active" data-tab="tab-r">Results</button>
                <button class="pill" data-tab="tab-w">About AK Clinics</button>
                <button class="pill" data-tab="tab-t">Why Choose Us</button>
            </div>

            <div id="tab-r" class="tabp">
                <div class="swiper" id="resultsSwiper">
                    <div class="swiper-wrapper">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="swiper-slide">
                            <div class="ba-card">
                                <div class="ba-row">
                                    <div class="im"><?= ak_pic($img, $i . '-before', 'Before — patient ' . $i, 740, 900) ?></div>
                                    <div class="im"><?= ak_pic($img, $i . '-after', 'After — patient ' . $i, 740, 900) ?></div>
                                </div>
                                <div class="ba-meta"><span>BEFORE</span><span style="color:#0a67a3">AFTER</span></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="caro-controls pin-top-right">
                    <button class="caro-btn" id="resultsPrev" title="Previous"><span>‹</span></button>
                    <button class="caro-btn" id="resultsNext" title="Next"><span>›</span></button>
                </div>
            </div>

            <div id="tab-w" class="tabp" style="display:none">
                <div class="grid-2">
                    <img src="<?= esc($img . 'delhi-clinic.webp', 'attr') ?>" alt="AK Clinics" loading="lazy">
                    <div>
                        <h3 style="margin:0 0 10px">About AK Clinics</h3>
                        <p style="margin:0 0 10px;color:#667085">AK Clinics was founded in 2008 by Dr Kapil Dua, a hair transplant surgeon, and Dr Aman Dua, a dermatologist. Today it has four clinics: two in Ludhiana, one in Delhi and one in Bangalore.</p>
                        <p style="margin:0 0 10px;color:#667085">Every clinic follows the same clinical protocols, uses AK Clinics' trademarked Bio-FUE technique, and tracks every patient on the same aftercare schedule.</p>
                    </div>
                </div>
            </div>

            <div id="tab-t" class="tabp" style="display:none">
                <div class="grid-2">
                    <img src="<?= esc($img . 'why-ak-clinics.webp', 'attr') ?>" alt="Why choose AK Clinics" loading="lazy" style="display:block;width:100%;border-radius:14px;overflow:hidden" />
                    <div>
                        <h3 style="margin:0 0 10px">Why Choose AK Clinics?</h3>
                        <ul class="ul-check">
                            <li>Founded and led by Dr Kapil Dua and Dr Aman Dua</li>
                            <li>Doctor-led assessment before any procedure is recommended</li>
                            <li>Since 2008, with 5,000+ procedures performed</li>
                            <li>Trademarked Bio-FUE technique</li>
                            <li>Clear cost estimate after your assessment, with no hidden charges</li>
                            <li>Follow-ups at week 1 and months 1, 3, 6 and 9–12</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESS / JOURNEY -->
    <section class="section" id="process" style="background:#f8f9fb">
        <div class="container">
            <div class="section-head"><h2 class="section-title">Your Hair Transplant Journey</h2></div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-top:18px">
                <div class="d-card" style="padding:18px"><div style="color:var(--brand);font-weight:800;font-size:13px;margin-bottom:6px">STEP 1</div><strong>Book &amp; Assessment</strong><p style="color:var(--muted);font-size:14px;margin-top:6px">A doctor from our team checks your hair-loss pattern, donor area and medical history.</p></div>
                <div class="d-card" style="padding:18px"><div style="color:var(--brand);font-weight:800;font-size:13px;margin-bottom:6px">STEP 2</div><strong>Plan &amp; Cost</strong><p style="color:var(--muted);font-size:14px;margin-top:6px">A treatment plan built around the grafts you need, with your cost estimate.</p></div>
                <div class="d-card" style="padding:18px"><div style="color:var(--brand);font-weight:800;font-size:13px;margin-bottom:6px">STEP 3</div><strong>Procedure Day</strong><p style="color:var(--muted);font-size:14px;margin-top:6px">Performed by the doctor-led surgical team at your chosen AK Clinics.</p></div>
                <div class="d-card" style="padding:18px"><div style="color:var(--brand);font-weight:800;font-size:13px;margin-bottom:6px">STEP 4</div><strong>Structured Aftercare</strong><p style="color:var(--muted);font-size:14px;margin-top:6px">Progress tracked at week 1 and months 1, 3, 6 and 9–12.</p></div>
            </div>
        </div>
    </section>
    <style>@media (max-width:900px){#process .container>div{grid-template-columns:1fr 1fr!important}}@media (max-width:560px){#process .container>div{grid-template-columns:1fr!important}}</style>

    <!-- TREATMENTS -->
    <section class="section" id="treatments">
        <div class="container">
            <div class="section-head"><h2 class="section-title">Hair Restoration Treatments at AK Clinics</h2></div>
            <p class="lead">Doctor-led techniques, planned around your hair-loss pattern and donor area.</p>
            <div class="swiper" id="treatSwiper">
                <div class="swiper-wrapper">
                    <?php
                    $treat = [
                      ['male-hair-transplant',   'For Hair Thinning or Baldness', 'Male Hair Transplant',   'Restores hair in thinning or bald areas using the Bio-FUE technique.', ['Doctor-led procedure', 'Hairline designed around your face', 'Planned around your donor area']],
                      ['beard-transplant',       'For Patchy Beard',              'Beard Hair Transplant',  'Fills patchy areas of the beard with precise graft placement.',      ['Beard shape planned with you', 'Natural-looking direction of growth', 'Improves thickness']],
                      ['body-hair-transplant',   'For Limited Donor Area',        'Body Hair Transplant',   'Uses beard or chest hair when scalp donor hair is limited.',         ['Increases donor availability', 'Used for repair or advanced baldness', 'Assessed case by case']],
                      ['female-hair-transplant', 'For Hair Thinning',             'Female Hair Transplant', 'Restores density in thinning areas, planned around women\'s natural hair pattern.', ['Targets thinning areas', 'Planned for women\'s hairlines', 'FUE-based technique']],
                    ];
                    foreach ($treat as $t): ?>
                    <div class="swiper-slide">
                        <div class="t-card" style="position:relative">
                            <div class="ribbon"><?= esc($t[1]) ?></div>
                            <div class="t-media"><?= ak_pic($img, $t[0], $t[2]) ?></div>
                            <div class="t-body">
                                <h3><?= esc($t[2]) ?></h3>
                                <p><?= esc($t[3]) ?></p>
                                <strong>Benefits</strong>
                                <ul><?php foreach ($t[4] as $b): ?><li><?= esc($b) ?></li><?php endforeach; ?></ul>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="caro-controls pin-top-right">
                <button class="caro-btn" id="treatPrev" title="Previous"><span>‹</span></button>
                <button class="caro-btn" id="treatNext" title="Next"><span>›</span></button>
            </div>
        </div>
    </section>

    <!-- DOCTORS -->
    <section class="section" id="doctors">
        <div class="container">
            <div class="section-head"><h2 class="section-title">Meet the Doctors Behind AK Clinics</h2></div>
            <p class="lead">Your consultation is with a qualified doctor from the AK Clinics team, working to the protocols set by our founders.</p>
            <div class="swiper" id="docSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide"><div class="d-card">
                        <div class="d-media"><?= ak_pic($img, 'dr-kapil', 'Dr Kapil Dua') ?></div>
                        <div class="d-body">
                            <h3 style="margin:0 0 6px">Dr Kapil Dua</h3>
                            <strong>Co-Founder &amp; Chief Hair Transplant Surgeon</strong>
                            <ul>
                                <li>MBBS, MS</li>
                                <li>Diplomate, American Board of Hair Restoration Surgery</li>
                                <li>Fellow, ISHRS (FISHRS)</li>
                            </ul>
                        </div>
                    </div></div>
                    <div class="swiper-slide"><div class="d-card">
                        <div class="d-media"><?= ak_pic($img, 'dr-aman', 'Dr Aman Dua') ?></div>
                        <div class="d-body">
                            <h3 style="margin:0 0 6px">Dr Aman Dua</h3>
                            <strong>Co-Founder &amp; Chief Dermatologist</strong>
                            <ul>
                                <li>MBBS, MD (Dermatology)</li>
                                <li>Fellow, ISHRS (FISHRS)</li>
                            </ul>
                        </div>
                    </div></div>
                    <div class="swiper-slide"><div class="d-card">
                        <div class="d-media"><?= ak_pic($img, 'dr-gagan', 'Dr Gagandeep Singh') ?></div>
                        <div class="d-body">
                            <h3 style="margin:0 0 6px">Dr Gagandeep Singh</h3>
                            <strong>Consultant Dermatologist &amp; Hair Transplant Surgeon</strong>
                            <ul>
                                <li>MBBS, MD (Dermatology, Venereology &amp; Leprosy)</li>
                                <li>Member, IADVL</li>
                                <li>Trained in hair transplantation by Dr Kapil Dua &amp; Dr Aman Dua</li>
                            </ul>
                        </div>
                    </div></div>
                </div>
            </div>
            <div class="caro-controls pin-top-right">
                <button class="caro-btn" id="docPrev" title="Previous"><span>‹</span></button>
                <button class="caro-btn" id="docNext" title="Next"><span>›</span></button>
            </div>
        </div>
    </section>

    <!-- FACILITIES -->
    <section class="section" id="infra">
        <div class="container">
            <div class="section-head"><h2 class="section-title">Inside AK Clinics</h2></div>
            <p class="lead">A look inside our clinics, from consultation rooms to procedure rooms.</p>
            <div class="infra" style="margin-top:16px">
                <div class="tile"><?= ak_pic($img, 'infra-1', 'Clinic lobby') ?></div>
                <?php foreach ([2 => 'Clinic facade', 3 => 'Procedure room', 4 => 'Consultation room', 5 => 'Recovery suite', 6 => 'Equipment', 7 => 'Waiting area', 8 => 'Operation theatre'] as $n => $alt): ?>
                <div class="tile"><img loading="lazy" src="<?= esc($img . 'infra-' . $n . '.webp', 'attr') ?>" alt="<?= esc($alt, 'attr') ?>"></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- VIDEO TESTIMONIALS (real patient videos on YouTube) -->
    <section class="section" id="testimonials">
        <div class="container">
            <div class="section-head"><h2 class="section-title">Patient Stories</h2></div>
            <p class="lead">Patients talk about their hair transplant experience at AK Clinics. Individual results vary.</p>
            <div class="swiper" id="videoSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ([[1, 'fF5xriFLJfI', 'Gurmeet Singh'], [2, 'BYtlrEd_Dwc', 'Jaspal Singh'], [3, 'LsXh4vMP71c', 'Sartaj Gill'], [4, '_YwcR0dM7O0', 'Sachin Sen'], [5, 'y5mHbgXlWhk', 'Daanveer Singh']] as $v): ?>
                    <div class="swiper-slide">
                        <div class="vcard">
                            <div class="vthumb" data-video="<?= esc($v[1], 'attr') ?>">
                                <?= ak_pic($img, 'testimonial-' . $v[0], 'Patient story: ' . $v[2], 740, 740) ?>
                                <div class="play-yt"></div>
                            </div>
                            <div class="vbody">
                                <p class="vname"><?= esc($v[2]) ?></p>
                                <p class="vtxt">Hair Transplant Experience at AK Clinics</p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="caro-controls pin-top-right">
                <button class="caro-btn" id="vidPrev" title="Previous"><span>‹</span></button>
                <button class="caro-btn" id="vidNext" title="Next"><span>›</span></button>
            </div>
        </div>
    </section>
    <!-- Text-review section intentionally omitted: live reviews include identical text under different names and cannot be verified. Add back only with real, attributable Google reviews. -->

    <!-- FAQ -->
    <section class="section" id="faq">
        <div class="container">
            <h2 class="section-title" style="text-align:center;margin:0 0 6px">Frequently Asked Questions (FAQ)</h2>
            <div class="faq-wrap" style="margin-top:14px">
                <?php
                /* Treatment FAQs (landing-page relevance for Quality Score).
                   ⚠️ Every clinical answer below needs written sign-off from Dr Kapil Dua or Dr Aman Dua before go-live. */
                $faqs = [
                  ['Who is a good candidate for a hair transplant?', 'A doctor looks at four things first: the pattern of your hair loss and whether it has settled, your donor area, your age and general health (including any medication), and what you expect from the procedure. Whether a transplant suits you is decided at your assessment.'],
                  ['What is the difference between FUE and Bio-FUE?', 'In FUE (Follicular Unit Extraction), individual hair follicles are taken from the donor area, usually the back and sides of the head, and implanted where hair is thinning. Bio-FUE is AK Clinics\' trademarked technique built on FUE. Your doctor will explain how it differs and which suits you.'],
                  ['How many grafts will I need?', 'It depends on the area you want to cover, the density you are aiming for and how much donor hair you have. Your doctor works this out at your assessment. You can get a rough idea with the graft estimator on this page.'],
                  ['How much does a hair transplant cost at AK Clinics?', 'Hair transplant starts from ₹60,000 onwards. Your final cost depends mainly on the number of grafts you need and is confirmed after your doctor assessment, before you decide anything.'],
                  ['Is the consultation free?', 'No, consultations are paid. Our team will tell you the consultation charge when they call to confirm your slot, before you book.'],
                  ['Is a hair transplant painful?', 'The procedure is done under local anaesthesia. Your doctor will explain the anaesthesia and comfort measures used, and what to expect in the days after.'],
                  ['What is recovery like after a hair transplant?', 'You go home the same day with written aftercare instructions. Your doctor will tell you when you can return to work, exercise and wash your hair normally. Your progress is then checked at week 1 and months 1, 3, 6 and 9–12.'],
                  ['When will I see results after a hair transplant?', 'New growth usually starts around 3–4 months, with fuller density by 8–10 months. Final results are typically assessed at around 12 months. Your doctor will explain what to expect in your case.'],
                  ['Are hair transplant results permanent?', 'Transplanted hair comes from the donor area, which is usually less affected by hair loss. Your existing, non-transplanted hair can still thin over time, so your doctor may also advise treatment to protect it.'],
                  ['Where are AK Clinics located?', 'We have four clinics in India: Sarabha Nagar and Aggar Nagar in Ludhiana, Greater Kailash-1 in Delhi, and Indiranagar in Bangalore. See the Clinics section above for addresses and directions.'],
                ];
                foreach ($faqs as $f): ?>
                <div class="faq-item">
                    <div class="faq-q"><?= esc($f[0]) ?> <?= $chev ?></div>
                    <div class="faq-a"><?= esc($f[1]) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== Graft estimator CTA (same calculator as live pages) ===== -->
    <section class="cta-widget">
        <div class="container">
            <h3>Wondering how many grafts you need?</h3>
            <p>Select your hair-loss stage and get an indicative graft estimate. Takes under a minute.</p>
            <button class="cta-btn-white" id="openCalc">Estimate My Grafts</button>
        </div>
    </section>

    <div class="modal-overlay" id="calcModal" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="calcTitle">
            <button class="modal-close" id="closeCalc" aria-label="Close">&times;</button>
            <div style="font-size:12px;font-weight:700;color:var(--muted);letter-spacing:.04em;margin:4px 0 6px" id="modalStepLabel">STEP 1 OF 4</div>
            <div style="height:4px;background:#eef1f6;border-radius:999px;overflow:hidden;margin-bottom:16px">
                <div id="modalProgressFill" style="height:100%;width:25%;background:var(--brand);transition:width .25s"></div>
            </div>
            <form id="calcForm" enctype="multipart/form-data">
                <div class="step active" id="step1">
                    <h3 id="calcTitle">Tell us about yourself</h3>
                    <p class="modal-sub">We'll use this to send your hair assessment (grafts &amp; cost estimate).</p>
                    <div class="row">
                        <input type="hidden" name="lp_url" value="<?= esc(base_url()) ?>" />
                        <input type="hidden" name="lead_source" value="<?= esc($campaign_id ?? $source_id, 'attr') ?>">
                        <input type="hidden" name="page_type" value="<?= esc($page_type, 'attr') ?>">
                        <input type="hidden" name="location_slug" value="<?= esc($location_slug, 'attr') ?>">
                        <input type="hidden" name="service" value="<?= esc($service, 'attr') ?>">
                        <input type="hidden" name="paid_lead" value="yes">
                        <input type="hidden" name="utm_source" value="">
                        <input type="hidden" name="utm_medium" value="">
                        <input type="hidden" name="utm_campaign" value="">
                        <input type="hidden" name="utm_content" value="">
                        <input type="hidden" name="utm_term" value="">
                        <input type="hidden" name="gclid" value="">
                        <input type="hidden" name="fbclid" value="">
                        <input type="hidden" name="first_touch_source" value="">
                        <input type="hidden" name="first_touch_medium" value="">
                        <input type="hidden" name="first_touch_channel" value="">
                        <input type="hidden" name="first_touch_campaign" value="">
                        <input type="hidden" name="first_touch_referrer" value="">
                        <input type="hidden" name="first_touch_landing_page" value="">
                        <input type="hidden" name="first_touch_at" value="">
                        <input type="hidden" name="last_touch_source" value="">
                        <input type="hidden" name="last_touch_medium" value="">
                        <input type="hidden" name="last_touch_channel" value="">
                        <input type="hidden" name="last_touch_campaign" value="">
                        <input type="hidden" name="last_touch_referrer" value="">
                        <input type="hidden" name="last_touch_landing_page" value="">
                        <input type="hidden" name="last_touch_at" value="">
                        <input type="hidden" name="page_url" value="<?= esc($landing_page) ?>">
                        <input class="input" id="ccName" placeholder="Full name*" name="name" autocomplete="name">
                        <input class="input" id="ccPhone" type="number" placeholder="Phone*" name="mobile_no" autocomplete="tel">
                        <input class="input" id="ccCity" placeholder="City*" name="cliniccity" autocomplete="address-level2" value="<?= $sel ? esc($cur['name'], 'attr') : '' ?>">
                        <input class="input" id="ccEmail" placeholder="Email (optional)" name="email" autocomplete="email">
                        <label class="consent-label" style="display:flex;gap:8px;align-items:flex-start;font-size:13px;line-height:1.4;cursor:pointer;color:#444;grid-column:1/-1;margin-top:4px">
                            <input type="checkbox" name="contact_consent" value="1" required style="margin-top:3px;flex-shrink:0">
                            <span>I agree to be contacted by AK Clinics via call, SMS, WhatsApp, or email regarding my enquiry.</span>
                        </label>
                        <label id="calc_contact_consent-error" class="error contact-consent-error" for="contact_consent" style="display:none;grid-column:1/-1"></label>
                    </div>
                    <div class="modal-actions"><button type="button" class="btn primary" id="toStep2">Continue</button></div>
                </div>

                <div id="sendlead-show" style="display:none;">Thank you! Your lead is submitted.</div>

                <div class="step" id="step2">
                    <h3>Select your Hair Loss Type</h3>
                    <p class="modal-sub">Choose the pattern that best matches your current baldness level.</p>
                    <div class="scale-grid" id="scaleGrid">
                        <?php for ($s = 1; $s <= 7; $s++): ?>
                        <div class="scale-card" data-stage="<?= $s ?>"><img src="<?= esc($img . 'grade-' . $s . '.webp', 'attr') ?>" alt="Norwood <?= $s ?>"><strong>Stage <?= $s ?></strong></div>
                        <?php endfor; ?>
                        <input type="hidden" id="norwoodStage" name="norwood_stage">
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn" id="backTo1">Back</button>
                        <button type="button" class="btn primary" id="toStep3" disabled>Continue</button>
                    </div>
                </div>

                <div class="step" id="step3">
                    <h3>Upload scalp photos</h3>
                    <p class="modal-sub">Upload 1–4 clear photos (front / top / sides / back). JPG or PNG.</p>
                    <div class="upload-zone">
                        <input type="file" id="ccFiles" name="user_image[]" accept="image/*" multiple style="display:none">
                        <button class="btn" id="pickFiles" type="button">Choose Photos</button>
                        <div class="small" style="margin-top:6px">Max 10 MB per image</div>
                        <div class="preview-grid" id="previewGrid"></div>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn" id="backTo2">Back</button>
                        <button type="submit" class="btn primary">Submit</button>
                    </div>
                </div>
            </form>

            <div class="step" id="step4">
                <h3>Thank you, <span id="thanksName"></span>!</h3>
                <p class="modal-sub">Based on your selection (<strong>Norwood <span id="nwStage"></span></strong>), here is the possible requirement in your case: <strong><span id="graftCount"></span></strong></p>
                <p class="modal-sub" id="treatmentMessage"></p>
                <p class="modal-sub" id="disclaimer"><strong>Disclaimer:</strong> Final graft requirement &amp; cost may vary depending upon requirement, surgeon, and technique used. Exact plan will be advised after consultation with the doctor.</p>
                <div class="modal-actions"><button class="btn primary" id="closeDone">Close</button></div>
            </div>
        </div>
    </div>
    <button class="calc-fab" id="calcFab" type="button" aria-label="Estimate your grafts">Estimate&nbsp;Grafts</button>

    <footer class="footer-slim">
        <div class="container">
            <div>© <span id="yr"></span> AK Clinics - All rights reserved</div>
            <div><em>Ludhiana (Sarabha Nagar, Aggar Nagar) · Delhi (Greater Kailash-1) · Bangalore (Indiranagar). Suitability for any procedure is decided after a medical assessment. Individual results vary.</em></div>
        </div>
    </footer>

    <!-- Clinic booking popup. The hero form is MOVED in here while open, so landing-forms.js,
         validation, attribution fields and the conversion all work exactly as on the hero form. -->
    <div class="ak-modal" id="clinicModal" aria-hidden="true">
        <div class="ak-modal-box" role="dialog" aria-modal="true" aria-labelledby="clinicModalTitle">
            <button type="button" class="ak-modal-close" id="clinicModalClose" aria-label="Close">&times;</button>
            <h3 id="clinicModalTitle">Book a Consultation</h3>
            <p class="sub" id="clinicModalSub">Leave your details and our team will call you.</p>
            <div id="clinicModalForm"></div>
        </div>
    </div>
    <script>
    (function(){
      var modal = document.getElementById('clinicModal');
      var slot  = document.getElementById('clinicModalForm');
      var sub   = document.getElementById('clinicModalSub');
      var form  = document.getElementById('lead_otp');
      if (!modal || !slot || !form) return;
      var home = document.createComment('lead_otp-home');
      form.parentNode.insertBefore(home, form);
      var lastBtn = null;

      function open(btn){
        lastBtn = btn;
        var city = btn.getAttribute('data-city'), clinic = btn.getAttribute('data-clinic');
        var sel = form.querySelector('select[name="cliniccity"]');
        if (sel) { sel.value = city; sel.dispatchEvent(new Event('change', { bubbles: true })); }
        sub.textContent = clinic + '. Leave your details and our team will call you to confirm a time.';
        slot.appendChild(form);
        modal.classList.add('open'); modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('ak-modal-on');
        try { gtag('event', 'lp_click', { click_type: 'clinic_book', clinic_city: city, page_type: <?= json_encode($page_type) ?>, transport_type: 'beacon' }); } catch (e) {}
        var first = form.querySelector('input[name="name"]'); if (first) setTimeout(function(){ first.focus(); }, 50);
      }
      function close(){
        home.parentNode.insertBefore(form, home.nextSibling);
        modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('ak-modal-on');
        if (lastBtn) lastBtn.focus();
      }
      document.querySelectorAll('.js-book-clinic').forEach(function(b){ b.addEventListener('click', function(){ open(b); }); });
      document.getElementById('clinicModalClose').addEventListener('click', close);
      modal.addEventListener('click', function(e){ if (e.target === modal) close(); });
      document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && modal.classList.contains('open')) close(); });
    })();
    </script>

    <!-- Mobile quick actions — no `return`, so taps always open the dialer / WhatsApp -->
    <div class="mobile-bar">
        <a class="mobile-btn wa" href="<?= esc($cur['wa'], 'attr') ?>" onclick="akTrack('whatsapp', <?= $tc($track) ?>)" target="_blank" rel="noopener"><?= $waIcon ?><span>WhatsApp</span></a>
        <a class="mobile-btn primary" href="tel:<?= esc($cur['tel'], 'attr') ?>" onclick="akTrack('call', <?= $tc($track) ?>)">Call Now</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script defer src="https://unpkg.com/swiper@9/swiper-bundle.min.js"></script>
    <script src="<?= esc($script_url) ?>"></script>

<script>
window.AK_LANDING = {
  submitUrl: <?= json_encode($submit_url) ?>,
  pageType: <?= json_encode($page_type) ?>,
  locationSlug: <?= json_encode($location_slug) ?>,
  thanksUrl: <?= json_encode($thanks_url) ?>,
  city: <?= json_encode($sel ? $cur['name'] : '') ?>
};
window.__LEAD_ATTRIBUTION_SERVER_TIME__ = <?= json_encode(date('c')) ?>;
</script>
<script src="<?= esc(base_url('js/landing-tracking.js')) ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= esc(base_url('js/landing-forms.js')) ?>?v=thanks2"></script>
<script src="<?= esc(base_url('js/landing-calculator.js')) ?>?v=thanks2"></script>
<script type="text/javascript">
(function(I, L, T, i, c, k, s) {if(I.iticks) return;I.iticks = {host:c, settings:s, clientId:k, cdn:L, queue:[]};var h = T.head || T.documentElement;var e = T.createElement(i);var l = I.location;e.async = true;e.src = (L||c)+'/client/inject-v2.min.js';h.insertBefore(e, h.firstChild);I.iticks.call = function(a, b) {I.iticks.queue.push([a, b]);};})(window, 'https://cdn-v1.intelliticks.com/prod/common', document, 'script', 'https://app.intelliticks.com', 'kEEbS63MgGiojbePd_c', {});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
  var phoneInput = document.getElementById("ccPhone");
  var continueBtn = document.getElementById("toStep2");
  if (continueBtn) { continueBtn.disabled = false; continueBtn.classList.remove("disabled"); continueBtn.removeAttribute("disabled"); }
  if (!phoneInput) return;
  phoneInput.addEventListener("input", function() { this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, ''); });
});
document.addEventListener("DOMContentLoaded", function() {
  var fileInput = document.getElementById("ccFiles");
  var submitBtn = document.querySelector("#step3 button[type='submit']");
  var previewGrid = document.getElementById("previewGrid");
  if (!fileInput || !submitBtn || !previewGrid) return;
  submitBtn.disabled = true; submitBtn.classList.add("disabled");
  fileInput.addEventListener("change", function() {
    previewGrid.innerHTML = "";
    var files = Array.from(this.files);
    var ok = files.length > 0 && files.length <= 4;
    if (files.length > 4) { alert("Please select up to 4 photos only."); }
    files.forEach(function(file) {
      if (file.size > 10 * 1024 * 1024) { alert('"' + file.name + '" exceeds 10 MB limit.'); ok = false; return; }
      var im = document.createElement("img"); im.src = URL.createObjectURL(file);
      im.style.cssText = "width:80px;height:80px;object-fit:cover;border-radius:8px"; previewGrid.appendChild(im);
    });
    if (!ok) { fileInput.value = ""; previewGrid.innerHTML = ""; }
    submitBtn.disabled = !ok; submitBtn.classList.toggle("disabled", !ok);
  });
});
(function(){
  var fill = document.getElementById('modalProgressFill'), label = document.getElementById('modalStepLabel');
  if (!fill || !label) return;
  function setStep(n){ fill.style.width = (n * 25) + '%'; label.textContent = 'STEP ' + n + ' OF 4'; }
  var map = { openCalc: 1, calcFab: 1, toStep2: 2, backTo1: 1, toStep3: 3, backTo2: 2 };
  Object.keys(map).forEach(function(id){ var el = document.getElementById(id); if (el) el.addEventListener('click', function(){ setStep(map[id]); }); });
  var form = document.getElementById('calcForm'); if (form) form.addEventListener('submit', function(){ setStep(4); });
})();
</script>
<style>#previewGrid{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}.btn.disabled{opacity:.6;cursor:not-allowed}</style>
</body>
</html>
