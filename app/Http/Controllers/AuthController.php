<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /** Log the user in (or create them) using name + phone number. */
    public function login(StoreLoginRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('phone', $validated['phone'])->first();

        if ($user) {
            // Keep the display name up to date if it changed.
            if ($user->name !== $validated['name']) {
                $user->update(['name' => $validated['name']]);
            }
        } else {
            $user = User::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->intended(route('comments.index'))
            ->with('success', 'Berhasil masuk. Selamat datang, '.$user->name.'!');
    }

    /** Log the user out and clear the session. */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah keluar.');
    }
}
