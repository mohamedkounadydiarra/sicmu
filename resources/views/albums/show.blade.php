@extends('layouts.app')

@section('title', $album->title)

@section('content')
<div class="album-container">
    <!-- Breadcrumb -->
    <div class="album-breadcrumb">
        <a href="{{ route('home') }}">Accueil</a>
        <span>/</span>
        <a href="{{ route('albums.index') }}">Albums</a>
        <span>/</span>
        <span class="current">{{ $album->title }}</span>
    </div>

    <div class="album-layout">
        <!-- Cover -->
        <div class="album-cover">
            @if($album->hasCoverImage())
                <img src="{{ $album->getCoverImageUrl() }}" alt="{{ $album->title }}">
            @else
                <div class="cover-empty">
                    <i class="fas fa-compact-disc"></i>
                </div>
            @endif
        </div>

        <!-- Infos -->
        <div class="album-info">
            <h1 class="album-name">{{ $album->title }}</h1>

            @if($album->artist)
                <p class="album-artist">{{ $album->artist }}</p>
            @endif

            <div class="album-tags">
                @if($album->genre)<span>{{ $album->genre }}</span>@endif
                @if($album->year)<span>{{ $album->year }}</span>@endif
                <span>{{ $album->songs->count() }} titres</span>
            </div>

            @if($album->description)
                <p class="album-desc">{{ $album->description }}</p>
            @endif

            <div class="album-price">{{ number_format($album->price, 0, ',', ' ') }} FCFA</div>

            <div class="album-btns">
                @auth
                    @if($isInCart($album->id, 'album'))
                        <a href="{{ route('cart.show') }}" class="btn-cart-added">
                            <i class="fas fa-check"></i> Dans le panier
                        </a>
                    @else
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $album->id }}">
                            <input type="hidden" name="type" value="album">
                            <button type="submit" class="btn-buy">
                                <i class="fas fa-shopping-cart"></i> Acheter l'album
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-buy">
                        <i class="fas fa-sign-in-alt"></i> Se connecter pour acheter
                    </a>
                @endauth
                <a href="{{ route('albums.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>

    <!-- Chansons -->
    <div class="songs-section">
        <h2 class="songs-title">Titres</h2>

        <div class="songs-list">
            @forelse($album->songs as $index => $song)
                <div class="song-row">
                    <span class="song-num">{{ $index + 1 }}</span>
                    <span class="song-name">{{ $song->title }}</span>
                    <span class="song-time">{{ gmdate('i:s', (int)($song->duration ?? 0)) }}</span>
                    <span class="song-price">{{ number_format($song->price, 0, ',', ' ') }} FCFA</span>
                    @auth
                        @php
                            $hasAlbum = Auth::user()->orders()
                                ->whereHas('orderItems', fn($q) => $q->where('item_id', $album->id)->where('item_type', 'album'))
                                ->where('status', 'paid')->exists();
                            $hasSong = Auth::user()->orders()
                                ->whereHas('orderItems', fn($q) => $q->where('item_id', $song->id)->where('item_type', 'song'))
                                ->where('status', 'paid')->exists();
                        @endphp
                        @if($hasAlbum || $hasSong)
                            <a href="{{ route('library') }}" class="song-own">Écouter</a>
                        @else
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $song->id }}">
                                <input type="hidden" name="type" value="song">
                                <button type="submit" class="song-add">Acheter</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="song-add">Acheter</a>
                    @endauth
                </div>
            @empty
                <div class="songs-empty">Aucune chanson dans cet album.</div>
            @endforelse
        </div>
    </div>

    <!-- Recommandations -->
    <div class="related-section">
        <h2 class="songs-title">Vous pourriez aimer</h2>
        <div class="related-grid">
            @foreach($similarAlbums ?? App\Models\Album::where('id', '!=', $album->id)
                ->when($album->genre, fn($q, $g) => $q->where('genre', $g))
                ->when($album->artist, fn($q, $a) => $q->orWhere('artist', $a))
                ->inRandomOrder()->limit(4)->get() as $related)
                <a href="{{ route('albums.show', $related) }}" class="related-item">
                    <div class="related-img">
                        @if($related->hasCoverImage())
                            <img src="{{ $related->getCoverImageUrl() }}" alt="{{ $related->title }}">
                        @else
                            <div class="related-img-empty"><i class="fas fa-compact-disc"></i></div>
                        @endif
                    </div>
                    <span class="related-name">{{ $related->title }}</span>
                    @if($related->artist)
                        <span class="related-artist">{{ $related->artist }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .album-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 30px 20px 60px;
    }

    /* Breadcrumb */
    .album-breadcrumb {
        font-size: 0.85rem;
        color: #9ca3af;
        margin-bottom: 30px;
    }

    .album-breadcrumb a {
        color: #6b7280;
        text-decoration: none;
    }

    .album-breadcrumb a:hover {
        color: #1e1b4b;
    }

    .album-breadcrumb span {
        margin: 0 6px;
    }

    .album-breadcrumb .current {
        color: #1e1b4b;
        font-weight: 500;
    }

    /* Layout */
    .album-layout {
        display: flex;
        gap: 40px;
        margin-bottom: 50px;
    }

    .album-cover {
        width: 300px;
        height: 300px;
        flex-shrink: 0;
        border-radius: 8px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .album-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cover-empty {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #d1d5db;
    }

    .album-info {
        flex: 1;
    }

    .album-name {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e1b4b;
        margin: 0 0 6px;
    }

    .album-artist {
        font-size: 1rem;
        color: #6b7280;
        margin: 0 0 12px;
    }

    .album-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .album-tags span {
        background: #f3f4f6;
        color: #6b7280;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
    }

    .album-desc {
        color: #6b7280;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .album-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e1b4b;
        margin-bottom: 16px;
    }

    .album-btns {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-buy {
        background: #1e1b4b;
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-buy:hover {
        background: #312e81;
        color: white;
    }

    .btn-cart-added {
        background: #10b981;
        color: white;
        padding: 10px 22px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .btn-back {
        background: white;
        color: #6b7280;
        border: 1px solid #e5e7eb;
        padding: 10px 22px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #f9fafb;
        color: #1e1b4b;
    }

    /* Songs */
    .songs-section {
        margin-bottom: 50px;
    }

    .songs-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e1b4b;
        margin-bottom: 16px;
    }

    .songs-list {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .song-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px 20px;
        border-bottom: 1px solid #f3f4f6;
    }

    .song-row:last-child {
        border-bottom: none;
    }

    .song-num {
        color: #9ca3af;
        font-size: 0.85rem;
        width: 24px;
    }

    .song-name {
        flex: 1;
        font-weight: 500;
        color: #1e1b4b;
        font-size: 0.9rem;
    }

    .song-time {
        color: #9ca3af;
        font-size: 0.8rem;
    }

    .song-price {
        color: #6b7280;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .song-add {
        background: #1e1b4b;
        color: white;
        border: none;
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .song-add:hover {
        background: #312e81;
        color: white;
    }

    .song-own {
        background: #ecfdf5;
        color: #10b981;
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .song-own:hover {
        background: #d1fae5;
        color: #059669;
    }

    .songs-empty {
        text-align: center;
        padding: 30px;
        color: #9ca3af;
    }

    /* Related */
    .related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .related-item {
        text-decoration: none;
    }

    .related-img {
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        background: #f3f4f6;
        margin-bottom: 8px;
    }

    .related-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .related-img-empty {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #d1d5db;
    }

    .related-name {
        display: block;
        font-weight: 600;
        color: #1e1b4b;
        font-size: 0.85rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .related-artist {
        display: block;
        font-size: 0.75rem;
        color: #9ca3af;
    }

    /* Mobile */
    @media (max-width: 700px) {
        .album-layout {
            flex-direction: column;
            gap: 20px;
        }

        .album-cover {
            width: 200px;
            height: 200px;
            margin: 0 auto;
        }

        .album-name {
            font-size: 1.4rem;
            text-align: center;
        }

        .album-artist {
            text-align: center;
        }

        .album-tags {
            justify-content: center;
        }

        .album-desc {
            text-align: center;
        }

        .album-price {
            text-align: center;
        }

        .album-btns {
            justify-content: center;
        }

        .song-row {
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px;
        }

        .related-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endsection
