<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function bookings()
    {
        return view('admin.bookings', [
            'bookings' => Booking::with(['user', 'roomType', 'room'])->latest('id')->get(),
            'roomTypes' => RoomType::orderBy('title')->get(),
            'owners' => User::where('role', UserRole::PropertyOwner)->orderBy('name')->get(),
        ]);
    }

    public function assignOwner(Request $request, RoomType $roomType)
    {
        $data = $request->validate([
            'owner_id' => ['nullable', Rule::exists('users', 'id')->where('role', UserRole::PropertyOwner->value)],
        ]);

        $roomType->update(['owner_id' => $data['owner_id'] ?? null]);

        return back()->with('success', 'Owner updated.');
    }
}
