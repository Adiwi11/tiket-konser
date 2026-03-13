<?php

namespace Database\Seeders;

use App\Models\Concert;
use App\Models\Schedule;
use App\Models\Kursi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ConcertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // === ADMINISTRATIVE CORE ===
        User::create([
            'name' => 'Admin Concertix',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Liam Chen',
            'email' => 'liam@concertix.id',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // === EVENT FABRIC (CONCERTS) ===
        $concert1 = Concert::create([
            'judul' => 'The Weeknd: After Hours Til Dawn',
            'deskripsi' => 'An immersive audiovisual experience featuring the cinematic atmosphere of After Hours and Dawn FM. Witness the largest stage production of 2024.',
            'genre' => 'R&B / Synthwave / Cinematic Pop',
            'durasi' => 120,
            'rating' => 9.8,
            'poster' => null,
        ]);

        $concert2 = Concert::create([
            'judul' => 'Arctic Monkeys: The Car World Tour',
            'deskripsi' => 'Live from the Grand Arena. A masterclass in modern rock and lounge orchestrations. Experience the smooth transitions and sharp riffs of the legacy band.',
            'genre' => 'Indie Rock / Post-Punk Revival',
            'durasi' => 105,
            'rating' => 9.5,
            'poster' => null,
        ]);

        // === TIMELINE ALLOCATION (SCHEDULES) ===
        $jadwal1 = Schedule::create([
            'concert_id' => $concert1->id,
            'venue' => 'Grand Arena Hall',
            'tanggal' => Carbon::now()->addDays(7)->toDateString(),
            'jam_tayang' => '20:00:00',
            'harga_tiket' => 2500000,
        ]);

        $jadwal2 = Schedule::create([
            'concert_id' => $concert2->id,
            'venue' => 'North Stadium',
            'tanggal' => Carbon::now()->addDays(14)->toDateString(),
            'jam_tayang' => '19:30:00',
            'harga_tiket' => 1800000,
        ]);

        // === SEAT MATRIX GENERATION ===
        $schedules = [$jadwal1, $jadwal2];
        foreach ($schedules as $schedule) {
            $zones = ['A', 'B', 'C', 'D', 'E'];
            foreach ($zones as $zone) {
                for ($i = 1; $i <= 10; $i++) {
                    Kursi::create([
                        'schedule_id' => $schedule->id,
                        'nomor_kursi' => $zone . $i,
                        'status' => 'available',
                    ]);
                }
            }
        }
    }
}
