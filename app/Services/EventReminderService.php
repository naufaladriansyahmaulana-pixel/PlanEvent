<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\UserNotification;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EventReminderService
{
    /**
     * Sync all applicable reminders for a specific user (called on dashboard/events load).
     */
    public function syncForUser(User $user): void
    {
        if ($user->isOrganizer()) {
            $this->sendOrganizerStartReminders($user->id);
        }

        $this->sendParticipantTicketReminders($user->id);
    }

    /**
     * Get published events for an organizer that are about to start (<= 60 mins) or already past start time without being started.
     *
     * @return Collection<int, Event>
     */
    public function getPendingStartEventsForOrganizer(int $organizerId): Collection
    {
        $now = now();

        return Event::where('organizer_id', $organizerId)
            ->where('status', 'published')
            ->whereNotNull('event_date')
            ->get()
            ->filter(function (Event $event) use ($now) {
                $startAt = $this->parseEventDateTime($event, $event->start_time ?: '00:00:00');
                if (! $startAt) {
                    return false;
                }

                return $now->greaterThanOrEqualTo($startAt->copy()->subMinutes(60))
                    && $now->lessThanOrEqualTo($startAt->copy()->addHours(4));
            })
            ->values();
    }

    /**
     * Send reminder notifications to organizers who have not started their upcoming/due events.
     */
    public function sendOrganizerStartReminders(?int $organizerId = null): int
    {
        $now = now();
        $count = 0;

        $query = Event::where('status', 'published')->whereNotNull('event_date');
        if ($organizerId !== null) {
            $query->where('organizer_id', $organizerId);
        }

        foreach ($query->get() as $event) {
            $startAt = $this->parseEventDateTime($event, $event->start_time ?: '00:00:00');
            if (! $startAt) {
                continue;
            }

            if ($now->lessThan($startAt->copy()->subMinutes(60)) || $now->greaterThan($startAt->copy()->addHours(4))) {
                continue;
            }

            $isLate = $now->greaterThan($startAt);
            $timeStr = $startAt->format('H:i');

            $notification = UserNotification::firstOrCreate(
                [
                    'user_id' => $event->organizer_id,
                    'type' => 'event_start_reminder',
                    'action_url' => route('organizer.events.show', $event->id),
                ],
                [
                    'title' => $isLate
                        ? "⏰ Event Belum Dimulai: {$event->name}"
                        : "🔔 Event Segera Dimulai: {$event->name}",
                    'message' => $isLate
                        ? "Waktu mulai event \"{$event->name}\" telah lewat (pukul {$timeStr}), namun status belum dimulai. Klik untuk menekan tombol Mulai Event."
                        : "Event \"{$event->name}\" akan segera dimulai pukul {$timeStr}. Jangan lupa tekan tombol Mulai Event saat acara dimulai!",
                    'icon_type' => 'alert',
                    'action_text' => 'Buka & Mulai Event',
                ]
            );

            if ($notification->wasRecentlyCreated) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Send reminder notifications to participants with confirmed tickets for events happening within 24 hours.
     */
    public function sendParticipantTicketReminders(?int $participantId = null): int
    {
        $now = now();
        $count = 0;

        $query = Registration::with('event')
            ->where('status', 'confirmed')
            ->whereHas('event', function ($q) {
                $q->whereIn('status', ['published', 'ongoing'])
                    ->whereNotNull('event_date');
            });

        if ($participantId !== null) {
            $query->where('participant_id', $participantId);
        }

        foreach ($query->get() as $registration) {
            $event = $registration->event;
            if (! $event) {
                continue;
            }

            $startAt = $this->parseEventDateTime($event, $event->start_time ?: '00:00:00');
            $endAt = $this->parseEventDateTime($event, $event->end_time ?: '23:59:59');
            if (! $startAt || ! $endAt) {
                continue;
            }

            if ($now->lessThan($startAt->copy()->subHours(24)) || $now->greaterThan($endAt)) {
                continue;
            }

            $dateStr = $event->event_date->translatedFormat('d M Y');
            $timeStr = $startAt->format('H:i');

            $notification = UserNotification::firstOrCreate(
                [
                    'user_id' => $registration->participant_id,
                    'type' => 'event_ticket_reminder',
                    'action_url' => route('participant.digital-ticket', $registration->id),
                ],
                [
                    'title' => "🎟️ Pengingat Tiket: {$event->name}",
                    'message' => "Jangan lupa! Event \"{$event->name}\" yang sudah Anda pesan akan berlangsung pada {$dateStr} pukul {$timeStr} di {$event->location}. Klik untuk membuka tiket QR Anda.",
                    'icon_type' => 'calendar',
                    'action_text' => 'Lihat Tiket Saya',
                ]
            );

            if ($notification->wasRecentlyCreated) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Notify all followers of the event's organizer about a published or started event.
     */
    public function notifyFollowersForEvent(Event $event, string $mode = 'published'): int
    {
        $organizer = $event->organizer;
        if (! $organizer) {
            return 0;
        }

        $followers = $organizer->followers()->get();
        $count = 0;
        $actionUrl = route('participant.event-detail', $event->id);
        $dateStr = $event->event_date ? $event->event_date->format('d M Y') : '-';

        foreach ($followers as $follower) {
            if ($mode === 'ongoing') {
                $notification = UserNotification::firstOrCreate(
                    [
                        'user_id' => $follower->id,
                        'type' => 'event_ongoing',
                        'action_url' => $actionUrl,
                    ],
                    [
                        'title' => "🔴 {$organizer->name} Memulai Event!",
                        'message' => "Event \"{$event->name}\" dari organizer yang Anda ikuti baru saja dimulai di {$event->location}.",
                        'icon_type' => 'bell',
                        'action_text' => 'Lihat Event',
                    ]
                );
            } else {
                $notification = UserNotification::firstOrCreate(
                    [
                        'user_id' => $follower->id,
                        'type' => 'event_new',
                        'action_url' => $actionUrl,
                    ],
                    [
                        'title' => "Event Baru dari {$organizer->name}! 🎉",
                        'message' => "{$organizer->name} baru saja merilis event \"{$event->name}\" pada {$dateStr} di {$event->location}. Segera cek dan amankan tiket Anda!",
                        'icon_type' => 'calendar',
                        'action_text' => 'Lihat Detail Event',
                    ]
                );
            }

            if ($notification->wasRecentlyCreated) {
                $count++;
            }
        }

        return $count;
    }

    private function parseEventDateTime(Event $event, string $time): ?Carbon
    {
        if (! $event->event_date) {
            return null;
        }

        try {
            return Carbon::parse($event->event_date->format('Y-m-d').' '.$time);
        } catch (\Throwable) {
            return null;
        }
    }
}
