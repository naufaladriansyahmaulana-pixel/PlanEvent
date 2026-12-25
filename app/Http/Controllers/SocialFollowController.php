<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SocialFollowController extends Controller
{
    /**
     * Toggle follow/unfollow a user.
     */
    public function toggleFollow(int $id): JsonResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        if ($currentUser->id === $id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat mengikuti akun diri sendiri.',
            ], 422);
        }

        $targetUser = User::findOrFail($id);

        // Aturan: Hanya akun Penyelenggara Event (Organizer) yang dapat diikuti
        $isTargetOrganizer = in_array($targetUser->role, ['organizer', 'admin', 'superadmin'], true);

        if (! $isTargetOrganizer) {
            return response()->json([
                'success' => false,
                'message' => 'Akun peserta (Participant) tidak dapat difollow. Hanya penyelenggara event (Organizer) yang dapat diikuti.',
            ], 422);
        }

        $isCurrentlyFollowing = $currentUser->following()->where('following_id', $id)->exists();

        if ($isCurrentlyFollowing) {
            // Unfollow
            $currentUser->following()->detach($id);
            $isFollowing = false;
            $message = 'Berhenti mengikuti '.$targetUser->name.'.';
        } else {
            // Follow
            $currentUser->following()->attach($id);
            $isFollowing = true;
            $message = 'Sekarang Anda mengikuti penyelenggara '.$targetUser->name.'.';

            // Send notification to the followed organizer
            UserNotification::create([
                'user_id' => $targetUser->id,
                'type' => 'new_follower',
                'title' => 'Pengikut Baru 🎉',
                'message' => "{$currentUser->name} mulai mengikuti akun organizer Anda di PlanEvent.",
                'icon_type' => 'user',
                'action_url' => route('participant.profile'),
                'action_text' => 'Lihat Profil',
                'data' => [
                    'follower_id' => $currentUser->id,
                    'follower_name' => $currentUser->name,
                    'follower_role' => $currentUser->role,
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'is_following' => $isFollowing,
            'followers_count' => $targetUser->followers()->count(),
            'following_count' => $targetUser->following()->count(),
            'message' => $message,
        ]);
    }

    /**
     * Get followers list for a user.
     */
    public function getFollowers(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $currentUser = Auth::user();

        $followers = $user->followers()
            ->select(['users.id', 'users.name', 'users.email', 'users.role', 'users.avatar', 'users.is_verified_badge'])
            ->get()
            ->map(function (User $follower) use ($currentUser) {
                $isOrganizer = in_array($follower->role, ['organizer', 'admin', 'superadmin'], true);
                $canBeFollowed = $isOrganizer && ($currentUser && $currentUser->id !== $follower->id);

                return [
                    'id' => $follower->id,
                    'name' => $follower->name,
                    'role' => $follower->role_label,
                    'is_organizer' => $isOrganizer,
                    'can_be_followed' => $canBeFollowed,
                    'avatar_url' => $follower->avatar_url,
                    'initials' => strtoupper(substr($follower->name, 0, 2)),
                    'is_verified_badge' => (bool) $follower->is_verified_badge,
                    'is_current_user' => $currentUser && $currentUser->id === $follower->id,
                    'is_followed_by_me' => $currentUser ? $currentUser->isFollowing($follower) : false,
                ];
            });

        return response()->json([
            'success' => true,
            'user_name' => $user->name,
            'followers' => $followers,
            'count' => $followers->count(),
        ]);
    }

    /**
     * Get following list for a user.
     */
    public function getFollowing(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $currentUser = Auth::user();

        $following = $user->following()
            ->select(['users.id', 'users.name', 'users.email', 'users.role', 'users.avatar', 'users.is_verified_badge'])
            ->get()
            ->map(function (User $followed) use ($currentUser) {
                $isOrganizer = in_array($followed->role, ['organizer', 'admin', 'superadmin'], true);
                $canBeFollowed = $isOrganizer && ($currentUser && $currentUser->id !== $followed->id);

                return [
                    'id' => $followed->id,
                    'name' => $followed->name,
                    'role' => $followed->role_label,
                    'is_organizer' => $isOrganizer,
                    'can_be_followed' => $canBeFollowed,
                    'avatar_url' => $followed->avatar_url,
                    'initials' => strtoupper(substr($followed->name, 0, 2)),
                    'is_verified_badge' => (bool) $followed->is_verified_badge,
                    'is_current_user' => $currentUser && $currentUser->id === $followed->id,
                    'is_followed_by_me' => $currentUser ? $currentUser->isFollowing($followed) : false,
                ];
            });

        return response()->json([
            'success' => true,
            'user_name' => $user->name,
            'following' => $following,
            'count' => $following->count(),
        ]);
    }
}
