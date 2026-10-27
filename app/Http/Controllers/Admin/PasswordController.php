<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Changement du mot de passe (obligatoire à la première connexion du compte « admin »).
 */
class PasswordController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.password', ['mustChange' => $request->user()->must_change_password]);
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
            'must_change_password' => false,
        ])->save();

        $request->session()->regenerate();

        return to_route('admin.dashboard')->with('status', 'Votre mot de passe a été modifié.');
    }
}
