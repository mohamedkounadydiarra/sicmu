<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#7c3aed">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Supreme Musique">
    <link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">


    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Supreme Musique') }}</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />

    <!-- MDB UI Kit CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet" />

    <!-- Styles personnalisés -->
    <style>
        :root {
            --primary-color: #6a1b9a;
            --primary-dark: #38006b;
            --primary-light: #9c4dcc;
            --secondary-color: #ff6e40;
            --secondary-dark: #c53d13;
            --secondary-light: #ffa06d;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
        }

        main {
            flex: 1 0 auto;
        }

        .container-custom {
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 15px;
            padding-right: 15px;
        }

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        .navbar .dropdown-menu {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            border: none;
            border-radius: 8px;
        }

        .admin-menu {
            background-color: var(--secondary-color) !important;
            color: white !important;
            border-radius: 6px;
            padding: 0.5rem 1rem !important;
            margin-left: 0.5rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        footer {
            background-color: #212121;
            color: white;
            padding: 2rem 0;
        }

        .card {
            transition: all 0.3s ease;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1) !important;
        }

        .btn-primary {
            background-color: var(--primary-color) !important;
        }

        .btn-secondary {
            background-color: var(--secondary-color) !important;
        }

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        .text-primary-custom {
            color: var(--primary-color) !important;
        }

        /* ========== MOBILE BOTTOM BAR PROFESSIONNELLE ========== */
        @media (max-width: 768px) {
            body {
                padding-bottom: 72px;
            }

            .mobile-bottom-bar {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 64px;
                background: #ffffff;
                border-top: 1px solid #e8eaed;
                z-index: 1030;
                align-items: center;
                justify-content: space-around;
                padding: 0 4px;
                padding-bottom: env(safe-area-inset-bottom, 0);
                box-shadow: 0 -1px 6px rgba(0, 0, 0, 0.04), 0 -4px 16px rgba(0, 0, 0, 0.06);
            }

            .mobile-bottom-bar a,
            .mobile-bottom-bar button {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 2px;
                padding: 6px 12px;
                border-radius: 8px;
                color: #5f6368;
                text-decoration: none;
                font-size: 11px;
                font-weight: 500;
                letter-spacing: 0.1px;
                transition: all 0.2s ease;
                border: none;
                background: transparent;
                cursor: pointer;
                min-width: 56px;
                position: relative;
            }

            .mobile-bottom-bar a i,
            .mobile-bottom-bar button i {
                font-size: 22px;
                transition: all 0.2s ease;
                color: #5f6368;
            }

            .mobile-bottom-bar a:hover,
            .mobile-bottom-bar button:hover {
                color: #1a73e8;
            }

            .mobile-bottom-bar a:hover i,
            .mobile-bottom-bar button:hover i {
                color: #1a73e8;
                transform: translateY(-1px);
            }

            .mobile-bottom-bar a.active {
                color: #1a73e8;
            }

            .mobile-bottom-bar a.active i {
                color: #1a73e8;
            }

            .mobile-bottom-bar a.active::after {
                content: '';
                position: absolute;
                top: -1px;
                left: 50%;
                transform: translateX(-50%);
                width: 32px;
                height: 3px;
                background: #1a73e8;
                border-radius: 0 0 3px 3px;
            }

            .mobile-bottom-bar a:active,
            .mobile-bottom-bar button:active {
                transform: scale(0.95);
                background: rgba(26, 115, 232, 0.08);
            }

            /* Bouton central */
            .mobile-bottom-bar .center-btn {
                width: 48px;
                height: 48px;
                border-radius: 16px;
                background: #1a73e8;
                color: white !important;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                margin-top: -28px;
                border: 4px solid #ffffff;
                box-shadow: 0 2px 8px rgba(26, 115, 232, 0.3), 0 4px 16px rgba(26, 115, 232, 0.2);
                transition: all 0.25s ease;
                position: relative;
                overflow: hidden;
            }

            .mobile-bottom-bar .center-btn::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, transparent 50%);
                border-radius: 12px;
            }

            .mobile-bottom-bar .center-btn:hover {
                background: #1557b0;
                box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4), 0 6px 20px rgba(26, 115, 232, 0.3);
                transform: translateY(-2px);
            }

            .mobile-bottom-bar .center-btn:active {
                transform: scale(0.93);
            }

            .mobile-bottom-bar .center-btn i {
                position: relative;
                z-index: 1;
                color: white !important;
                font-size: 20px;
            }
        }

        .animate-bounce {
            animation: bounce 1s ease-in-out 3;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .btn-purple {
            background: #7c3aed;
            color: white;
            border-radius: 8px;
            padding: 8px 16px;
            border: none;
        }

        @media (min-width: 769px) {
            .mobile-bottom-bar {
                display: none;
            }
        }
    </style>

    <!-- Section pour des styles spécifiques à chaque page -->
    @yield('styles')
</head>

<body>
    <!-- Header Navigation -->
    @include('partials.navbar')

    <!-- Main Content -->
    <main>
        <div class="container-custom py-4">
            <!-- Messages flash -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Contenu principal -->
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Barre de navigation mobile professionnelle -->
    <div class="mobile-bottom-bar">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Accueil</span>
        </a>
        <a href="{{ route('albums.index') }}" class="{{ request()->routeIs('albums.*') ? 'active' : '' }}">
            <i class="fas fa-compact-disc"></i>
            <span>Albums</span>
        </a>
        <a href="{{ route('albums.index') }}" class="center-btn">
            <i class="fas fa-search"></i>
        </a>
        @auth
            <a href="{{ route('library') }}" class="{{ request()->routeIs('library') ? 'active' : '' }}">
                <i class="fas fa-headphones"></i>
                <span>Bibliothèque</span>
            </a>
        @else
            <a href="{{ route('cart.show') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag"></i>
                <span>Panier</span>
            </a>
        @endauth
        <a href="#" onclick="document.querySelector('.navbar-toggler').click(); return false;">
            <i class="fas fa-bars"></i>
            <span>Menu</span>
        </a>
    </div>

    <!-- MDB JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>

    <!-- Initialisation des composants MDB -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation des dropdowns
            document.querySelectorAll('.dropdown-toggle').forEach(function(element) {
                new mdb.Dropdown(element);
            });

            // Initialisation du menu hamburger (toggler)
            var toggler = document.querySelector('.navbar-toggler');
            if (toggler) {
                new mdb.Collapse(document.getElementById('navbarNav'), {
                    toggle: false
                });
            }

            // Initialisation des tooltips
            document.querySelectorAll('[data-mdb-toggle="tooltip"]').forEach(function(element) {
                new mdb.Tooltip(element);
            });

            // Initialisation des popovers
            document.querySelectorAll('[data-mdb-toggle="popover"]').forEach(function(element) {
                new mdb.Popover(element);
            });

            // Initialisation des alertes dismissible
            document.querySelectorAll('.alert-dismissible').forEach(function(element) {
                new mdb.Alert(element);
            });
        });
    </script>
