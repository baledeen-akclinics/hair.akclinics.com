<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

/*
 * Brand homepage — do not redirect to akclinics.com
 *   /
 *   /landing/hair-transplant/ak-clinics
 * Optional: ?city=ludhiana|delhi|bangalore
 */
$routes->get('/', 'Landing::brand');
$routes->get('landing/hair-transplant/ak-clinics', 'Landing::brand');
$routes->get('landing/hair-transplant/ak-clinics/', 'Landing::brand');
$routes->get('hair-transplant/ak-clinics', 'Landing::brand');
$routes->get('hair-transplant/ak-clinics/', 'Landing::brand');

$pageTypes = 'hair-transplant|hair-transplant-cost|hair-treatments|laser-hair-removal';
$locations = 'delhi|bangalore|ludhiana';

$routes->post('landing/submit-lead', 'Landing::submitLead');
$routes->post('submit-lead', 'Landing::submitLead');

$routes->get('thank-you', 'Landing::thankYou');
$routes->get('thank-you/', 'Landing::thankYou');
$routes->get('landing/thank-you', 'Landing::thankYou');
$routes->get('landing/thank-you/', 'Landing::thankYou');

$routes->get("landing/hair-transplant/({$locations})/candidacy", 'Landing::show/hair-transplant-candidacy/$1');
$routes->get("landing/hair-transplant/({$locations})/candidacy/", 'Landing::show/hair-transplant-candidacy/$1');
$routes->get("hair-transplant/({$locations})/candidacy", 'Landing::show/hair-transplant-candidacy/$1');
$routes->get("hair-transplant/({$locations})/candidacy/", 'Landing::show/hair-transplant-candidacy/$1');

$routes->get("landing/hair-transplant/({$locations})/cost", 'Landing::show/hair-transplant-city-cost/$1');
$routes->get("landing/hair-transplant/({$locations})/cost/", 'Landing::show/hair-transplant-city-cost/$1');
$routes->get("hair-transplant/({$locations})/cost", 'Landing::show/hair-transplant-city-cost/$1');
$routes->get("hair-transplant/({$locations})/cost/", 'Landing::show/hair-transplant-city-cost/$1');

$routes->get("landing/hair-transplant/({$locations})/outstation", 'Landing::show/hair-transplant-outstation/$1');
$routes->get("landing/hair-transplant/({$locations})/outstation/", 'Landing::show/hair-transplant-outstation/$1');
$routes->get("hair-transplant/({$locations})/outstation", 'Landing::show/hair-transplant-outstation/$1');
$routes->get("hair-transplant/({$locations})/outstation/", 'Landing::show/hair-transplant-outstation/$1');

$routes->get("({$pageTypes})/({$locations})", 'Landing::show/$1/$2');
$routes->get("({$pageTypes})/({$locations})/", 'Landing::show/$1/$2');

$routes->get("landing/({$pageTypes})/({$locations})", 'Landing::show/$1/$2');
$routes->get("landing/({$pageTypes})/({$locations})/", 'Landing::show/$1/$2');

/*
 * Typeform-style assessment funnels
 *   /typeform/hair-transplant
 */
$routes->get('typeform/hair-transplant', 'Typeform::hairTransplant');
