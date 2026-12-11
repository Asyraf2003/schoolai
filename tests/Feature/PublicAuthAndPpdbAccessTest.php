<?php

use App\Models\PpdbSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders localized sign-in and PPDB links on the homepage', function (string $locale, string $login): void {
    PpdbSetting::query()->firstOrFail()->update(['registration_url' => 'https://forms.gle/PublicForm']);

    $response = $this->withSession(['locale' => $locale])->get(route('home'))->assertOk();
    $content = $response->getContent();
    $items = $response->viewData('navigation')['menuItems'];

    expect($content)
        ->toContain('dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"')
        ->toContain($login)
        ->toContain('href="'.route('portal.login').'"')
        ->toContain('href="'.route('ppdb').'"')
        ->not->toContain('https://forms.gle/PublicForm')
        ->not->toContain('href="'.route('guru.login').'"')
        ->not->toContain('href="'.route('murid.login').'"');

    expect(collect($items)->firstWhere('type', 'login')['href'])->toBe(route('portal.login'))
        ->and(collect($items)->firstWhere('type', 'ppdb')['href'])->toBe(route('ppdb'));
})->with([
    'Indonesia' => ['id', 'Masuk'],
    'English' => ['en', 'Login'],
    'Arabic' => ['ar', 'تسجيل الدخول'],
]);

it('renders Coming Soon with the landing header on the public login page', function (string $locale, string $direction): void {
    $this->withSession(['locale' => $locale])
        ->get(route('portal.login'))
        ->assertOk()
        ->assertSee('dir="'.$direction.'"', escape: false)
        ->assertSee('data-coming-soon="login"', escape: false)
        ->assertSee('data-header', escape: false)
        ->assertSee('coming-soon-v1.webp', escape: false)
        ->assertDontSee(route('google.redirect'), escape: false)
        ->assertDontSee(route('google.guru.redirect'), escape: false);
})->with([
    ['id', 'ltr'],
    ['en', 'ltr'],
    ['ar', 'rtl'],
]);

it('renders the localized PPDB brochure controls and tab title', function (string $locale, string $direction): void {
    $this->withSession(['locale' => $locale])
        ->get(route('ppdb'))
        ->assertOk()
        ->assertSee('<html lang="'.$locale.'" dir="'.$direction.'">', false)
        ->assertSee('<title>'.e(trans('ppdb_v2.meta.title', [], $locale)).'</title>', false)
        ->assertSee('data-ppdb-brochure-trigger', false)
        ->assertSee('data-ppdb-brochure-back aria-label="'.e(trans('ppdb_v2.brochure.back', [], $locale)).'"', false)
        ->assertSee(trans('ppdb_v2.brochure.direct', [], $locale))
        ->assertSee('flyer-sd-v1.webp', false);
})->with([['id', 'ltr'], ['en', 'ltr'], ['ar', 'rtl']]);

it('renders localized admin, teacher, and student login pages in the correct direction', function (string $locale, string $direction, string $teacher, string $student): void {
    $adminPage = $this->withSession(['locale' => $locale])->get(route('login'));
    $teacherPage = $this->withSession(['locale' => $locale])->get(route('guru.login'));
    $studentPage = $this->withSession(['locale' => $locale])->get(route('murid.login'));

    $adminPage->assertOk()
        ->assertSee('dir="'.$direction.'"', escape: false)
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
