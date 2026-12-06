<?php

namespace App\Http\Middleware;

use App\Models\StudentProfile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user || !in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if ($user->role === 'mahasiswa') {
            $student = StudentProfile::where('user_id', $user->id)->first();

            if (!$student || $student->status !== 'aktif') {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Akun mahasiswa tidak aktif atau belum terdaftar.',
                    ]);
            }
        }

        return $next($request);
    }
}
