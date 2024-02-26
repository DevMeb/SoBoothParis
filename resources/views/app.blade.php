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
        <div id="app">
            <header class="fixed top-0 z-[999] w-full">
                <Navbar current-route="{{ Route::currentRouteName() }}" :user="{{ Auth::user() }}">
                
                
                    <template v-slot:logout>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            @method('delete')
                            <button type="submit" class="rounded-full bg-color-button px-2.5 py-1 text-sm font-semibold text-white shadow-sm">Se déconnecter</button>
                        </form>
                    </template>
                </Navbar>
            </header>

            <main>
                @yield('content')
            </main>

            <!-- 
            <footer class="fixed bottom-0 z-[999] w-full">
                <footer-component />
            </footer>
            -->
        </div>
    </body>
</html>
