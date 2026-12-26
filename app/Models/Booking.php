<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'room_type_id', 'room_id', 'check_in', 'check_out', 'adults', 'children', 'total_price', 'status'])]
class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'status' => BookingStatus::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class)->withTrashed();
    }

    public function room()
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [BookingStatus::Pending, BookingStatus::Approved], true)
            && $this->check_in->gte(today());
    }
}
