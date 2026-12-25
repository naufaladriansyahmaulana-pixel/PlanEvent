<?php

use App\Services\EventReminderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('planevent:clear-events', function () {
    $this->info('Clearing all events and registrations...');

    Schema::disableForeignKeyConstraints();

    DB::table('checkins')->truncate();
    DB::table('event_passes')->truncate();
    DB::table('registrations')->truncate();
    DB::table('tasks')->truncate();
    DB::table('schedules')->truncate();
    DB::table('budget_records')->truncate();
    DB::table('events')->truncate();

    Schema::enableForeignKeyConstraints();

    // Clean up uploaded event images
    $uploadedImage = public_path('images/event_1793256842_p1Bc9E.jpeg');
    if (file_exists($uploadedImage)) {
        @unlink($uploadedImage);
    }

    $this->info('All events and registrations cleared successfully!');
})->purpose('Clear all events and registrations data');

Artisan::command('planevent:send-reminders', function (EventReminderService $service) {
    $orgCount = $service->sendOrganizerStartReminders();
    $partCount = $service->sendParticipantTicketReminders();
    $this->info("Reminders sent: {$orgCount} organizer start reminders, {$partCount} participant ticket reminders.");
})->purpose('Send organizer start reminders and participant ticket reminders')->hourly();
