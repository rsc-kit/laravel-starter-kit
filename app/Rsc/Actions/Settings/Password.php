<?php

namespace App\Rsc\Actions\Settings;

use App\Http\Requests\Settings\PasswordUpdateRequest;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

/** Changing the password from the security settings page. */
#[Middleware('auth')]
#[Middleware('verified')]
class Password
{
    /**
     * The message is the answer, and the form that posted it shows it: the
     * page has nothing to show for a changed password, so nothing renders.
     */
    #[Middleware('throttle:6,1')]
    public function update(PasswordUpdateRequest $request): string
    {
        $user = $request->user();

        $user->update([
            'password' => $request->password,
        ]);

        // This session stays: `auth` signs out one begun under a password
        // the user no longer has, and this is the one that changed it.
        session()->put(
            'password_hash_'.Auth::getDefaultDriver(),
            Auth::guard()->hashPasswordForCookie($user->getAuthPassword()),
        );

        return __('Password updated.');
    }
}
