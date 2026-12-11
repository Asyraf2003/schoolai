<?php

use App\Enums\AccountRole;
use App\Models\User;
use App\Services\ActiveSessionManager;
use App\Services\PpdbAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function portalAccount(AccountRole $role): User
{
    return User::query()->forceCreate([
        'name' => $role->label(),
        'email' => $role === AccountRole::Murid ? null : $role->value.'.portal@example.test',
        'student_id' => $role === AccountRole::Murid ? 'STU001' : null,
        'password' => Hash::make('password-aman'),
        'role' => $role->value,
    ]);
}

it('renders public pages in all three languages', function (string $locale, string $direction): void {
    foreach (['artikel', 'galeri'] as $route) {
        $this->withSession(['locale' => $locale])
            ->get(route($route))
            ->assertOk()
            ->assertSee('dir="'.$direction.'"', false)
            ->assertSee('data-coming-soon="'.$route.'"', false)
            ->assertSee('data-header', false)
            ->assertSee('landing-navigation', false)
            ->assertSee('coming-soon-v1.webp', false);
    }
})->with([['id', 'ltr'], ['en', 'ltr'], ['ar', 'rtl']]);

it('links the header to home like the logo plus gallery articles PPDB and login', function (): void {
    foreach ([route('home') => '#beranda', route('galeri') => route('home')] as $pageUrl => $expectedHomeHref) {
        $response = $this->withSession(['locale' => 'id'])->get($pageUrl)->assertOk();
        $navigation = $response->viewData('navigation');
        $items = $navigation['menuItems'];
        expect($navigation['logoHref'])->toBe($expectedHomeHref);

        foreach ($items as $index => $item) {
            if (($item['type'] ?? null) === 'language') {
                continue;
            }

            if (($item['type'] ?? null) === 'ppdb') {
                expect($item['href'])->toBe(route('ppdb'));
            } elseif (($item['type'] ?? null) === 'login') {
                expect($item['href'])->toBe(route('portal.login'));
            } elseif (in_array('home', $item['route_patterns'] ?? [], true)) {
                expect($item['href'])->toBe($navigation['logoHref']);
            } elseif (in_array('artikel', $item['route_patterns'] ?? [], true)) {
                expect($item['href'])->toBe(route('artikel'));
            } elseif (in_array('galeri', $item['route_patterns'] ?? [], true)) {
                expect($item['href'])->toBe(route('galeri'));
                foreach ($item['mega']['links'] ?? [] as $link) {
                    expect($link['href'])->toBe(route('galeri'));
                }
            } elseif ($index === 1) {
                expect($item['href'])->toBe('#');
                expect(collect($item['mega']['links'])->pluck('href')->all())
                    ->toBe([PpdbAccess::TK_FORM_URL, PpdbAccess::SD_FORM_URL, '#', '#']);
            } elseif ($index === 4) {
                expect($item['href'])->toBe($pageUrl === route('home') ? '#kontak' : route('home').'#kontak');
            } else {
                expect($item['href'])->toBe('#');
                foreach ($item['mega']['links'] ?? [] as $link) {
                    expect($link['href'])->toBe('#');
                }
            }
        }

        expect(collect($items[1]['mega']['links'])->pluck('label')->all())
            ->toBe(['TK', 'SD', 'Kursus Bahasa', 'Tahfidzh']);
    }
});

it('renders the Contact anchor on the home and public subpage headers', function (string $locale): void {
    foreach (['home', 'galeri', 'artikel', 'ppdb'] as $routeName) {
        $response = $this->withSession(['locale' => $locale])->get(route($routeName))->assertOk();
        $href = $routeName === 'home' ? '#kontak' : route('home').'#kontak';
        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        $dom = new DOMXPath($document);
        expect($dom->query('//header[@data-header]//a[@href="'.$href.'"]')->length)->toBe(1);
        if ($routeName === 'home') {
            expect($dom->query('//footer[@id="kontak"]')->length)->toBe(1);
        }
    }
})->with(['id', 'en', 'ar']);

it('redirects an authenticated visitor through the login entry to their dashboard', function (AccountRole $role, string $destination): void {
    $account = portalAccount($role);
    $this->actingAs($account)
        ->withSession([ActiveSessionManager::SESSION_KEY => 0])
        ->get(route('portal.login'))
        ->assertRedirect(route('dashboard'));

    $this->get(route('dashboard'))->assertRedirect(route($destination));

    $items = $this->get(route('home'))->viewData('navigation')['menuItems'];
    expect(collect($items)->firstWhere('type', 'login')['href'])->toBe(route('dashboard'));
})->with([
    [AccountRole::Admin, 'admin.dashboard'],
    [AccountRole::Guru, 'guru.dashboard'],
    [AccountRole::Murid, 'murid.dashboard'],
]);

it('enforces role isolation on placeholder dashboards', function (AccountRole $role, string $allowed, string $denied): void {
    $account = portalAccount($role);
    $this->actingAs($account)
        ->withSession([ActiveSessionManager::SESSION_KEY => 0])
        ->get(route($allowed))
        ->assertOk();

    $this->get(route($denied))->assertForbidden();
})->with([
    [AccountRole::Admin, 'admin.dashboard', 'murid.dashboard'],
    [AccountRole::Guru, 'guru.dashboard', 'admin.dashboard'],
    [AccountRole::Murid, 'murid.dashboard', 'guru.dashboard'],
]);

it('renders Coming Soon on public login while preserving direct role login routes', function (): void {
    $this->get(route('portal.login'))->assertOk()
        ->assertSee('data-coming-soon="login"', false)
        ->assertSee('coming-soon-v1.webp', false);
    $this->get(route('login'))->assertOk()->assertSee(route('google.redirect'), false);
    $this->get(route('guru.login'))->assertOk()->assertSee(route('google.guru.redirect'), false);
    $this->get(route('murid.login'))->assertOk()->assertSee(route('murid.login.store'), false);
});
