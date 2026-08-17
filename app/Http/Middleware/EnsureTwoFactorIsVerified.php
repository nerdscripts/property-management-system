<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTwoFactorIsVerified {
    public function handle(Request $request, Closure $next) {
        $user = $request->user();
        if($user && $user->two_factor_secret) {
            if(!$request->session()->get('2fa_verified', false)) {
                return redirect()->route('2fa.verify.show');
            }
        }
        return $next($request);
    }
}
