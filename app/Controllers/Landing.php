<?php

namespace App\Controllers;

use App\Libraries\LandingContext;
use App\Services\CampaignLeadService;
use CodeIgniter\HTTP\ResponseInterface;

class Landing extends BaseController
{
    protected $helpers = ['url', 'form'];

    /**
     * Brand homepage / campaign page.
     * URLs:
     *   /
     *   /landing/hair-transplant/ak-clinics
     * Optional: ?city=ludhiana|delhi|bangalore
     */
    public function brand(): string
    {
        $brandCity = strtolower((string) $this->request->getGet('city'));
        if (! in_array($brandCity, ['ludhiana', 'delhi', 'bangalore'], true)) {
            $brandCity = '';
        }

        /** @var LandingContext $ctx */
        $ctx  = service('landingContext');
        $data = $ctx->resolveBrand($brandCity);

        // Full-page cache in production only (pages are static; forms post via AJAX)
        if (ENVIRONMENT === 'production') {
            $this->cachePage(3600);
        }

        return view('landing/brand-ak-clinics', $data);
    }

    /**
     * Render a location-specific landing page.
     * URL: /landing/{pageType}/{location}
     */
    public function show(string $pageType, string $location): string
    {
        /** @var LandingContext $ctx */
        $ctx  = service('landingContext');
        $data = $ctx->resolve($pageType, $location);

        if ($data === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $viewFile = 'landing/' . $pageType;

        if (! is_file(APPPATH . 'Views/' . $viewFile . '.php')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (ENVIRONMENT === 'production') {
            $this->cachePage(3600);
        }

        return view($viewFile, $data);
    }

    /**
     * Post-lead thank you page.
     * GET /thank-you?back=/landing/hair-transplant/ak-clinics
     */
    public function thankYou(): string
    {
        $back    = (string) ($this->request->getGet('back') ?? '');
        $backUrl = site_url('/');

        if ($back !== '') {
            $back = '/' . ltrim($back, '/');
            if ($back === '/') {
                $backUrl = site_url('/');
            } elseif (
                preg_match('#^/(landing/)?hair-transplant/ak-clinics/?$#', $back)
                || preg_match('#^/(landing/)?hair-transplant/(delhi|bangalore|ludhiana)/(candidacy|cost|outstation)/?$#', $back)
                || preg_match('#^/(landing/)?(hair-transplant|hair-transplant-cost|hair-transplant-candidacy|hair-transplant-city-cost|hair-transplant-outstation|hair-treatments|laser-hair-removal)/(delhi|bangalore|ludhiana)/?$#', $back)
            ) {
                $backUrl = site_url(ltrim($back, '/'));
            }
        }

        return view('landing/thank-you', [
            'back_url' => $backUrl,
            'gtag_id'  => 'AW-1014342854',
        ]);
    }

    /**
     * AJAX lead submission → Campaign Leads API.
     * POST /submit-lead
     */
    public function submitLead(): ResponseInterface
    {
        $request = $this->request;
        $json    = $request->getJSON(true);
        $input   = is_array($json) ? $json : $request->getPost();

        if (! is_array($input)) {
            $input = [];
        }

        $pageType = (string) ($input['page_type'] ?? '');
        $location = strtolower((string) ($input['location_slug'] ?? ''));
        $formId   = (string) ($input['form_id'] ?? 'lead_otp');

        /** @var LandingContext $ctx */
        $ctx = service('landingContext');

        if ($pageType === 'hair-transplant-brand') {
            $brandCity = in_array($location, ['ludhiana', 'delhi', 'bangalore'], true) ? $location : '';
            $context   = $ctx->resolveBrand($brandCity);
        } else {
            $context = $ctx->resolve($pageType, $location);
        }

        if ($context === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'      => false,
                'message' => 'Invalid landing page.',
            ]);
        }

        $name   = trim((string) ($input['name'] ?? ''));
        $mobile = preg_replace('/\D+/', '', (string) ($input['mobile'] ?? $input['mobile_no'] ?? '')) ?? '';

        if ($name === '' || $mobile === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'      => false,
                'message' => 'Please enter your name and mobile number.',
                'errors'  => [
                    'name'   => $name === '' ? ['Name is required.'] : [],
                    'mobile' => $mobile === '' ? ['Mobile is required.'] : [],
                ],
            ]);
        }

        $contactConsent = filter_var($input['contact_consent'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (! $contactConsent) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'      => false,
                'message' => 'Contact consent is required.',
                'errors'  => [
                    'contact_consent' => ['Contact consent is required.'],
                ],
            ]);
        }
        $input['contact_consent'] = true;

        $formName = $formId === 'calcForm'
            ? ($context['page']['form_name_calc'] ?? 'Cost Calculator')
            : ($context['page']['form_name_hero'] ?? 'Free Hair Assessment');

        $formCity   = trim((string) ($input['city'] ?? $input['cliniccity'] ?? ''));
        $cityForApi = $formCity !== '' ? $formCity : (string) ($context['city'] ?? '');

        $descriptionParts = array_filter([
            ($context['service'] ?? 'Hair transplant') . ' enquiry from ' . ($cityForApi !== '' ? $cityForApi : 'website'),
            ! empty($input['norwood_stage']) ? 'Norwood stage: ' . $input['norwood_stage'] : null,
            ! empty($input['lp']) ? 'LP variant: ' . $input['lp'] : null,
            $pageType === 'hair-transplant-brand' ? 'Brand page lead' : null,
        ]);

        $apiContext = [
            'source_id'             => $context['source_id'],
            'source_url'            => current_url(),
            'landing_page'          => $context['landing_page'],
            'form_id'               => $formId,
            'form_name'             => $formName,
            'campaign_id'           => $context['campaign_id'],
            'campaign_name'         => $context['campaign_name'],
            'procedure_category_id' => $context['procedure_category_id'],
            'description'           => implode(' | ', $descriptionParts),
            'city'                  => $cityForApi !== '' ? $cityForApi : null,
        ];

        $tracking = [];
        $trackingKeys = [
            'first_touch_source', 'first_touch_medium', 'first_touch_channel',
            'first_touch_campaign', 'first_touch_referrer', 'first_touch_landing_page', 'first_touch_at',
            'last_touch_source', 'last_touch_medium', 'last_touch_channel',
            'last_touch_campaign', 'last_touch_referrer', 'last_touch_landing_page', 'last_touch_at',
            'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term',
            'gclid', 'fbclid',
        ];

        foreach ($trackingKeys as $key) {
            if (isset($input[$key]) && $input[$key] !== '' && $input[$key] !== null) {
                $tracking[$key] = $input[$key];
            }
        }

        /** @var CampaignLeadService $service */
        $service = service('campaignLeadService');
        $payload = $service->buildPayload($input, $apiContext, $tracking);
        $result  = $service->submit($payload);

        $httpStatus = $result['ok'] ? 200 : (in_array($result['status'], [422, 429], true) ? $result['status'] : 502);

        $thanksUrl = null;
        if ($result['ok'] && ! empty($context['thanks_url'])) {
            $back = parse_url((string) $context['landing_page'], PHP_URL_PATH) ?: '/landing/hair-transplant/ak-clinics';

            // Prefer the page the user actually submitted from (homepage `/` vs brand URL).
            $referer = (string) $request->getHeaderLine('Referer');
            if ($referer !== '') {
                $refPath = parse_url($referer, PHP_URL_PATH);
                if (is_string($refPath) && $refPath !== '') {
                    if ($refPath === '/') {
                        $back = '/';
                    } elseif (
                        preg_match('#^/(landing/)?hair-transplant/ak-clinics/?$#', $refPath)
                        || preg_match('#^/(landing/)?hair-transplant/(delhi|bangalore|ludhiana)/(candidacy|cost|outstation)/?$#', $refPath)
                        || preg_match('#^/(landing/)?(hair-transplant|hair-transplant-cost|hair-transplant-candidacy|hair-transplant-city-cost|hair-transplant-outstation|hair-treatments|laser-hair-removal)/(delhi|bangalore|ludhiana)/?$#', $refPath)
                    ) {
                        $back = $refPath;
                    }
                }
            }

            $thanksUrl = rtrim((string) $context['thanks_url'], '/') . '?back=' . rawurlencode($back);
        }

        return $this->response->setStatusCode($httpStatus)->setJSON([
            'ok'         => $result['ok'],
            'message'    => $result['ok']
                ? 'Thank you! Your request has been submitted. Our team will contact you shortly.'
                : $result['message'],
            'errors'     => $result['errors'],
            'thanks_url' => $thanksUrl,
        ]);
    }
}
