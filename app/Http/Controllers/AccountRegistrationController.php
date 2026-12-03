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
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('users', 'name')->where(
                    fn ($query) => $query->where('status', '!=', 'rejected')
                ),
            ],
            'password' => ['required', 'string', 'min:10', 'max:255'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $user = User::where('name', $data['name'])->first();

        if ($user) {
            $user->update([
                ...$data,
                'status' => 'pending',
            ]);
        } else {
            User::create([
                ...$data,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('home')->with('registration_submitted', true);
    }
}
