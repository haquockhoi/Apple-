<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use Throwable;

class AccountTwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TotpService $totpService)
    {
    }

    public function show(Request $request): View|RedirectResponse
    {
        if (!$request->user()?->two_factor_enabled) {
            return redirect()->route('dashboard');
        }

        if ($request->session()->has('account_two_factor_verified_at')) {
            return redirect()->intended(route('dashboard'));
        }

        return view('auth.account-two-factor-challenge', ['user' => $request->user()]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30'],
            'recovery_code' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();
        $verified = false;

        if (!empty($validated['code'])) {
            try {
                $secret = Crypt::decryptString((string) $user->two_factor_secret);
                $verified = $this->totpService->verify($secret, $validated['code']);
            } catch (Throwable) {
                $verified = false;
            }
        }

        if (!$verified && !empty($validated['recovery_code'])) {
            $verified = $this->consumeRecoveryCode($user, $validated['recovery_code']);
        }

        if (!$verified) {
            return back()->withErrors(['code' => 'Mã xác thực hoặc mã khôi phục không đúng.'])->withInput();
        }

        $request->session()->put('account_two_factor_verified_at', now()->timestamp);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function consumeRecoveryCode($user, string $input): bool
    {
        try {
            $codes = json_decode(Crypt::decryptString((string) $user->two_factor_recovery_codes), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return false;
        }

        $needle = strtoupper(trim($input));
        $index = collect($codes)->search(fn ($code) => hash_equals(strtoupper((string) $code), $needle));
        if ($index === false) {
            return false;
        }

        unset($codes[$index]);
        $user->forceFill([
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode(array_values($codes), JSON_THROW_ON_ERROR)),
        ])->save();

        return true;
    }
}
