<?php

namespace App\View\Presenters;

use App\Services\PpdbAccess;

final class LandingHeroPresenter
{
    public function __construct(private PpdbAccess $ppdb) {}

    /** @return array<string, mixed> */
    public function present(): array
    {
        $hero = array_replace_recursive(__('home.hero'), __('home_parity.hero'));
        $fallback = $hero['slides'][0] ?? [];
        $isCampaign = $this->ppdb->current()->publicRegistrationUrl() !== null;
        $admissionsUrl = route('ppdb');
        $campaignLinkLabel = $isCampaign ? __('runtime.home.ppdb_campaign_link_label') : null;
        $campaignUrl = $isCampaign ? $admissionsUrl : null;
        $hero['slides'] = [[
            'type' => 'video', 'render_type' => 'video',
            'media_url' => config('media.homepage_hero_video_url'),
            'poster_url' => config('media.static.hero_school'),
            'poster_srcset' => config('media.static.hero_school_sources'),
            'media_alt' => $fallback['media_alt'] ?? 'Al Mustaqbal School',
            'eyebrow' => $isCampaign ? __('runtime.home.ppdb_campaign_eyebrow') : ($fallback['eyebrow'] ?? ''),
            'title' => $isCampaign ? __('runtime.home.ppdb_campaign_title') : ($fallback['title'] ?? 'Al Mustaqbal School'),
            'description' => $isCampaign ? __('runtime.home.ppdb_campaign_description') : ($fallback['description'] ?? ''),
            'eyebrow_href' => $campaignUrl, 'title_href' => $campaignUrl, 'description_href' => $campaignUrl,
            'campaign_link_label' => $campaignLinkLabel,
            'is_ppdb_campaign' => $isCampaign, 'is_primary_slide' => true,
            'cta' => ['label' => $campaignLinkLabel ?? __('runtime.home.admission_info'), 'href' => $admissionsUrl, 'action' => 'link'],
            'focal_position' => 'center center', 'overlay_strength' => 0.34,
            'video_mime_type' => 'video/mp4', 'is_media_fallback' => false, 'is_opening' => true,
        ]];

        return $hero;
    }
}
