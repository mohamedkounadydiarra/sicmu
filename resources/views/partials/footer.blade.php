<footer class="footer">
    <div class="footer-main">
        <div class="footer-grid">
            <!-- Marque -->
            <div class="footer-brand">
                <div class="footer-logo">
                    <i class="fas fa-headphones-alt"></i>
                    <span>Supreme Musique</span>
                </div>
                <p>Votre plateforme de streaming musical. Découvrez, achetez et écoutez votre musique où que vous soyez.</p>
            </div>

            <!-- Navigation -->
            <div class="footer-links">
                <h4>Navigation</h4>
                <a href="{{ route('home') }}">Accueil</a>
                <a href="{{ route('albums.index') }}">Albums</a>
                <a href="{{ route('songs.index') }}">Titres</a>
                <a href="{{ route('how-it-works') }}">Comment ça marche</a>
            </div>

            <!-- Compte -->
            <div class="footer-links">
                <h4>Compte</h4>
                @auth
                    <a href="{{ route('profile.edit') }}">Profil</a>
                    <a href="{{ route('library') }}">Bibliothèque</a>
                    <a href="{{ route('playlists.index') }}">Playlists</a>
                    <a href="{{ route('orders.index') }}">Commandes</a>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}">Inscription</a>
                @endauth
            </div>

            <!-- Contact -->
            <div class="footer-contact">
                <h4>Contact</h4>
                <p><i class="fas fa-envelope"></i> contact@supreme-musique.com</p>
                <p><i class="fas fa-phone"></i> +223 92 85 99 00</p>
                <p><i class="fas fa-map-marker-alt"></i> Bamako, Mali</p>
            </div>
        </div>
    </div>

    <!-- Bas -->
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; {{ date('Y') }} Supreme Musique. Tous droits réservés.</p>
            <div class="footer-socials">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer {
        background: #111827;
        color: white;
        margin-top: auto;
    }

    .footer-main {
        max-width: 960px;
        margin: 0 auto;
        padding: 60px 20px 40px;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 40px;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .footer-logo i {
        font-size: 1.4rem;
        opacity: 0.8;
    }

    .footer-brand p {
        color: #9ca3af;
        font-size: 0.9rem;
        line-height: 1.6;
        max-width: 280px;
    }

    .footer-links h4,
    .footer-contact h4 {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6b7280;
        margin-bottom: 16px;
        font-weight: 600;
    }

    .footer-links a {
        display: block;
        color: #d1d5db;
        text-decoration: none;
        font-size: 0.9rem;
        padding: 4px 0;
        transition: color 0.15s;
    }

    .footer-links a:hover {
        color: white;
    }

    .footer-contact p {
        color: #d1d5db;
        font-size: 0.85rem;
        margin-bottom: 8px;
    }

    .footer-contact i {
        width: 20px;
        color: #6b7280;
        margin-right: 6px;
        font-size: 0.8rem;
    }

    /* Bottom */
    .footer-bottom {
        border-top: 1px solid #1f2937;
    }

    .footer-bottom-inner {
        max-width: 960px;
        margin: 0 auto;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .footer-bottom p {
        color: #6b7280;
        font-size: 0.8rem;
        margin: 0;
    }

    .footer-socials {
        display: flex;
        gap: 12px;
    }

    .footer-socials a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #374151;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        text-decoration: none;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .footer-socials a:hover {
        background: white;
        color: #111827;
        border-color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .footer-brand {
            grid-column: span 2;
        }

        .footer-bottom-inner {
            flex-direction: column;
            text-align: center;
        }
    }

    @media (max-width: 400px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .footer-brand {
            grid-column: span 1;
        }
    }
</style>
