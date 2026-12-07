<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Show the admin account settings page.
     */
    public function edit(Request $request): View
    {
        return view('admin.settings', [
            'admin' => $request->user(),
        ]);
    }

    /**
     * Update the authenticated admin's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $admin = $request->user();
        $admin->password = Hash::make($validated['password']);
        $admin->save();

        $request->session()->regenerate();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Admin password updated successfully.');
    }
}
