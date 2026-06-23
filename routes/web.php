<?php

use App\Http\Controllers\Admin\ArtistController as AdminArtistController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\PricingController as AdminPricingController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoCodeController as AdminPromoCodeController;
use App\Http\Controllers\Admin\SeatController as AdminSeatController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\Admin\ZoneController as AdminZoneController;
use App\Http\Controllers\CertificateLoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketQrCodeController;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/events', \App\Livewire\HomePage::class)->name('home');
Route::get('/events/{event:slug}', \App\Livewire\SeatMap::class)->name('events.show');
Route::get('/resale', \App\Livewire\ResaleMarketplace::class)->name('resale');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/certificate-login', CertificateLoginController::class)->name('certificate.login');
Route::get('/support/{page}', function (string $page) {
    $pages = [
        'help-center' => [
            'title' => 'Help Center',
            'description' => 'Quick answers for booking, viewing, and managing tickets.',
            'items' => [
                'Browse concerts from the Concerts page and open an event to select seats.',
                'After checkout, open My Tickets to view the QR code and download the PDF ticket.',
                'Password reset and email verification use the local log mailer during development.',
            ],
        ],
        'ticket-protection' => [
            'title' => 'Ticket Protection',
            'description' => 'How VenueTickets protects ticket ownership and verification.',
            'items' => [
                'Each paid ticket receives a unique verification token.',
                'QR codes point to signed Laravel verification links.',
                'Admin-only routes are protected by backend middleware, not only hidden buttons.',
            ],
        ],
        'terms' => [
            'title' => 'Terms of Service',
            'description' => 'Demo project terms for local testing and class discussion.',
            'items' => [
                'This project uses simulated payments for educational use.',
                'Demo accounts and seeded events are for testing only.',
                'Resale listings are capped to demonstrate business-rule validation.',
            ],
        ],
        'privacy' => [
            'title' => 'Privacy',
            'description' => 'Local demo privacy notes for the project.',
            'items' => [
                'Passwords are stored as hashes, never as plain text.',
                'Local email messages are written to logs when MAIL_MAILER=log.',
                'The project should not include a real .env file in shared zips.',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'description' => 'Session cookie usage in the Laravel app.',
            'items' => [
                'Laravel uses session cookies to keep users logged in.',
                'CSRF tokens protect state-changing forms.',
                'Cookie behavior is configured in config/session.php.',
            ],
        ],
    ];

    abort_unless(isset($pages[$page]), 404);

    return view('support.show', $pages[$page]);
})->name('support.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', \App\Livewire\Auth\Register::class)->name('register');
    Route::get('/login', \App\Livewire\Auth\Login::class)->name('login');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        Password::sendResetLink($request->only('email'));

        return back()->with('success', 'If that email exists, a password reset link has been sent.');
    })->middleware('throttle:6,1')->name('password.email');

    Route::get('/reset-password/{token}', function (string $token, Request $request) {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    })->name('password.reset');

    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password reset successfully. You can log in now.');
        }

        return back()->withErrors(['email' => 'Unable to reset the password with the provided link.'])->onlyInput('email');
    })->name('password.update');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('welcome');
})->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->route('profile.edit')->with('success', 'Email address verified.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('profile.edit');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Verification link sent. Check the log mailer during local testing.');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/checkout/{event:slug}', \App\Livewire\Checkout::class)->name('checkout');
    Route::get('/my-tickets', \App\Livewire\MyTickets::class)->name('my-tickets');
    Route::get('/tickets/{ticket}/qr', [TicketQrCodeController::class, 'show'])->name('tickets.qr');
    Route::get('/tickets/{ticket}/resale', \App\Livewire\ListForResale::class)->name('ticket.resale');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('events', AdminEventController::class);
    Route::resource('venues', AdminVenueController::class)->except(['show']);
    Route::resource('artists', AdminArtistController::class)->except(['show']);
    Route::resource('zones', AdminZoneController::class)->except(['show']);
    Route::resource('seats', AdminSeatController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('pricing', AdminPricingController::class)->except(['show']);
    Route::resource('tickets', AdminTicketController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::resource('promo-codes', AdminPromoCodeController::class)->except(['show']);
    Route::resource('products', AdminProductController::class);
    Route::resource('users', AdminUserController::class);
});

Route::get('/ticket/verify/{ticket}/{token}', function (Ticket $ticket, string $token) {
    if (!request()->hasValidSignature()) {
        return response()->json(['valid' => false, 'message' => 'Invalid or expired verification link.'], 403);
    }

    if ($ticket->verification_token !== $token) {
        return response()->json(['valid' => false, 'message' => 'Token mismatch.'], 403);
    }

    $ticket->load(['event.venue', 'seat.zone', 'user']);

    $verification = [
        'id' => $ticket->id,
        'event' => $ticket->event->name,
        'venue' => $ticket->event->venue->name,
        'date' => $ticket->event->start_time->format('M j, Y g:i a'),
        'seat' => "Row {$ticket->seat->row}, Seat {$ticket->seat->number}",
        'zone' => $ticket->seat->zone->name,
        'attendee' => $ticket->user->name ?? 'Guest',
        'status' => $ticket->status,
    ];

    if (request()->expectsJson()) {
        return response()->json([
            'valid' => true,
            'ticket' => $verification,
        ]);
    }

    return view('tickets.verify', compact('ticket', 'verification'));
})->name('ticket.verify');
