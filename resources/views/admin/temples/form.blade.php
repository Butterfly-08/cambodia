<x-layouts.app :title="$temple->exists ? 'Edit Temple' : 'Create Temple'" :noindex="true">
    <x-admin-nav />
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <form method="POST"
              enctype="multipart/form-data"
              action="{{ $temple->exists ? route('admin.temples.update', $temple) : route('admin.temples.store') }}"
              class="card-sacred p-6 sm:p-8 space-y-4">
            @csrf
            @if($temple->exists) @method('PUT') @endif

            <h1 class="font-display text-3xl font-bold">{{ $temple->exists ? 'Edit Temple' : 'Create Temple' }}</h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold mb-1">Temple Name (English) *</label>
                    <input type="text" id="name" name="name" required class="input-field text-sm" value="{{ old('name', $temple->name) }}">
                </div>
                <div>
                    <label for="name_ta" class="block text-xs font-semibold mb-1">Temple Name (Tamil)</label>
                    <input type="text" id="name_ta" name="name_ta" class="input-field text-sm" value="{{ old('name_ta', $temple->name_ta) }}">
                </div>
                <div>
                    <label for="deity" class="block text-xs font-semibold mb-1">Primary Deity *</label>
                    <input type="text" id="deity" name="deity" required class="input-field text-sm" value="{{ old('deity', $temple->deity) }}">
                </div>
                <div>
                    <label for="deity_ta" class="block text-xs font-semibold mb-1">Primary Deity (Tamil)</label>
                    <input type="text" id="deity_ta" name="deity_ta" class="input-field text-sm" value="{{ old('deity_ta', $temple->deity_ta) }}">
                </div>
                <div>
                    <label for="state" class="block text-xs font-semibold mb-1">State *</label>
                    <input type="text" id="state" name="state" required class="input-field text-sm" value="{{ old('state', $temple->state) }}">
                </div>
                <div>
                    <label for="district" class="block text-xs font-semibold mb-1">District *</label>
                    <input type="text" id="district" name="district" required class="input-field text-sm" value="{{ old('district', $temple->district) }}">
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-xs font-semibold mb-1">Short Description (English) *</label>
                <textarea id="short_description" name="short_description" rows="2" required class="input-field text-sm">{{ old('short_description', $temple->short_description) }}</textarea>
            </div>
            <div>
                <label for="short_description_ta" class="block text-xs font-semibold mb-1">Short Description (Tamil)</label>
                <textarea id="short_description_ta" name="short_description_ta" rows="2" class="input-field text-sm">{{ old('short_description_ta', $temple->short_description_ta) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="address" class="block text-xs font-semibold mb-1">Verified Address</label>
                    <input type="text" id="address" name="address" class="input-field text-sm" value="{{ old('address', $temple->address) }}">
                </div>
                <div>
                    <label for="timings" class="block text-xs font-semibold mb-1">Darshan Timings</label>
                    <input type="text" id="timings" name="timings" class="input-field text-sm" value="{{ old('timings', $temple->timings) }}">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="primary_image" class="block text-xs font-semibold mb-1">Primary Image (JPG/PNG/WebP, max 2MB)</label>
                    <input type="file" id="primary_image" name="primary_image" accept="image/jpeg,image/png,image/webp" class="input-field text-sm">
                </div>
                <div>
                    <label for="primary_image_alt" class="block text-xs font-semibold mb-1">Image Alt Text (Required if uploading)</label>
                    <input type="text" id="primary_image_alt" name="primary_image_alt" class="input-field text-sm" value="{{ old('primary_image_alt') }}">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                <div>
                    <label for="status" class="block text-xs font-semibold mb-1">Publication Status</label>
                    <select id="status" name="status" class="input-field text-sm">
                        <option value="draft" @selected(old('status', $temple->status?->value) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $temple->status?->value) === 'published')>Published</option>
                        <option value="archived" @selected(old('status', $temple->status?->value) === 'archived')>Archived</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 text-xs font-semibold pt-4">
                    <input type="hidden" name="is_verified" value="0">
                    <input type="checkbox" name="is_verified" value="1" @checked(old('is_verified', $temple->is_verified))>
                    Administrator Verified
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold pt-4">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $temple->is_featured))>
                    Featured on Home
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Save Temple</button>
        </form>
    </div>
</x-layouts.app>

