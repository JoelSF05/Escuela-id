<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountRegistrationController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('usuarios', 'email')->where(
                    fn ($query) => $query->where('status', '!=', 'rejected')
                ),
            ],
            'celular' => ['required', 'string', 'max:20'],
            'participacion' => ['required', 'string', Rule::in(['Comunidad ID', 'Voluntariado'])],
            'password' => ['required', 'string', 'min:10', 'max:255'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user) {
            $user->update([
                ...$data,
                'rol' => 'usuario',
                'status' => 'pending',
            ]);
        } else {
            User::create([
                ...$data,
                'rol' => 'usuario',
                'status' => 'pending',
            ]);
        }

        return redirect()->route('home')->with('registration_submitted', true);
    }
}
