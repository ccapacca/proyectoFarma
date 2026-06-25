<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Demasiados intentos fallidos. Por favor espera {$seconds} segundos.",
            ]);
        }

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 900); // 15 minutes

            AuditLog::record(
                'login_failed',
                'users',
                null,
                null,
                ['email' => $request->email, 'ip' => $request->ip()]
            );

            return back()->withErrors(['email' => 'Credenciales incorrectas.'])->withInput($request->except('password'));
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->status === 'suspendido') {
            Auth::logout();
            return back()->withErrors(['email' => 'Tu cuenta está suspendida. Contacta con soporte.']);
        }

        AuditLog::record('login_success', 'users', $user->id);

        return redirect()->intended($this->redirectAfterLogin($user));
    }

    private function redirectAfterLogin($user): string
    {
        return match($user->role) {
            'admin'      => route('admin.dashboard'),
            'vendedor'   => route('vendor.prescriptions'),
            'repartidor' => route('deliveries.today'),
            default      => route('dashboard'),
        };
    }

    public function logout(Request $request)
    {
        AuditLog::record('logout', 'users', auth()->id());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Has cerrado sesión correctamente.');
    }
}
