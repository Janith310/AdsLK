<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Categories &amp; Key Points</h1>
        <p class="text-sm text-slate-500 mt-0.5">Manage listing categories and their guided attribute prompts.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">
        + New Category
    </a>
</div>

<div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-xs">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Key Points</th>
                <th class="px-4 py-3">Ads</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>