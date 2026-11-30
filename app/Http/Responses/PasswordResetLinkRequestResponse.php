<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Password;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;

/**
 * What a request for a reset link is answered when no link was sent: the
 * same as when one was.
 *
 * Fortify's own says why - "We can't find a user with that email address.",
 * or "Please wait before retrying." for an account sent one a moment ago -
 * and either tells whoever asked whether the address is an account's. The
 * form is not a way to ask who is here.
 */
class PasswordResetLinkRequestResponse implements FailedPasswordResetLinkRequestResponse
{
    public function __construct(protected string $status) {}

    public function toResponse($request)
    {
        return app(SuccessfulPasswordResetLinkRequestResponse::class, ['status' => Password::RESET_LINK_SENT])
            ->toResponse($request);
    }
}
