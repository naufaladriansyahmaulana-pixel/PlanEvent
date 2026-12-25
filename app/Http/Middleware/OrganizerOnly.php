<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OrganizerOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->isStaffAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun Admin / Superadmin hanya beroperasi di Admin Portal dan tidak dapat mengakses Organizer Workspace.');
        }

        if (! $user->isOrganizer()) {
            return redirect()->route('participant.become-organizer')
                ->with('info', 'Ajukan dan aktifkan status Organizer terlebih dahulu untuk mengakses Organizer Workspace.');
        }

        return $next($request);
    }
}
