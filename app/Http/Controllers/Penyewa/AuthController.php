<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\TenantAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Property $property): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isPenyewa()
                ? redirect()->route('penyewa.dashboard')
                : redirect('/admin');
        }

        return view('penyewa.auth.login', [
            'property' => $property,
            'owner' => $property->owner(),
        ]);
    }

    public function login(Request $request, Property $property): RedirectResponse
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = TenantAccount::findForLogin($data['identifier']);

        $valid = $user !== null
            && $user->isPenyewa()
            && $user->is_active !== false
            && Hash::check($data['password'], $user->password);

        if ($valid) {
            $valid = $user->penghuni
                ?->contracts()
                ->where('property_id', $property->id)
                ->exists() ?? false;
        }

        if (! $valid) {
            throw ValidationException::withMessages([
                'identifier' => 'Nomor HP atau password tidak cocok dengan penyewa properti ini.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('penyewa.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
