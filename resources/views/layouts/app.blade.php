<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rubber Ducky App</title>

    <!-- Brand font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Laravel Vite + Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    <!-- Header / Navigation -->
    <header class="bg-duck-primary text-slate-900 border-b border-duck-accent/40 shadow-sm">
        <div class="container mx-auto flex justify-between items-center px-4 py-3">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-duck-accent text-slate-900 shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M16.2 6.2c0-1.9-1.6-3.4-3.5-3.4-1.6 0-3 1.2-3.4 2.8h-1.2c-2.3 0-4.2 1.8-4.2 4 0 2.1 1.9 3.9 4.2 3.9H17c2.5 0 4.5 1.9 4.5 4.2S19.5 22 17 22H9.2c-3.3 0-6-2.5-6-5.6 0-2.9 2.3-5.3 5.3-5.6-.2-.5-.3-1-.3-1.5 0-2.9 2.4-5.2 5.4-5.2 1 0 1.9.2 2.6.7zM18.8 9.4c.7 0 1.2.5 1.2 1.1s-.5 1.1-1.2 1.1-1.2-.5-1.2-1.1.5-1.1 1.2-1.1z" />
                    </svg>
                </span>
                <div>
                    <h1 class="text-lg font-semibold leading-tight">Rubber Ducky App</h1>
                    <p class="text-xs text-slate-800/80">Talk through problems, keep the insights.</p>
                </div>
            </div>
            <nav class="flex items-center gap-4 text-sm">
                @unless (request()->routeIs('login', 'register'))
                    <a href="{{ route('duckies.index') }}" class="btn-duck-ghost">
                        Home
                    </a>
                @endunless

                @auth
                    <a href="{{ route('duckies.create') }}" class="btn-duck-primary">
                        Log problem
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline-block">
                        @csrf
                        <button
                            type="submit"
                            class="btn-duck-ghost text-xs"
                        >
                            Log out
                        </button>
                    </form>
                @else
                    @unless (request()->routeIs('login'))
                        <a href="{{ route('login') }}" class="btn-duck-ghost">
                            Log in
                        </a>
                    @endunless

                    @unless (request()->routeIs('register'))
                        <a href="{{ route('register') }}" class="btn-duck-primary">
                            Sign up
                        </a>
                    @endunless
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        <div class="container mx-auto px-4 py-6">
            @yield('content') <!-- Page-specific content goes here -->
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-duck-primary-soft/80 text-slate-700 text-xs py-4 border-t border-duck-primary-soft">
        <div class="container mx-auto px-4 flex items-center justify-between">
            <span>&copy; {{ date('Y') }} Rubber Ducky App</span>
            <span class="text-slate-500">Built with Laravel &amp; Tailwind</span>
        </div>
    </footer>

</body>
</html>
