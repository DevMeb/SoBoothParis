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
                <Navbar current-route="{{ Route::currentRouteName() }}" />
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
