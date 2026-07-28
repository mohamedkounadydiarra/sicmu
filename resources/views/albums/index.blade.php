@extends('layouts.app')

@section('title', 'Albums')

@section('content')
<div class="albums-page">
    <!-- Header -->
    <div class="page-header">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Accueil</a>
            <span>/</span>
            <span>Albums</span>
        </nav>
        <h1>Notre catalogue d'albums</h1>
        <p>{{ $albums->total() }} albums disponibles</p>
    </div>

    <!-- Filtres -->
    <div class="filters">
        <form action="{{ route('albums.index') }}" method="GET" class="filters-form">
            <div class="filter-input">
                <i class="fas fa-search"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un titre ou un artiste...">
            </div>
            <select name="genre" class="filter-select">
                <option value="">Tous les genres</option>
                @foreach($genres as $g)
                    <option value="{{ $g }}" {{ request('genre') == $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
            <select name="year" class="filter-select">
                <option value="">Toutes les années</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="filter-btn">Filtrer</button>
            @if(request('q') || request('genre') || request('year'))
                <a href="{{ route('albums.index') }}" class="filter-reset">Effacer</a>
            @endif
        </form>
    </div>

    <!-- Grille -->
    @if($albums->count() > 0)
        <div class="albums-grid">
            @foreach($albums as $album)
                <a href="{{ route('albums.show', $album) }}" class="album-card">
                    <div class="album-cover">
                        @if($album->hasCoverImage())
                            <img src="{{ $album->getCoverImageUrl() }}" alt="{{ $album->title }}" loading="lazy">
                        @else
                            <div class="album-cover-empty"><i class="fas fa-compact-disc"></i></div>
                        @endif
                        <div class="album-overlay">
                            <div class="album-play"><i class="fas fa-play"></i></div>
                        </div>
                    </div>
                    <div class="album-body">
                        <h3>{{ $album->title }}</h3>
                        @if($album->artist)<p class="album-artist">{{ $album->artist }}</p>@endif
                        <div class="album-meta">
                            @if($album->genre)<span>{{ $album->genre }}</span>@endif
                            @if($album->year)<span>{{ $album->year }}</span>@endif
                            <span>{{ $album->songs_count }} titre(s)</span>
                        </div>
                        <div class="album-price">{{ number_format($album->price, 0, ',', ' ') }} FCFA</div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination">
            {{ $albums->appends(request()->query())->links() }}
        </div>
    @else
        <div class="empty">
            <i class="fas fa-compact-disc"></i>
            <p>Aucun album trouvé.</p>
            <a href="{{ route('albums.index') }}">Voir tous les albums</a>
        </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    .albums-page {
        max-width: 960px;
        margin: 0 auto;
        padding: 30px 20px 80px;
    }

    /* ===== HEADER ===== */
    .page-header {
        margin-bottom: 30px;
    }
    .breadcrumb {
        font-size: 0.85rem;
        color: #9ca3af;
        margin-bottom: 12px;
    }
    .breadcrumb a {
        color: #6b7280;
        text-decoration: none;
    }
    .breadcrumb a:hover {
        color: #111827;
    }
    .breadcrumb span {
        margin: 0 6px;
    }
    .page-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 4px;
    }
    .page-header p {
        color: #9ca3af;
        margin: 0;
        font-size: 0.9rem;
    }

    /* ===== FILTERS ===== */
    .filters {
        margin-bottom: 30px;
    }
    .filters-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }
    .filter-input {
        flex: 1;
        min-width: 200px;
        position: relative;
    }
    .filter-input i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.9rem;
    }
    .filter-input input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.9rem;
        color: #111827;
        background: white;
    }
    .filter-input input::placeholder {
        color: #c9cdd4;
    }
    .filter-input input:focus {
        outline: none;
        border-color: #111827;
    }
    .filter-select {
        padding: 10px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #111827;
        background: white;
        cursor: pointer;
    }
    .filter-select:focus {
        outline: none;
        border-color: #111827;
    }
    .filter-btn {
        padding: 10px 20px;
        background: #111827;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
    }
    .filter-btn:hover {
        background: #1f2937;
    }
    .filter-reset {
        color: #6b7280;
        font-size: 0.85rem;
        text-decoration: none;
    }
    .filter-reset:hover {
        color: #111827;
    }

    /* ===== GRID ===== */
    .albums-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    /* ===== CARD ===== */
    .album-card {
        text-decoration: none;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        border: 1px solid #f3f4f6;
        transition: all 0.2s;
    }
    .album-card:hover {
        border-color: #e5e7eb;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    }
    .album-cover {
        aspect-ratio: 1;
        position: relative;
        overflow: hidden;
        background: #f9fafb;
    }
    .album-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .album-cover-empty {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #d1d5db;
    }
    .album-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s;
    }
    .album-card:hover .album-overlay {
        opacity: 1;
    }
    .album-play {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111827;
        font-size: 0.9rem;
    }
    .album-body {
        padding: 12px;
    }
    .album-body h3 {
        font-size: 0.9rem;
        font-weight: 600;
        color: #111827;
        margin: 0 0 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .album-artist {
        font-size: 0.8rem;
        color: #9ca3af;
        margin: 0 0 8px;
    }
    .album-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 8px;
    }
    .album-meta span {
        font-size: 0.7rem;
        color: #6b7280;
        background: #f3f4f6;
        padding: 2px 8px;
        border-radius: 4px;
    }
    .album-price {
        font-weight: 700;
        color: #111827;
        font-size: 0.9rem;
    }

    /* ===== PAGINATION ===== */
    .pagination {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    /* ===== EMPTY ===== */
    .empty {
        text-align: center;
        padding: 60px 20px;
        color: #9ca3af;
    }
    .empty i {
        font-size: 3rem;
        margin-bottom: 16px;
        display: block;
    }
    .empty a {
        color: #111827;
        font-weight: 600;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 1.4rem;
        }
        .filters-form {
            flex-direction: column;
        }
        .filter-input {
            min-width: 100%;
        }
        .filter-select {
            width: 100%;
        }
        .filter-btn {
            width: 100%;
        }
        .albums-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
    }
</style>
@endsection
