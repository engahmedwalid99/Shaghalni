<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\SendEmailOtpAction;
use App\Actions\Auth\VerifyEmailOtpAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()?->email_verified_at !== null) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-email');
    }

    public function verify(Request $request, VerifyEmailOtpAction $action): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'يرجى إدخال رمز التحقق.',
            'code.digits' => 'رمز التحقق يجب أن يتكون من 6 أرقام.',
        ]);

        $action->execute($request->user(), (string) $request->input('code'), 'verify_email');

        return redirect()->route('dashboard')
            ->with('status', 'تم التحقق من بريدك الإلكتروني بنجاح.');
    }

    public function resend(Request $request, SendEmailOtpAction $sendOtp): RedirectResponse
    {
        $user = $request->user();

        if ($user->email_verified_at !== null) {
            return redirect()->route('dashboard');
        }

        $sendOtp->execute($user, $user->email, 'verify_email');

        return back()->with('status', 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.');
    }
}
