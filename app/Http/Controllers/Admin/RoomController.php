<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Support\PublicAsset;
use App\Traits\HandlesBilingualFields;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Room content (texts, media, SEO). Rooms are route-bound by slug.
 * Inventory/units/availability live in RoomInventoryController / RoomUnitController.
 */
class RoomController extends Controller
{
    use HandlesBilingualFields;

    private const TRANSLATABLE = ['name', 'description', 'short_description', 'meta_title', 'meta_description', 'meta_keywords'];

    public function index(): Response
    {
        return Inertia::render('Admin/Rooms/Index', [
            'rooms' => Room::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Rooms/Form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['slug' => 'required|string|max:191|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:rooms'] + $this->rules());

        $validated = $this->normalize($validated);
        $validated['available_quantity'] = $validated['quantity'];

        Room::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', __('Room created successfully.'));
    }

    public function edit(Room $room): Response
    {
        $roomData = $this->prepareBilingualData(
            $room->load('media'),
            self::TRANSLATABLE
        );

        return Inertia::render('Admin/Rooms/Form', [
            'room' => $roomData,
        ]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $this->normalize($request->validate($this->rules()));

        $room->update($validated);

        return back()->with('success', __('Room updated successfully.'));
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return back()->with('success', __('Room deleted successfully.'));
    }

    private function rules(): array
    {
        return [
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:100',
            'price_per_night' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:price_per_night',
            'quantity' => 'required|integer|min:0|max:1000',
            'max_guests' => 'required|integer|min:1',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'square_meters' => 'nullable|integer|min:0',
            'featured_image' => 'nullable|string|max:2048',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|string|max:2048',
            'view_type' => 'nullable|string|max:100',
            'bed_type' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]
            + $this->translatableRules('name', true, 255)
            + $this->translatableRules('short_description', false, 1000)
            + $this->translatableRules('description')
            + $this->translatableRules('meta_title', false, 255)
            + $this->translatableRules('meta_description', false, 500)
            + $this->translatableRules('meta_keywords', false, 500);
    }

    private function normalize(array $validated): array
    {
        // "quantity" is the single source of truth for how many rooms of this type exist (base
        // capacity for availability); keep the legacy total_units / available_quantity in sync.
        if (array_key_exists('quantity', $validated)) {
            $validated['total_units'] = (int) $validated['quantity'];
            $validated['available_quantity'] = (int) $validated['quantity'];
        }

        if (array_key_exists('featured_image', $validated)) {
            $validated['featured_image'] = PublicAsset::normalize($validated['featured_image']);
        }

        if (array_key_exists('gallery_images', $validated)) {
            $validated['gallery_images'] = array_values(array_filter(array_map(
                fn ($path) => PublicAsset::normalize($path),
                $validated['gallery_images'] ?? []
            )));
        }

        return $this->sanitizeTranslatable($validated, self::TRANSLATABLE);
    }
}
