<?php

$publicUrl = rtrim(
    env('MEDIA_PUBLIC_URL', 'https://media.almustaqbal.sch.id'),
    '/'
);

$schoolLife = [];
foreach ([
    'aula',
    'fullday',
    'gigianak',
    'haji',
    'haji2',
    'ibadah',
    'labit',
    'mushalla',
    'parenting',
    'perpustakaan',
    'pidato',
    'psikolog',
    'renang',
    'renang2',
    'solatjamaah',
    'taekwondo',
    'tahfiz',
] as $name) {
    $schoolLife[$name] = $publicUrl.'/site/school-life/'.$name.'-v1.webp';
}

$schoolLifeSources = [];
foreach ([
    'aula' => 1920,
    'fullday' => 1920,
    'gigianak' => 1920,
    'labit' => 1920,
    'mushalla' => 1920,
    'parenting' => 1920,
    'perpustakaan' => 1920,
    'pidato' => 1067,
    'psikolog' => 1920,
    'renang' => 1920,
    'solatjamaah' => 1100,
    'taekwondo' => 1920,
    'tahfiz' => 1462,
] as $name => $originalWidth) {
    $prefix = $publicUrl.'/site/school-life/'.$name;
    $schoolLifeSources[$name] = "$prefix-480-v1.webp 480w, $prefix-800-v1.webp 800w, {$schoolLife[$name]} {$originalWidth}w";
}

$testimonials = [
    'default' => $publicUrl.'/site/testimonials/cwe-v1.webp',
    'rahardian' => $publicUrl.'/site/testimonials/rahardian-v1.webp',
    'alqarana' => $publicUrl.'/site/testimonials/alqarana-v1.webp',
    'wulan' => $publicUrl.'/site/testimonials/wulan-v1.webp',
    'heydar' => $publicUrl.'/site/testimonials/heydar-v1.webp',
    'zetira' => $publicUrl.'/site/testimonials/zetira-v1.webp',
    'devira' => $publicUrl.'/site/testimonials/devira-v1.webp',
    'dewikartika' => $publicUrl.'/site/testimonials/dewikartika-v1.webp',
    'ghea' => $publicUrl.'/site/testimonials/ghea-v1.webp',
    'maylina' => $publicUrl.'/site/testimonials/maylina-v1.webp',
];

