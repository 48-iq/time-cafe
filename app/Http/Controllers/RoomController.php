<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Room;
use App\Models\RoomImage;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class RoomController extends Controller
{
    public function index(): Response
    {
        $rooms = Room::with(['images', 'bookings' => fn ($q) => $q->where('status', 'approved')->where('ends_at', '>', now())])
            ->get()
            ->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'description' => $room->description,
                'price_per_hour' => $room->price_per_hour,
                'capacity' => $room->capacity,
                'first_image_url' => $room->first_image_url,
                'next_available_at' => $room->next_available_at,
            ]);

        return Inertia::render('rooms/Index', ['rooms' => $rooms]);
    }

    public function create(): Response
    {
        return Inertia::render('rooms/Create', [
            'options' => Option::all(['id', 'name', 'price']),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $room = Room::create($request->only(['name', 'description', 'price_per_hour', 'capacity']));

        $this->syncOptions($room, $request);
        $this->uploadImages($room, $request);

        return redirect()->route('rooms.show', $room);
    }

    public function show(Room $room): Response
    {
        $room->load(['images', 'requiredOptions', 'additionalOptions', 'bookings' => fn ($q) => $q->where('status', 'approved')->orderBy('starts_at')]);

        $bookings = $room->bookings->map(fn ($b) => [
            'starts_at' => $b->starts_at->format('d.m.Y H:i'),
            'ends_at' => $b->ends_at->format('d.m.Y H:i'),
        ]);

        return Inertia::render('rooms/Show', [
            'room' => [
                'id' => $room->id,
                'name' => $room->name,
                'description' => $room->description,
                'price_per_hour' => $room->price_per_hour,
                'capacity' => $room->capacity,
                'images' => $room->images->map(fn ($i) => ['id' => $i->id, 'url' => $i->url]),
                'required_options' => $room->requiredOptions->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'description' => $o->description, 'price' => $o->price, 'image_url' => $o->image_url]),
                'additional_options' => $room->additionalOptions->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'description' => $o->description, 'price' => $o->price, 'image_url' => $o->image_url]),
                'next_available_at' => $room->next_available_at,
                'bookings' => $bookings,
            ],
        ]);
    }

    public function edit(Room $room): Response
    {
        $room->load(['images', 'options']);

        return Inertia::render('rooms/Edit', [
            'room' => [
                'id' => $room->id,
                'name' => $room->name,
                'description' => $room->description,
                'price_per_hour' => $room->price_per_hour,
                'capacity' => $room->capacity,
                'images' => $room->images->map(fn ($i) => ['id' => $i->id, 'url' => $i->url]),
                'required_option_ids' => $room->options()->wherePivot('is_required', true)->pluck('options.id'),
                'additional_option_ids' => $room->options()->wherePivot('is_required', false)->pluck('options.id'),
            ],
            'options' => Option::all(['id', 'name', 'price']),
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->only(['name', 'description', 'price_per_hour', 'capacity']));

        $this->syncOptions($room, $request);

        if ($request->has('delete_image_ids')) {
            $images = RoomImage::whereIn('id', $request->delete_image_ids)->where('room_id', $room->id)->get();
            foreach ($images as $image) {
                Storage::disk('minio')->delete($image->path);
                $image->delete();
            }
        }

        $this->uploadImages($room, $request, 'new_images');

        return redirect()->route('rooms.show', $room);
    }

    public function destroy(Room $room): RedirectResponse
    {
        foreach ($room->images as $image) {
            Storage::disk('minio')->delete($image->path);
        }
        $room->delete();

        return redirect()->route('rooms.index');
    }

    private function syncOptions(Room $room, $request): void
    {
        $sync = [];
        foreach ($request->input('required_options', []) as $id) {
            $sync[$id] = ['is_required' => true];
        }
        foreach ($request->input('additional_options', []) as $id) {
            $sync[$id] = ['is_required' => false];
        }
        $room->options()->sync($sync);
    }

    private function uploadImages(Room $room, $request, string $field = 'images'): void
    {
        if (! $request->hasFile($field)) {
            return;
        }

        $order = $room->images()->max('order') ?? 0;
        foreach ($request->file($field) as $file) {
            $path = $file->store("rooms/{$room->id}", 'minio');
            $room->images()->create(['path' => $path, 'order' => ++$order]);
        }
    }
}
