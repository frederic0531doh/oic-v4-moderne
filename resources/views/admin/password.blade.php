@extends('layouts.admin')

@section('title', 'Mot de passe')
@section('page-title', 'Changer le mot de passe')
@section('breadcrumb')<li class="breadcrumb-item active" aria-current="page">Mot de passe</li>@endsection

@section('content')
<div class="row">
    <div class="col-lg-6">
        @if ($mustChange)
            <div class="alert alert-warning" role="alert">
                <i class="bi bi-shield-lock me-2"></i>Vous utilisez le mot de passe initial. Choisissez un nouveau mot de passe pour accéder à l’administration.
            </div>
        @endif
        <div class="card card-primary card-outline">
            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <x-admin.field label="Mot de passe actuel" name="current_password" type="password" autocomplete="current-password" :required="true" />
                    <x-admin.field label="Nouveau mot de passe" name="password" type="password" autocomplete="new-password" :required="true" help="10 caractères minimum, avec au moins une majuscule, une minuscule et un chiffre." />
                    <x-admin.field label="Confirmer le nouveau mot de passe" name="password_confirmation" type="password" autocomplete="new-password" :required="true" />
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
