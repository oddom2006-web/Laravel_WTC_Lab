<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Test accounts for local development only (password: "password").
     */
    public function run(): void
    {
        $users = [];

        foreach (UserRole::cases() as $role) {
            $users[$role->value] = User::firstOrCreate(
                ['email' => str_replace('property_', '', $role->value).'@example.com'],
                ['name' => ucwords(str_replace('_', ' ', $role->value)), 'password' => 'password', 'role' => $role],
            );
        }

        $roomType = RoomType::firstOrCreate(
            ['title' => 'Deluxe Room'],
            ['owner_id' => $users['property_owner']->id, 'thumbnail' => 'room-1.jpg', 'price' => 50, 'star' => 4, 'accessories' => ['Wifi', 'Bed']],
        );

        foreach (['101', '102'] as $number) {
            $roomType->rooms()->firstOrCreate(['title' => "Room {$number}"], ['floor' => '1']);
        }
    }
}
