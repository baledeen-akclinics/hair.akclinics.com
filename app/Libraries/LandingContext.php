<?php

namespace App\Libraries;

use Config\Landing as LandingConfig;

/**
 * Resolves location + page-type context for landing pages.
 */
class LandingContext
{
    protected LandingConfig $config;

    public function __construct(?LandingConfig $config = null)
    {
        $this->config = $config ?? config('Landing');
    }

    public function isValidLocation(string $location): bool
    {
        return in_array(strtolower($location), $this->config->locationSlugs, true);
    }

    public function isValidPageType(string $pageType): bool
    {
        return in_array($pageType, $this->config->pageTypeSlugs, true)
            || $pageType === 'hair-transplant-brand';
    }

    /**
     * Brand page (GS_BRAND_Defence): /landing/hair-transplant/ak-clinics
     *
     * @return array<string, mixed>
     */
    public function resolveBrand(string $brandCity = ''): array
    {
        $brandCity = strtolower(trim($brandCity));
        if ($brandCity !== '' && ! $this->isValidLocation($brandCity)) {
            $brandCity = '';
        }

        $assetBase = base_url('landing/hair-transplant/');
        $landingPageUrl = site_url('landing/hair-transplant/ak-clinics');
        $canonical = 'https://hair.akclinics.com/landing/hair-transplant/ak-clinics';

        $campaignId = env('BRAND_CAMPAIGN_ID');
        if ($campaignId === null || $campaignId === '') {
            $campaignId = null;
        }

        $cityName = $brandCity !== '' ? $this->config->locations[$brandCity]['name'] : 'India';

        return [
            'brand_city'            => $brandCity,
            'location'              => $brandCity !== '' ? $this->config->locations[$brandCity] : [
                'slug' => 'all',
                'name' => 'India',
            ],
            'page'                  => [
                'slug'           => 'hair-transplant-brand',
                'service'        => 'Hair transplant',
                'form_name_hero' => 'Book Your Consultation',
                'form_name_calc' => 'Estimate Grafts',
            ],
            'page_type'             => 'hair-transplant-brand',
            'location_slug'         => $brandCity !== '' ? $brandCity : 'all',
            'seo'                   => [
                'title'       => 'AK Clinics | Hair Transplant Clinics in India: Ludhiana, Delhi & Bangalore',
                'description' => 'AK Clinics hair transplant clinics in India. Founded by Dr Kapil Dua & Dr Aman Dua. Book a hair transplant consultation, call your nearest clinic or get directions.',
                'canonical'   => $canonical,
            ],
            'asset_base'            => $assetBase,
            'css_url'               => $assetBase . 'assets/style.css?v=2',
            'script_url'            => $assetBase . 'assets/script.js',
            'hero_preload'          => null,
            'source_id'             => 'landing-hair-transplant-brand' . ($brandCity !== '' ? '-' . $brandCity : ''),
            'campaign_id'           => $campaignId,
            'campaign_name'         => 'Hair transplant brand - ' . $cityName,
            'service'               => 'Hair transplant',
            'procedure_category_id' => $this->config->procedureCategoryIds['hair-transplant'] ?? 4,
            'landing_page'          => $landingPageUrl,
            'thanks_url'            => site_url('thank-you'),
            'clinic_options'        => $this->config->clinicOptions,
            'city'                  => $cityName,
            'submit_url'            => site_url('submit-lead'),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function resolve(string $pageType, string $location): ?array
    {
        $location = strtolower($location);
        $pageType = strtolower($pageType);

        if ($pageType === 'hair-transplant-brand') {
            $brandCity = in_array($location, ['all', ''], true) ? '' : $location;

            return $this->resolveBrand($brandCity);
        }

        if (! $this->isValidLocation($location) || ! $this->isValidPageType($pageType)) {
            return null;
        }

        $loc  = $this->config->locations[$location];
        $page = $this->config->pageTypes[$pageType];
        $key  = $pageType . '.' . $location;

        if (isset($this->config->phoneOverrides[$key])) {
            $loc = array_merge($loc, $this->config->phoneOverrides[$key]);
        }

        $seo = $this->config->seo[$key] ?? [
            'title'       => $page['service'] . ' in ' . $loc['name'] . ' – AK Clinics',
            'description' => $page['service'] . ' in ' . $loc['name'],
            'canonical'   => site_url('landing/' . $pageType . '/' . $location),
        ];

        $procedureCategoryId = $this->config->procedureCategoryIds[$pageType]
            ?? $page['procedure_category_id']
            ?? null;

        $sourceId = $page['source_id_prefix'] . '-' . $location;
        $legacyId = $this->config->legacyLeadSources[$key] ?? null;

        $waMessage = str_replace('{city}', $loc['name'], $page['wa_message']);
        $waCampaign = $loc['name'] . '_' . $page['wa_campaign_suffix'];
        $waUrl = $this->config->waUrlOverrides[$key]
            ?? ($loc['whatsapp_url'] ?? null)
            ?? 'https://wa.me/' . $loc['whatsapp']
            . '?text=' . rawurlencode($waMessage)
            . '&utm_source=google&utm_medium=cpc&utm_campaign=' . rawurlencode($waCampaign);

        $assetPageType = (string) ($page['asset_page_type'] ?? $pageType);
        $assetBase     = base_url('landing/' . $assetPageType . '/');

        if (! empty($page['public_path'])) {
            $publicPath = str_replace('{location}', $location, (string) $page['public_path']);
            $landingPageUrl = site_url($publicPath);
        } else {
            $landingPageUrl = site_url($pageType . '/' . $location);
        }

        $outstation = $this->config->outstationByLocation[$location] ?? [
            'hero_region'         => $loc['name'],
            'serving_title'       => 'Serving Patients Near ' . $loc['name'],
            'clinic_option_label' => $loc['name'],
            'districts'           => [],
        ];

        return [
            'location'              => $loc,
            'page'                  => $page,
            'page_type'             => $pageType,
            'location_slug'         => $location,
            'seo'                   => $seo,
            'asset_base'            => $assetBase,
            'css_url'               => $assetBase . 'assets/style.css?v=' . $page['css_version'],
            'script_url'            => $assetBase . 'assets/script.js',
            'hero_preload'          => $page['hero_preload'] ? $assetBase . $page['hero_preload'] : null,
            'source_id'             => $sourceId,
            'campaign_id'           => $legacyId,
            'campaign_name'         => $page['service'] . ' - ' . $loc['name'],
            'service'               => $page['service'],
            'procedure_category_id' => $procedureCategoryId,
            'landing_page'          => $landingPageUrl,
            'wa_url'                => $waUrl,
            'clinic_options'        => $this->config->clinicOptions,
            'city'                  => $loc['name'],
            'submit_url'            => site_url('submit-lead'),
            'thanks_url'            => site_url('thank-you'),
            'outstation'            => $outstation,
        ];
    }
}
