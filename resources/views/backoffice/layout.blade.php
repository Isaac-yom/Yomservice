<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('Title', 'Administration')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.jpg') }}">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 d-flex flex-column px-0">
                <nav class="sidebar">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="logo">
                    <a class="{{ request()->routeIs('backoffice.dashboard') ? 'active' : '' }}" href="{{ route('backoffice.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Tableau de bord
                    </a>

                    <a class="{{ request()->routeIs('backoffice.bien.create') ? 'active' : '' }}" href="{{ route('backoffice.bien.create') }}">
                        <i class="fas fa-plus"></i> Ajouter un bien
                    </a>

                    <a class="{{ request()->routeIs('backoffice.bien.index') ? 'active' : '' }}" href="{{ route('backoffice.bien.index') }}">
                        <i class="fas fa-list"></i> Liste des biens
                    </a>
      
                    <a class="{{ request()->routeIs('backoffice.category.create') ? 'active' : '' }}" href="{{ route('backoffice.category.create') }}">
                        <i class="fas fa-tags"></i>Catégorie
                    </a>

                    <a class="{{ request()->routeIs('backoffice.category.index') ? 'active' : '' }}" href="{{ route('backoffice.category.index') }}">
                        <i class="fas fa-folder-open"></i> Liste des catégories
                    </a>

                    <a class="{{ request()->routeIs('backoffice.message.index') ? 'active' : '' }}" href="{{ route('backoffice.message.index') }}">
                        <i class="fas fa-envelope"></i> Messages
                    </a>

                    <a class="{{ request()->routeIs('backoffice.property.index') ? 'active' : '' }}" href="{{ route('backoffice.property.index') }}">
                        <i class="fas fa-file-alt"></i> Demandes
                    </a>

                    <a class="{{ request()->routeIs('backoffice.option.index') ? 'active' : '' }}" href="{{ route('backoffice.option.index') }}">
                        <i class="fas fa-address-book"></i> Contacts
                    </a>
                </nav>
            </div>


            <!-- Contenu -->
            <div class="col-md-9 col-lg-10 d-flex flex-column px-0 main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
                    <h4 class="text-primary fw-bold">@yield('page-title', 'Tableau de bord')</h4>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link text-dark d-flex" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset(Auth::user()->photo ?? 'images/admin.jpg') }}" alt="" class="rounded-circle mb-3" width="40" height="40">
                                <div class="d-flex flex-column ms-2">
                                    <span class="fw-bold">{{ Auth::user()->name }}</span>
                                    <small class="text-muted dropdown-toggle">{{ ucfirst(Auth::user()->role) }}</small>
                                </div>
                            </a>
                            <ul class="dropdown-menu mt-2 dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('backoffice.profil.update') }}">Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="post">
                                        @csrf
                                        @method("delete")
                                        <button class="dropdown-item text-primary" type="submit">Se déconnecter</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>

                <!-- Main content bien -->
                <main class="p-4 mt-4">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>