<script>
    // ========== PWA INSTALLATION ==========
let deferredPrompt;

// Écouter l'événement beforeinstallprompt
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;

    // Afficher le bouton d'installation
    const installBtn = document.getElementById('installBtn');
    if (installBtn) {
        installBtn.classList.remove('hidden');
        installBtn.classList.add('animate-bounce');

        // Arrêter l'animation après 3 secondes
        setTimeout(() => {
            installBtn.classList.remove('animate-bounce');
        }, 3000);
    }
});

// Fonction pour installer l'app
function installApp() {
    const installBtn = document.getElementById('installBtn');

    if (deferredPrompt) {
        deferredPrompt.prompt();

        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('Application installée !');
                if (installBtn) installBtn.classList.add('hidden');

                // Afficher un toast de succès
                showToast('Application installée avec succès ! 🎉', 'success');
            }
            deferredPrompt = null;
        });
    } else {
        // Fallback pour iOS
        showIOSInstallGuide();
    }
}

// Guide d'installation pour iOS
function showIOSInstallGuide() {
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

    if (isIOS) {
        const html = `
            <div style="position: fixed; bottom: 20px; left: 20px; right: 20px; background: white; border-radius: 12px; padding: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); z-index: 9999; text-align: center;">
                <p class="fw-bold mb-2">📱 Installer l'application</p>
                <p class="text-muted small mb-2">Appuyez sur <i class="fas fa-share-square"></i> puis "Sur l'écran d'accueil"</p>
                <button class="btn btn-purple btn-sm" onclick="this.parentElement.remove()">OK</button>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', html);
    } else {
        showToast('Menu → Installer l\'application', 'info');
    }
}

// Toast notification
function showToast(message, type = 'info') {
    const colors = {
        success: 'bg-success',
        info: 'bg-primary',
        error: 'bg-danger'
    };

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white ${colors[type] || colors.info} border-0 position-fixed bottom-0 start-50 translate-middle-x mb-4`;
    toast.style.zIndex = '9999';
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body fw-semibold">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    document.body.appendChild(toast);

    const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
    bsToast.show();

    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}

// Enregistrer le Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js')
            .then((registration) => {
                console.log('Service Worker enregistré:', registration.scope);
            })
            .catch((error) => {
                console.log('Service Worker échec:', error);
            });
    });
}

// Détecter si l'app est déjà installée
window.addEventListener('appinstalled', () => {
    console.log('Application installée !');
    const installBtn = document.getElementById('installBtn');
    if (installBtn) installBtn.classList.add('hidden');
});

// Vérifier le mode d'affichage
if (window.matchMedia('(display-mode: standalone)').matches) {
    console.log('Mode standalone (app installée)');
}
</script>
    <!-- Section pour des scripts spécifiques à chaque page -->
    @yield('scripts')
</body>

</html>
