<?php

use App\Models\SpmbSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('keeps the saved Google Form in admin while Header and Hero link to the public SPMB page', function (string $locale): void {
    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
    $url = 'https://forms.gle/SchoolForm123';
    $this->put(route('admin.spmb.update'), ['registration_url' => $url])->assertRedirect(route('admin.spmb'))->assertSessionHasNoErrors();
    expect(SpmbSetting::count())->toBe(1)->and(SpmbSetting::sole()->registration_url)->toBe($url);
    $this->get(route('admin.spmb'))->assertOk()->assertSee($url, false);
    $response = $this->withSession(['locale' => $locale])->get(route('home'))->assertOk()
        ->assertSee('class="hero__copy-action" href="'.route('spmb').'"', false)
        ->assertDontSee($url, false);
    expect(collect($response->viewData('navigation')['menuItems'])->firstWhere('type', 'spmb')['href'])->toBe(route('spmb'));
    $this->get(route('spmb'))->assertOk()->assertSee('data-spmb-brochure-trigger', false)->assertDontSee($url, false);
    $replacement = 'https://docs.google.com/forms/d/e/SchoolForm456/viewform?usp=sf_link';
    $this->put(route('admin.spmb.update'), ['registration_url' => $replacement])->assertSessionHasNoErrors();
    expect(SpmbSetting::count())->toBe(1)->and(SpmbSetting::sole()->registration_url)->toBe($replacement);
})->with(['id', 'en', 'ar']);

it('redirects legacy ppdb URLs permanently to spmb', function (): void {
    $this->get('/ppdb')->assertRedirect('/spmb')->assertStatus(301);

    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
    $this->get('/admin/ppdb')->assertRedirect('/admin/spmb')->assertStatus(301);
});

it('serves the public SPMB page when the Google Form is missing or invalid', function (): void {
    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
    SpmbSetting::query()->delete();

    $this->get(route('home'))->assertOk()->assertSee('class="hero__cta" href="'.route('spmb').'"', false);
    $this->get(route('spmb'))->assertOk()->assertSee('data-spmb-brochure-trigger', false);

    SpmbSetting::query()->updateOrCreate(['id' => 1], ['registration_url' => 'https://evil.example/form']);
    $response = $this->get(route('home'))->assertOk()->assertDontSee('https://evil.example/form', false);
    expect(collect($response->viewData('navigation')['menuItems'])->firstWhere('type', 'spmb')['href'])->toBe(route('spmb'));
    expect($response->viewData('hero')['slides'][0]['is_spmb_campaign'])->toBeFalse();

    $this->put(route('admin.spmb.update'), ['registration_url' => ''])->assertSessionHasNoErrors();
    expect(SpmbSetting::sole()->registration_url)->toBeNull();
});

it('rejects unsafe URLs without changing the current Form', function (string $url): void {
    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
    SpmbSetting::query()->updateOrCreate(['id' => 1], ['registration_url' => 'https://forms.gle/ValidForm']);
    $this->put(route('admin.spmb.update'), ['registration_url' => $url])->assertSessionHasErrors('registration_url');
    expect(SpmbSetting::sole()->registration_url)->toBe('https://forms.gle/ValidForm');
})->with(['javascript:alert(1)', 'http://forms.gle/a', '//forms.gle/a', 'https://forms.gle.evil.com/a',
    'https://forms.gle@evil.com/a', 'https://evil.com@forms.gle/a', 'https://forms.gle:444/a',
    'https://docs.google.com/document/d/a/edit', 'https://docs.google.com/forms/d/a/edit',
    'https://127.0.0.1/form', 'https://forms.gle/', 'https://forms.gle/a/../evil']);
