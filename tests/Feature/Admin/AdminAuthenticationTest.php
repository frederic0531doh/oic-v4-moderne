<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('redirects guests to the admin login page', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

it('renders the AdminLTE login page', function () {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee('<body class="login-page bg-body-secondary">', false)
        ->assertSee('name="username"', false)
        ->assertSee('Connectez-vous à l’administration');
});

it('rejects wrong credentials', function () {
    $this->post(route('admin.login.store'), ['username' => 'admin', 'password' => 'mauvais'])
        ->assertSessionHasErrors(['username' => 'Identifiant ou mot de passe incorrect.']);

    $this->assertGuest();
});

it('logs in with admin / admin and forces a password change first', function () {
    $this->post(route('admin.login.store'), ['username' => 'admin', 'password' => 'admin'])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs(User::query()->where('username', 'admin')->sole());

    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.password.edit'));
    $this->get(route('admin.articles.index'))->assertRedirect(route('admin.password.edit'));
    $this->get(route('admin.password.edit'))->assertOk()->assertSee('Vous utilisez le mot de passe initial.');
});

it('rejects a weak new password', function () {
    $admin = User::query()->where('username', 'admin')->sole();

    $this->actingAs($admin)
        ->put(route('admin.password.update'), ['current_password' => 'admin', 'password' => 'admin2', 'password_confirmation' => 'admin2'])
        ->assertSessionHasErrors('password');

    expect($admin->fresh()->must_change_password)->toBeTrue();
});

it('changes the password and then opens the dashboard', function () {
    $admin = User::query()->where('username', 'admin')->sole();

    $this->actingAs($admin)
        ->put(route('admin.password.update'), ['current_password' => 'admin', 'password' => 'Chargeurs2026', 'password_confirmation' => 'Chargeurs2026'])
        ->assertRedirect(route('admin.dashboard'));

    $admin->refresh();

    expect($admin->must_change_password)->toBeFalse()
        ->and(Hash::check('Chargeurs2026', $admin->password))->toBeTrue();

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">', false)
        ->assertSee('Demandes à traiter');
});

it('logs the admin out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('admin.logout'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest();
});

it('throttles login attempts', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('admin.login.store'), ['username' => 'admin', 'password' => 'mauvais']);
    }

    $this->post(route('admin.login.store'), ['username' => 'admin', 'password' => 'admin'])->assertTooManyRequests();
});

it('never resets the admin password when seeding again', function () {
    $admin = User::query()->where('username', 'admin')->sole();
    $admin->forceFill(['password' => 'Chargeurs2026', 'must_change_password' => false])->save();

    $this->seed();

    expect(Hash::check('Chargeurs2026', $admin->fresh()->password))->toBeTrue()
        ->and(User::query()->where('username', 'admin')->count())->toBe(1);
});
