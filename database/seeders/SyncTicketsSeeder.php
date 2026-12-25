<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventTicket;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class SyncTicketsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = Event::all();

        foreach ($events as $event) {
            if ($event->tickets()->count() === 0) {
                $ticket = EventTicket::create([
                    'event_id' => $event->id,
                    'name' => 'Tiket Masuk (Reguler)',
                    'price' => $event->price ?? 0,
                    'quota' => $event->quota,
                    'description' => 'Akses penuh ke seluruh rangkaian sesi event.',
                ]);

                Registration::where('event_id', $event->id)
                    ->whereNull('event_ticket_id')
                    ->update([
                        'event_ticket_id' => $ticket->id,
                        'ticket_name' => $ticket->name,
                    ]);
            }
        }
    }
}
