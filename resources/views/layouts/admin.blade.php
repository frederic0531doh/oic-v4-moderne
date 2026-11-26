{{--
    Layout de l'administration — template AdminLTE v4 (Bootstrap 5.3, Bootstrap Icons).
    Sections : title, page-title, breadcrumb (éléments <li>), actions (boutons à droite du titre), content.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Tableau de bord') — Administration OIC</title>
    <link rel="icon" href="{{ asset('images/oic/logos/oic-mark.svg') }}" type="image/svg+xml">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body" aria-label="Barre d’outils">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Afficher ou masquer le menu"><i class="bi bi-list"></i></a>
                </li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('home') }}" class="nav-link" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Voir le site</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i><span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-body-secondary">Identifiant : {{ auth()->user()->username }}</span></li>
                        <li><a class="dropdown-item" href="{{ route('admin.password.edit') }}"><i class="bi bi-key me-2"></i>Changer le mot de passe</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand oic-admin-brand">
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                <img src="{{ asset('images/oic/logos/oic-mark.svg') }}" alt="" class="brand-image opacity-75 shadow">
                <span class="brand-text">Administration OIC</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Menu de l’administration" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('admin.dashboard')])>
                            <i class="nav-icon bi bi-speedometer2"></i><p>Tableau de bord</p>
                        </a>
                    </li>

                    <li class="nav-header">DEMANDES</li>
                    <li @class(['nav-item', 'menu-open' => request()->routeIs('admin.submissions.*')])>
                        <a href="#" @class(['nav-link', 'active' => request()->routeIs('admin.submissions.*')])>
                            <i class="nav-icon bi bi-inbox"></i>
                            <p>Formulaires
                                @if ($adminPendingCount > 0)<span class="nav-badge badge text-bg-warning me-3">{{ $adminPendingCount }}</span>@endif
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.submissions.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.submissions.index') && ! request()->query('type')])>
                                    <i class="nav-icon bi bi-collection"></i><p>Toutes les demandes</p>
                                </a>
                            </li>
                            @foreach (\App\Enums\FormType::cases() as $formType)
                                <li class="nav-item">
                                    <a href="{{ route('admin.submissions.index', ['type' => $formType]) }}" @class(['nav-link', 'active' => request()->query('type') === $formType->value])>
                                        <i class="nav-icon bi {{ $formType->icon() }}"></i><p>{{ $formType->label() }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-header">CONTENUS DU SITE</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.articles.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.articles.*')])>
                            <i class="nav-icon bi bi-newspaper"></i><p>Actualités</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.seminars.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.seminars.*')])>
                            <i class="nav-icon bi bi-mortarboard"></i><p>Séminaires</p>
                        </a>
                    </li>
                    <li @class(['nav-item', 'menu-open' => request()->routeIs('admin.sites.*')])>
                        <a href="#" @class(['nav-link', 'active' => request()->routeIs('admin.sites.*')])>
                            <i class="nav-icon bi bi-geo-alt"></i><p>Implantations<i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.sites.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.sites.index') && ! request()->query('type')])>
                                    <i class="nav-icon bi bi-list-ul"></i><p>Tout le réseau</p>
                                </a>
                            </li>
                            @foreach (\App\Enums\SiteType::cases() as $siteType)
                                <li class="nav-item">
                                    <a href="{{ route('admin.sites.index', ['type' => $siteType]) }}" @class(['nav-link', 'active' => request()->query('type') === $siteType->value])>
                                        <i class="nav-icon bi bi-dot"></i><p>{{ $siteType->filterLabel() }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-header">ESPACE AGENTS</li>
                    <li @class(['nav-item', 'menu-open' => request()->routeIs('admin.sme.*')])>
                        <a href="#" @class(['nav-link', 'active' => request()->routeIs('admin.sme.*')])>
                            <i class="nav-icon bi bi-diagram-3"></i><p>Intranet SME<i class="nav-arrow bi bi-chevron-right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            @foreach (\App\Enums\SmePage::cases() as $smePage)
                                <li class="nav-item">
                                    <a href="{{ route('admin.sme.index', ['page' => $smePage]) }}" @class(['nav-link', 'active' => request()->routeIs('admin.sme.index') && request()->query('page', \App\Enums\SmePage::Components->value) === $smePage->value])>
                                        <i class="nav-icon bi {{ $smePage->icon() }}"></i><p>{{ $smePage->label() }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main" id="contenu">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center g-2">
                    <div class="col-sm-6"><h1 class="h3 mb-0">@yield('page-title', 'Tableau de bord')</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Administration</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="status">
                        <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                @endif
                @hasSection('actions')
                    <div class="d-flex flex-wrap gap-2 justify-content-end mb-3">@yield('actions')</div>
                @endif
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">AdminLTE v4</div>
        <strong>Office Ivoirien des Chargeurs</strong> — administration du site oic.ci
    </footer>
</div>
</body>
</html>
