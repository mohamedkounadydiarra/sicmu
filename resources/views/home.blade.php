@extends('layouts.app')

@section('content')
<div class="home">
    <!-- Bannière publicitaire défilante -->
    <div class="promo-banner">
        <div class="promo-slider" id="promoSlider">
            <div class="promo-slide active" style="background: linear-gradient(135deg, #ff6b35, #ff2d78);">
                <div class="promo-content">
                    <div class="promo-icon">🔥</div>
                    <div class="promo-text"><h3>Nouveautés explosives</h3><p>Les derniers hits qui font vibrer la planète</p></div>
                    <a href="{{ route('catalog') }}" class="promo-btn">Écouter maintenant</a>
                </div>
            </div>
            <div class="promo-slide" style="background: linear-gradient(135deg, #b44dff, #ff2d78);">
                <div class="promo-content">
                    <div class="promo-icon">💎</div>
                    <div class="promo-text"><h3>Offre VIP -40%</h3><p>Sur tous les albums premium cette semaine</p></div>
                    <a href="{{ route('albums.index') }}" class="promo-btn">En profiter</a>
                </div>
            </div>
            <div class="promo-slide" style="background: linear-gradient(135deg, #ff6b35, #ffd700);">
                <div class="promo-content">
                    <div class="promo-icon">⚡</div>
                    <div class="promo-text"><h3>Playlists électrisantes</h3><p>Créez votre propre univers sonore</p></div>
                    <a href="{{ route('playlists.index') }}" class="promo-btn">Créer une playlist</a>
                </div>
            </div>
            <div class="promo-slide" style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                <div class="promo-content">
                    <div class="promo-icon">📱</div>
                    <div class="promo-text"><h3>Installez l'application</h3><p>Profitez de Supreme Musique en un clic</p></div>
                    <button type="button" class="promo-btn install-promo-btn" onclick="triggerInstall()">Installer l'App</button>
                </div>
            </div>
        </div>
        <div class="promo-dots" id="promoDots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
            <span class="dot" data-slide="3"></span>
        </div>
    </div>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-text">
            <div class="hero-badge">🎧 Plateforme de streaming musical</div>
            <h1>Découvrez la musique<br>autrement</h1>
            <p>Des milliers de titres à acheter et écouter en illimité. Votre bibliothèque musicale vous suit partout.</p>
            <div class="hero-actions">
                <a href="{{ route('catalog') }}" class="btn btn-dark">Explorer le catalogue</a>
                <a href="{{ route('how-it-works') }}" class="btn btn-outline">Comment ça marche</a>
            </div>
            <div class="hero-stats">
                <div class="stat"><span class="stat-number">{{ $featuredAlbums->count() }}</span> albums</div>
                <div class="stat"><span class="stat-number">{{ $latestSongs->count() }}</span> titres</div>
            </div>
        </div>
        <div class="hero-visual"><div class="hero-icon"><i class="fas fa-headphones"></i></div></div>
    </section>

    <!-- ESPACE SPONSORS DÉFILANT AUTO -->
    <section class="sponsors-section">
        <h3 class="sponsors-title">🤝 Nos partenaires</h3>
        <div class="sponsors-track-wrapper">
            <div class="sponsors-track" id="sponsorsTrack">
                <!-- Groupe 1 -->
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=200&h=100&fit=crop" alt="AudioPro"><span>AudioPro</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?w=200&h=100&fit=crop" alt="MusicGear"><span>MusicGear</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=200&h=100&fit=crop" alt="FestivalSon"><span>FestivalSon</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1507838153414-b4b713384a76?w=200&h=100&fit=crop" alt="StudioZen"><span>StudioZen</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=200&h=100&fit=crop" alt="BeatMaster"><span>BeatMaster</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1571330735066-03aaa9429d89?w=200&h=100&fit=crop" alt="SoundWave"><span>SoundWave</span></a>
                <!-- Duplication pour défilement infini -->
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=200&h=100&fit=crop" alt="AudioPro"><span>AudioPro</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?w=200&h=100&fit=crop" alt="MusicGear"><span>MusicGear</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=200&h=100&fit=crop" alt="FestivalSon"><span>FestivalSon</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1507838153414-b4b713384a76?w=200&h=100&fit=crop" alt="StudioZen"><span>StudioZen</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=200&h=100&fit=crop" alt="BeatMaster"><span>BeatMaster</span></a>
                <a href="#" class="sponsor-card" target="_blank"><img src="https://images.unsplash.com/photo-1571330735066-03aaa9429d89?w=200&h=100&fit=crop" alt="SoundWave"><span>SoundWave</span></a>
            </div>
        </div>
    </section>

    <!-- Albums -->
    <section class="section">
        <div class="section-top"><h2>Albums,Single en vedette</h2><a href="{{ route('albums.index') }}">Voir tout →</a></div>
        <div class="grid-4">
            @forelse($featuredAlbums as $album)
                <a href="{{ route('albums.show', $album) }}" class="card-album">
                    <div class="card-album-cover">
                        @if($album->hasCoverImage())<img src="{{ $album->getCoverImageUrl() }}" alt="{{ $album->title }}" loading="lazy">
                        @else<div class="card-album-empty"><i class="fas fa-compact-disc"></i></div>@endif
                        <div class="card-album-overlay"><div class="play-circle"><i class="fas fa-play"></i></div></div>
                    </div>

                        <!--prix de l'album-->
                    <div>
                        <center>
                            <span class="track-price">{{ number_format($album->price, 0, ',', ' ') }} FCFA</span>
                        </center>
                    </div>
                    <div class="card-album-info">
                        <h3>{{ $album->title }}</h3><p>{{ $album->artist }}</p>
                        <span class="ventes-count"><i class="fas fa-shopping-cart"></i> {{ $album->ventes_count }} vente{{ $album->ventes_count > 1 ? 's' : '' }}</span>
                    </div>
                </a>
            @empty<p class="empty">Aucun album et song pour le moment.</p>@endforelse
        </div>
    </section>

    <!-- Chansons -->
    <section class="section">
        <div class="section-top"><div><h2>Dernières sorties</h2><p class="section-sub">Les nouveaux titres ajoutés cette semaine</p></div><a href="{{ route('songs.index') }}">Voir tout →</a></div>
        <div class="tracklist">
            @forelse($latestSongs as $index => $song)
                <div class="track">
                    <div class="track-left">
                        <span class="track-num">{{ $index + 1 }}</span>
                        <div class="track-img">@if($song->album && $song->album->hasCoverImage())<img src="{{ $song->album->getCoverImageUrl() }}" alt="" loading="lazy">@else<div class="track-img-empty"><i class="fas fa-music"></i></div>@endif</div>
                        <div class="track-info"><span class="track-name">{{ $song->title }}</span><span class="track-artist">{{ $song->artist }}</span></div>
                    </div>
                    <div class="track-mid">@if($song->album)<span class="track-album">{{ $song->album->title }}</span>@endif</div>
                    <div class="track-right">
                        <span class="track-price">{{ number_format($song->price, 0, ',', ' ') }} FCFA</span>
                        @auth
                            @if($isInCart($song->id, 'song'))<a href="{{ route('cart.show') }}" class="btn-icon btn-icon-dark"><i class="fas fa-check"></i></a>
                            @else<form action="{{ route('cart.add') }}" method="POST">@csrf<input type="hidden" name="id" value="{{ $song->id }}"><input type="hidden" name="type" value="song"><button type="submit" class="btn-icon"><i class="fas fa-plus"></i></button></form>@endif
                        @else<a href="{{ route('login') }}" class="btn-icon"><i class="fas fa-lock"></i></a>@endauth
                    </div>
                </div>
            @empty<p class="empty">Aucune chanson pour le moment.</p>@endforelse
        </div>
    </section>

    <!-- Playlists -->
    @auth @if(count($userPlaylists) > 0)
    <section class="section">
        <div class="section-top"><h2>Vos playlists</h2><a href="{{ route('playlists.index') }}">Voir tout →</a></div>
        <div class="grid-3">
            @foreach($userPlaylists as $playlist)
                <a href="{{ route('playlists.show', $playlist) }}" class="card-playlist">
                    <div class="card-playlist-icon"><i class="fas fa-list-ul"></i></div>
                    <div><span class="card-playlist-name">{{ $playlist->name }}</span><span class="card-playlist-count">{{ $playlist->songs_count }} titres</span></div>
                </a>
            @endforeach
        </div>
    </section>
    @endif @endauth
