<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AttendanceMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {

        $user = auth()->user();

        // Jika belum login
        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized. Silakan login terlebih dahulu.'
            ], 401);
        }

        $request->merge([
            'employee_id' => $user->id,
            'data_user' => $user,
        ]);
        $pakaiPilihan = (bool) $user->is_location_dinamis && $request->filled('location_id');

        if (!$pakaiPilihan) {
            $request->merge(['location_id' => $user->location]);
        }

        return $next($request);
    }
}