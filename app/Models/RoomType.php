<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['thumbnail', 'price', 'title', 'star', 'accessories', 'description', 'owner_id'])]
class RoomType extends Model
{
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accessories' => 'json:unicode',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Rooms with no pending or approved booking that overlaps these dates.
     */
    public function availableRooms(string $checkIn, string $checkOut): HasMany
    {
        return $this->rooms()->whereNotIn('id', Booking::query()
            ->select('room_id')
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Approved])
            ->whereDate('check_in', '<', $checkOut)
            ->whereDate('check_out', '>', $checkIn));
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
