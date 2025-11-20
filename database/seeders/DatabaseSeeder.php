<?php

namespace Database\Seeders;

use App\Models\MeetingRoom;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        MeetingRoom::insert([
            [
                'name' => 'Ruang Merapi',
                'location' => 'Lantai 5',
                'capacity' => 10,
                'amenities' => json_encode(['TV', 'Whiteboard']),
                'image_path' => 'rooms/room1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ruang Bromo',
                'location' => 'Lantai 3',
                'capacity' => 6,
                'amenities' => json_encode(['Projector']),
                'image_path' => 'rooms/room2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ruang Krakatau',
                'location' => 'Lantai 2',
                'capacity' => 20,
                'amenities' => json_encode(['TV', 'Video Conference']),
                'image_path' => 'rooms/room3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
