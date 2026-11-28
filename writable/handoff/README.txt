AK Clinics — Hair Transplant Landing Pages — Developer Handoff
================================================================

FILES IN THIS FOLDER
---------------------
ludhiana-candidacy.php      - AG1 Candidacy template — SHARED across Ludhiana / Delhi / Bangalore
ludhiana-cost.php           - AG2 Cost & Price template — SHARED across Ludhiana / Delhi / Bangalore
ludhiana-punjab.php         - AG3 Ludhiana Outstation page (Punjab districts) — Ludhiana-only, own template
delhi-outstation.php        - AG3 equivalent for Delhi (NCR & nearby towns) — Delhi-only, own template
bangalore-outstation.php    - AG3 equivalent for Bangalore (nearby Bangalore-metro areas) — Bangalore-only, own template
ludhiana-locations.php      - Brand campaign page listing all 4 clinics (NOT FINAL — see below)
route-config-example.php    - Reference only, NOT included at runtime. Shows every variable each
                               template expects and how to wire $location/$seo/$page_type per route.

HOW THE 5 CAMPAIGN TEMPLATES MAP TO ROUTES
--------------------------------------------
/landing/hair-transplant/ludhiana                    <- existing live page, do not touch
/landing/hair-transplant/ludhiana/candidacy          <- ludhiana-candidacy.php, city=ludhiana
/landing/hair-transplant/ludhiana/cost               <- ludhiana-cost.php, city=ludhiana
/landing/hair-transplant/ludhiana/punjab-outstation  <- ludhiana-punjab.php (own file, no city param)

/landing/hair-transplant/delhi                       <- existing live page, do not touch
/landing/hair-transplant/delhi/candidacy             <- ludhiana-candidacy.php, city=delhi
/landing/hair-transplant/delhi/cost                  <- ludhiana-cost.php, city=delhi
/landing/hair-transplant/delhi/outstation            <- delhi-outstation.php (own file, no city param)

/landing/hair-transplant/bangalore                   <- existing live page, do not touch
/landing/hair-transplant/bangalore/candidacy         <- ludhiana-candidacy.php, city=bangalore
/landing/hair-transplant/bangalore/cost              <- ludhiana-cost.php, city=bangalore
/landing/hair-transplant/bangalore/outstation        <- bangalore-outstation.php (own file, no city param)

/landing/hair-transplant/clinics                     <- ludhiana-locations.php (brand page, all cities)

IMPORTANT — WHY 5 FILES, NOT 9
--------------------------------
Only candidacy and cost are true shared templates (identical markup, content driven
entirely by the injected $location array). The 3 outstation-style pages are NOT
interchangeable — each has a different target geography written into its copy and
district-chip list (Punjab districts for Ludhiana, NCR towns for Delhi, Bangalore-metro
areas for Bangalore), so each city gets its own file for that ad group.

WHAT STILL NEEDS TO BE DONE BEFORE GO-LIVE
---------------------------------------------
1. $css_url / $script_url — point at your real hosted asset paths (see route-config-example.php).
   Do not inline CSS/JS as was done in the preview HTML files shown earlier — that was for viewing only.
2. $submit_url — the real lead-form POST endpoint. Currently unverified end-to-end.
3. landing-tracking.js / landing-forms.js / landing-calculator.js — referenced by the live
   site's asset pipeline but their content was never supplied during this build; confirm
   they exist and are correctly linked, since they likely handle the actual lead submission.
4. $page_type / $location_slug — must be the real per-route identifier (see examples in
   route-config-example.php), not "preview".
5. Delhi/Bangalore clinic address_phrase — "Greater Kailash" (Delhi) and "Indiranagar"
   (Bangalore) were used as placeholders in earlier previews; confirm actual clinic areas.
6. District/area lists on the 3 outstation pages (Punjab / NCR / Bangalore-metro) are a
   proposed starting point, not confirmed against AK Clinics' actual targeting — review
   and adjust before launch.
7. ludhiana-locations.php (brand/clinics directory page) has 8 placeholder markers —
   [CONFIRM ADDRESS] and [CONFIRM GOOGLE MAPS LINK] — for all 4 clinics. This page is
   NOT ready to go live until those are filled in with real addresses and Maps links.
