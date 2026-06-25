<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\EmailVerification;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function __construct(private EmailService $emailService) {}

    public function show()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => 'cliente',
            'status'   => 'registrado',
        ]);

        $token = Str::random(64);
        EmailVerification::create([
            'user_id'    => $user->id,
            'token'      => $token,
            'expires_at' => now()->addHours(24),
        ]);

        $this->emailService->sendVerificationEmail($user, $token);

        return redirect()->route('login')
            ->with('success', 'Cuenta creada exitosamente. Revisa tu correo para verificar tu cuenta.');
    }

    public function verifyEmail(string $token)
    {
        $verification = EmailVerification::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        $user = $verification->user;
        $user->update([
            'status'            => 'activo',
            'email_verified_at' => now(),
        ]);

        $verification->delete();

        auth()->login($user);

        return redirect()->route('dashboard')
            ->with('success', '¡Correo verificado! Bienvenido a Farmacia Universal.');
    }

    public function verificationNotice()
    {
        return view('auth.verify-email');
    }
}
