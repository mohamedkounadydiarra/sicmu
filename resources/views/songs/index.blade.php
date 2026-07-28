@extends('layouts.app')

@section('title', 'Catalogue de chansons')

@section('content')
<div class="songs-page">
    <div class="songs-header">
        <div>
            <h1>Catalogue de chansons</h1>
            <p>Découvrez notre collection de musique</p>
        </div>
        <span class="songs-count">{{ $songs->total() }} titre(s) trouvé(s)</span>
    </div>

    <!-- Filtres et recherche -->
    <div class="filters">
        <form action="{{ route('songs.index') }}" method="GET" class="filters-form">
            <div class="filter-input">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher des chansons..." name="q" value="{{ $query ?? '' }}">
            </div>
            <select name="genre" class="filter-select">
                <option value="">Tous les genres</option>
                @foreach($genres as $genreOption)
                    <option value="{{ $genreOption }}" {{ ($genre ?? '') == $genreOption ? 'selected' : '' }}>{{ $genreOption }}</option>
                @endforeach
            </select>
            <select name="artist" class="filter-select">
                <option value="">Tous les artistes</option>
                @foreach($artists as $artistOption)
                    <option value="{{ $artistOption }}" {{ ($artist ?? '') == $artistOption ? 'selected' : '' }}>{{ $artistOption }}</option>
                @endforeach
            </select>
            <button type="submit" class="filter-btn"><i class="fas fa-filter"></i> Filtrer</button>
        </form>
    </div>

    @if($songs->isEmpty())
        <div class="empty">Aucune chanson ne correspond à votre recherche.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
            @foreach($songs as $song)
                <div class="col">
                    @include('partials.song-card', ['song' => $song])
                </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $songs->appends(request()->query())->links() }}
        </div>
    @endif

    <!-- Section des tendances -->
    @if($songs->count() > 0 && !$query && !$genre && !$artist)
        <div class="trends">
            <h2>Tendances du moment</h2>
            <div class="trends-grid">
                <div class="trend-card">
                    <h3>Les plus écoutés</h3>
                    <ol>
                        @foreach($songs->sortByDesc('streams_count')->take(5) as $trendingSong)
                            <li>
                                <a href="{{ route('songs.show', $trendingSong) }}">{{ $trendingSong->title }}</a>
                                <small>{{ $trendingSong->artist }}</small>
                                <span>{{ $trendingSong->streams_count ?? 0 }} écoutes</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
                <div class="trend-card">
                    <h3>Les plus récents</h3>
                    <ol>
                        @foreach($songs->sortByDesc('created_at')->take(5) as $newSong)
                            <li>
                                <a href="{{ route('songs.show', $newSong) }}">{{ $newSong->title }}</a>
                                <small>{{ $newSong->artist }}</small>
                                <span>{{ $newSong->created_at->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal preview -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="previewModalLabel">Écouter un extrait</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <h4 id="previewTitle"></h4>
                <p id="previewArtist" class="text-muted"></p>
                <audio id="previewAudio" controls class="w-100 my-3"></audio>
                <p class="small text-muted">Extrait de 30 secondes. Achetez pour écouter en illimité.</p>
            </div>
            <div class="modal-footer">
                <a href="#" id="previewBuyLink" class="btn btn-dark"><i class="fas fa-shopping-cart me-1"></i> Acheter</a>
                <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .songs-page {
        max-width: 1000px;
        margin: 0 auto;
        padding: 30px 20px 80px;
    }
    .songs-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .songs-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }
    .songs-header p {
        color: #9ca3af;
        margin: 4px 0 0;
        font-size: 0.9rem;
    }
    .songs-count {
        color: #6b7280;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .filters { margin-bottom: 30px; }
    .filters-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .filter-input { flex: 1; min-width: 180px; position: relative; }
    .filter-input i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; }
    .filter-input input { width: 100%; padding: 10px 14px 10px 38px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 0.9rem; background: white; }
    .filter-input input:focus { outline: none; border-color: #111827; }
    .filter-select { padding: 10px 14px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 0.85rem; background: white; cursor: pointer; }
    .filter-select:focus { outline: none; border-color: #111827; }
    .filter-btn { padding: 10px 18px; background: #111827; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer; white-space: nowrap; }
    .filter-btn:hover { background: #1f2937; }

    .empty { text-align: center; padding: 60px; color: #9ca3af; }

    .pagination { display: flex; justify-content: center; margin-top: 30px; }

    .trends { margin-top: 60px; }
    .trends h2 { font-size: 1.4rem; font-weight: 700; color: #111827; margin-bottom: 20px; }
    .trends-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .trend-card { border: 1px solid #f3f4f6; border-radius: 12px; padding: 20px; }
    .trend-card h3 { font-size: 0.9rem; font-weight: 600; color: #6b7280; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px; }
    .trend-card ol { padding-left: 20px; margin: 0; }
    .trend-card li { padding: 8px 0; border-bottom: 1px solid #f9fafb; display: flex; align-items: center; gap: 10px; }
    .trend-card li:last-child { border-bottom: none; }
    .trend-card li a { font-weight: 600; color: #111827; text-decoration: none; font-size: 0.9rem; }
    .trend-card li a:hover { color: #6b7280; }
    .trend-card li small { color: #9ca3af; font-size: 0.8rem; margin-left: auto; margin-right: 10px; }
    .trend-card li span { font-size: 0.75rem; color: #6b7280; white-space: nowrap; }

    @media (max-width: 768px) {
        .songs-header h1 { font-size: 1.4rem; }
        .filters-form { flex-direction: column; }
        .filter-input, .filter-select, .filter-btn { width: 100%; }
        .trends-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const previewButtons = document.querySelectorAll('.btn-preview');
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        const previewAudio = document.getElementById('previewAudio');
        const previewTitle = document.getElementById('previewTitle');
        const previewArtist = document.getElementById('previewArtist');
        const previewBuyLink = document.getElementById('previewBuyLink');

        previewButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const songId = this.dataset.songId;
                previewTitle.textContent = this.dataset.songTitle;
                previewArtist.textContent = this.dataset.songArtist;
                previewBuyLink.href = this.dataset.songUrl;
                previewAudio.pause();
                previewAudio.src = '';
                fetch(`/songs/${songId}/preview`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.preview_url) {
                            previewAudio.src = data.preview_url;
                            previewAudio.load();
                            previewModal.show();
                            previewAudio.play();
                        }
                    });
            });
        });

        document.getElementById('previewModal').addEventListener('hidden.bs.modal', function() {
            previewAudio.pause();
        });
    });
</script>
@endsection
