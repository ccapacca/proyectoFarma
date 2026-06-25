<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
        }

        if ($role = $request->role) {
            $query->where('role', $role);
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('orders', 'prescriptions', 'addresses');
        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'role'  => 'required|in:cliente,vendedor,repartidor,admin',
        ]);

        $old = $user->toArray();
        $user->update($request->only('name', 'phone', 'role'));

        AuditLog::record('user_updated', 'users', $user->id, $old, $request->only('name', 'phone', 'role'));

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    public function suspend(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'No puedes suspenderte a ti mismo.');

        $user->update(['status' => 'suspendido']);

        AuditLog::record('user_suspended', 'users', $user->id);

        return back()->with('success', "Usuario '{$user->name}' suspendido.");
    }

    public function activate(User $user)
    {
        $user->update(['status' => 'activo']);

        AuditLog::record('user_activated', 'users', $user->id);

        return back()->with('success', "Usuario '{$user->name}' reactivado.");
    }

    public function sendInvite(Request $request)
    {
        $request->validate([
            'email'  => 'required|email|unique:users,email',
            'role'   => 'required|in:vendedor,repartidor,admin',
            'name'   => 'required|string|max:255',
        ]);

        $tempPassword = Str::random(12);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => '000000000',
            'password' => Hash::make($tempPassword),
            'role'     => $request->role,
            'status'   => 'activo',
            'email_verified_at' => now(),
        ]);

        AuditLog::record('user_invited', 'users', $user->id, null, ['role' => $request->role]);

        return back()->with('success', "Invitación enviada a {$request->email}. Contraseña temporal: {$tempPassword}");
    }
}