8. Pricing shown throughout is ₹60,000 onwards (per the latest instruction) — this
   conflicts with a previously logged "locked" figure of ₹50,000 onwards; please confirm
   the correct current figure before launch.

PHONE NUMBERS USED
-------------------
Ludhiana:  +91 70870 45805
Delhi:     +91 70870 46120
Bangalore: +91 70870 01629

Conversion tracking (gtag_report_conversion -> AW-1014342854/vP56COnJqXMQxsnW4wM) is
already wired on every Call / WhatsApp button and nav CTA across all 5 campaign templates.


=====================================================================
ADDED 28 Nov 2026 — BRAND PAGE (GS_BRAND_Defence campaign)  — v2, single URL
=====================================================================
FILE: brand-ak-clinics.php
  REPLACES brand-clinic.php AND ludhiana-locations.php — do not ship either of those.

ONE URL:  https://hair.akclinics.com/landing/hair-transplant/ak-clinics
  Optional ?city=ludhiana|delhi|bangalore (whitelist it) -> $brand_city. Preselects that clinic in the form,
  swaps header/mobile-bar phone + WhatsApp, and lists that city's clinic(s) first. Canonical stays the one URL.
  No ?city= -> all 4 clinics, city dropdown unselected.

Controller vars (same names as the other templates):
  $seo['title']       = "AK Clinics | Hair Transplant Clinics in India: Ludhiana, Delhi & Bangalore"
  $seo['description'] = "AK Clinics hair transplant clinics in India. Founded by Dr Kapil Dua & Dr Aman Dua. Book a hair transplant consultation, call your nearest clinic or get directions."
  $seo['canonical'] = $landing_page = the URL above
  $css_url = .../assets/style.css?v=2   $script_url = .../assets/script.js
  $submit_url = https://hair.akclinics.com/submit-lead   $thanks_url = https://hair.akclinics.com/thank-you
  $page_type = 'hair-transplant-brand'   $location_slug = $brand_city ?: 'all'
  $campaign_id = NEW CRM lead_source id for this page (so brand leads are separable from cost/candidacy)
  $service = 'Hair transplant'
  $clinic_options = Delhi / Bangalore (label Bengaluru) / Ludhiana — same city_api values as live pages.

DESIGN: same markup + CSS classes as the live candidacy/cost pages (style.css?v=2), same sections:
  topbar, header + mobile nav, hero + form#lead_otp (with contact_consent), ticker, stats, NEW "Our Clinics"
  directory = city tabs (Ludhiana (2) / Delhi / Bangalore) + one feature panel (photo left, details right; stacks on
  mobile). Ludhiana has a Sarabha Nagar / Aggar Nagar switch. ?city= opens that city's tab. All 4 panels are in the
  HTML; JS only shows/hides. Each panel: address, "Get directions" link (akTrack 'directions'), ONE button
  "Book at <area>" -> popup. The popup MOVES the hero form#lead_otp into the modal and preselects the city, then
  moves it back on close — same form, validation, landing-forms.js submit + conversion. GA4 lp_click 'clinic_book' on open.
  Both Ludhiana branches submit cliniccity=Ludhiana; add a branch field only if the CRM can store it.
  CLINIC DATA ($clinics at the top of the file): photo / hours / services / parking rows only appear when filled.
  Photos: Delhi uses delhi-clinic.webp; Ludhiana x2 + Bangalore show an orange AK placeholder until photos are
  uploaded to /landing/hair-transplant/image/ (landscape ~1200x800 .webp) and their file names added to 'photo'), results tabs + before/after swiper, journey, treatments
  swiper, doctors swiper, facilities, video testimonials, FAQ, candidacy calculator (same modal + landing-calculator.js),
  footer, mobile bar. Only a few extra CSS rules are inline (official tag, quick-action buttons, clinic cards).

