<?php
/**
 * EXAMPLE route/controller config for the 3 templates in this folder.
 * This is NOT a working file to include — it's a reference showing every
 * variable the templates expect, and what value each one needs per route.
 * Wire this into your actual Landing controller / router, not this file.
 *
 * Template files (5 total):
 *   ludhiana-candidacy.php    -> AG1: Candidacy — SHARED across all 3 cities
 *   ludhiana-cost.php         -> AG2: Cost & Price — SHARED across all 3 cities
 *   ludhiana-punjab.php       -> AG3: Punjab Outstation — Ludhiana-only (own template, own geography)
 *   delhi-outstation.php      -> AG3 equivalent for Delhi — NCR & nearby towns (own template)
 *   bangalore-outstation.php  -> AG3 equivalent for Bangalore — nearby Bangalore-metro areas (own template)
 *
 * NOTE: the Punjab/Delhi-outstation/Bangalore-outstation pages are NOT the same template
 * reused — each has its own geography baked into the copy and district list, because the
 * target areas differ per city. Only candidacy and cost are genuinely city-agnostic templates.
 */

// ---- 1. $location — per city, same object shape for every template ----
$locationsByCity = [
  'ludhiana' => [
    'phone'         => '+917087045805',
    'phone_display' => '70870 45805',
    'name'          => 'Ludhiana',
    'topbar_city'   => 'Ludhiana',
    'surgeries'     => '5,000+',
    'address_phrase'=> 'Sharabha Nagar & South City, Ludhiana', // CONFIRM exact wording with real addresses
    'possessive'    => "Ludhiana's",
  ],
  'delhi' => [
    'phone'         => '+917087046120',
    'phone_display' => '70870 46120',
    'name'          => 'Delhi',
    'topbar_city'   => 'Delhi',
    'surgeries'     => '5,000+',
    'address_phrase'=> '[CONFIRM AREA], Delhi', // placeholder used in preview: "Greater Kailash" — NOT confirmed
    'possessive'    => "Delhi's",
  ],
  'bangalore' => [
    'phone'         => '+917087001629',
    'phone_display' => '70870 01629',
    'name'          => 'Bangalore',
    'topbar_city'   => 'Bangalore',
    'surgeries'     => '5,000+',
    'address_phrase'=> '[CONFIRM AREA], Bangalore', // placeholder used in preview: "Indiranagar" — NOT confirmed
    'possessive'    => "Bangalore's",
  ],
];

// ---- 2. $seo — MUST be unique per URL (title/description/canonical) ----
// Pattern used in the previews; adjust copy as needed but keep each unique.
$seoTemplates = [
  'candidacy' => [
    'title'       => 'Am I a Candidate for Hair Transplant? | AK Clinics %CITY%',
    'description' => 'Doctor-led candidacy assessment for hair transplant in %CITY% — Norwood grade, donor area, diffuse thinning and repair cases evaluated by AK Clinics.',
    'path'        => '%CITY_SLUG%/candidacy',
  ],
  'cost' => [
    'title'       => 'Hair Transplant Cost in %CITY% | AK Clinics',
    'description' => 'Hair transplant cost in %CITY% starts from Rs 60,000 onwards. Transparent pricing, 0% EMI options, get your estimate after a doctor assessment at AK Clinics.',
    'path'        => '%CITY_SLUG%/cost',
  ],
  'punjab' => [ // Ludhiana only — include this template file as-is for this route, no city param needed
    'title'       => 'Hair Transplant for Punjab Outstation Patients | AK Clinics Ludhiana',
    'description' => 'Travelling from Jalandhar, Amritsar, Patiala, Bathinda or elsewhere in Punjab? Start with a virtual consultation at AK Clinics Ludhiana before you travel.',
    'path'        => 'ludhiana/punjab-outstation',
  ],
  'delhi-outstation' => [ // Delhi only — include delhi-outstation.php as-is for this route
    'title'       => 'Hair Transplant for NCR & Outstation Patients | AK Clinics Delhi',
    'description' => 'Travelling from Gurugram, Noida, Ghaziabad, Faridabad or elsewhere near NCR? Start with a virtual consultation at AK Clinics Delhi before you travel.',
    'path'        => 'delhi/outstation',
  ],
  'bangalore-outstation' => [ // Bangalore only — include bangalore-outstation.php as-is for this route
    'title'       => 'Hair Transplant Clinic Near You in Bangalore | AK Clinics',
    'description' => 'Travelling from Electronic City, Whitefield, Koramangala or elsewhere in Bangalore? Start with a virtual consultation at AK Clinics Indiranagar before you visit.',
    'path'        => 'bangalore/outstation',
  ],
];

