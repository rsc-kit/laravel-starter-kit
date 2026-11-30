<?php

namespace App\Rsc\Actions;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Laravel\Fortify\Http\Controllers\ConfirmablePasswordController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\Http\Requests\SendPasswordResetLinkRequest;

/**
 * Forgetting, resetting and confirming a password, through Fortify's own
 * controllers: what each answers - the status, the errors, the redirect - is
 * Fortify's.
 */
class Password
{
    // Six a minute from one address, counted before anyone is looked up; the
    // answer after that is the same whether or not the address is an account's.
    #[Middleware('guest')]
    #[Middleware('throttle:6,1')]
    public function email(SendPasswordResetLinkRequest $request, PasswordResetLinkController $fortify): Responsable
    {
        return $fortify->store($request);
    }

    #[Middleware('guest')]
    public function reset(Request $request, NewPasswordController $fortify): Responsable
    {
        return $fortify->store($request);
    }

    // A session someone else is holding is not a place to guess from.
    #[Middleware('auth')]
    #[Middleware('throttle:6,1')]
    public function confirm(Request $request, ConfirmablePasswordController $fortify): Responsable
    {
        return $fortify->store($request);
    }
}
