<?php

use App\Models\SpmbSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders localized sign-in and SPMB links on the homepage', function (string $locale, string $login): void {
    SpmbSetting::query()->firstOrFail()->update(['registration_url' => 'https://forms.gle/PublicForm']);

    $response = $this->withSession(['locale' => $locale])->get(route('home'))->assertOk();
    $content = $response->getContent();
    $items = $response->viewData('navigation')['menuItems'];

    expect($content)
        ->toContain('dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"')
        ->toContain($login)
        ->toContain('href="'.route('portal.login').'"')
        ->toContain('href="'.route('spmb').'"')
        ->not->toContain('https://forms.gle/PublicForm')
        ->not->toContain('href="'.route('guru.login').'"')
        ->not->toContain('href="'.route('murid.login').'"');

    expect(collect($items)->firstWhere('type', 'login')['href'])->toBe(route('portal.login'))
        ->and(collect($items)->firstWhere('type', 'spmb')['href'])->toBe(route('spmb'));
})->with([
    'Indonesia' => ['id', 'Masuk'],
    'English' => ['en', 'Login'],
    'Arabic' => ['ar', 'تسجيل الدخول'],
]);

it('redirects public login directly to e-Rapor in every locale', function (string $locale): void {
    $this->withSession(['locale' => $locale])
        ->get(route('portal.login'))
        ->assertRedirect((string) config('services.erapor.url'));
})->with(['id', 'en', 'ar']);

it('renders the localized SPMB brochure controls and tab title', function (string $locale, string $direction): void {
    $this->withSession(['locale' => $locale])
        ->get(route('spmb'))
        ->assertOk()
        ->assertSee('<html lang="'.$locale.'" dir="'.$direction.'">', false)
        ->assertSee('<title>'.e(trans('spmb_v2.meta.title', [], $locale)).'</title>', false)
        ->assertSee('data-spmb-brochure-trigger', false)
        ->assertSee('data-spmb-brochure-back aria-label="'.e(trans('spmb_v2.brochure.back', [], $locale)).'"', false)
        ->assertSee(trans('spmb_v2.brochure.direct', [], $locale))
        ->assertSee('flyer-sd-v1.webp', false);
})->with([['id', 'ltr'], ['en', 'ltr'], ['ar', 'rtl']]);

it('renders localized admin, teacher, and student login pages in the correct direction', function (string $locale, string $direction, string $teacher, string $student): void {
    $adminPage = $this->withSession(['locale' => $locale])->get(route('login'));
    $teacherPage = $this->withSession(['locale' => $locale])->get(route('guru.login'));
    $studentPage = $this->withSession(['locale' => $locale])->get(route('murid.login'));

    $adminPage->assertOk()
        ->assertSee('dir="'.$direction.'"', escape: false)
        ->assertSee('<title>Al Mustaqbal Official</title>', escape: false)
        ->assertSee(route('google.redirect'), escape: false);
    $teacherPage->assertOk()
        ->assertSee('dir="'.$direction.'"', escape: false)
        ->assertSee($teacher)
        ->assertSee(route('portal.login'), escape: false)
        ->assertSee(route('google.guru.redirect'), escape: false);
    $studentPage->assertOk()
        ->assertSee('dir="'.$direction.'"', escape: false)
        ->assertSee($student)
        ->assertSee(route('portal.login'), escape: false)
        ->assertSee('pattern="[A-Za-z0-9]{1,32}"', escape: false);
})->with([
    ['id', 'ltr', 'Masuk Guru', 'Masuk Murid'],
    ['en', 'ltr', 'Teacher Login', 'Student Login'],
    ['ar', 'rtl', 'تسجيل دخول المعلم', 'تسجيل دخول الطالب'],
]);
