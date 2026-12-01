<x-layouts.app :title="$campaign->exists ? 'Edit Campaign' : 'Create Campaign'" :noindex="true">
    <x-admin-nav />
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <form method="POST"
              action="{{ $campaign->exists ? route('admin.campaigns.update', $campaign) : route('admin.campaigns.store') }}"
              class="card-sacred p-6 sm:p-8 space-y-4">
            @csrf
            @if($campaign->exists) @method('PUT') @endif

            <h1 class="font-display text-3xl font-bold">{{ $campaign->exists ? 'Edit Campaign' : 'Create Campaign' }}</h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="temple_id" class="block text-xs font-semibold mb-1">Associated Temple (Optional)</label>
                    <select id="temple_id" name="temple_id" class="input-field text-sm">
                        <option value="">General Trust Campaign</option>
                        @foreach($temples as $t)
                            <option value="{{ $t->id }}" @selected(old('temple_id', $campaign->temple_id) == $t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="category_id" class="block text-xs font-semibold mb-1">Donation Category *</label>
                    <select id="category_id" name="category_id" required class="input-field text-sm">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $campaign->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="title" class="block text-xs font-semibold mb-1">Title (English) *</label>
                    <input type="text" id="title" name="title" required class="input-field text-sm" value="{{ old('title', $campaign->title) }}">
                </div>
                <div>
                    <label for="title_ta" class="block text-xs font-semibold mb-1">Title (Tamil)</label>
                    <input type="text" id="title_ta" name="title_ta" class="input-field text-sm" value="{{ old('title_ta', $campaign->title_ta) }}">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold mb-1">Description (English) *</label>
                <textarea id="description" name="description" rows="3" required class="input-field text-sm">{{ old('description', $campaign->description) }}</textarea>
            </div>
            <div>
                <label for="description_ta" class="block text-xs font-semibold mb-1">Description (Tamil)</label>
                <textarea id="description_ta" name="description_ta" rows="2" class="input-field text-sm">{{ old('description_ta', $campaign->description_ta) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="goal_amount_inr" class="block text-xs font-semibold mb-1">Goal (INR) *</label>
                    <input type="number" id="goal_amount_inr" name="goal_amount_inr" required class="input-field text-sm"
                           value="{{ old('goal_amount_inr', $campaign->exists ? ($campaign->goal_amount_paise / 100) : 500000) }}">
                </div>
                <div>
                    <label for="min_amount_inr" class="block text-xs font-semibold mb-1">Min (INR) *</label>
                    <input type="number" id="min_amount_inr" name="min_amount_inr" required class="input-field text-sm"
                           value="{{ old('min_amount_inr', $campaign->exists ? ($campaign->min_amount_paise / 100) : 51) }}">
                </div>
                <div>
                    <label for="max_amount_inr" class="block text-xs font-semibold mb-1">Max (INR) *</label>
                    <input type="number" id="max_amount_inr" name="max_amount_inr" required class="input-field text-sm"
                           value="{{ old('max_amount_inr', $campaign->exists ? ($campaign->max_amount_paise / 100) : 500000) }}">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                <div>
                    <label for="status" class="block text-xs font-semibold mb-1">Status *</label>
                    <select id="status" name="status" class="input-field text-sm">
                        <option value="open" @selected(old('status', $campaign->status?->value) === 'open')>Open</option>
                        <option value="paused" @selected(old('status', $campaign->status?->value) === 'paused')>Paused</option>
                        <option value="completed" @selected(old('status', $campaign->status?->value) === 'completed')>Completed</option>
                        <option value="archived" @selected(old('status', $campaign->status?->value) === 'archived')>Archived</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold pt-4">
                    <input type="hidden" name="is_restricted" value="0">
                    <input type="checkbox" name="is_restricted" value="1" @checked(old('is_restricted', $campaign->is_restricted))>
                    Restricted / Earmarked
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold pt-4">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $campaign->is_featured))>
                    Featured
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Save Campaign</button>
        </form>
    </div>
</x-layouts.app>

