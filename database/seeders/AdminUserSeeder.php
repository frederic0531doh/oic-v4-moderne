<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Adresse du compte d'administration initial.
     */
    private const EMAIL = 'admin@oic.ci';

    /**
     * Compte « admin » / « admin » : le mot de passe doit être changé à la première connexion.
     * Un compte existant n'est pas modifié (son mot de passe n'est jamais réinitialisé).
     *
     * Si un compte admin@oic.ci existe déjà sans identifiant (table users partagée avec une autre
     * application, ou colonne « username » recréée après un retour arrière des migrations),
     * l'identifiant « admin » lui est rattaché ; son mot de passe est conservé.
     */
    public function run(): void
    {
        if (User::query()->where('username', 'admin')->exists()) {
            return;
        }

        $existing = User::query()->where('email', self::EMAIL)->first();

        if ($existing !== null) {
            $existing->forceFill(['username' => 'admin'])->save();

            $this->command?->warn('Compte '.self::EMAIL.' existant : identifiant « admin » rattaché, mot de passe conservé.');

            return;
        }

        User::query()->create([
            'username' => 'admin',
            'name' => 'Administrateur',
            'email' => self::EMAIL,
            'password' => 'admin',
            'must_change_password' => true,
        ]);
    }
}
