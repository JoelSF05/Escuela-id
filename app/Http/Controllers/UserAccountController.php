<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAccountController extends Controller
{
    public function card(): View
    {
        return view('account.card', [
            'user' => Auth::guard('web')->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('usuarios', 'email')->ignore($user->id),
            ],
            'celular' => ['required', 'string', 'max:20'],
            'participacion' => ['required', 'string', Rule::in(['Comunidad ID', 'Voluntariado'])],
        ]);

        $user->update($data);

        return redirect()
            ->route('account.card')
            ->with('profile_status', 'Tus datos personales se actualizaron correctamente.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();

        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $directory = public_path('uploads/avatars');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        if ($user->avatar) {
            $oldPath = public_path($user->avatar);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $file = $request->file('avatar');
        $filename = 'avatar-'.$user->id.'-'.time().'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        $user->update([
            'avatar' => 'uploads/avatars/'.$filename,
        ]);

        return redirect()
            ->route('account.card')
            ->with('avatar_status', 'Tu foto de perfil se actualizó correctamente.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'current_password' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:10', 'max:255', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()
                ->withErrors(['current_password' => 'La contraseña actual no es correcta.'], 'passwordUpdate');
        }

        $user->update([
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('account.card')
            ->with('password_status', 'Tu contraseña se actualizó correctamente.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
