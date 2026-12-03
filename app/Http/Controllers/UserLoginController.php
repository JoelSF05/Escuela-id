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
            'name' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = User::where('name', $data['name'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['login' => 'El nombre o la contraseña no son correctos.'])
                ->withInput(['auth_mode' => 'login', 'login_name' => $data['name']]);
        }

        if ($user->status !== 'approved') {
            $message = $user->status === 'pending'
                ? 'Tu registro está pendiente de revisión por la administración.'
                : 'Esta cuenta no está habilitada para iniciar sesión.';

            return back()
                ->withErrors(['login' => $message])
                ->withInput(['auth_mode' => 'login', 'login_name' => $data['name']]);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('show_id_card', true);
    }
}
