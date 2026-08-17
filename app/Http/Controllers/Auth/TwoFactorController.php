<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller {
    public function showSetup(Request $request) {
        $user = $request->user();
        $google2fa = new Google2FA();
        $secret = $user->two_factor_secret ? Crypt::decrypt($user->two_factor_secret) : $google2fa->generateSecretKey();
        session(['2fa_secret' => $secret]);
        $qr = $google2fa->getQRCodeInline(config('app.name'), $user->email, $secret);
        return view('auth.2fa.setup', compact('qr','secret'));
    }

    public function confirm(Request $request) {
        $request->validate(['code'=>'required']);
        $user = $request->user();
        $google2fa = new Google2FA();
        $secret = session('2fa_secret');
        if(!$secret) return back()->withErrors(['code'=>'2FA secret not found in session. Try again.']);
        $valid = $google2fa->verifyKey($secret, $request->input('code'));
        if(!$valid) return back()->withErrors(['code'=>'Invalid 2FA code.']);
        $user->two_factor_secret = Crypt::encrypt($secret);
        $codes = collect(range(1,8))->map(fn($i)=>Str::random(10))->toArray();
        $user->two_factor_recovery_codes = Crypt::encrypt(json_encode($codes));
        $user->save();
        activity()->causedBy($user)->log('enabled 2FA');
        session()->forget('2fa_secret');
        return redirect()->route('dashboard')->with('success','Two-factor authentication enabled. Store recovery codes safely.');
    }

    public function verify(Request $request) {
        $request->validate(['code'=>'required']);
        $user = Auth::user();
        if(!$user || !$user->two_factor_secret) return redirect()->route('login');
        $google2fa = new Google2FA();
        $secret = Crypt::decrypt($user->two_factor_secret);
        $valid = $google2fa->verifyKey($secret, $request->input('code'));
        if($valid) {
            session(['2fa_verified' => true]);
            return redirect()->intended(route('dashboard'));
        }
        $recovery = json_decode(Crypt::decrypt($user->two_factor_recovery_codes), true);
        if(in_array($request->input('code'), $recovery)){
            $recovery = array_values(array_diff($recovery, [$request->input('code')]));
            $user->two_factor_recovery_codes = Crypt::encrypt(json_encode($recovery));
            $user->save();
            session(['2fa_verified' => true]);
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors(['code'=>'Invalid 2FA or recovery code.']);
    }
}
