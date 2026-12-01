<x-layouts.app title="Content Pages" :noindex="true">
    <x-admin-nav />
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <h1 class="font-display text-3xl font-bold">Public Content Pages</h1>
        @foreach($pages as $page)
            <form method="POST" action="{{ route('admin.content.update', $page) }}" class="card-sacred p-6 space-y-3">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold">/{{ $page->slug }}</h2>
                    <select name="status" class="border rounded px-2 py-1 text-xs">
                        <option value="published" @selected($page->status === 'published')>Published</option>
                        <option value="draft" @selected($page->status === 'draft')>Draft</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="title" value="{{ $page->title }}" required class="input-field text-sm" placeholder="Title (EN)">
                    <input type="text" name="title_ta" value="{{ $page->title_ta }}" class="input-field text-sm" placeholder="Title (TA)">
                </div>
                <textarea name="body" rows="3" required class="input-field text-sm">{{ $page->body }}</textarea>
                <textarea name="body_ta" rows="2" class="input-field text-sm" placeholder="Tamil Body">{{ $page->body_ta }}</textarea>
                <button type="submit" class="btn btn-primary text-xs">Update Page</button>
            </form>
        @endforeach
    </div>
</x-layouts.app>

