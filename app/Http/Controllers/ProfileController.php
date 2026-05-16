<?php

namespace App\Http\Controllers;

use App\BookingStatus;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(): Response
    {
        $user = auth()->user();
        $user->load(['bookings' => fn ($q) => $q->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Approved->value])->with('room')->orderBy('starts_at')]);

        return Inertia::render('profile/Show', [
            'profile' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'full_name' => $user->full_name,
                'birth_date' => $user->birth_date?->format('d.m.Y'),
                'email' => $user->email,
                'avatar_url' => $user->avatar_url,
                'role' => $user->role->value,
                'total_visits' => $user->total_visits,
                'total_hours' => $user->total_hours,
                'bookings' => $user->bookings->map(fn ($b) => [
                    'id' => $b->id,
                    'room_name' => $b->room->name,
                    'starts_at' => $b->starts_at->format('d.m.Y H:i'),
                    'ends_at' => $b->ends_at->format('d.m.Y H:i'),
                    'status' => $b->status->value,
                    'status_label' => $b->status->label(),
                    'status_color' => $b->status->color(),
                ]),
            ],
        ]);
    }

    public function edit(): Response
    {
        $user = auth()->user();

        return Inertia::render('profile/Edit', [
            'profile' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'birth_date' => $user->birth_date?->format('Y-m-d'),
                'email' => $user->email,
                'avatar_url' => $user->avatar_url,
            ],
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->only(['first_name', 'last_name', 'birth_date']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('minio')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'minio');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('profile.show');
    }
}