FIXED vs live pages (please also fix these on the live templates):
  - Call/WhatsApp use akTrack(), not `return gtag_report_conversion();` (see TRACKING below).
  - Broken srcset markup (",,,\">" with URLs spilling into the page as text) -> ak_pic() helper.
  - Before/after alt text was swapped.
  - Cloudflare Rocket Loader attributes (type="...-text/javascript", __cfRLUnblockHandlers) are NOT in source — CF adds them.
  - Removed: "#1 / No.1 / Best / Celebrity-Trusted / world-renowned / most trusted", "Former President – ISHRS",
    "American Board Certified Doctors", "0% EMI", "10,000+ surgeries" (approved figure is 5,000+),
    "95% success / 99% no-swelling" stats, "advice does not cost anything" (consultations are paid).
  - Text-review carousel removed: same review text appears under two names (Karan Mehta / Amit Arora) and several
    imply Dr Kapil personally treats everyone. Re-add only with real, attributable Google reviews.

TRACKING CHANGE (important — also applies to the 5 existing templates):
  Old templates use  onclick="return gtag_report_conversion();"  on Call / WhatsApp buttons.
  gtag_report_conversion() returns false, so `return false` CANCELS the tap: the dialer / WhatsApp may never open,
  and the tap is counted as a FORM lead ("Thanks page Delhi").
  The brand page uses onclick="akTrack('call'|'whatsapp'|'directions', city)" which never returns false and sends
  a GA4 event `lp_click`. The form conversion fires only from landing-forms.js / landing-calculator.js on success.
  To count taps in Google Ads: create separate conversion actions and paste their send_to labels into AKC_CLICK_CONVERSIONS.
  ACTION FOR THE 5 LIVE TEMPLATES: replace `return gtag_report_conversion();` on every tel:/WhatsApp link with akTrack(...)
  — then test on a real phone that Call and WhatsApp open.

STILL TO CONFIRM BEFORE GO-LIVE:
  1. Default phone/WhatsApp when no ?city= (currently Ludhiana +91 70870 45805 and wa.akclinics.com/AKC1285).
  2. Bangalore full address + PIN (only "100 Feet Road, Indiranagar" is known).
  3. Replace the 4 Google Maps search links with each clinic's Google Business Profile link.
  4. Price "from ₹60,000 onwards" (matches live pages + ads) vs older locked ₹50,000.
  5. Dr Suhail's qualifications (copied from live page). Kapil/Aman credentials as per ishrs.org.
  6. FAQ is now treatment-focused (candidacy, FUE/Bio-FUE, grafts, cost, pain, recovery, results, permanence).
     All clinical answers need written sign-off from Dr Kapil / Dr Aman. Add a one-line Bio-FUE description if approved.
  6b. Calculator CTA renamed: "Estimate My Grafts" (widget) / "Estimate Grafts" (side tab). Same ids, no JS change.
  7. Before/after photos + patient videos are reused from the live pages. Project NMC notes restrict these in ads;
     confirm with counsel that they are OK on the landing page.

THANK-YOU REDIRECT (confirmed by Rakesh, 28 Nov)
  Live pages redirect to  https://hair.akclinics.com/thank-you?back=<url-encoded page path>
  e.g. /delhi/cost -> https://hair.akclinics.com/thank-you?back=%2Flanding%2Fhair-transplant%2Fdelhi%2Fcost
  The brand page uses the identical AK_LANDING config (thanksUrl = https://hair.akclinics.com/thank-you) and the same
  landing-forms.js?v=thanks1, so it should redirect to:
     https://hair.akclinics.com/thank-you?back=%2Flanding%2Fhair-transplant%2Fak-clinics
  No code change needed. Go-live test (submit a test lead from each):
    [ ] hero form                      -> lands on /thank-you?back=%2Flanding%2Fhair-transplant%2Fak-clinics
    [ ] "Book at <clinic>" popup form  -> same URL, and cliniccity in the CRM = the clinic's city
    [ ] graft estimator (calculator)   -> same behaviour as on the live pages
    [ ] with ?city=delhi on the URL    -> check whether `back` keeps ?city=delhi (fine either way)
    [ ] "Back" link on the thank-you page returns to the brand page (check it accepts the new path)
    [ ] CRM: lead appears once, with this page's lead_source, page_type=hair-transplant-brand, UTM/gclid filled
    [ ] Google Ads: "Thanks page Delhi" records ONE conversion per lead (Tag Assistant). If the thank-you page
        also has the conversion tag, make sure it isn't counted twice (form-success gtag + thank-you page load).
