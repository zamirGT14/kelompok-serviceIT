<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ITSMS Servisan IT') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN for visual excellence -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <!-- Header Navigation -->
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-cyan-400 flex items-center justify-center font-outfit font-extrabold text-slate-900 text-lg shadow-lg shadow-indigo-500/20">
                    IT
                </div>
                <span class="font-outfit font-bold text-xl tracking-tight bg-gradient-to-r from-indigo-400 to-cyan-300 bg-clip-text text-transparent">ITSMS Servisan IT</span>
            </div>
            
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-300">
                <a href="/" class="hover:text-indigo-400 transition-colors">Home</a>
                <a href="#services" class="hover:text-indigo-400 transition-colors">Services</a>
                <a href="#products" class="hover:text-indigo-400 transition-colors">Spareparts</a>
                <a href="#consultation" class="hover:text-indigo-400 transition-colors">Consultation</a>
            </nav>

            <div class="flex items-center gap-4">
                @auth
                    <a href="/dashboard" class="text-sm font-semibold hover:text-indigo-400 transition-colors">Dashboard</a>
                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 h-9 rounded-lg transition-all border border-slate-700">Logout</button>
                    </form>
                @else
                    <a href="/login" class="text-sm font-semibold hover:text-indigo-400 transition-colors">Login</a>
                    <a href="/register" class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-900 font-semibold px-4 h-9 flex items-center rounded-lg text-sm shadow-md shadow-indigo-500/10 transition-all">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-950 py-6 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} ITSMS IT Service Management. All rights reserved.</p>
    </footer>

</body>
</html>
