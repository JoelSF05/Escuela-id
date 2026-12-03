<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'users' => User::where('rol', 'usuario')
                ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        if ($user->status !== 'pending') {
            return back()->withErrors([
                'approval' => 'Solo se pueden revisar cuentas pendientes.',
            ]);
        }

        $user->update(['status' => $data['status']]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status_message', $data['status'] === 'approved'
                ? 'Usuario aprobado. Ya puede acceder a su ID Card.'
                : 'Registro rechazado.');
    }
}
