<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpmbSetting;
use App\Services\SpmbAccess;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class SpmbSettingController extends Controller
{
    public function edit(SpmbAccess $access): View
    {
        return view('admin.spmb.edit', ['setting' => $access->current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'registration_url' => ['nullable', 'string', 'max:2048', function (string $attribute, mixed $value, Closure $fail): void {
                if (SpmbSetting::safeRegistrationUrl($value) === null) {
                    $fail('Gunakan URL HTTPS Google Form dari forms.gle atau docs.google.com/forms.');
                }
            }],
        ]);
        SpmbSetting::query()->updateOrCreate(['id' => 1], ['registration_url' => $data['registration_url'] ?? null]);

        return redirect()->route('admin.spmb')->with('success', 'Link SPMB berhasil disimpan.');
    }
}
