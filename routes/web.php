<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Models\Room;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    $previewRooms = Room::with('images')
        ->latest()
        ->take(3)
        ->get()
        ->map(fn (Room $room) => [
            'id' => $room->id,
            'name' => $room->name,
            'description' => $room->description,
            'price_per_hour' => $room->price_per_hour,
            'first_image_url' => $room->first_image_url,
        ]);

    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
        'previewRooms' => $previewRooms,
    ]);
})->name('home');

Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');
// rooms/create MUST come before rooms/{room} to avoid route conflict
Route::get('rooms/create', [RoomController::class, 'create'])->name('rooms.create')->middleware(['auth', 'admin']);
Route::get('rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit')->middleware(['auth', 'admin']);

Route::middleware(['auth'])->group(function () {
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('admin', [AdminController::class, 'index'])->name('admin.index');

    Route::post('rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::patch('rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

    Route::get('options/create', [OptionController::class, 'create'])->name('options.create');
    Route::post('options', [OptionController::class, 'store'])->name('options.store');
    Route::get('options/{option}', [OptionController::class, 'show'])->name('options.show');
    Route::get('options/{option}/edit', [OptionController::class, 'edit'])->name('options.edit');
    Route::patch('options/{option}', [OptionController::class, 'update'])->name('options.update');
    Route::delete('options/{option}', [OptionController::class, 'destroy'])->name('options.destroy');

    Route::post('bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');

    Route::post('admin/users/{user}/block', [AdminUserController::class, 'block'])->name('admin.users.block');
    Route::post('admin/users/{user}/role', [AdminUserController::class, 'changeRole'])->name('admin.users.role');
});

require __DIR__.'/settings.php';
