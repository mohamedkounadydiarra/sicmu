@extends('layouts.app')

@section('title', 'Ma bibliothèque musicale')

@section('content')
<div class="library-container">
    <!-- En-tête épuré -->
    <div class="library-header">
        <div class="container">
            <h1 class="library-title">
                <span class="icon-circle">
                    <i class="fas fa-headphones"></i>
                </span>
                Ma bibliothèque
            </h1>
            <p class="library-subtitle">{{ $albums->count() ?? 0 }} album(s) dans votre collection</p>
        </div>
    </div>

    <div class="container py-4">
        @if(!isset($albums) || $albums->isEmpty())
            <!-- État vide -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-music"></i>
                </div>
                <h3>Votre bibliothèque est vide</h3>
                <p>Achetez des albums pour commencer votre collection</p>
                <a href="{{ route('albums.index') }}" class="btn-explore">
                    Découvrir des albums
                </a>
            </div>
        @else
            <!-- Grille d'albums -->
            <div class="albums-grid">
                @foreach($albums as $album)
                    <div class="album-card">
                        <!-- Cover -->
                        <div class="album-cover" onclick="toggleSongs(this, {{ $album->id }})">
                            <img src="{{ $album->getCoverImageUrl() }}" alt="{{ $album->title }}" loading="lazy">
                            <div class="cover-overlay">
                                <div class="play-icon">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Infos -->
                        <div class="album-details">
                            <h3 class="album-name">{{ $album->title }}</h3>
                            <p class="album-artist">{{ $album->artist }}</p>
                            <span class="song-count">{{ $album->songs->count() }} titres</span>
                        </div>

                        <!-- Liste des chansons (cachée par défaut) -->
                        <div class="songs-list" id="songs-{{ $album->id }}">
                            @foreach($album->songs as $index => $song)
                                <div class="song-item" onclick="playSong(this, '{{ route('stream.full', $song->id) }}', '{{ $song->title }}', '{{ $song->artist }}', '{{ $album->getCoverImageUrl() }}')">
                                    <span class="song-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="song-info">
                                        <span class="song-title">{{ $song->title }}</span>
                                        <span class="song-artist">{{ $song->artist }}</span>
                                    </div>
                                   <span class="song-duration">{{ gmdate('i:s', (int)($song->duration ?? 0)) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Mini lecteur en bas --}}
<div class="mini-player" id="miniPlayer">
    <div class="player-content">
        <img id="playerCover" src="" alt="Cover" class="player-cover">
        <div class="player-info">
            <span id="playerTitle" class="player-title"></span>
            <span id="playerArtist" class="player-artist"></span>
        </div>
        <audio id="audioPlayer" controls class="player-controls"></audio>
        <button class="player-close-btn" onclick="closePlayer()">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
@endsection

