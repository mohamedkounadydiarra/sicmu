<!-- Navbar principale -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container container-custom">
    <!-- Logo et titre -->
    <a class="navbar-brand d-flex align-items-center" href="/">
      <div class="brand-icon-wrapper me-2">
        <i class="fas fa-headphones-alt"></i>
      </div>
      <div class="brand-text">
        <span class="brand-title">Sicmu</span>

      </div>
    </a>

    <!-- Bouton hamburger pour mobile -->
    <button class="navbar-toggler border-0" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Navigation principale -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Liens publics (gauche) -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link px-3 py-2 mx-1 rounded-3 {{ request()->routeIs('home') ? 'active-link' : '' }}" href="{{ route('home') }}">
            <i class="fas fa-home me-2"></i>Accueil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 py-2 mx-1 rounded-3 {{ request()->routeIs('albums.*') ? 'active-link' : '' }}" href="{{ route('albums.index') }}">
            <i class="fas fa-compact-disc me-2"></i>Albums
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 py-2 mx-1 rounded-3 {{ request()->routeIs('songs.*') ? 'active-link' : '' }}" href="{{ route('songs.index') }}">
            <i class="fas fa-music me-2"></i>Songs
          </a>
        </li>
        @auth
          <li class="nav-item">
            <a class="nav-link px-3 py-2 mx-1 rounded-3 {{ request()->routeIs('library') ? 'active-link' : '' }}" href="{{ route('library') }}">
              <i class="fas fa-headphones me-2"></i>Bibliothèque
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 mx-1 rounded-3 {{ request()->routeIs('playlists.*') ? 'active-link' : '' }}" href="{{ route('playlists.index') }}">
              <i class="fas fa-list-ul me-2"></i>Playlists
            </a>
          </li>
        @endauth
      </ul>

      <!-- Liens utilisateurs (droite) -->
      <ul class="navbar-nav mb-2 mb-lg-0 align-items-center">
        @auth
          <!-- Cart icon avec badge -->
          <li class="nav-item me-1">
            <a class="nav-link position-relative icon-btn" href="{{ route('cart.show') }}" data-mdb-toggle="tooltip" title="Votre panier">
              <i class="fas fa-shopping-bag"></i>
              @if(count(session('cart', [])) > 0)
                <span class="cart-badge">{{ count(session('cart', [])) }}</span>
              @endif
            </a>
          </li>

          <!-- Mes commandes -->
          <li class="nav-item me-1">
            <a class="nav-link icon-btn" href="{{ route('orders.index') }}" data-mdb-toggle="tooltip" title="Vos commandes">
              <i class="fas fa-receipt"></i>
            </a>
          </li>



          <!-- Section admin - Accès direct au dashboard -->
          @if(auth()->user()->is_admin)
            <li class="nav-item me-2">
              <a class="admin-dashboard-btn" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i>
                <span class="d-none d-lg-inline ms-1">Dashboard</span>
              </a>
            </li>
            <li class="nav-item dropdown me-1">
              <a class="nav-link dropdown-toggle admin-menu-btn" href="#" id="adminDropdown" role="button" data-mdb-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-shield me-1"></i>
                <span class="d-none d-lg-inline">Admin</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="adminDropdown">
                <li><span class="dropdown-header text-uppercase">Administration</span></li>
                <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-3"></i>Tableau de bord</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><span class="dropdown-header text-uppercase">Catalogue</span></li>
                <li><a class="dropdown-item py-2" href="{{ route('admin.albums.index') }}"><i class="fas fa-compact-disc me-3"></i>Gestion des albums</a></li>
                <li><a class="dropdown-item py-2" href="{{ route('admin.songs.index') }}"><i class="fas fa-music me-3"></i>Gestion des titres</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><span class="dropdown-header text-uppercase">Utilisateurs & Commandes</span></li>
                <li><a class="dropdown-item py-2" href="{{ route('admin.users.index') }}"><i class="fas fa-users me-3"></i>Nos Utilisateurs</a></li>
                <li><a class="dropdown-item py-2" href="{{ route('admin.orders.index') }}"><i class="fas fa-clipboard-list me-3"></i>Nos Commandes</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item py-2" href="{{ route('admin.settings') }}"><i class="fas fa-cog me-3"></i>Paramètres</a></li>

              </ul>
            </li>
          @endif

          <!-- Profil utilisateur -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center profile-toggle" href="#" id="userDropdown" role="button" data-mdb-toggle="dropdown" aria-expanded="false">
              <span class="d-none d-md-inline me-2 fw-medium">{{ auth()->user()->name }}</span>
              <div class="avatar-circle">
                @if(session('user_avatar'))
                  <img src="{{ session('user_avatar') }}" alt="{{ auth()->user()->name }}">
                @elseif(auth()->user()->hasAvatar())
                  <img src="{{ auth()->user()->getAvatarUrl() }}" alt="{{ auth()->user()->name }}">
                @elseif(file_exists(public_path('storage/avatars/'.auth()->id().'.jpg')))
                  <img src="{{ asset('storage/avatars/'.auth()->id().'.jpg') }}" alt="{{ auth()->user()->name }}">
                @else
                  <span class="avatar-letter">{{ substr(auth()->user()->name, 0, 1) }}</span>
                @endif
              </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="userDropdown">
              <li><span class="dropdown-header text-uppercase">Mon compte</span></li>
              <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="fas fa-user-circle me-3"></i>Mon profil</a></li>
              <li><a class="dropdown-item py-2" href="{{ route('orders.index') }}"><i class="fas fa-receipt me-3"></i>Mes commandes</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item py-2 text-danger">
                    <i class="fas fa-sign-out-alt me-3"></i>Déconnexion
                  </button>
                </form>
              </li>
            </ul>
          </li>
        @else
          <!-- Visiteurs non connectés -->
          <li class="nav-item me-2">
            <a class="login-btn" href="{{ route('login') }}">
              <i class="fas fa-sign-in-alt me-2"></i>Connexion
            </a>
          </li>
          <li class="nav-item">
            <a class="register-btn" href="{{ route('register') }}">
              <i class="fas fa-user-plus me-2"></i>S'inscrire
            </a>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<!-- Styles pour la navbar -->