</div>

<button id="installBtnFloating" class="install-floating-btn" style="display:none;"><i class="fas fa-download"></i><span>Installer l'App</span></button>

@endsection

@section('styles')
<style>
.home{max-width:960px;margin:0 auto;padding:0 20px 80px}

/* ===== SPONSORS DÉFILANT AUTO ===== */
.sponsors-section{background:#fff;border-radius:20px;padding:20px 24px;margin-bottom:50px;border:1px solid #f3f4f6;box-shadow:0 2px 12px rgba(0,0,0,0.03);overflow:hidden}
.sponsors-title{font-size:1.1rem;font-weight:700;color:#111827;margin:0 0 14px}
.sponsors-track-wrapper{overflow:hidden;width:100%}
.sponsors-track{display:flex;gap:16px;animation:scrollSponsors 20s linear infinite;width:max-content}
.sponsors-track:hover{animation-play-state:paused}
@keyframes scrollSponsors{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.sponsor-card{flex-shrink:0;width:150px;background:#f9fafb;border:1px solid #f3f4f6;border-radius:14px;padding:14px;text-align:center;text-decoration:none;transition:0.3s;display:flex;flex-direction:column;align-items:center;gap:8px}
.sponsor-card:hover{border-color:#e5e7eb;transform:translateY(-3px);box-shadow:0 6px 16px rgba(0,0,0,0.05)}
.sponsor-card img{width:100%;height:55px;object-fit:cover;border-radius:8px}
.sponsor-card span{font-size:0.78rem;font-weight:600;color:#6b7280}

/* ===== BANNIÈRE PROMO AUTO ===== */
.promo-banner{position:relative;margin:24px 0 40px;border-radius:24px;overflow:hidden;box-shadow:0 12px 48px rgba(0,0,0,0.3)}
.promo-slider{position:relative;min-height:180px}
.promo-slide{position:absolute;top:0;left:0;width:100%;height:100%;opacity:0;transition:opacity 0.8s ease-in-out;padding:32px 48px;display:flex;align-items:center}
.promo-slide.active{opacity:1;position:relative;z-index:1}
.promo-content{display:flex;align-items:center;gap:28px;width:100%}
.promo-icon{font-size:3.5rem;flex-shrink:0;filter:drop-shadow(0 4px 12px rgba(0,0,0,0.3));animation:floatIcon 3s ease-in-out infinite}
@keyframes floatIcon{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.promo-text{flex:1;min-width:0}.promo-text h3{font-size:1.6rem;font-weight:800;color:#fff;margin:0 0 6px;letter-spacing:-0.5px;text-shadow:0 2px 8px rgba(0,0,0,0.2)}.promo-text p{font-size:1rem;color:rgba(255,255,255,0.9);margin:0}
.promo-btn{flex-shrink:0;background:#fff;color:#ff2d78;padding:12px 28px;border-radius:50px;font-weight:800;font-size:0.95rem;text-decoration:none;white-space:nowrap;transition:0.3s;box-shadow:0 6px 24px rgba(0,0,0,0.2);border:none;cursor:pointer;font-family:inherit}.promo-btn:hover{transform:translateY(-3px) scale(1.03)}.install-promo-btn{color:#0077b6}
.promo-dots{position:absolute;bottom:16px;left:50%;transform:translateX(-50%);display:flex;gap:10px;z-index:10}
.dot{width:12px;height:12px;border-radius:50%;background:rgba(255,255,255,0.4);transition:0.3s}.dot.active{background:#fff;width:32px;border-radius:12px;box-shadow:0 0 16px rgba(255,255,255,0.6)}

/* ===== INSTALL ===== */
.install-floating-btn{display:none;position:fixed;bottom:80px;right:20px;z-index:9999;background:linear-gradient(135deg,#0077b6,#00b4d8);color:#fff;border:none;border-radius:50px;padding:14px 26px;font-weight:700;font-size:0.95rem;cursor:pointer;box-shadow:0 8px 32px rgba(0,119,182,0.4);transition:0.3s;align-items:center;gap:10px;animation:installPulse 2s infinite}
.install-floating-btn:hover{transform:translateY(-3px);box-shadow:0 12px 40px rgba(0,180,216,0.6)}
@keyframes installPulse{0%,100%{box-shadow:0 8px 28px rgba(0,119,182,0.4)}50%{box-shadow:0 8px 48px rgba(0,180,216,0.7)}}

/* ===== HERO ===== */
.hero{display:flex;align-items:center;justify-content:space-between;padding:80px 0 60px;gap:60px}.hero-text{flex:1}
.hero-badge{display:inline-block;background:#f3f4f6;color:#6b7280;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:500;margin-bottom:20px}
.hero-text h1{font-size:3rem;font-weight:800;color:#111827;line-height:1.1;margin-bottom:16px;letter-spacing:-1px}
.hero-text p{font-size:1.05rem;color:#6b7280;line-height:1.6;margin-bottom:28px;max-width:420px}
.hero-actions{display:flex;gap:10px;margin-bottom:40px}
.btn-dark{background:#111827;color:white;padding:12px 24px;border-radius:10px;font-weight:600;font-size:0.9rem;text-decoration:none}
.btn-outline{background:white;color:#111827;border:1px solid #e5e7eb;padding:12px 24px;border-radius:10px;font-weight:600;font-size:0.9rem;text-decoration:none}
.hero-stats{display:flex;gap:30px}.stat{font-size:0.85rem;color:#9ca3af}.stat-number{font-weight:700;color:#111827;font-size:1.2rem}
.hero-visual{flex-shrink:0}.hero-icon{width:200px;height:200px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:4rem;color:#111827}

/* ===== SECTIONS ===== */
.section{margin-bottom:60px}.section-top{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:20px}
.section-top h2{font-size:1.4rem;font-weight:700;color:#111827;margin:0}.section-sub{color:#9ca3af;font-size:0.85rem}
.section-top a{color:#6b7280;font-size:0.85rem;font-weight:500;text-decoration:none}.empty{color:#9ca3af;text-align:center;padding:40px}
.grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}

.card-album{text-decoration:none;border-radius:12px;overflow:hidden;background:white;border:1px solid #f3f4f6;transition:0.2s}
.card-album:hover{border-color:#e5e7eb;transform:translateY(-3px);box-shadow:0 8px 20px rgba(0,0,0,0.04)}
.card-album-cover{aspect-ratio:1;position:relative;overflow:hidden;background:#f9fafb}.card-album-cover img{width:100%;height:100%;object-fit:cover}
.card-album-empty{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:#d1d5db}
.card-album-overlay{position:absolute;inset:0;background:rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;opacity:0;transition:0.2s}
.card-album:hover .card-album-overlay{opacity:1}.play-circle{width:48px;height:48px;border-radius:50%;background:white;display:flex;align-items:center;justify-content:center;color:#111827;font-size:1rem}
.card-album-info{padding:12px}.card-album-info h3{font-size:0.85rem;font-weight:600;color:#111827;margin:0 0 2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.card-album-info p{font-size:0.75rem;color:#9ca3af}
.ventes-count{display:inline-flex;align-items:center;gap:4px;background:#f0fdf4;color:#059669;padding:2px 8px;border-radius:10px;font-size:0.7rem;font-weight:600;margin-top:4px;border:1px solid #bbf7d0}

.tracklist{border:1px solid #f3f4f6;border-radius:12px;overflow:hidden}
.track{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid #f9fafb;gap:16px}.track:last-child{border-bottom:none}
.track-left{display:flex;align-items:center;gap:12px;flex:1;min-width:0}.track-num{color:#d1d5db;font-size:0.85rem;font-weight:600;width:20px}
.track-img{width:42px;height:42px;border-radius:8px;overflow:hidden;flex-shrink:0;background:#f3f4f6}.track-img img{width:100%;height:100%;object-fit:cover}
.track-img-empty{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:0.9rem;color:#d1d5db}
.track-info{min-width:0}.track-name{display:block;font-weight:600;color:#111827;font-size:0.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.track-artist{display:block;font-size:0.75rem;color:#9ca3af}
.track-mid{flex:1;min-width:0;display:flex;justify-content:center}.track-album{font-size:0.8rem;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:150px}
.track-right{display:flex;align-items:center;gap:10px;flex-shrink:0}.track-price{font-weight:700;color:#111827;font-size:0.85rem;white-space:nowrap}
.btn-icon{width:34px;height:34px;border-radius:50%;border:1px solid #e5e7eb;background:white;color:#6b7280;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:0.8rem;text-decoration:none;transition:0.15s}.btn-icon:hover{background:#111827;color:white;border-color:#111827}.btn-icon-dark{background:#111827;color:white;border-color:#111827}

.card-playlist{display:flex;align-items:center;gap:12px;padding:16px;border:1px solid #f3f4f6;border-radius:12px;text-decoration:none;transition:0.2s}.card-playlist:hover{border-color:#e5e7eb}
.card-playlist-icon{width:44px;height:44px;border-radius:10px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#6b7280}
.card-playlist-name{display:block;font-weight:600;color:#111827;font-size:0.9rem}.card-playlist-count{font-size:0.75rem;color:#9ca3af}

@media(max-width:768px){
    .sponsors-section{padding:16px}
    .sponsor-card{width:120px}
    .promo-banner{margin:16px 0 30px;border-radius:18px}.promo-slide{padding:24px 20px;min-height:160px}.promo-content{flex-direction:column;text-align:center;gap:12px}.promo-icon{font-size:2.5rem}.promo-text h3{font-size:1.3rem}.promo-text p{font-size:0.9rem}.promo-btn{margin-left:0;padding:10px 22px;font-size:0.85rem}
    .install-floating-btn{bottom:85px;right:16px;padding:12px 20px;font-size:0.85rem}.install-floating-btn span{display:none}
    .hero{flex-direction:column;text-align:center;padding:40px 0 30px;gap:30px}.hero-text h1{font-size:2rem}.hero-text p{max-width:100%}.hero-actions{justify-content:center}.hero-stats{justify-content:center}.hero-icon{width:120px;height:120px;font-size:2.5rem}
    .grid-4{grid-template-columns:repeat(2,1fr);gap:10px}.grid-3{grid-template-columns:1fr}.track-mid{display:none}
}
</style>

<script>
// ===== SLIDER PROMO AUTO =====
let promoIndex = 0;
const promoSlides = document.querySelectorAll('#promoSlider .promo-slide');
const promoDots = document.querySelectorAll('#promoDots .dot');

function promoShow(i) {
    promoSlides.forEach(s => s.classList.remove('active'));
    promoDots.forEach(d => d.classList.remove('active'));
    promoSlides[i].classList.add('active');
    promoDots[i].classList.add('active');
    promoIndex = i;
}
setInterval(() => { promoShow((promoIndex + 1) % promoSlides.length); }, 4000);

// ===== PWA =====
let deferredPrompt;
const installBtn = document.getElementById('installBtnFloating');
window.addEventListener('beforeinstallprompt', e => { e.preventDefault(); deferredPrompt = e; if(installBtn) installBtn.style.display = 'flex'; });
function triggerInstall() {
    if(deferredPrompt) { deferredPrompt.prompt(); deferredPrompt.userChoice.then(r => { if(r.outcome === 'accepted' && installBtn) installBtn.style.display = 'none'; deferredPrompt = null; }); }
    else { alert('📱 Pour installer : Menu ⋮ → "Installer l\'application"'); }
}
if(installBtn) installBtn.addEventListener('click', triggerInstall);
window.addEventListener('appinstalled', () => { if(installBtn) installBtn.style.display = 'none'; });
if(window.matchMedia('(display-mode: standalone)').matches && installBtn) installBtn.style.display = 'none';
if('serviceWorker' in navigator) window.addEventListener('load', () => navigator.serviceWorker.register('/service-worker.js'));
</script>
@endsection