@section('styles')
<style>
    :root {
        --violet: #7c3aed;
        --violet-light: #a78bfa;
        --violet-bg: #f5f3ff;
        --white: #ffffff;
        --text-dark: #1e1b4b;
        --text-gray: #6b7280;
        --border: #e5e7eb;
        --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.04), 0 2px 4px rgba(0,0,0,0.03);
        --radius: 12px;
    }

    * {
        box-sizing: border-box;
    }

    .library-container {
        background: #fafafa;
        min-height: 100vh;
    }

    /* En-tête */
    .library-header {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 32px 0;
    }

    .library-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .icon-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--violet-bg);
        color: var(--violet);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .library-subtitle {
        color: var(--text-gray);
        margin: 8px 0 0;
        font-size: 0.95rem;
    }

    /* État vide */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: var(--white);
        border-radius: var(--radius);
        border: 1px solid var(--border);
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--violet-light);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: var(--text-gray);
        margin-bottom: 24px;
    }

    .btn-explore {
        background: var(--violet);
        color: white;
        padding: 12px 28px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-block;
        transition: background 0.2s;
    }

    .btn-explore:hover {
        background: #6d28d9;
        color: white;
    }

    /* Grille */
    .albums-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
    }

    /* Carte album */
    .album-card {
        background: var(--white);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
        box-shadow: var(--shadow);
    }

    .album-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    /* Cover */
    .album-cover {
        position: relative;
        aspect-ratio: 1;
        cursor: pointer;
        overflow: hidden;
    }

    .album-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }

    .album-cover:hover img {
        transform: scale(1.05);
    }

    .cover-overlay {
        position: absolute;
        inset: 0;
        background: rgba(124, 58, 237, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s;
    }

    .album-cover:hover .cover-overlay {
        opacity: 1;
    }

    .play-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: white;
        color: var(--violet);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    /* Détails */
    .album-details {
        padding: 16px;
    }

    .album-name {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0 0 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .album-artist {
        color: var(--text-gray);
        font-size: 0.875rem;
        margin: 0 0 8px;
    }

    .song-count {
        font-size: 0.75rem;
        color: var(--violet);
        background: var(--violet-bg);
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 500;
    }

    /* Liste des chansons */
    .songs-list {
        display: none;
        border-top: 1px solid var(--border);
        max-height: 250px;
        overflow-y: auto;
    }

    .songs-list.show {
        display: block;
    }

    .song-item {
        display: flex;
        align-items: center;
        padding: 10px 16px;
        gap: 12px;
        cursor: pointer;
        transition: background 0.15s;
    }

    .song-item:hover {
        background: var(--violet-bg);
    }

    .song-item.active-song {
        background: var(--violet-bg);
        border-left: 3px solid var(--violet);
    }

    .song-number {
        color: var(--text-gray);
        font-size: 0.8rem;
        width: 24px;
        font-weight: 500;
    }

    .song-info {
        flex: 1;
        min-width: 0;
    }

    .song-title {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-dark);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .song-artist {
        display: block;
        font-size: 0.75rem;
        color: var(--text-gray);
    }

    .song-duration {
        font-size: 0.75rem;
        color: var(--text-gray);
    }

    /* Mini lecteur */
    .mini-player {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: var(--white);
        border-top: 1px solid var(--border);
        box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        transform: translateY(100%);
        transition: transform 0.3s ease;
        z-index: 1000;
    }

    .mini-player.show {
        transform: translateY(0);
    }

    .player-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 8px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .player-cover {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        object-fit: cover;
    }

    .player-info {
        flex: 1;
        min-width: 0;
    }

    .player-title {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-dark);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .player-artist {
        display: block;
        font-size: 0.75rem;
        color: var(--text-gray);
    }

    .player-controls {
        height: 32px;
        max-width: 300px;
    }

    .player-close-btn {
        background: none;
        border: none;
        color: var(--text-gray);
        cursor: pointer;
        font-size: 1rem;
        padding: 8px;
        border-radius: 6px;
        transition: background 0.2s;
    }

    .player-close-btn:hover {
        background: var(--violet-bg);
        color: var(--violet);
    }

    /* Scrollbar */
    .songs-list::-webkit-scrollbar {
        width: 3px;
    }
    .songs-list::-webkit-scrollbar-thumb {
        background: var(--violet-light);
        border-radius: 3px;
    }

    @media (max-width: 768px) {
        .albums-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
        }
        .library-title {
            font-size: 1.4rem;
        }
        .player-controls {
            max-width: 150px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    let activeSong = null;

    function toggleSongs(coverElement, albumId) {
        const songsList = document.getElementById('songs-' + albumId);
        const allLists = document.querySelectorAll('.songs-list');

        // Fermer les autres listes
        allLists.forEach(list => {
            if (list !== songsList) {
                list.classList.remove('show');
            }
        });

        // Toggle la liste actuelle
        songsList.classList.toggle('show');
    }

    function playSong(element, url, title, artist, cover) {
        // Retirer l'ancienne classe active
        if (activeSong) {
            activeSong.classList.remove('active-song');
        }

        // Ajouter la classe active
        element.classList.add('active-song');
        activeSong = element;

        // Mettre à jour le mini lecteur
        const player = document.getElementById('miniPlayer');
        const audio = document.getElementById('audioPlayer');
        const playerTitle = document.getElementById('playerTitle');
        const playerArtist = document.getElementById('playerArtist');
        const playerCover = document.getElementById('playerCover');

        player.classList.add('show');
        audio.src = url;
        playerTitle.textContent = title;
        playerArtist.textContent = artist;
        playerCover.src = cover || '/images/default-cover.png';

        // Lecture
        audio.play().catch(e => console.log('Cliquez sur play pour démarrer'));
    }

    function closePlayer() {
        const player = document.getElementById('miniPlayer');
        const audio = document.getElementById('audioPlayer');

        player.classList.remove('show');
        audio.pause();
        audio.src = '';

        if (activeSong) {
            activeSong.classList.remove('active-song');
            activeSong = null;
        }
    }

    // Lecture automatique du morceau suivant
    document.getElementById('audioPlayer').addEventListener('ended', function() {
        if (activeSong) {
            const nextSong = activeSong.nextElementSibling;
            if (nextSong && nextSong.classList.contains('song-item')) {
                nextSong.click();
            }
        }
    });
</script>
@endsection
