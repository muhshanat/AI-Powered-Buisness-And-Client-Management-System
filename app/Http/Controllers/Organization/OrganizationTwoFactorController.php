<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class OrganizationTwoFactorController extends Controller
{
    public function setup()
    {
        $user = auth('organization')->user();

        abort_unless($user, 403);

        if ($user->google2fa_enabled) {
            return redirect()
                ->route('organization.settings.index')
                ->with('info', 'Two factor authentication is already enabled.');
        }

       $secret = app(Google2FA::class)->generateSecretKey();

$user->forceFill([
    'google2fa_secret' => $secret,
])->save();


        if (! $secret) {
            $secret = app(Google2FA::class)->generateSecretKey();

            $user->forceFill([
                'google2fa_secret' => $secret,
            ])->save();
        }

        $issuer = config('app.name', 'Tanova Flow');
        $account = $user->email ?: $user->name;
        $otpauthUrl = app(Google2FA::class)->getQRCodeUrl(
            $issuer,
            $account,
            $secret
        );

        return view('organization.settings.two-factor-setup', [
            'secret' => $secret,
            'otpauthUrl' => $otpauthUrl,
        ]);
    }

    public function enable(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = auth('organization')->user();

        abort_unless($user, 403);

        $secret = $user->google2fa_secret;

        if (! $secret || ! app(Google2FA::class)->verifyKey($secret, $validated['code'])) {
            return back()
                ->withErrors(['code' => 'That code is incorrect. Try again.'])
                ->withInput();
        }

        $user->forceFill([
            'google2fa_enabled' => true,
        ])->save();

        session(['organization_2fa_verified' => true]);

        return redirect()
            ->route('organization.settings.index')
            ->with('success', 'Two factor authentication is now enabled.');
    }

    public function showVerify()
    {
        return view('organization.auth.two-factor-verify');
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = auth('organization')->user();

        abort_unless($user, 403);

        if (
            ! $user->google2fa_enabled ||
            ! $user->google2fa_secret ||
            ! app(Google2FA::class)->verifyKey(
                $user->google2fa_secret,
                $validated['code']
            )
        ) {
            return back()
                ->withErrors(['code' => 'That code is incorrect. Try again.'])
                ->withInput();
        }

        session(['organization_2fa_verified' => true]);

        return redirect()->intended(route('organization.dashboard'));
    }

    public function disable(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = auth('organization')->user();

        abort_unless($user, 403);

        if (
            ! $user->google2fa_secret ||
            ! app(Google2FA::class)->verifyKey(
                $user->google2fa_secret,
                $validated['code']
            )
        ) {
            return back()
                ->withErrors(['code' => 'That code is incorrect. Try again.'])
                ->withInput();
        }

        $user->forceFill([
            'google2fa_secret' => null,
            'google2fa_enabled' => false,
        ])->save();

        session()->forget('organization_2fa_verified');

        return redirect()
            ->route('organization.settings.index')
            ->with('success', 'Two factor authentication is now disabled.');
    }
}