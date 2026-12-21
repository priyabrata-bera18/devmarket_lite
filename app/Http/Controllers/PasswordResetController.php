<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetMail;
use App\Models\Admin;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    protected const EXPIRE_MINUTES = 60;

    public function showForgotForm(Request $request): View
    {
        $broker = $request->query('type') === 'admin' ? 'admins' : 'registrations';

        return view('auth.forgot-password', [
            'broker' => $broker,
        ]);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'broker' => ['nullable', 'in:registrations,admins'],
        ]);

        $email = strtolower(trim($validated['email']));
        $broker = $validated['broker'] ?? 'registrations';

        $account = $broker === 'admins'
            ? Admin::where('email', $email)->first()
            : Registration::where('email', $email)->first();

        // Always return generic message to prevent account enumeration
        $genericMessage = 'If an account exists with this email address, password reset instructions have been sent.';

        if (!$account) {
            return back()->with('status', $genericMessage);
        }

        $plainToken = Str::random(64);
        $table = (string) config('auth.passwords.registrations.table', 'password_reset_tokens');

        DB::table($table)->updateOrInsert(
            ['email' => $broker . ':' . $email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $plainToken,
            'email' => $email,
            'type' => $broker === 'admins' ? 'admin' : 'user',
        ]);

        Mail::to($account->email)->send(new PasswordResetMail(
            userName: (string) ($account->name ?? 'User'),
            resetUrl: $resetUrl,
            expireMinutes: self::EXPIRE_MINUTES,
        ));

        return back()->with('status', $genericMessage);
    }

    public function showResetForm(Request $request, string $token): View
    {
        $broker = $request->query('type') === 'admin' ? 'admins' : 'registrations';

        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
            'broker' => $broker,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $broker = (string) ($request->input('broker', 'registrations'));
        $minLength = $broker === 'admins' ? 12 : 8;

        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'broker' => ['nullable', 'in:registrations,admins'],
            'password' => ['required', 'string', 'min:' . $minLength, 'confirmed'],
        ]);

        $email = strtolower(trim($validated['email']));
        $broker = $validated['broker'] ?? 'registrations';
        $table = (string) config('auth.passwords.registrations.table', 'password_reset_tokens');
        $key = $broker . ':' . $email;

        $record = DB::table($table)->where('email', $key)->first();

        if (!$record) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This password reset link is invalid or has already been used.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(self::EXPIRE_MINUTES)->isPast()) {
            DB::table($table)->where('email', $key)->delete();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This password reset link has expired. Please request a new one.']);
        }

        if (!Hash::check($validated['token'], $record->token)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This password reset link is invalid.']);
        }

        $account = $broker === 'admins'
            ? Admin::where('email', $email)->first()
            : Registration::where('email', $email)->first();

        if (!$account) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Unable to find an account for this email address.']);
        }

        $updates = ['password' => Hash::make($validated['password'])];
        if (\Illuminate\Support\Facades\Schema::hasColumn($account->getTable(), 'remember_token')) {
            $updates['remember_token'] = Str::random(60);
        }
        $account->forceFill($updates)->save();

        // Invalidate token immediately to prevent reuse
        DB::table($table)->where('email', $key)->delete();

        $loginRoute = $broker === 'admins' ? 'admin.login' : 'login';

        return redirect()->route($loginRoute)->with('success', 'Your password has been reset successfully. Please sign in with your new password.');
    }
}
