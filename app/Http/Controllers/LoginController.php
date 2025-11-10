<?php
namespace App\Http\Controllers;

use App\Models\AdminOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }
    public function login_otp()
    {
        return view('admin.auth.login-otp');
    }

    public function login(Request $request)
    {
        $validatedData = $request->validate([
            'email'    => 'required|string|email|max:255',
            'password' => 'required|string',
        ]);

        if (Auth::validate($validatedData)) {
            $user = User::where('email', $request->email)->first();

            if ($user && $user->role === 'admin' ||  $user->role === 'super_admin') {
                $otp = rand(111111, 999999);
                // Save OTP
                $data        = new AdminOtp();
                $data->email = $request->email;
                $data->otp   = $otp;
                $data->save();

                // Send OTP to admin emails
                $adminEmails = [
                    'deepak.digirush@gmail.com',
                    'anudeol054@gmail.com',
                    'nitish.digirush@gmail.com',
                ];

                Mail::raw("Hello,\n\nAn admin is trying to log in to Printer It Help.\n\nEmail: {$user->email}\nOTP for verification: {$otp}", function ($message) use ($adminEmails) {
                    $message->to($adminEmails)
                        ->subject('Admin OTP Login Alert - Printer It Help');
                });
                session(['admin_login_id' => $user->id]);

                return redirect()->route('login.otp');
            }

            return back()->withErrors(['email' => 'Access denied. Only admins can log in here.'])->withInput();
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    public function login_otp_verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        $otpEntry = AdminOtp::where('otp', $request->otp)->first();
        if ($otpEntry) {
            $user = User::where('email', $otpEntry->email)->first();

            if ($user) {
                $otpEntry->delete();
                Auth::login($user);
                return redirect()->route('admindashboard')->with('success', 'Login Successfully');
            }

            return back()->withErrors(['otp' => 'User not found.']);
        } else {
            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}
