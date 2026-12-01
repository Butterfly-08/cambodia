<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TempleStatus;
use App\Http\Controllers\Controller;
use App\Models\Temple;
use App\Models\TempleImage;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminTempleController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function index(): View
    {
        $temples = Temple::query()
            ->with('images')
            ->latest()
            ->paginate(15);

        return view('admin.temples.index', compact('temples'));
    }

    public function create(): View
    {
        return view('admin.temples.form', ['temple' => new Temple]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTemple($request);
        $data['slug'] = Str::slug($data['name']).'-'.strtolower(Str::random(4));
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;

        if (! $request->user()->hasPermission('temples.publish')) {
            $data['status'] = TempleStatus::Draft->value;
        }
        if (! $request->user()->hasPermission('temples.verify')) {
            $data['is_verified'] = false;
        }

        $temple = Temple::create($data);
        $this->handleImageUpload($request, $temple);

        $this->audit->log('temple.created', $request->user(), $temple, null, $temple->toArray());

        return redirect()->route('admin.temples.index')->with('status', 'Temple created successfully.');
    }

    public function edit(Temple $temple): View
    {
        $temple->load('images');

        return view('admin.temples.form', compact('temple'));
    }

    public function update(Request $request, Temple $temple): RedirectResponse
    {
        $before = $temple->toArray();
        $data = $this->validateTemple($request);
        $data['updated_by'] = $request->user()->id;

        if (! $request->user()->hasPermission('temples.publish')) {
            unset($data['status']);
        }
        if (! $request->user()->hasPermission('temples.verify')) {
            unset($data['is_verified']);
        }

        $temple->update($data);
        $this->handleImageUpload($request, $temple);

        $this->audit->log('temple.updated', $request->user(), $temple, $before, $temple->fresh()->toArray());

        return redirect()->route('admin.temples.index')->with('status', 'Temple updated successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTemple(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'name_ta' => ['nullable', 'string', 'max:180'],
            'deity' => ['required', 'string', 'max:120'],
            'deity_ta' => ['nullable', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'timings' => ['nullable', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:600'],
            'short_description_ta' => ['nullable', 'string', 'max:600'],
            'history' => ['nullable', 'string'],
            'history_ta' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'is_verified' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,published,archived'],
            'primary_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_image_alt' => ['nullable', 'required_with:primary_image', 'string', 'max:200'],
        ]);
    }

    private function handleImageUpload(Request $request, Temple $temple): void
    {
        if (! $request->hasFile('primary_image')) {
            return;
        }

        $file = $request->file('primary_image');
        $safeName = Str::uuid().'.'.$file->guessExtension();
        $path = $file->storeAs('temples', $safeName, 'public');

        $temple->images()->update(['is_primary' => false]);
        TempleImage::create([
            'temple_id' => $temple->id,
            'file_path' => '/storage/'.$path,
            'alt_text' => (string) $request->input('primary_image_alt', $temple->name),
            'is_primary' => true,
            'sort_order' => 1,
            'status' => 'published',
        ]);
    }
}

