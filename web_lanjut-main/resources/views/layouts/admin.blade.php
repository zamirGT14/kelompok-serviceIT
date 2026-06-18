<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - ITSMS</title>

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
<body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col hidden md:flex shrink-0">
        <div class="h-16 px-6 border-b border-slate-800 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center font-outfit font-extrabold text-slate-950 text-sm">
                AD
            </div>
            <span class="font-outfit font-bold text-lg text-indigo-400">Admin Panel</span>
        </div>

        <nav class="flex-grow p-4 flex flex-col gap-2 text-sm text-slate-300">
            <a href="/admin/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-slate-800 text-indigo-400 font-semibold transition-all">
                <span>Dashboard</span>
            </a>
            <a href="/admin/bookings" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Bookings</span>
            </a>
            <a href="/admin/technicians" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Technicians</span>
            </a>
            <a href="/admin/products" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Spareparts</span>
            </a>
            <a href="/admin/consultations" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Konsultasi</span>
            </a>
            <a href="/admin/orders" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Orders</span>
            </a>
            <a href="/admin/payments" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Pembayaran</span>
            </a>
            <a href="/admin/reports/revenue" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Reports</span>
            </a>
            <a href="/admin/settings" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 hover:text-indigo-400 transition-all">
                <span>Settings</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 text-xs text-slate-500">
            Authenticated as Admin
        </div>
    </aside>

    <!-- Main Section -->
    <div class="flex-grow flex flex-col">
        <!-- Top Nav -->
        <header class="h-16 bg-slate-900 border-b border-slate-800 flex items-center justify-between px-6">
            <div class="flex items-center gap-4">
                <span class="font-outfit font-semibold text-slate-400">IT Service Management</span>
            </div>
            
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-slate-300">{{ auth()->user()->name ?? 'Administrator' }}</span>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 h-8 rounded-lg transition-all border border-slate-700">Logout</button>
                </form>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-grow p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>

</body>
</html>
