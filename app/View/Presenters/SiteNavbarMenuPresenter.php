<?php

namespace App\View\Presenters;

use App\Services\SpmbAccess;
use App\View\Presenters\Concerns\PreparesNavbarMediaMenus;
use Illuminate\Contracts\Translation\Translator;

final class SiteNavbarMenuPresenter
{
    use PreparesNavbarMediaMenus;

    public function __construct(
        private Translator $translator,
        private SpmbAccess $spmb,
    ) {}

    /**
     * @param  array<string, mixed>  $siteNavbar
     * @param  array<string, mixed>  $languageItem
     * @return array<int, array<string, mixed>>
     */
    public function present(
        array $siteNavbar,
        array $languageItem,
        bool $isHomeNav,
    ): array {
        $homeUrl = route('home');
        $homeAnchor = static fn (string $anchor): string => $isHomeNav
            ? $anchor
            : $homeUrl.$anchor;
        $menuItems = array_values(
            is_array($siteNavbar['items'] ?? null)
                ? $siteNavbar['items']
                : []
        );
        $megaCopy = $this->translator->get('shared.navbar.mega');
        $megaCopy = is_array($megaCopy) ? $megaCopy : [];

        $logoHref = $isHomeNav
            ? ($siteNavbar['logo']['href'] ?? '#beranda')
            : $homeUrl;

        foreach ($menuItems as $index => &$item) {
            if (($item['type'] ?? null) === 'language') {
                $item = array_replace($item, $languageItem);

                continue;
            }

            if ($index === 0) {
                $item['href'] = $logoHref;
                $item['route_patterns'] = ['home'];
            } elseif ($index === 1) {
                $this->prepareEducationItem($item);
            } elseif ($index === 2) {
                $item = $this->prepareGalleryItem(
                    $item,
                    $megaCopy['gallery'] ?? [],
                    $homeAnchor,
                    (string) config('media.static.navigation.gallery'),
                );
            } elseif ($index === 3) {
                $item = $this->prepareArticleItem(
                    $item,
                    $megaCopy['article'] ?? [],
                    $homeAnchor,
                    (string) config('media.static.navigation.article'),
                );
            } elseif ($index === 4) {
                $item['href'] = $homeAnchor('#kontak');
            }
        }
        unset($item);

        foreach ($menuItems as &$item) {
            if (
                ($item['type'] ?? null) === 'language'
                || ($item['type'] ?? null) === 'education'
                || $item['href'] === $homeAnchor('#kontak')
            ) {
                continue;
            }

            if (in_array('home', $item['route_patterns'] ?? [], true)) {
                $item['href'] = $logoHref;

                continue;
            }

            $publicRoute = collect(['artikel', 'galeri'])->first(
                fn (string $route): bool => in_array($route, $item['route_patterns'] ?? [], true)
            );
            $item['href'] = $publicRoute ? route($publicRoute) : '#';
            if (is_array($item['mega']['links'] ?? null)) {
                foreach ($item['mega']['links'] as &$link) {
                    $link['href'] = $item['href'];
                }
                unset($link);
            }
        }
        unset($item);

        $spmbItem = [
            'label' => $this->translator->get('pages.common.nav.spmb'),
            'type' => 'spmb',
            'href' => route('spmb'),
            'route_patterns' => ['spmb'],
        ];
        $loginItem = [
            'label' => $this->translator->get('app.auth.navigation.login'),
            'type' => 'login',
            'href' => auth()->check() ? route('dashboard') : route('portal.login'),
            'route_patterns' => [
                'portal.login',
                'login',
                'guru.login',
                'murid.login',
            ],
        ];
        $languageIndex = collect($menuItems)->search(
            fn (array $item): bool => ($item['type'] ?? null) === 'language'
        );
        array_splice(
            $menuItems,
            $languageIndex === false ? count($menuItems) : $languageIndex,
            0,
            [$loginItem],
        );
        if ($languageIndex === false) {
            $menuItems[] = $languageItem;
        }
        $menuItems[] = $spmbItem;

        return $menuItems;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function prepareEducationItem(array &$item): void
    {
        $item['type'] = 'education';
        $item['href'] = '#';
        $item['route_patterns'] = [];
        $item['mega']['media_url'] = config('media.static.navigation.education');

        if (! isset($item['mega']['links']) || ! is_array($item['mega']['links'])) {
            return;
        }

        $links = array_values(array_filter(
            $item['mega']['links'],
            fn (array $link): bool => ! in_array($link['href'] ?? null, ['/spmb', '/ppdb'], true),
        ));
        $formUrls = [
            0 => $this->spmb->tkRegistrationUrl(),
            1 => $this->spmb->sdRegistrationUrl(),
        ];

        foreach ($links as $index => &$link) {
            if (isset($formUrls[$index])) {
                $link['href'] = $formUrls[$index];
                $link['is_external'] = true;
            } else {
                $link['href'] = '#';
                $link['is_external'] = false;
            }
        }
        unset($link);

        $item['mega']['links'] = $links;
    }
}
