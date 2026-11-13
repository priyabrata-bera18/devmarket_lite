<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationOtpMail;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource (Step 1-3 Progressive Registration).
     */
    public function create()
    {
        return view('user.register');
    }

    /**
     * Step 1: Validate Account Details and Send OTP.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'role' => 'required|in:developer,buyer',
            'name' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|unique:registrations,email',
            'phone' => 'required|digits:10',
        ]);

        // Generate dynamic 6-digit OTP
        $otp = random_int(100000, 999999);

        // Store OTP and temporary registration information in Session
        session([
            'registration_data' => $validation,
            'registration_otp' => (string) $otp,
            'otp_expires_at' => now()->addMinutes(10),
            'email_verified' => false,
        ]);

        // Send OTP email with error handling
        try {
            $this->sendMail($request->email, (string) $otp);
        } catch (\Exception $e) {
            Log::error('Registration OTP email sending failed: ' . $e->getMessage());

            session()->forget(['registration_otp', 'otp_expires_at', 'registration_data', 'email_verified']);

            return redirect()->back()->withInput()->with('failed', 'Unable to send the verification email. Please try again.');
        }

        return redirect()->route('user.register')->with('otp_sent', true)->with('success', 'A 6-digit otp has been sent to your email.');
    }

    /**
     * Step 2: Verify Submitted OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Please enter the 6-digit OTP.',
            'otp.digits' => 'The otp must be exactly 6 digits.',
        ]);

        $sessionOtp = session('registration_otp');
        $expiresAt = session('otp_expires_at');
        $regData = session('registration_data');

        if (!$sessionOtp || !$regData) {
            return redirect()->route('user.register')->with('failed', 'Session expired. Please re-enter your registration details.');
        }

        if ($expiresAt && now()->greaterThan($expiresAt)) {
            return redirect()->back()->with('otp_error', 'The verification code has expired. Please request a new OTP.')->with('failed', 'The verification code has expired. Please request a new OTP.');
        }

        if (trim((string) $request->otp) !== trim((string) $sessionOtp)) {
            return redirect()->back()
                ->with('otp_error', 'Invalid verification code. Please check and try again.')
                ->with('failed', 'Invalid verification code. Please check and try again.');
        }

        // OTP is valid: mark email as verified and clear OTP keys from session
        session([
            'email_verified' => true,
        ]);
        session()->forget(['registration_otp', 'otp_expires_at']);

        return redirect()->route('user.register')->with('otp_verified', true)->with('success', 'Email verified successfully! Please complete your profile.');
    }

    /**
     * Step 3: Complete Registration (Password, Profile Image, and User Creation).
     */
    public function completeRegistration(Request $request)
    {
        $regData = session('registration_data');
        $emailVerified = session('email_verified');

        if (!$regData || !$emailVerified) {
            return redirect()->route('user.register')
                ->with('failed', 'Please verify your email before completing your profile.');
        }

        $request->validate([
            'password' => 'required|string|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $userData = [
            'role' => $regData['role'],
            'name' => $regData['name'],
            'email' => $regData['email'],
            'phone' => $regData['phone'],
            'password' => Hash::make($request->password),
            'status' => true,
            'email_verified_at' => now(),
            'image' => null,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid('users_') . '.' . $file->getClientOriginalExtension();
            $uploadPath = public_path('uploads');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file->move($uploadPath, $filename);
            $userData['image'] = $filename;
        }

        $created = Registration::create($userData);

        if ($created) {
            session()->forget(['registration_data', 'registration_otp', 'otp_expires_at', 'email_verified']);

            return redirect()->route('user.register')
                ->with('account_created', true)
                ->with('success', 'Your account has been created successfully!');
        }

        return redirect()->back()
            ->with('failed', 'Failed to create account. Please try again.');
    }

    /**
     * Resend a fresh OTP to the user's email.
     */
    public function resendOtp(Request $request)
    {
        $regData = session('registration_data');

        if (!$regData || empty($regData['email'])) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration session expired. Please start over.'
                ], 422);
            }
            return redirect()->route('user.register')
                ->with('failed', 'Registration session expired. Please start over.');
        }

        $newOtp = random_int(100000, 999999);

        session([
            'registration_otp' => (string) $newOtp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            $this->sendMail($regData['email'], (string) $newOtp);
        } catch (\Exception $e) {
            Log::error('Resend OTP email failed: ' . $e->getMessage());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to resend verification email. Please try again.'
                ], 500);
            }

            return redirect()->back()
                ->with('otp_sent', true)
                ->with('failed', 'Unable to resend verification email. Please try again.');
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'A new 6-digit verification code has been sent to your email.'
            ]);
        }

        return redirect()->back()
            ->with('otp_sent', true)
            ->with('success', 'A new 6-digit verification code has been sent to your email.');
    }

    /**
     * Send OTP verification email dynamically.
     */
    private function sendMail(string $email, string $otp): void
    {
        Mail::to($email)->send(
            new RegistrationOtpMail($otp)
        );
    }

    public function login()
    {
        return view('user.login');
    }

    // User Login action
    public function loginStore(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $userData = Registration::where('email', $request->email)->exists();

        if ($userData) {

            $login_data = [
                'email' => $request->email,
                'password' => $request->password
            ];

            if (Auth::guard('test')->attempt($login_data)) {

                $user = Auth::guard('test')->user();
                if ($user && $user->country_code && $user->currency_code) {
                    session([
                        'preferred_country' => $user->country_code,
                        'preferred_currency' => $user->currency_code,
                    ]);
                }

                if ($user->role === 'developer') {
                    return redirect()->route('home.index');
                }

                if ($user->role === 'buyer') {
                    return redirect()->route('home.index');
                }
            } else {
                return back()->with('failed', 'Invalid email or password');
            }
        }
        return back()->with('failed', 'Invalid email or password');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::guard('test')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home.index');
    }

    // User Profile
    public function edit()
    {
        $user = Auth::guard('test')->user();
        return view('user.profile', compact('user'));
    }

    // Update Profile Information
    public function update(Request $request, string $id)
    {

        $user = Auth::guard('test')->user();

        if (!$user || $user->id != $id) {
            return redirect()
                ->route('login')
                ->with('failed', 'Please login to update your profile.');
        }

        // 3. Form validation
        $validated = $request->validate([
            'name' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
            'phone' => 'required|digits:10',
            'country_code' => 'nullable|string|max:10',
            'currency_code' => 'nullable|string|max:10',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 4. Basic information update
        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->country_code = $validated['country_code'] ?? $user->country_code;
        $user->currency_code = $validated['currency_code'] ?? $user->currency_code;

        // 5. Image upload
        if ($request->hasFile('image')) {

            // Old image
            $oldImage = $user->image;

            // New image
            $image = $request->file('image');

            $imageName = 'users_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            // Upload folder
            $uploadPath = public_path('uploads');

            // Upload new image
            $image->move($uploadPath, $imageName);

            // Save new image name
            $user->image = $imageName;

            // Delete old image
            if (
                !empty($oldImage) &&
                file_exists($uploadPath . '/' . $oldImage)
            ) {
                unlink($uploadPath . '/' . $oldImage);
            }
        }

        // 6. Save everything
        $user->save();

        // 7. Update currency session
        session([
            'preferred_country' => $user->country_code,
            'preferred_currency' => $user->currency_code,
        ]);

        // 8. Back to profile
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
