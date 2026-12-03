<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserLoginController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['login' => 'El correo o la contraseña no son correctos.'])
                ->withInput(['auth_mode' => 'login', 'login_email' => $data['email']]);
        }

        if ($user->status !== 'approved') {
            $message = $user->status === 'pending'
                ? 'Tu registro está pendiente de revisión por la administración.'
                : 'Esta cuenta no está habilitada para iniciar sesión.';

            return back()
                ->withErrors(['login' => $message])
                ->withInput(['auth_mode' => 'login', 'login_email' => $data['email']]);
        }

        Auth::guard('web')->login($user);
        if ($user->rol === 'admin') {
            Auth::guard('admin')->login($user);
        }
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
