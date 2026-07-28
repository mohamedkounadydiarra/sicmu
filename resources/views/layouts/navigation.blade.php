<!-- Navigation Mobile Style App -->
<nav x-data="{ open: false }" class="bg-white shadow-md sticky top-0 z-40 border-b border-gray-100">
    <!-- Barre supérieure -->
    <div class="px-4 py-3 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
            <div class="w-9 h-9 bg-gradient-to-br from-purple-600 to-violet-500 rounded-xl flex items-center justify-center shadow-md">
                <i class="fas fa-music text-white text-sm"></i>
            </div>
            <span class="font-extrabold text-lg tracking-tight">
                <span class="text-purple-700">Sicmu</span>
                
            </span>
        </a>

        <!-- Actions droite -->
        <div class="flex items-center space-x-2">
            <!-- Panier -->
            <a href="{{ route('cart.show') }}" class="relative p-2 text-gray-600 hover:text-purple-600 transition">
                <i class="fas fa-shopping-bag text-lg"></i>
                @auth
                    @php $cartCount = session()->get('cart') ? count(session()->get('cart')) : 0; @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full shadow">{{ $cartCount }}</span>
                    @endif
                @endauth
            </a>

            <!-- Avatar / Connexion -->
            @auth
                <a href="{{ route('profile.edit') }}" class="relative">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-400 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="bg-purple-600 text-white text-xs font-semibold px-4 py-2 rounded-full shadow-md hover:bg-purple-700 transition">
                    Connexion
                </a>
            @endauth

            <!-- Burger -->
            <button @click="open = ! open" class="p-2 text-gray-600 hover:text-purple-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'block': !open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path :class="{'hidden': !open, 'block': open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu déroulant -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="bg-white border-t border-gray-100 shadow-lg max-h-[80vh] overflow-y-auto" x-cloak>

        <!-- Navigation principale -->
        <div class="p-4 grid grid-cols-3 gap-3">
            <a href="{{ route('home') }}" class="flex flex-col items-center p-3 rounded-xl {{ request()->routeIs('home') ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-600' }} hover:bg-purple-50 hover:text-purple-600 transition">
                <i class="fas fa-home text-xl mb-1"></i>
                <span class="text-[11px] font-semibold">Accueil</span>
            </a>
            <a href="{{ route('albums.index') }}" class="flex flex-col items-center p-3 rounded-xl {{ request()->routeIs('albums.*') ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-600' }} hover:bg-purple-50 hover:text-purple-600 transition">
                <i class="fas fa-compact-disc text-xl mb-1"></i>
                <span class="text-[11px] font-semibold">Albums</span>
            </a>
            <a href="{{ route('songs.index') }}" class="flex flex-col items-center p-3 rounded-xl {{ request()->routeIs('songs.*') ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-600' }} hover:bg-purple-50 hover:text-purple-600 transition">
                <i class="fas fa-music text-xl mb-1"></i>
                <span class="text-[11px] font-semibold">Chansons</span>
            </a>
            @auth
                <a href="{{ route('library') }}" class="flex flex-col items-center p-3 rounded-xl {{ request()->routeIs('library') ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-600' }} hover:bg-purple-50 hover:text-purple-600 transition">
                    <i class="fas fa-headphones text-xl mb-1"></i>
                    <span class="text-[11px] font-semibold">Bibliothèque</span>
                </a>
                <a href="{{ route('playlists.index') }}" class="flex flex-col items-center p-3 rounded-xl {{ request()->routeIs('playlists.*') ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-600' }} hover:bg-purple-50 hover:text-purple-600 transition">
                    <i class="fas fa-list-ul text-xl mb-1"></i>
                    <span class="text-[11px] font-semibold">Playlists</span>
                </a>
                <a href="{{ route('orders.index') }}" class="flex flex-col items-center p-3 rounded-xl {{ request()->routeIs('orders.*') ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-600' }} hover:bg-purple-50 hover:text-purple-600 transition">
                    <i class="fas fa-shopping-bag text-xl mb-1"></i>
                    <span class="text-[11px] font-semibold">Commandes</span>
                </a>
            @endauth
        </div>

        <!-- Section Admin -->
        @auth
            @if(Auth::user()->is_admin)
                <div class="border-t border-gray-100 px-4 py-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Administration</span>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-tachometer-alt w-5 mr-2"></i> Tableau de bord
                        </a>
                        <a href="{{ route('admin.albums.index') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-compact-disc w-5 mr-2"></i> Gérer albums
                        </a>
                        <a href="{{ route('admin.songs.index') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-music w-5 mr-2"></i> Gérer chansons
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-users w-5 mr-2"></i> Utilisateurs
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-shopping-cart w-5 mr-2"></i> Commandes
                        </a>
                        <a href="{{ route('admin.stats') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-chart-bar w-5 mr-2"></i> Statistiques
                        </a>
                        <a href="{{ route('admin.settings') }}" class="flex items-center p-2 rounded-lg text-sm text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                            <i class="fas fa-cogs w-5 mr-2"></i> Paramètres
                        </a>
                    </div>
                </div>
            @endif
        @endauth

        <!-- Déconnexion -->
        @auth
            <div class="border-t border-gray-100 px-4 py-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center p-3 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 w-full">
                        <i class="fas fa-sign-out-alt w-5 mr-2"></i>
                        <span class="text-sm font-semibold">Déconnexion</span>
                    </button>
                </form>
            </div>
        @else
            <div class="border-t border-gray-100 px-4 py-3 space-y-2">
                <a href="{{ route('login') }}" class="flex items-center justify-center p-3 rounded-xl bg-purple-600 text-white font-semibold text-sm">
                    <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                </a>
                <a href="{{ route('register') }}" class="flex items-center justify-center p-3 rounded-xl bg-gray-100 text-gray-700 font-semibold text-sm">
                    <i class="fas fa-user-plus mr-2"></i> S'inscrire
                </a>
            </div>
        @endauth
    </div>

    <!-- Barre de navigation inférieure (style mobile) -->
    @auth
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-2 py-1 flex items-center justify-around z-40 shadow-[0_-2px_10px_rgba(0,0,0,0.05)]">
            <a href="{{ route('home') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('home') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-home text-lg"></i>
                <span class="text-[10px] font-medium">Accueil</span>
            </a>
            <a href="{{ route('albums.index') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('albums.*') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-compact-disc text-lg"></i>
                <span class="text-[10px] font-medium">Albums</span>
            </a>
            <a href="{{ route('library') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('library') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-headphones text-lg"></i>
                <span class="text-[10px] font-medium">Bibliothèque</span>
            </a>
            <a href="{{ route('orders.index') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('orders.*') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-shopping-bag text-lg"></i>
                <span class="text-[10px] font-medium">Commandes</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('profile.*') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-user text-lg"></i>
                <span class="text-[10px] font-medium">Profil</span>
            </a>

                 <!-- Bouton Installer l'app -->
          <button id="installBtn" class="relative p-2 text-gray-600 hover:text-purple-600 transition" title="Installer l'application" onclick="installApp()">
                <i class="fas fa-download text-lg"></i>
            </button>

        </div>
    @else
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-2 py-1 flex items-center justify-around z-40 shadow-[0_-2px_10px_rgba(0,0,0,0.05)]">
            <a href="{{ route('home') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('home') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-home text-lg"></i>
                <span class="text-[10px] font-medium">Accueil</span>
            </a>
            <a href="{{ route('albums.index') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('albums.*') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-compact-disc text-lg"></i>
                <span class="text-[10px] font-medium">Albums</span>
            </a>


            <a href="{{ route('cart.show') }}" class="flex flex-col items-center py-1 px-3 {{ request()->routeIs('cart.*') ? 'text-purple-700' : 'text-gray-400' }}">
                <i class="fas fa-shopping-bag text-lg"></i>
                <span class="text-[10px] font-medium">Panier</span>
            </a>
            <a href="{{ route('login') }}" class="flex flex-col items-center py-1 px-3 text-purple-600">
                <i class="fas fa-sign-in-alt text-lg"></i>
                <span class="text-[10px] font-medium">Connexion</span>
            </a>
        </div>
    @endauth
</nav>

<!-- Espace pour compenser la barre inférieure fixe -->
<div class="h-14"></div>
