@extends('layouts.app')

@section('content')
<div class="catalog-page">
    <!-- En-tête -->
    <div class="catalog-header">
        <div class="catalog-header-left">
            <h1 class="catalog-title">🎵 Catalogue musical</h1>
            <p class="catalog-subtitle">Découvrez notre collection d'albums</p>
        </div>
        <div class="catalog-header-right">
            @auth
                <a href="{{ route('cart.show') }}" class="btn-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Mon panier</span>
                    <span class="cart-count">{{ count(Session::get('cart', [])) }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </a>
            @endauth
        </div>
    </div>

    <!-- Barre de recherche et filtres -->
    <div class="filter-bar">
        <form action="{{ route('catalog') }}" method="GET" class="filter-form">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Rechercher un album, un artiste..." class="search-input">
            </div>
            <select name="sort" class="sort-select">
                <option value="latest" {{ ($sortBy ?? '') == 'latest' ? 'selected' : '' }}>🆕 Plus récents</option>
                <option value="oldest" {{ ($sortBy ?? '') == 'oldest' ? 'selected' : '' }}>📅 Plus anciens</option>
                <option value="name" {{ ($sortBy ?? '') == 'name' ? 'selected' : '' }}>🔤 Alphabétique</option>
                <option value="price_asc" {{ ($sortBy ?? '') == 'price_asc' ? 'selected' : '' }}>💰 Prix ↑</option>
                <option value="price_desc" {{ ($sortBy ?? '') == 'price_desc' ? 'selected' : '' }}>💰 Prix ↓</option>
                <option value="ventes" {{ ($sortBy ?? '') == 'ventes' ? 'selected' : '' }}>🔥 Meilleures ventes</option>
            </select>
            <button type="submit" class="btn-filter">
                <i class="fas fa-filter"></i> Filtrer
            </button>
        </form>
    </div>

    <!-- Filtres actifs -->
    @if(isset($search) && $search || (isset($sortBy) && $sortBy != 'latest'))
        <div class="active-filters">
            @if(isset($search) && $search)
                <span class="filter-tag">
                    🔍 {{ $search }}
                    <a href="{{ route('catalog', array_merge(request()->except('search'), ['page' => 1])) }}">
                        <i class="fas fa-times"></i>
                    </a>
                </span>
            @endif
            @if(isset($sortBy) && $sortBy != 'latest')
                <span class="filter-tag">
                    @if($sortBy == 'oldest') 📅 Plus anciens
                    @elseif($sortBy == 'name') 🔤 Alphabétique
                    @elseif($sortBy == 'price_asc') 💰 Prix croissant
                    @elseif($sortBy == 'price_desc') 💰 Prix décroissant
                    @elseif($sortBy == 'ventes') 🔥 Meilleures ventes
                    @endif
                    <a href="{{ route('catalog', array_merge(request()->except('sort'), ['page' => 1])) }}">
                        <i class="fas fa-times"></i>
                    </a>
                </span>
            @endif
            <span class="result-count">{{ $albums->total() }} résultat(s)</span>
        </div>
    @endif

    <!-- Grille d'albums -->
    <div class="albums-grid">
        @forelse($albums as $album)
            <div class="album-card">
                <a href="{{ route('albums.show', $album) }}" class="album-cover-link">
                    <div class="album-cover">
                        @if($album->hasCoverImage())
                            <img src="{{ $album->getCoverImageUrl() }}" alt="{{ $album->title }}" loading="lazy">
                        @else
                            <div class="album-cover-placeholder">
                                <i class="fas fa-compact-disc"></i>
                            </div>
                        @endif
                        <div class="album-cover-overlay">
                            <span class="overlay-btn">
                                <i class="fas fa-play"></i> Voir l'album
                            </span>
                        </div>
                    </div>
                    <span class="album-price">{{ number_format($album->price, 0, ',', ' ') }} FCFA</span>
                </a>
                <div class="album-info">
                    <h3 class="album-title">
                        <a href="{{ route('albums.show', $album) }}">{{ $album->title }}</a>
                    </h3>
                    <p class="album-artist">{{ $album->artist }}</p>
                    <div class="album-meta">
                        <span class="meta-badge meta-ventes">
                            <i class="fas fa-shopping-cart"></i> {{ $album->ventes_count }} vente{{ $album->ventes_count > 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
                <div class="album-actions">
                    @auth
                        @if(App\Helpers\CartHelper::isInCart($album->id, 'album'))
                            <a href="{{ route('cart.show') }}" class="btn-card btn-card-success">
                                <i class="fas fa-check"></i> Dans le panier
                            </a>
                        @else
                            <form action="{{ route('cart.add') }}" method="POST" class="form-add">
                                @csrf
                                <input type="hidden" name="id" value="{{ $album->id }}">
                                <input type="hidden" name="type" value="album">
                                <button type="submit" class="btn-card btn-card-primary">
                                    <i class="fas fa-plus"></i> Ajouter au panier
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-card btn-card-outline">
                            <i class="fas fa-lock"></i> Se connecter
                        </a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-search empty-icon"></i>
                <h3>Aucun album trouvé</h3>
                <p>Essayez de modifier vos critères de recherche</p>
                <a href="{{ route('catalog') }}" class="btn-reset">Voir tout le catalogue</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $albums->withQueryString()->links() }}
    </div>
</div>
@endsection

@section('styles')
<style>
    /* ===== PAGE CATALOGUE ===== */
    .catalog-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 20px 60px;
    }

    /* ===== HEADER ===== */
    .catalog-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .catalog-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #111827;
        margin: 0;
    }
    .catalog-subtitle {
        color: #6b7280;
        margin: 4px 0 0;
        font-size: 0.9rem;
    }
    .btn-cart {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #6a1b9a;
        color: #fff;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(106,27,154,0.3);
    }
    .btn-cart:hover {
        background: #4a148c;
        color: #fff;
        transform: translateY(-2px);
    }
    .cart-count {
        background: #fff;
        color: #6a1b9a;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .btn-login {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: #6a1b9a;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        border: 2px solid #6a1b9a;
        transition: 0.3s;
    }
    .btn-login:hover {
        background: #6a1b9a;
        color: #fff;
    }

    /* ===== FILTER BAR ===== */
    .filter-bar {
        background: #fff;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid #f3f4f6;
    }
    .filter-form {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .search-box {
        flex: 1;
        min-width: 200px;
        position: relative;
    }
    .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    .search-input {
        width: 100%;
        padding: 12px 16px 12px 42px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: 0.3s;
        background: #f9fafb;
        box-sizing: border-box;
    }
    .search-input:focus {
        outline: none;
        border-color: #6a1b9a;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(106,27,154,0.08);
    }
    .sort-select {
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9rem;
        background: #f9fafb;
        cursor: pointer;
        min-width: 180px;
    }
    .sort-select:focus {
        outline: none;
        border-color: #6a1b9a;
    }
    .btn-filter {
        padding: 12px 24px;
        background: #6a1b9a;
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .btn-filter:hover {
        background: #4a148c;
        transform: translateY(-1px);
    }

    /* ===== ACTIVE FILTERS ===== */
    .active-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
    .filter-tag {
        background: #f3f4f6;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .filter-tag a {
        color: #9ca3af;
        transition: 0.2s;
    }
    .filter-tag a:hover {
        color: #ef4444;
    }
    .result-count {
        color: #9ca3af;
        font-size: 0.85rem;
        margin-left: auto;
    }

    /* ===== ALBUMS GRID ===== */
    .albums-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    /* ===== ALBUM CARD ===== */
    .album-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #f3f4f6;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
    }
    .album-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.1);
        border-color: #e5e7eb;
    }
    .album-cover-link {
        position: relative;
        display: block;
    }
    .album-cover {
        aspect-ratio: 1;
        overflow: hidden;
        background: #f9fafb;
        position: relative;
    }
    .album-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    .album-card:hover .album-cover img {
        transform: scale(1.08);
    }
    .album-cover-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #d1d5db;
    }
    .album-cover-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.3s;
    }
    .album-card:hover .album-cover-overlay {
        opacity: 1;
    }
    .overlay-btn {
        background: #fff;
        color: #111827;
        padding: 8px 18px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .album-price {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #6a1b9a;
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        z-index: 2;
    }
    .album-info {
        padding: 14px 16px 8px;
        flex: 1;
    }
    .album-title {
        font-size: 0.9rem;
        font-weight: 700;
        margin: 0 0 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .album-title a {
        color: #111827;
        text-decoration: none;
    }
    .album-title a:hover {
        color: #6a1b9a;
    }
    .album-artist {
        color: #9ca3af;
        font-size: 0.8rem;
        margin: 0 0 8px;
    }
    .album-meta {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .meta-badge {
        font-size: 0.7rem;
        padding: 3px 8px;
        border-radius: 10px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .meta-ventes {
        background: #ecfdf5;
        color: #059669;
    }
    .album-actions {
        padding: 0 16px 14px;
    }
    .form-add {
        display: block;
    }
    .btn-card {
        width: 100%;
        padding: 10px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.82rem;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: 0.3s;
        border: none;
        text-align: center;
    }
    .btn-card-primary {
        background: #6a1b9a;
        color: #fff;
    }
    .btn-card-primary:hover {
        background: #4a148c;
        transform: translateY(-2px);
    }
    .btn-card-success {
        background: #059669;
        color: #fff;
    }
    .btn-card-outline {
        background: #fff;
        color: #6a1b9a;
        border: 2px solid #6a1b9a;
    }
    .btn-card-outline:hover {
        background: #6a1b9a;
        color: #fff;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: 16px;
        border: 1px solid #f3f4f6;
    }
    .empty-icon {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 16px;
    }
    .empty-state h3 {
        color: #374151;
        margin-bottom: 8px;
    }
    .empty-state p {
        color: #9ca3af;
        margin-bottom: 16px;
    }
    .btn-reset {
        display: inline-block;
        background: #6a1b9a;
        color: #fff;
        padding: 10px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-reset:hover {
        background: #4a148c;
        color: #fff;
    }

    /* ===== PAGINATION ===== */
    .pagination-wrapper {
        margin-top: 32px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .albums-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 768px) {
        .albums-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .filter-form {
            flex-direction: column;
        }
        .search-box {
            width: 100%;
        }
        .sort-select {
            width: 100%;
        }
        .btn-filter {
            width: 100%;
            justify-content: center;
        }
        .catalog-title {
            font-size: 1.4rem;
        }
    }
    @media (max-width: 480px) {
        .albums-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .album-info {
            padding: 10px 12px 6px;
        }
        .album-actions {
            padding: 0 12px 10px;
        }
        .btn-card {
            font-size: 0.75rem;
            padding: 8px;
        }
    }
</style>
@endsection