return [
    'disk' => env('MEDIA_DISK', 's3'),
    'public_url' => $publicUrl,
    'cache_control' => env('MEDIA_CACHE_CONTROL', 'public, max-age=31536000, immutable'),

    'homepage_hero_video_url' => $publicUrl.'/site/hero/homepage-opening-v3.mp4',
    'homepage_about_video_url' => $publicUrl.'/about/media/main/ad3344ec-86c3-42d6-98d0-4e35b3863888.mp4',
    'homepage_vision_video_url' => $publicUrl.'/site/vision/vision-video-v1.mp4',
    'homepage_mission_video_url' => $publicUrl.'/site/vision/mission-video-v1.mp4',

    'about_v2' => [
        'about' => [
            'poster' => $publicUrl.'/site/about-v2/about-poster-v1.webp',
            'poster_672' => $publicUrl.'/site/about-v2/about-poster-672-v1.webp',
            'poster_960' => $publicUrl.'/site/about-v2/about-poster-960-v1.webp',
            'preview' => $publicUrl.'/site/about-v2/about-preview-v1.mp4',
            'full' => $publicUrl.'/about/media/main/ad3344ec-86c3-42d6-98d0-4e35b3863888.mp4',
        ],
        'vision' => [
            'poster' => $publicUrl.'/site/about-v2/vision-poster-v1.webp',
            'poster_672' => $publicUrl.'/site/about-v2/vision-poster-672-v1.webp',
            'poster_960' => $publicUrl.'/site/about-v2/vision-poster-960-v1.webp',
            'preview' => $publicUrl.'/site/about-v2/vision-preview-v1.mp4',
        ],
        'mission' => [
            'poster' => $publicUrl.'/site/about-v2/mission-poster-v1.webp',
            'poster_672' => $publicUrl.'/site/about-v2/mission-poster-672-v2.webp',
            'poster_960' => $publicUrl.'/site/about-v2/mission-poster-960-v1.webp',
            'preview' => $publicUrl.'/site/about-v2/mission-preview-v1.mp4',
            'full' => $publicUrl.'/site/vision/mission-video-v1.mp4',
        ],
    ],

    'static' => [
        'hero_school' => $publicUrl.'/site/hero/hero-school.webp',
        'hero_school_sources' => $publicUrl.'/site/hero/hero-school-640-v1.webp 640w, '
            .$publicUrl.'/site/hero/hero-school-1080-v1.webp 1080w, '
            .$publicUrl.'/site/hero/hero-school.webp 1920w',
        'school_life' => $schoolLife,
        'school_life_sources' => $schoolLifeSources,
        'testimonials' => $testimonials,

        'language_flags' => [
            'id' => $publicUrl.'/site/language/id-v1.webp',
            'en' => $publicUrl.'/site/language/en-v1.webp',
            'ar' => $publicUrl.'/site/language/ar-v1.webp',
        ],

        'brand' => [
            'logo_nav' => $publicUrl.'/site/brand/logo-nav-v3.webp',
            'logo_footer' => $publicUrl.'/site/brand/logo-footer-v1.webp',
            'logo_square' => $publicUrl.'/site/brand/logo-square-v1.png',
            'favicon' => $publicUrl.'/site/brand/favicon-v1.ico',
            'apple_touch_icon' => $publicUrl.'/site/brand/apple-touch-icon-v1.png',
        ],

        'seo' => [
            'home_og' => $publicUrl.'/site/seo/og-home-v1.jpg',
        ],

        'vision' => [
            'paper_01' => $publicUrl.'/site/vision/vision-paper-01.webp',
            'paper_02' => $publicUrl.'/site/vision/vision-paper-02.webp',
            'paper_03' => $publicUrl.'/site/vision/vision-paper-03.webp',
        ],

        'ornaments' => [
            'geometry_32' => $publicUrl.'/site/ornaments/gallery-ornament-32-v4.webp',
            'geometry_33' => $publicUrl.'/site/ornaments/gallery-ornament-33-v1.webp',
        ],

        'navigation' => [
            'education' => $publicUrl.'/site/navigation/teaching.webp',
            'gallery' => $publicUrl.'/site/navigation/activity.webp',
            'article' => $publicUrl.'/site/navigation/library.webp',
        ],

        'status' => [
            'coming_soon' => $publicUrl.'/site/status/coming-soon-v1.webp',
        ],

        'footer' => [
            'school_map' => $publicUrl.'/site/footer/school-map-v2.webp',
            'maps' => $publicUrl.'/site/footer/maps-v1.webp',
            'whatsapp' => $publicUrl.'/site/footer/whatsapp-v1.svg',
            'instagram' => $publicUrl.'/site/footer/instagram-v1.svg',
            'facebook' => $publicUrl.'/site/footer/facebook-v1.webp',
            'gmail' => $publicUrl.'/site/footer/gmail-v1.webp',
            'partners' => [
                $publicUrl.'/site/footer/partners/6-v1.webp',
                $publicUrl.'/site/footer/partners/2-v1.webp',
                $publicUrl.'/site/footer/partners/3-v1.webp',
                $publicUrl.'/site/footer/partners/4-v1.webp',
                $publicUrl.'/site/footer/partners/5-v1.webp',
            ],
        ],

        'providers' => [
            'youtube' => $publicUrl.'/site/providers/youtube-v1.webp',
            'instagram' => $publicUrl.'/site/footer/instagram-v1.svg',
            'facebook' => $publicUrl.'/site/footer/facebook-v1.webp',
            'tiktok' => $publicUrl.'/site/providers/tiktok-v1.webp',
            'vimeo' => $publicUrl.'/site/providers/vimeo-v1.webp',
        ],
    ],
];
