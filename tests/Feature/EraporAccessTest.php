<?php

use App\Enums\AccountRole;
use App\Models\User;
use App\Services\ActiveSessionManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('redirects the /erapor shortcut to the configured e-Rapor URL', function (): void {
    config()->set('services.erapor.url', 'https://erapor.almustaqbal.sch.id');

    $this->get(route('erapor'))
        ->assertRedirect('https://erapor.almustaqbal.sch.id');
});

it('redirects the public login route to e-Rapor and shows the footer link across all locales', function (string $locale): void {
    config()->set('services.erapor.url', 'https://erapor.almustaqbal.sch.id');

    $this->withSession(['locale' => $locale])
        ->get(route('portal.login'))
        ->assertRedirect('https://erapor.almustaqbal.sch.id');

    $this->withSession(['locale' => $locale])
        ->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('erapor').'"', false)
        ->assertSee(__('app.auth.erapor.label', [], $locale));
})->with(['id', 'en', 'ar']);

it('shows the e-Rapor button on the teacher dashboard but not the student dashboard', function (): void {
    $teacher = User::query()->forceCreate([
        'name' => 'Guru Test',
        'email' => 'guru.erapor@example.test',
        'password' => Hash::make('password-aman'),
        'role' => AccountRole::Guru->value,
    ]);

    $this->actingAs($teacher)
        ->withSession([ActiveSessionManager::SESSION_KEY => 0])
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertSee('href="'.route('erapor').'"', false);

    $student = User::query()->forceCreate([
        'name' => 'Murid Test',
        'student_id' => 'STU999',
        'password' => Hash::make('password-aman'),
        'role' => AccountRole::Murid->value,
    ]);

    $this->actingAs($student)
        ->withSession([ActiveSessionManager::SESSION_KEY => 0])
        ->get(route('murid.dashboard'))
        ->assertOk()
        ->assertDontSee('href="'.route('erapor').'"', false);
});
