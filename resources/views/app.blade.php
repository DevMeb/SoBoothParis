<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @vite('resources/css/app.css')
        @vite('resources/js/app.js')
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="icon" type="image/x-icon" href="/logo_white_icon.ico">
        <title>@yield('title')</title>
    </head>
    <body>
        <div id="app" class="flex flex-col min-h-screen">
            <header class="sticky top-0 z-50 w-full">
                <Navbar current-route="{{ Route::currentRouteName() }}" :user="{{ Auth::user() }}">
                    <template v-slot:logout>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            @method('delete')
                            <button type="submit" class="ml-20 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Se déconnecter</button>
                        </form>
                    </template>
                </Navbar>
            </header>

            <main class="flex-grow">
                @yield('content')
            </main>

            <footer-component></footer-component>
            
        </div>
    </body>
</html>
