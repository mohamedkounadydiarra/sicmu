<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec les dernières sorties musicales
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère les 4 albums les plus récents (ventes_count est automatique grâce à l'accesseur)
        $featuredAlbums = Album::latest()->take(4)->get();

        // Récupère les 8 chansons les plus récentes (ventes_count est automatique)
        $latestSongs = Song::with('album')->latest()->take(8)->get();

        // Vérifie si l'utilisateur est connecté
        $userPlaylists = [];
        if (Auth::check()) {
            $userPlaylists = Auth::user()->playlists()->withCount('songs')->take(3)->get();
        }

        return view('home', compact('featuredAlbums', 'latestSongs', 'userPlaylists'));
    }

    /**
     * Affiche la page du catalogue complet
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
public function catalog(Request $request)
    {
        $search = $request->input('search');
        $sortBy = $request->input('sort', 'latest');

        $albumsQuery = Album::query()
            ->withCount(['orderItems as ventes_count' => function($query) {
                $query->whereHas('order', function($q) {
                    $q->where('status', 'paid');
                });
            }]);

        if ($search) {
            $albumsQuery->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('artist', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($sortBy === 'oldest') {
            $albumsQuery->oldest();
        } elseif ($sortBy === 'name') {
            $albumsQuery->orderBy('title');
        } elseif ($sortBy === 'price_asc') {
            $albumsQuery->orderBy('price', 'asc');
        } elseif ($sortBy === 'price_desc') {
            $albumsQuery->orderBy('price', 'desc');
        } elseif ($sortBy === 'ventes') {
            $albumsQuery->orderByDesc('ventes_count');
        } else {
            $albumsQuery->latest();
        }

        $albums = $albumsQuery->paginate(12);

        return view('catalog', compact('albums', 'search', 'sortBy'));
    }

    /**
     * Affiche la page "Comment ça marche"
     *
     * @return \Illuminate\View\View
     */
    public function howItWorks()
    {
        return view('how-it-works');
    }

    /**
     * Affiche la page de contact
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('contact');
    }
}
