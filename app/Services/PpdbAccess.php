<?php

namespace App\Services;

use App\Models\PpdbSetting;
use Illuminate\Support\Facades\Schema;

final class PpdbAccess
{
    public const TK_FORM_URL = 'https://docs.google.com/forms/d/e/1FAIpQLSey65CDGjDxsUVyOA1p8tmZZQ5t85O60AE5pOBYAOAPdBhbOQ/viewform?usp=sharing&ouid=114603265710269145901';

    public const SD_FORM_URL = 'https://docs.google.com/forms/d/e/1FAIpQLSey65CDGjDxsUVyOA1p8tmZZQ5t85O60AE5pOBYAOAPdBhbOQ/viewform?usp=sharing&ouid=114603265710269145901';

    public function current(): PpdbSetting
    {
        if (Schema::hasTable('ppdb_settings')) {
            return PpdbSetting::query()->first() ?? new PpdbSetting([
                'registration_url' => null,
            ]);
        }

        return new PpdbSetting;
    }

    public function tkRegistrationUrl(): string
    {
        return self::TK_FORM_URL;
    }

    public function sdRegistrationUrl(): string
    {
        return self::SD_FORM_URL;
    }
}