// ---- 3. Recommended URL scheme ----
// /landing/hair-transplant/ludhiana               <- existing live page, do not change
// /landing/hair-transplant/ludhiana/candidacy      <- ludhiana-candidacy.php, city=ludhiana
// /landing/hair-transplant/ludhiana/cost           <- ludhiana-cost.php, city=ludhiana
// /landing/hair-transplant/ludhiana/punjab-outstation <- ludhiana-punjab.php, city=ludhiana
// /landing/hair-transplant/delhi                   <- existing live page, do not change
// /landing/hair-transplant/delhi/candidacy         <- ludhiana-candidacy.php, city=delhi
// /landing/hair-transplant/delhi/cost              <- ludhiana-cost.php, city=delhi
// /landing/hair-transplant/bangalore               <- existing live page, do not change
// /landing/hair-transplant/bangalore/candidacy     <- ludhiana-candidacy.php, city=bangalore
// /landing/hair-transplant/bangalore/cost          <- ludhiana-cost.php, city=bangalore

// ---- 4. Per-request, your controller must set ALL of these before including the template ----
// (shown here with Ludhiana/candidacy as a worked example)

$city    = 'ludhiana';     // from the route
$pageKey = 'candidacy';    // from the route

$location = $locationsByCity[$city];

$tpl  = $seoTemplates[$pageKey];
$path = str_replace('%CITY_SLUG%', $city, $tpl['path']);

$seo = [
  'title'       => str_replace('%CITY%', $location['name'], $tpl['title']),
  'description' => str_replace('%CITY%', $location['name'], $tpl['description']),
  'canonical'   => 'https://hair.akclinics.com/landing/hair-transplant/' . $path,
];

$page_type     = $city . '-' . $pageKey;   // e.g. "ludhiana-candidacy" — MUST be real, not "preview"
$location_slug = $city . '-' . $pageKey;   // e.g. "ludhiana-candidacy" — MUST be real, not "preview"
$source_id     = $page_type;               // used as lead_source if $campaign_id is null
$campaign_id   = null;                     // set if you pass a Google Ads campaign/gclid-linked ID instead

$asset_base = 'https://hair.akclinics.com/landing/hair-transplant/'; // your real asset path
$css_url    = $asset_base . 'assets/style.css';   // REAL path — do NOT inline CSS in production
$script_url = $asset_base . 'assets/script.js';   // REAL path — do NOT inline JS in production
$hero_preload = null; // or a specific hero image path if you want to override the default

$service     = 'hair-transplant';
$landing_page = $seo['canonical'];
$wa_url      = 'https://wa.me/' . ltrim($location['phone'], '+');
$submit_url  = 'https://hair.akclinics.com/YOUR-REAL-LEAD-FORM-ENDPOINT'; // CONFIRM with backend — currently unverified

$clinic_options = [
  'ludhiana'  => ['city_api' => 'ludhiana',  'label' => 'Ludhiana'],
  'delhi'     => ['city_api' => 'delhi',     'label' => 'Delhi'],
  'bangalore' => ['city_api' => 'bangalore', 'label' => 'Bangalore'],
];

// ---- 5. Then include the matching template ----
// For candidacy/cost: include __DIR__ . '/ludhiana-' . $pageKey . '.php';
//   (file names are historical — these 2 files serve every city; do not rename or duplicate per city)
// For the outstation pages, include the CITY-SPECIFIC file directly, no $pageKey swap:
//   Ludhiana  -> include __DIR__ . '/ludhiana-punjab.php';
//   Delhi     -> include __DIR__ . '/delhi-outstation.php';
//   Bangalore -> include __DIR__ . '/bangalore-outstation.php';
