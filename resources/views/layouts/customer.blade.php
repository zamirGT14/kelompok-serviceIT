<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Portal - ITSMS</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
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
<body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Header Navigation -->
    <header class="border-b border-slate-800 bg-slate-900 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center font-outfit font-extrabold text-slate-950 text-sm">
                    CP
                </div>
                <span class="font-outfit font-bold text-lg text-indigo-400">Customer Portal</span>
            </div>

            <nav class="flex items-center gap-4 text-sm font-medium text-slate-300">
                <a href="/dashboard" class="hover:text-indigo-400 transition-colors px-2 py-1 rounded">Dashboard</a>
                <a href="/bookings" class="hover:text-indigo-400 transition-colors px-2 py-1 rounded">My Bookings</a>
                <a href="/consultations" class="hover:text-indigo-400 transition-colors px-2 py-1 rounded">Consultations</a>
                <a href="/orders" class="hover:text-indigo-400 transition-colors px-2 py-1 rounded">Orders</a>
                <a href="/profile" class="hover:text-indigo-400 transition-colors px-2 py-1 rounded">My Profile</a>
            </nav>

            <div class="flex items-center gap-3">
                <span class="text-sm font-medium text-slate-300">{{ auth()->user()->name ?? 'Customer' }}</span>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 h-8 rounded-lg transition-all border border-slate-700">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-950 py-4 text-center text-xs text-slate-600">
        <p>&copy; {{ date('Y') }} ITSMS Customer Portal. We serve with quality.</p>
    </footer>

</body>
</html>
