<?php

namespace App\Http\Controllers;

use App\Models\AdminOtp;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $otp = rand(100000, 999999);

        try {

            // Send plain text mail with OTP
            Mail::raw("Your OTP code is for register as admin is : $otp", function ($message) use ($validatedData) {
                $message->to($validatedData['email'])
                    ->subject('Your OTP Code');
            });
            // Save OTP only if mail sent
            $otpEntry = new AdminOtp();
            $otpEntry->email = $validatedData['email'];
            $otpEntry->password = Hash::make($validatedData['password']);
            $otpEntry->otp = $otp;
            $otpEntry->save();

            return redirect()->route('admin.otp')->with('success', 'Email Is Sent Succesfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send OTP. Please try again.');
        }

    }

    public function admin_verify_otp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        // Find OTP entry
        $otpEntry = AdminOtp::where('otp', $request->otp)->first();

        if ($otpEntry) {
            // if otp is valid sending notification mail to superadmin
            Mail::raw("User with email: {$otpEntry->email} has registered with admin role.", function ($message) {
                $message->to("nitish.digirush@gmail.com") // fixed the typo in email too
                    ->subject('Admin Registration Notification Email for PrinterIT Help');
            });


            // Save to users table
            $user = new User();
            $user->name = 'admin';
            $user->role = 'admin';
            $user->email = $otpEntry->email;
            $user->password = $otpEntry->password; // already hashed
            $user->save();

            // Delete OTP entry
            $otpEntry->delete();

            return redirect()->route('login')->with('success', 'Account created successfully. You can now log in.');
        } else {
            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }
    }

    // to update admin password
    public function updatePassword(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Find the user with admin role
        $user = User::where('email', $validatedData['email'])
            ->where('role', 'admin') // assuming role column exists
            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No admin found with this email.']);
        }

        $newPassword = $validatedData['password'];

        // Send mail to superadmin BEFORE updating
        Mail::raw("The admin with email {$user->email} has updated the password to: {$newPassword}", function ($message) {
            $message->to("nitish.digirush@gmail.com")
                ->subject('Admin Password Update Notification in PrinterITHelp');
        });

        // Update password
        $user->password = Hash::make($newPassword);
        $user->save();

        return redirect()->route('login')->with('success', 'Password updated successfully.');
    }

    public function admin_otp()
    {
        return view('admin.auth.admin_otp');
    }

    public function admin_forgot()
    {
        return view('admin.auth.forgot_password');
    }
}
