<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - Classifieds</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden bg-slate-900 text-white px-4 py-3 flex items-center justify-between">
            <span class="font-bold tracking-tight">Admin Console</span>
            <button type="button"
                    onclick="document.getElementById('admin-sidebar').classList.toggle('hidden')"
                    class="rounded-lg border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-slate-800">
                Menu
            </button>
        </header>
        <!-- Sidebar -->
        <aside id="admin-sidebar"
               class="hidden lg:flex lg:w-64 lg:shrink-0 flex-col justify-between bg-slate-900 text-slate-300">
            <div class="p-5 space-y-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Management</p>
                    <p class="text-lg font-bold text-white mt-0.5">AdHub Admin</p>
                </div>

                <nav class="space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.ads.index') }}"
                       class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.ads.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        Ad Moderation
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        Categories &amp; Key Points
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        Users
                    </a>
                </nav>
            </div>
            <div class="p-5 border-t border-slate-800 space-y-2 text-sm">
                <a href="{{ route('ads.index') }}"
                   class="block rounded-lg px-3 py-2 text-slate-300 hover:bg-slate-800 hover:text-white">
                    &larr; View Public Site
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left rounded-lg px-3 py-2 text-rose-300 hover!bg-slate-800 hover:text-rose-200">
                        Log Out
                    </button>
                </form>
            </div>
        </aside>
        
        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-6xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>