<style>
  /* ========== FOND NAVBAR ========== */
  .navbar {
    background: linear-gradient(135deg, #1a0033 0%, #2d004d 40%, #4a0072 100%);
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    padding-top: 10px;
    padding-bottom: 10px;
  }

  /* ========== BRAND / LOGO ========== */
  .brand-icon-wrapper {
    width: 38px;
    height: 38px;
    background: rgba(255,255,255,0.15);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: white;
    backdrop-filter: blur(10px);
  }

  .brand-text {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
  }

  .brand-title {
    font-weight: 800;
    font-size: 1.1rem;
    letter-spacing: -0.5px;
    color: white;
  }

  .brand-subtitle {
    font-weight: 400;
    font-size: 0.7rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.7);
  }

  /* ========== NAV LINKS ========== */
  .nav-link {
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    color: rgba(255,255,255,0.8) !important;
    position: relative;
  }

  .nav-link:hover {
    color: white !important;
    background: rgba(255,255,255,0.08);
  }

  .nav-link.active-link {
    color: white !important;
    background: rgba(255,255,255,0.12);
    font-weight: 600;
  }

  .nav-link.active-link::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 50%;
    transform: translateX(-50%);
    width: 20px;
    height: 3px;
    background: #ff6e40;
    border-radius: 3px;
  }

  /* ========== ICON BUTTONS ========== */
  .icon-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex !important;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    position: relative;
    padding: 0 !important;
  }

  .icon-btn:hover {
    background: rgba(255,255,255,0.1);
  }

  .cart-badge {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 18px;
    height: 18px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    font-size: 0.65rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #2d004d;
  }

  /* ========== ADMIN BUTTONS ========== */
  .admin-dashboard-btn {
    background: rgba(239, 68, 68, 0.15);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #fca5a5;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    display: flex;
    align-items: center;
  }

  .admin-dashboard-btn:hover {
    background: rgba(239, 68, 68, 0.25);
    color: white;
  }

  .admin-menu-btn {
    background: rgba(255, 110, 64, 0.15) !important;
    border: 1px solid rgba(255, 110, 64, 0.3) !important;
    border-radius: 20px !important;
    padding: 6px 14px !important;
    font-size: 0.8rem !important;
    font-weight: 600 !important;
    color: #ffb09c !important;
  }

  .admin-menu-btn:hover {
    background: rgba(255, 110, 64, 0.25) !important;
    color: white !important;
  }

  /* ========== AVATAR ========== */
  .avatar-circle {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid rgba(255,255,255,0.3);
    background: linear-gradient(135deg, #9c4dcc, #6a1b9a);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
  }

  .avatar-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .avatar-letter {
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    text-transform: uppercase;
  }

  .profile-toggle:hover .avatar-circle {
    border-color: white;
    box-shadow: 0 0 15px rgba(255,255,255,0.2);
  }

  /* ========== LOGIN / REGISTER ========== */
  .login-btn {
    color: white;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    padding: 8px 16px;
    border-radius: 20px;
    transition: all 0.2s;
    border: 1px solid rgba(255,255,255,0.2);
  }

  .login-btn:hover {
    background: rgba(255,255,255,0.1);
    color: white;
  }

  .register-btn {
    background: white;
    color: #4a0072;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 8px 18px;
    border-radius: 20px;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  }

  .register-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    color: #4a0072;
  }

  /* ========== DROPDOWN ========== */
  .dropdown-menu {
    border-radius: 12px !important;
    min-width: 240px;
  }

  .dropdown-header {
    font-size: 0.7rem;
    letter-spacing: 1px;
    color: #9ca3af;
  }

  .dropdown-item {
    font-size: 0.85rem;
    transition: all 0.15s;
    border-radius: 8px;
    margin: 2px 8px;
  }

  .dropdown-item i {
    color: #6a1b9a;
    width: 16px;
  }

  .dropdown-item:hover {
    background: #f5f3ff;
    padding-left: 20px;
  }

  /* ========== HAMBURGER ========== */
  .navbar-toggler {
    padding: 10px 14px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
  }

  .navbar-toggler i {
    font-size: 1.3rem;
  }

  /* ========== MOBILE ========== */
  @media (max-width: 991px) {
    .navbar {
      padding-top: 8px;
      padding-bottom: 8px;
    }

    .brand-icon-wrapper {
      width: 32px;
      height: 32px;
      font-size: 14px;
      border-radius: 8px;
    }

    .brand-title {
      font-size: 1rem;
    }

    .brand-subtitle {
      font-size: 0.65rem;
    }

    .navbar-collapse {
      background: rgba(26, 0, 51, 0.98);
      border-radius: 16px;
      padding: 16px 12px;
      margin-top: 12px;
      border: 1px solid rgba(255,255,255,0.08);
      box-shadow: 0 20px 40px rgba(0,0,0,0.5);
      max-height: 80vh;
      overflow-y: auto;
    }

    .navbar-nav {
      gap: 2px;
    }

    .nav-link {
      padding: 12px 16px !important;
      border-radius: 12px !important;
      font-size: 0.9rem !important;
      margin: 1px 0 !important;
      display: flex !important;
      align-items: center;
    }

    .nav-link i {
      width: 24px;
      font-size: 1rem;
    }

    .nav-link.active-link::after {
      display: none;
    }

    .nav-link.active-link {
      background: rgba(255,255,255,0.12) !important;
      border-left: 3px solid #ff6e40;
    }

    .navbar-nav.align-items-center {
      flex-direction: row !important;
      flex-wrap: wrap;
      gap: 6px;
      padding: 12px 0;
      border-top: 1px solid rgba(255,255,255,0.08);
      margin-top: 8px;
    }

    .icon-btn {
      width: 42px;
      height: 42px;
      background: rgba(255,255,255,0.05);
      border-radius: 12px;
    }

    .admin-dashboard-btn {
      width: 100%;
      justify-content: center;
      padding: 10px;
      border-radius: 12px;
      margin: 4px 0;
    }

    .admin-menu-btn {
      width: 100%;
      justify-content: center;
      padding: 10px !important;
      border-radius: 12px !important;
      margin: 4px 0;
      text-align: center;
    }

    .profile-toggle {
      width: 100%;
      padding: 12px !important;
      background: rgba(255,255,255,0.05) !important;
      border-radius: 12px !important;
      margin-top: 8px;
    }

    .avatar-circle {
      width: 38px;
      height: 38px;
    }

    .login-btn,
    .register-btn {
      width: 100%;
      text-align: center;
      padding: 12px !important;
      border-radius: 12px;
      margin: 4px 0;
      justify-content: center;
      display: flex;
    }

    .login-btn {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
    }

    .register-btn {
      margin-top: 8px;
    }

    .dropdown-menu {
      background: rgba(26, 0, 51, 0.98) !important;
      border: 1px solid rgba(255,255,255,0.1) !important;
      margin-top: 4px !important;
    }

    .dropdown-item {
      color: rgba(255,255,255,0.8) !important;
      padding: 12px 16px !important;
    }

    .dropdown-item:hover {
      background: rgba(255,255,255,0.08) !important;
      color: white !important;
    }

    .dropdown-item i {
      color: #a78bfa !important;
    }

    .dropdown-header {
      color: rgba(255,255,255,0.4) !important;
    }

    .dropdown-divider {
      border-color: rgba(255,255,255,0.08) !important;
    }
  }

  @media (max-width: 375px) {
    .brand-title {
      font-size: 0.9rem;
    }
    .brand-icon-wrapper {
      width: 28px;
      height: 28px;
      font-size: 12px;
    }
  }
</style>
