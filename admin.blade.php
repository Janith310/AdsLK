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
</html>