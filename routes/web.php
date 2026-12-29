<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Client;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealActionController;
use App\Http\Controllers\Freelancer;
use App\Http\Controllers\FreelancerProfileController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/health/ready', [HealthController::class, 'ready'])->name('health.ready');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects', [ProjectController::class, 'index'])->middleware('throttle:search')->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/freelancers', [FreelancerProfileController::class, 'index'])->middleware('throttle:search')->name('freelancers.index');
Route::get('/freelancers/{user}', [FreelancerProfileController::class, 'showFreelancer'])->name('freelancers.show');
Route::get('/clients/{user}', [FreelancerProfileController::class, 'showClient'])->name('clients.show');

Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/escrow', [PageController::class, 'escrow'])->name('escrow');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactStore'])->middleware('throttle:5,1')->name('contact.store');

Route::prefix('webhooks')->name('webhooks.')->middleware('throttle:webhooks')->group(function (): void {
    Route::post('/paymob', [WebhookController::class, 'paymob'])->name('paymob');
    Route::post('/paypal', [WebhookController::class, 'paypal'])->name('paypal');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:reset')->name('password.email');
    Route::get('/reset-password/{user}', [PasswordResetController::class, 'resetForm'])->middleware('signed')->name('password.reset');
    Route::post('/reset-password/{user}', [PasswordResetController::class, 'reset'])->middleware(['signed', 'throttle:reset'])->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify', [EmailVerificationController::class, 'verify'])->middleware('throttle:otp')->name('verification.verify');
    Route::post('/email/verify/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:otp')->name('verification.resend');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('media')->name('media.')->middleware('throttle:media')->group(function (): void {
        Route::post('/presign', [MediaController::class, 'presign'])->name('presign');
        Route::put('/upload/{mediaAsset}', [MediaController::class, 'uploadLocal'])->name('upload');
        Route::post('/{mediaAsset}/confirm', [MediaController::class, 'confirm'])->name('confirm');
        Route::get('/{mediaAsset}/view', [MediaController::class, 'view'])->name('view');
    });

    Route::prefix('wallet')->name('wallet.')->group(function (): void {
        Route::get('/', [WalletController::class, 'index'])->name('index');
        Route::post('/topup', [PaymentController::class, 'startWalletTopup'])->middleware('throttle:payments')->name('topup');
        Route::post('/withdrawals', [WalletController::class, 'storeWithdrawal'])->middleware('throttle:withdrawals')->name('withdrawals.store');
    });

    Route::prefix('payments')->name('payments.')->group(function (): void {
        Route::get('/paymob/callback', [PaymentController::class, 'paymobCallback'])->name('paymob.callback');
        Route::get('/paypal/callback', [PaymentController::class, 'paypalCallback'])->name('paypal.callback');
        Route::get('/{payment}/sandbox', [PaymentController::class, 'sandbox'])->name('sandbox');
        Route::post('/{payment}/sandbox', [PaymentController::class, 'sandboxComplete'])->middleware('throttle:payments')->name('sandbox.complete');
        Route::get('/{payment}/result', [PaymentController::class, 'result'])->name('result');
    });

    Route::prefix('messages')->name('messages.')->group(function (): void {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/{conversation}', [MessageController::class, 'show'])->name('show');
        Route::get('/{conversation}/history', [MessageController::class, 'history'])->middleware('throttle:chat')->name('history');
        Route::post('/{conversation}', [MessageController::class, 'store'])->middleware('throttle:chat')->name('store');
        Route::post('/{conversation}/read', [MessageController::class, 'markRead'])->middleware('throttle:chat')->name('read');
        Route::post('/{conversation}/report', [MessageController::class, 'report'])->middleware('throttle:5,1')->name('report');
    });

    Route::prefix('deals/{deal}')->name('deals.')->group(function (): void {
        Route::post('/deliver', [DealActionController::class, 'deliver'])->name('deliver');
        Route::post('/confirm', [DealActionController::class, 'confirm'])->name('confirm');
        Route::post('/revisions', [DealActionController::class, 'revisions'])->name('revisions');
        Route::post('/cancel', [DealActionController::class, 'requestCancel'])->name('cancel');
        Route::post('/cancel/approve', [DealActionController::class, 'approveCancel'])->name('cancel.approve');
        Route::post('/cancel/reject', [DealActionController::class, 'rejectCancel'])->name('cancel.reject');
        Route::post('/pending/withdraw', [DealActionController::class, 'withdrawPending'])->name('pending.withdraw');
        Route::post('/review', [DealActionController::class, 'review'])->name('review');
    });

    Route::prefix('notifications')->name('notifications.')->group(function (): void {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::post('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('settings')->name('settings.')->group(function (): void {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::patch('/profile', [SettingsController::class, 'updateProfile'])->name('profile');
        Route::patch('/avatar', [SettingsController::class, 'updateAvatar'])->name('avatar');
        Route::patch('/password', [SettingsController::class, 'updatePassword'])->name('password');
        Route::patch('/payout', [SettingsController::class, 'updatePayout'])->name('payout');
        Route::post('/role', [SettingsController::class, 'switchRole'])->name('role');
        Route::patch('/notifications', [SettingsController::class, 'updateNotifications'])->name('notifications');
        Route::post('/email', [SettingsController::class, 'requestEmailChange'])->middleware('throttle:otp')->name('email.request');
        Route::post('/email/confirm', [SettingsController::class, 'confirmEmailChange'])->middleware('throttle:otp')->name('email.confirm');
        Route::post('/sessions/logout-all', [SettingsController::class, 'logoutAllDevices'])->name('sessions.logout-all');
        Route::delete('/sessions/{userSession}', [SettingsController::class, 'revokeSession'])->name('sessions.revoke');
    });

    Route::prefix('kyc')->name('kyc.')->group(function (): void {
        Route::get('/', [KycController::class, 'index'])->name('index');
        Route::post('/', [KycController::class, 'store'])->name('store');
    });

    Route::prefix('assessments')->name('assessments.')->group(function (): void {
        Route::get('/', [AssessmentController::class, 'index'])->name('index');
        Route::post('/{specialty}/start', [AssessmentController::class, 'start'])->name('start');
        Route::get('/attempts/{attempt}', [AssessmentController::class, 'show'])->name('attempts.show');
        Route::post('/attempts/{attempt}/submit', [AssessmentController::class, 'submit'])->name('attempts.submit');
    });

    Route::middleware('role:client')->prefix('client')->name('client.')->group(function (): void {
        Route::get('projects', [Client\ProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/create', [Client\ProjectController::class, 'create'])->name('projects.create');
        Route::post('projects', [Client\ProjectController::class, 'store'])->name('projects.store');
        Route::get('projects/{project}', [Client\ProjectController::class, 'show'])->name('projects.show');
        Route::get('projects/{project}/edit', [Client\ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('projects/{project}', [Client\ProjectController::class, 'update'])->name('projects.update');
        Route::patch('projects/{project}/status', [Client\ProjectController::class, 'toggleStatus'])->name('projects.status');

        Route::post('proposals/{proposal}/reject', [Client\ProposalController::class, 'reject'])->name('proposals.reject');
        Route::post('proposals/{proposal}/pay', [PaymentController::class, 'startProposalPayment'])->middleware('throttle:payments')->name('proposals.pay');
    });

    Route::middleware('role:freelancer')->prefix('freelancer')->name('freelancer.')->group(function (): void {
        Route::get('proposals', [Freelancer\ProposalController::class, 'index'])->name('proposals.index');
        Route::post('projects/{project}/proposals', [Freelancer\ProposalController::class, 'store'])->name('proposals.store');
        Route::patch('proposals/{proposal}', [Freelancer\ProposalController::class, 'update'])->name('proposals.update');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', [Admin\OverviewController::class, 'index'])->name('overview');

        Route::middleware('admin.permission:review_projects')->group(function (): void {
            Route::get('projects', [Admin\ProjectController::class, 'index'])->name('projects.index');
            Route::get('projects/{project}', [Admin\ProjectController::class, 'show'])->name('projects.show');
            Route::patch('projects/{project}/approve', [Admin\ProjectController::class, 'approve'])->name('projects.approve');
            Route::patch('projects/{project}/reject', [Admin\ProjectController::class, 'reject'])->name('projects.reject');
        });

        Route::middleware('admin.permission:kyc')->group(function (): void {
            Route::get('kyc', [Admin\KycController::class, 'index'])->name('kyc.index');
            Route::get('kyc/{kyc}', [Admin\KycController::class, 'show'])->name('kyc.show');
            Route::patch('kyc/{kyc}/approve', [Admin\KycController::class, 'approve'])->name('kyc.approve');
            Route::patch('kyc/{kyc}/reject', [Admin\KycController::class, 'reject'])->name('kyc.reject');
        });

        Route::middleware('admin.permission:withdrawals')->group(function (): void {
            Route::get('withdrawals', [Admin\WithdrawalController::class, 'index'])->name('withdrawals.index');
            Route::get('withdrawals/{withdrawal}', [Admin\WithdrawalController::class, 'show'])->name('withdrawals.show');
            Route::patch('withdrawals/{withdrawal}/approve', [Admin\WithdrawalController::class, 'approve'])->name('withdrawals.approve');
            Route::patch('withdrawals/{withdrawal}/transfer', [Admin\WithdrawalController::class, 'transfer'])->name('withdrawals.transfer');
            Route::patch('withdrawals/{withdrawal}/reject', [Admin\WithdrawalController::class, 'reject'])->name('withdrawals.reject');
        });

        Route::middleware('admin.permission:reports')->group(function (): void {
            Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
            Route::patch('reports/{report}', [Admin\ReportController::class, 'update'])->name('reports.update');
        });

        Route::middleware('admin.permission:users')->group(function (): void {
            Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
            Route::patch('users/{user}/toggle-active', [Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');
            Route::patch('users/{user}/badge/{badge}', [Admin\UserController::class, 'toggleBadge'])->name('users.badge');
            Route::patch('users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
        });

        Route::middleware('admin.permission:payments')->group(function (): void {
            Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
            Route::patch('payments/settings', [Admin\PaymentController::class, 'updateSettings'])->name('payments.settings');
        });
    });
});
