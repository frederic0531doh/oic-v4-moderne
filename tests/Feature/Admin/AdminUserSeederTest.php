<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Hash;

it('creates the initial admin account with a forced password change', function () {
    User::query()->delete();

    $this->seed(AdminUserSeeder::class);

    $admin = User::query()->where('username', 'admin')->sole();

    expect($admin->email)->toBe('admin@oic.ci')
        ->and($admin->must_change_password)->toBeTrue()
        ->and(Hash::check('admin', $admin->password))->toBeTrue();
});

it('attaches the admin username to an existing admin@oic.ci account without touching its password', function () {
    User::query()->delete();
    $existing = User::factory()->create(['email' => 'admin@oic.ci', 'username' => null, 'password' => 'secret-password', 'must_change_password' => false]);

    $this->seed(AdminUserSeeder::class);

    $existing->refresh();

    expect(User::query()->count())->toBe(1)
        ->and($existing->username)->toBe('admin')
        ->and($existing->must_change_password)->toBeFalse()
        ->and(Hash::check('secret-password', $existing->password))->toBeTrue();
});

it('leaves an existing admin account unchanged', function () {
    User::query()->delete();
    $admin = User::factory()->create(['username' => 'admin', 'email' => 'direction@oic.ci', 'password' => 'secret-password']);

    $this->seed(AdminUserSeeder::class);

    expect(User::query()->count())->toBe(1)
        ->and(Hash::check('secret-password', $admin->refresh()->password))->toBeTrue();
});
