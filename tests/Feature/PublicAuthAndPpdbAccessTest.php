<?php

use App\Models\PpdbSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders localized Login and PPDB links while other navigation links remain placeholders', function (string $locale, string $login): void {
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
    'Indonesia' => ['id', 'Login'],
    'English' => ['en', 'Login'],
    'Arabic' => ['ar', 'تسجيل الدخول'],
]);

it('renders localized role choices before the teacher and student forms', function (string $locale, string $direction, string $heading, string $teacher, string $student): void {
    $this->withSession(['locale' => $locale])
        ->get(route('portal.login'))
        ->assertOk()
        ->assertSee('dir="'.$direction.'"', escape: false)
        ->assertSee($heading)
        ->assertSee($teacher)
        ->assertSee($student)
        ->assertSee('href="'.route('guru.login').'"', escape: false)
        ->assertSee('href="'.route('murid.login').'"', escape: false)
        ->assertDontSee(route('google.redirect'), escape: false)
        ->assertDontSee(route('google.guru.redirect'), escape: false);
})->with([
    ['id', 'ltr', 'Pilih jenis akun', 'Guru', 'Murid'],
    ['en', 'ltr', 'Choose your account type', 'Teacher', 'Student'],
    ['ar', 'rtl', 'اختر نوع الحساب', 'المعلم', 'الطالب'],
]);

it('renders the localized Admissions Coming Soon page', function (string $locale, string $direction): void {
    $this->withSession(['locale' => $locale])
        ->get(route('ppdb'))
        ->assertOk()
        ->assertSee('<html lang="'.$locale.'" dir="'.$direction.'">', false)
        ->assertSee(trans('pages.common.nav.ppdb', [], $locale))
        ->assertSee('data-coming-soon="ppdb"', false)
        ->assertSee('data-header', false)
        ->assertSee('coming-soon-v1.webp', false)
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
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
    ['id', 'ltr', 'Login Guru', 'Login Murid'],
    ['en', 'ltr', 'Teacher Login', 'Student Login'],
    ['ar', 'rtl', 'تسجيل دخول المعلم', 'تسجيل دخول الطالب'],
]);
