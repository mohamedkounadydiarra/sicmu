<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Album;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur responsable de la gestion du streaming audio et de la bibliothèque musicale
 */
class StreamController extends Controller
{
    /**
     * Vérifie si l'utilisateur a accès à une chanson
     */
    private function userHasAccess(Song $song): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $user = Auth::user();

        // Admin = accès total
        if ($user->is_admin) {
            return true;
        }

        // Vérifie si la chanson a été achetée
        $boughtSong = OrderItem::where('item_type', Song::class)
            ->where('item_id', $song->id)
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id)->where('status', 'paid');
            })
            ->exists();

        if ($boughtSong) {
            return true;
        }

        // Vérifie si l'album a été acheté
        if ($song->album_id) {
            $boughtAlbum = OrderItem::where('item_type', Album::class)
                ->where('item_id', $song->album_id)
                ->whereHas('order', function ($query) use ($user) {
                    $query->where('user_id', $user->id)->where('status', 'paid');
                })
                ->exists();

            if ($boughtAlbum) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vue du lecteur avec recommandations
     */
    public function play(Song $song)
    {
        $audioUrl = route('stream.audio', $song);

        // Suggestions de chansons similaires
        $similarSongs = Song::where('id', '!=', $song->id)
            ->where('album_id', $song->album_id)
            ->take(5)
            ->get();

        if ($similarSongs->count() < 3 && $song->artist) {
            $artistSongs = Song::where('id', '!=', $song->id)
                ->where('artist', 'like', '%' . $song->artist . '%')
                ->whereNotIn('id', $similarSongs->pluck('id')->toArray())
                ->take(5 - $similarSongs->count())
                ->get();

            $similarSongs = $similarSongs->merge($artistSongs);
        }

        $userOwns = Auth::check() ? $this->userHasAccess($song) : false;

        return view('stream.player', compact('song', 'audioUrl', 'similarSongs', 'userOwns'));
    }

    /**
     * Streaming audio (fichier brut)
     */
public function audio(Song $song)
{
    $user = auth()->user();

    // Vérifier que l'utilisateur a acheté cette chanson ou son album
    $hasAccess = false;

    // Cas 1 : Chanson achetée individuellement
    $hasAccess = $song->orderItems()
        ->whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('status', 'paid');
        })->exists();

    // Cas 2 : Album entier acheté
    if (!$hasAccess && $song->album) {
        $hasAccess = $song->album->orderItems()
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', 'paid');
            })->exists();
    }

    if (!$hasAccess) {
        abort(403, 'Accès non autorisé. Achetez cette chanson pour l\'écouter.');
    }

    $path = $song->getAudioPath();

    if (!$path || !file_exists($path)) {
        abort(404, 'Fichier audio introuvable.');
    }

    return response()->file($path, [
        'Content-Type' => 'audio/mpeg',
        'Accept-Ranges' => 'bytes',
        'Content-Length' => filesize($path),
    ]);
}

    /**
     * Bibliothèque utilisateur
     */
public function library()
{
    $user = auth()->user();

    // Récupérer les albums achetés
    $albums = Album::where(function ($query) use ($user) {
        // Cas 1 : Album acheté directement
        $query->whereHas('orderItems.order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('status', 'paid');
        });
        // Cas 2 : Une chanson de l'album achetée individuellement
        $query->orWhereHas('songs.orderItems.order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('status', 'paid');
        });
    })->with('songs')  // ← Charger TOUTES les chansons, sans filtre
      ->get();

    return view('stream.library', compact('albums'));
}

    /**
     * Téléchargement de la chanson
     */
    public function download(Song $song)
    {
        if (!$this->userHasAccess($song)) {
            return redirect()->route('songs.show', $song)
                ->with('error', 'Vous devez acheter cette chanson pour la télécharger.');
        }

        $media = $song->getFirstMedia('audio');

        if (!$media) {
            return redirect()->back()->with('error', 'Fichier audio non disponible.');
        }

        $fileName = str_replace(' ', '_', $song->title);
        if ($song->artist) {
            $fileName = str_replace(' ', '_', $song->artist) . '_-_' . $fileName;
        }

        $extension = pathinfo($media->file_name, PATHINFO_EXTENSION);
        if (!str_ends_with(strtolower($fileName), '.' . strtolower($extension))) {
            $fileName .= '.' . $extension;
        }

        return response()->download($media->getPath(), $fileName);
    }

    // le song complet a ecoute
    /**
 * Streaming audio COMPLET (fichier intégral)
 */
public function full(Song $song)
{
    $user = auth()->user();

    // Vérifier que l'utilisateur a acheté cette chanson ou son album
    $hasAccess = false;

    // Cas 1 : Chanson achetée individuellement
    $hasAccess = $song->orderItems()
        ->whereHas('order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('status', 'paid');
        })->exists();

    // Cas 2 : Album entier acheté
    if (!$hasAccess && $song->album) {
        $hasAccess = $song->album->orderItems()
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', 'paid');
            })->exists();
    }

    // Admin = accès total
    if (!$hasAccess && $user->is_admin) {
        $hasAccess = true;
    }

    if (!$hasAccess) {
        abort(403, 'Accès non autorisé.');
    }

    $path = $song->getAudioPath();

    if (!$path || !file_exists($path)) {
        abort(404, 'Fichier audio introuvable.');
    }

    return response()->file($path, [
        'Content-Type' => 'audio/mpeg',
        'Accept-Ranges' => 'bytes',
        'Content-Length' => filesize($path),
    ]);
}
}
