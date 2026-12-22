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
        <tbody class="divide-y divide-slate-100">
            @forelse($categories as $category)
                <tr>
                    <td class="px-4 py-3 align-top">
                        <div class="font-semibold text-slate-900">{{ $category->name }}</div>
                        <div class="text-xs text-slate-400">/{{ $category->slug }}</div>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($category->key_points ?? [] as $point)
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                                    {{ $point }}
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3 align-top text-slate-700 font-medium">
                        {{ $category->ads_count }}
                    </td>
                    <td class="px-4 py-3 align-top text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.categories.destroy', $category) }}"
                                  onsubmit="return confirm('Delete category \'{{ $category->name }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-lg bg-rose-600 px-3 py-1 text-xs font-medium text-white hover:bg-rose-500">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                        No categories yet. Create your first category to enable guided key points.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $categories->links() }}
</div>
@endsection