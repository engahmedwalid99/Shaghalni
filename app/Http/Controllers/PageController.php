<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function howItWorks(SettingsService $settings): View
    {
        return view('pages.how-it-works', [
            'commissionPercent' => $this->commissionPercent($settings),
            'holdDays' => $settings->holdBusinessDays(),
        ]);
    }

    public function pricing(SettingsService $settings): View
    {
        return view('pages.pricing', [
            'commissionBps' => $settings->commissionRateBps(),
            'commissionPercent' => $this->commissionPercent($settings),
            'egpRatePiasters' => $settings->egpRatePiasters(),
            'withdrawalMinCents' => $settings->withdrawalMinCents(),
            'holdDays' => $settings->holdBusinessDays(),
        ]);
    }

    public function faq(SettingsService $settings): View
    {
        return view('pages.faq', [
            'commissionPercent' => $this->commissionPercent($settings),
            'holdDays' => $settings->holdBusinessDays(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function escrow(SettingsService $settings): View
    {
        return view('pages.escrow', [
            'holdDays' => $settings->holdBusinessDays(),
            'cooldownHours' => $settings->securityCooldownHours(),
        ]);
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(ContactRequest $request): RedirectResponse
    {
        ContactMessage::query()->create([
            'user_id' => $request->user()?->id,
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'subject' => $request->validated('subject'),
            'message' => $request->validated('message'),
        ]);

        return back()->with('status', 'تم استلام رسالتك بنجاح، وسيتواصل معك فريق الدعم قريبًا.');
    }

    private function commissionPercent(SettingsService $settings): string
    {
        $bps = $settings->commissionRateBps();

        return number_format($bps / 100, $bps % 100 === 0 ? 0 : 2);
    }
}
