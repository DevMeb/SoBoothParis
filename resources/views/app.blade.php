@php
    use App\Services\JwtService;

    // Générer le JWT
    $jwt = JwtService::generate();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @vite('resources/css/app.css')
        @vite('resources/js/app.js')
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="icon" type="image/x-icon" href="/logo_white_icon.ico">
        <title>@yield('title')</title>

        <!-- Meta description personnalisable -->
        <meta name="description" content="@yield('description', 'Description par défaut')">
    </head>
    <body>
        <div id="app" class="flex flex-col min-h-screen">
            @if (Route::currentRouteName() !== 'devis')
                <header class="sticky top-0 z-50 w-full">
                    <Navbar current-route="{{ Route::currentRouteName() }}" :user="{{ Auth::check() ? Auth::user() : 'null' }}">
                        <template v-slot:logout>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                @method('delete')
                                <button type="submit" class="ml-20 rounded-full bg-color-blue-sky px-4 py-2 text-base font-semibold text-white shadow-sm">Se déconnecter</button>
                            </form>
                        </template>
                    </Navbar>
                </header>
            @endif

            <main class="flex-grow">
                @yield('content')
            </main>

            @if (Route::currentRouteName() !== 'devis' && !Str::startsWith(Route::currentRouteName(), 'admin') && Route::currentRouteName() !== 'login')
            <footer>
                <footer-component jwt="{{ $jwt }}">
                    <template v-slot:social-icons>

                        <picture>
                            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/reseaux/pc/tiktok.png') }}">
                            <source media="(min-width: 820px)" srcset="{{ asset('images/icones/reseaux/tablet/tiktok.png') }}">
                            <img src="{{ asset('images/icones/reseaux/mobile/tiktok.png') }}" alt="Icone Tiktok">
                        </picture>

                        <picture>
                            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/reseaux/pc/facebook.png') }}">
                            <source media="(min-width: 820px)" srcset="{{ asset('images/icones/reseaux/tablet/facebook.png') }}">
                            <img src="{{ asset('images/icones/reseaux/mobile/facebook.png') }}" alt="Icone Facebook">
                        </picture>
            
                        <picture>
                            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/reseaux/pc/instagram.png') }}">
                            <source media="(min-width: 820px)" srcset="{{ asset('images/icones/reseaux/tablet/instagram.png') }}">
                            <img src="{{ asset('images/icones/reseaux/mobile/instagram.png') }}" alt="Icone Instagram">
                        </picture>

                        

                        <picture>
                            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/reseaux/pc/whatsapp.png') }}">
                            <source media="(min-width: 820px)" srcset="{{ asset('images/icones/reseaux/tablet/whatsapp.png') }}">
                            <img src="{{ asset('images/icones/reseaux/mobile/whatsapp.png') }}" alt="Icone Whatsapp">
                        </picture>

                        <picture>
                            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/reseaux/pc/youtube.png') }}">
                            <source media="(min-width: 820px)" srcset="{{ asset('images/icones/reseaux/tablet/youtube.png') }}">
                            <img src="{{ asset('images/icones/reseaux/mobile/youtube.png') }}" alt="Icone Youtube">
                        </picture>
                        
                        <picture>
                            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/reseaux/pc/linkedin.png') }}">
                            <source media="(min-width: 820px)" srcset="{{ asset('images/icones/reseaux/tablet/linkedin.png') }}">
                            <img src="{{ asset('images/icones/reseaux/mobile/linkedin.png') }}" alt="Icone Linkedin">
                        </picture>
                        <!-- Ajoute ici d'autres icônes de réseaux sociaux -->
                    </template>
                </footer-component>
            </footer>
            @endif
        </div>
    </body>
</html>
