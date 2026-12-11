<?php

namespace App\View\Presenters;

use App\Services\PpdbAccess;
use Illuminate\Contracts\Translation\Translator;

final class PpdbPagePresenter
{
    public function __construct(
        private Translator $translator,
        private PpdbAccess $ppdb,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function present(): array
    {
        $copy = $this->translator->get('ppdb_v2');
        $copy = is_array($copy) ? $copy : [];

        $tkFormUrl = $this->ppdb->tkRegistrationUrl();
        $sdFormUrl = $this->ppdb->sdRegistrationUrl();
        $schoolLife = (array) config('media.static.school_life', []);
        $schoolLifeSources = (array) config('media.static.school_life_sources', []);

        $mediaFor = static fn (string $key): array => [
            'url' => (string) ($schoolLife[$key] ?? ''),
            'srcset' => (string) ($schoolLifeSources[$key] ?? ''),
        ];

        $pathways = [];
        foreach (($copy['pathways']['items'] ?? []) as $item) {
            $key = (string) ($item['key'] ?? 'sd');
            $mediaKey = $key === 'tk' ? 'gigianak' : 'tahfiz';
            $pathways[] = array_merge($item, [
                'href' => $key === 'tk' ? $tkFormUrl : $sdFormUrl,
                'media' => $mediaFor($mediaKey),
            ]);
        }

        $dimensionMedia = [
            'spiritual' => 'solatjamaah',
            'intellectual' => 'labit',
            'emotional' => 'fullday',
            'physical' => 'taekwondo',
        ];
        $dimensions = [];
        foreach (($copy['holistic']['dimensions'] ?? []) as $index => $dimension) {
            $key = (string) ($dimension['key'] ?? 'spiritual');
            $dimensions[] = array_merge($dimension, [
                'index' => $index,
                'display_index' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'media' => $mediaFor($dimensionMedia[$key] ?? 'aula'),
            ]);
        }

        return [
            'copy' => $copy,
            'tkFormUrl' => $tkFormUrl,
            'sdFormUrl' => $sdFormUrl,
            'whatsappUrl' => 'https://wa.me/6288991128060',
            'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query=Jl.%20Mayjend%20Panjaitan%20No.19%2C%20Penanggungan%2C%20Klojen%2C%20Malang',
            'ornamentUrl' => (string) config('media.static.ornaments.geometry_32'),
            'pathways' => $pathways,
            'dimensions' => $dimensions,
        ];
    }
}
