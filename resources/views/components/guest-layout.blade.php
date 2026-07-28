<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sicmu') }} - {{ $title ?? '' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

        <!-- MDB UI Kit -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background-color: #f8f9fa;">
        <div style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 20px;">

            <!-- Logo Supreme Musique -->
            <div style="text-align: center; margin-bottom: 24px;">
                <a href="{{ route('home') }}" style="text-decoration: none;">
                    <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #6a1b9a, #9c4dcc); display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; color: white; box-shadow: 0 4px 15px rgba(106, 27, 154, 0.3);">
                        <i class="fas fa-headphones"></i>
                    </div>
                    <h4 style="margin-top: 8px; font-weight: bold; color: #6a1b9a;">Sicmu</h4>
                </a>
            </div>

            <!-- Carte -->
            <div style="width: 100%; max-width: 450px; background: white; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 24px;">
                {{ $slot }}
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
    </body>
</html>
