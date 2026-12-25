<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventScannerController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\SocialFollowController;
use App\Http\Controllers\SupportChatController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\VipSubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/brand-logo', function () {
    $path = base_path('logo/logo PlanEvent.png');
    if (file_exists($path)) {
        return response()->file($path, ['Cache-Control' => 'no-cache, must-revalidate']);
    }

    $fallback = public_path('images/PlanEvent.png');
    if (file_exists($fallback)) {
        return response()->file($fallback, ['Cache-Control' => 'no-cache, must-revalidate']);
    }

    abort(404);
})->name('brand.logo');

// Language Switcher Route
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'id'], true)) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('lang.switch');

// Public Discover Route
Route::get('/discover', [ParticipantController::class, 'discover'])->name('participant.discover');
Route::get('/events/{id}', [ParticipantController::class, 'showEvent'])->name('participant.event-detail');

// Public Help & Account Recovery Complaint Ticket
Route::post('/help/account-recovery', [SupportTicketController::class, 'guestAccountRecoveryTicket'])->name('help.account-recovery');

// Public 1-Click Instant Email Verification (Signed URL)
Route::get('/verify-otp/direct', [AuthController::class, 'verifyDirectLink'])->name('verification.direct');

// Public Staff Gate Scanner (Accessible by volunteer/staff via unique token without logging into organizer account)
Route::get('/scan/gate/{token}', [EventScannerController::class, 'gateScanner'])->name('scanner.gate');
Route::post('/scan/gate/{token}/unlock', [EventScannerController::class, 'unlockGate'])->name('scanner.gate.unlock');
Route::post('/scan/gate/{token}/process', [EventScannerController::class, 'processScan'])->name('scanner.gate.process');

// Public Midtrans Webhook (CSRF excluded)
Route::post('/midtrans/webhook', [VipSubscriptionController::class, 'webhook'])->name('midtrans.webhook');

// Auth Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // OTP Email Verification (Registration)
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpForm'])->name('verification.otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verification.otp.submit');
    Route::post('/verify-otp/resend', [AuthController::class, 'resendVerifyOtp'])->name('verification.otp.resend');

    // Forgot Password with OTP
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/forgot-password/verify', [AuthController::class, 'showResetOtpForm'])->name('password.otp');
    Route::post('/forgot-password/verify', [AuthController::class, 'verifyResetOtp'])->name('password.otp.submit');
    Route::post('/forgot-password/resend', [AuthController::class, 'resendResetOtp'])->name('password.otp.resend');
    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Participant Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [ParticipantController::class, 'dashboard'])->name('dashboard');
    Route::get('/events/{id}/register', [ParticipantController::class, 'showRegisterForm'])->name('participant.event-register');
    Route::post('/events/{id}/register', [ParticipantController::class, 'processRegister'])->name('participant.event-register.post');
    Route::post('/events/{id}/simulate', [ParticipantController::class, 'simulateTicketPayment'])->name('participant.event-ticket.simulate');
    Route::get('/events/ticket/finish', [ParticipantController::class, 'finishTicketPayment'])->name('participant.event-ticket.finish');
    Route::get('/my-events', [ParticipantController::class, 'myEvents'])->name('participant.my-events');
    Route::get('/my-events/{id}/ticket', [ParticipantController::class, 'digitalTicket'])->name('participant.digital-ticket');
    Route::get('/my-events/{id}/ticket/status', [ParticipantController::class, 'ticketStatus'])->name('participant.digital-ticket.status');
    Route::get('/my-events/{id}/confirmation', [ParticipantController::class, 'registrationConfirmation'])->name('participant.registration-confirmation');
    Route::get('/my-events/{id}/calendar', [ParticipantController::class, 'downloadCalendar'])->name('participant.event-calendar');
    Route::get('/my-events/{id}/feedback', [ParticipantController::class, 'showFeedbackForm'])->name('participant.event-feedback');
    Route::post('/my-events/{id}/feedback', [ParticipantController::class, 'submitFeedback'])->name('participant.event-feedback.submit');
    Route::get('/events/{id}/feedback', [ParticipantController::class, 'redirectToEventFeedback'])->name('participant.event-feedback.by-event');
    Route::get('/my-events/{id}/certificate', [ParticipantController::class, 'viewCertificate'])->name('participant.certificate');
    Route::get('/notifications', [ParticipantController::class, 'notifications'])->name('participant.notifications');
    Route::post('/notifications/mark-all-read', [ParticipantController::class, 'markAllNotificationsRead'])->name('participant.notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [ParticipantController::class, 'markNotificationRead'])->name('participant.notifications.read');

    // Social Follow System (Follow / Unfollow / Lists)
    Route::post('/users/{id}/follow', [SocialFollowController::class, 'toggleFollow'])->name('social.follow.toggle');
    Route::get('/users/{id}/followers', [SocialFollowController::class, 'getFollowers'])->name('social.followers');
    Route::get('/users/{id}/following', [SocialFollowController::class, 'getFollowing'])->name('social.following');

    Route::get('/profile', [ParticipantController::class, 'profile'])->name('participant.profile');
    Route::put('/profile', [ParticipantController::class, 'updateProfile'])->name('participant.profile.update');
    Route::post('/profile/photo', [ParticipantController::class, 'updatePhoto'])->name('participant.profile.photo');
    Route::delete('/profile/photo', [ParticipantController::class, 'deletePhoto'])->name('participant.profile.photo.delete');
    Route::post('/profile/change-email/request', [ParticipantController::class, 'requestChangeEmailOtp'])->name('participant.profile.change-email.request');
    Route::post('/profile/change-email/verify', [ParticipantController::class, 'verifyChangeEmailOtp'])->name('participant.profile.change-email.verify');
    Route::get('/become-organizer', [ParticipantController::class, 'becomeOrganizer'])->name('participant.become-organizer');
    Route::get('/become-organizer/apply', [ParticipantController::class, 'becomeOrganizerForm'])->name('participant.become-organizer.form');
    Route::get('/become-organizer/status', [ParticipantController::class, 'becomeOrganizerStatus'])->name('participant.become-organizer.status');
    Route::post('/profile/apply-organizer', [ParticipantController::class, 'submitOrganizerApplication'])->name('participant.apply-organizer');

    // Live Support Chat API (Participant)
    Route::get('/support/chat', [SupportChatController::class, 'getActiveChat'])->name('participant.support.chat');
    Route::get('/support/chat/history', [SupportChatController::class, 'getHistory'])->name('participant.support.history');
    Route::post('/support/chat/send', [SupportChatController::class, 'sendMessage'])->name('participant.support.send');
    Route::post('/support/chat/new', [SupportChatController::class, 'createNewChat'])->name('participant.support.new');
    Route::post('/support/chat/{id}/close', [SupportChatController::class, 'closeChatSession'])->name('participant.support.close');

    // PlanEvent AI Assistant (with Conversation Threads & History)
    Route::get('/ai-assistant', [AiChatController::class, 'index'])->name('participant.ai-assistant');
    Route::post('/ai-assistant/send', [AiChatController::class, 'send'])->name('participant.ai-assistant.send');
    Route::post('/ai-assistant/clear', [AiChatController::class, 'clear'])->name('participant.ai-assistant.clear');
    Route::post('/ai-assistant/new', [AiChatController::class, 'newConversation'])->name('participant.ai-assistant.new');
    Route::get('/ai-assistant/conversations/{id}', [AiChatController::class, 'loadConversation'])->name('participant.ai-assistant.load');
    Route::delete('/ai-assistant/conversations/{id}', [AiChatController::class, 'deleteConversation'])->name('participant.ai-assistant.delete');
    Route::get('/ai-assistant/faq', [AiChatController::class, 'faq'])->name('participant.ai-assistant.faq');

    // Participant Support Tickets
    Route::get('/tickets', [SupportTicketController::class, 'userIndex'])->name('participant.tickets.index');
    Route::get('/tickets/create', [SupportTicketController::class, 'userCreate'])->name('participant.tickets.create');
    Route::post('/tickets', [SupportTicketController::class, 'userStore'])->name('participant.tickets.store');
    Route::get('/tickets/{id}', [SupportTicketController::class, 'userShow'])->name('participant.tickets.show');
    Route::post('/tickets/{id}/reply', [SupportTicketController::class, 'userReply'])->name('participant.tickets.reply');

    // VIP Subscription & Midtrans Payment
    Route::get('/vip', [VipSubscriptionController::class, 'index'])->name('vip.index');
    Route::post('/vip/checkout', [VipSubscriptionController::class, 'checkout'])->name('vip.checkout');
    Route::get('/vip/finish', [VipSubscriptionController::class, 'finish'])->name('vip.finish');
    Route::get('/vip/unfinish', [VipSubscriptionController::class, 'unfinish'])->name('vip.unfinish');
    Route::get('/vip/error', [VipSubscriptionController::class, 'unfinish'])->name('vip.error');
    Route::post('/vip/simulate', [VipSubscriptionController::class, 'simulate'])->name('vip.simulate');
});

// Authenticated Organizer Workspace Routes
Route::middleware(['auth', 'organizer.only'])->prefix('organizer')->as('organizer.')->group(function () {
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');

    // Events Management
    Route::get('/events', [OrganizerController::class, 'eventsIndex'])->name('events.index');
    Route::get('/events/create', [OrganizerController::class, 'eventsCreate'])->name('events.create');
    Route::post('/events', [OrganizerController::class, 'eventsStore'])->name('events.store');
    Route::get('/events/{id}', [OrganizerController::class, 'eventsShow'])->name('events.show');
    Route::get('/events/{id}/edit', [OrganizerController::class, 'eventsEdit'])->name('events.edit');
    Route::put('/events/{id}', [OrganizerController::class, 'eventsUpdate'])->name('events.update');
    Route::delete('/events/{id}', [OrganizerController::class, 'eventsDestroy'])->name('events.destroy');
    Route::patch('/events/{id}/publish', [OrganizerController::class, 'eventsPublish'])->name('events.publish');
    Route::patch('/events/{id}/start', [OrganizerController::class, 'eventsStart'])->name('events.start');
    Route::patch('/events/{id}/complete', [OrganizerController::class, 'eventsComplete'])->name('events.complete');
    Route::get('/events/{id}/publish-request', [OrganizerController::class, 'eventsPublishRequest'])->name('events.publish-request');
    Route::post('/events/{id}/publish-request', [OrganizerController::class, 'eventsPublishSubmit'])->name('events.publish-submit');
    Route::get('/events/templates/{type}', [OrganizerController::class, 'eventsDocumentTemplate'])->name('events.template');

    // Rundown & Schedules
    Route::get('/schedules', [OrganizerController::class, 'schedulesIndex'])->name('schedules.index');
    Route::post('/schedules', [OrganizerController::class, 'schedulesStore'])->name('schedules.store');
    Route::delete('/schedules/{id}', [OrganizerController::class, 'schedulesDestroy'])->name('schedules.destroy');

    // Tasks & Team
    Route::get('/tasks', [OrganizerController::class, 'tasksIndex'])->name('tasks.index');
    Route::post('/tasks', [OrganizerController::class, 'tasksStore'])->name('tasks.store');
    Route::patch('/tasks/{id}', [OrganizerController::class, 'tasksUpdate'])->name('tasks.update');
    Route::delete('/tasks/{id}', [OrganizerController::class, 'tasksDestroy'])->name('tasks.destroy');

    // Budget & Finance
    Route::get('/budgets', [OrganizerController::class, 'budgetsIndex'])->name('budgets.index');
    Route::get('/budgets/export', [OrganizerController::class, 'budgetsExport'])->name('budgets.export');
    Route::post('/budgets', [OrganizerController::class, 'budgetsStore'])->name('budgets.store');
    Route::delete('/budgets/{id}', [OrganizerController::class, 'budgetsDestroy'])->name('budgets.destroy');

    // Attendees & Tickets
    Route::get('/participants', [OrganizerController::class, 'participantsIndex'])->name('participants.index');
    Route::get('/participants/export', [OrganizerController::class, 'participantsExport'])->name('participants.export');
    Route::post('/participants/broadcast', [OrganizerController::class, 'participantsBroadcast'])->name('participants.broadcast');
    Route::patch('/participants/{id}/status', [OrganizerController::class, 'updateRegistrationStatus'])->name('participants.status');

    // Feedbacks Analytics
    Route::get('/feedbacks', [OrganizerController::class, 'feedbacksIndex'])->name('feedbacks.index');

    // Check-in Scanner & Staff Gate Management
    Route::get('/checkin', [OrganizerController::class, 'checkinIndex'])->name('checkin.index');
    Route::post('/checkin', [OrganizerController::class, 'processCheckin'])->name('checkin.process');
    Route::get('/events/{id}/scanner-info', [EventScannerController::class, 'getScannerInfo'])->name('events.scanner-info');
    Route::post('/events/{id}/scanner-passcode', [EventScannerController::class, 'updateScannerPasscode'])->name('events.scanner-passcode');
    Route::post('/events/{id}/scanner-regenerate', [EventScannerController::class, 'regenerateScannerToken'])->name('events.scanner-regenerate');

    // AI Financial & Event Analytics Advisor (Organizer)
    Route::get('/ai-assistant', [AiChatController::class, 'organizerIndex'])->name('ai-assistant');
    Route::post('/ai-assistant/send', [AiChatController::class, 'organizerSend'])->name('ai-assistant.send');
    Route::post('/ai-assistant/clear', [AiChatController::class, 'organizerClear'])->name('ai-assistant.clear');
    Route::post('/ai-assistant/new', [AiChatController::class, 'organizerNewConversation'])->name('ai-assistant.new');
    Route::get('/ai-assistant/conversations/{id}', [AiChatController::class, 'organizerLoadConversation'])->name('ai-assistant.load');
    Route::delete('/ai-assistant/conversations/{id}', [AiChatController::class, 'organizerDeleteConversation'])->name('ai-assistant.delete');
});

// Dedicated Admin Portal Authentication Routes
Route::prefix('admin')->as('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Admin Forgot Password Flow (OTP sent ONLY to Superadmin email fadlanumam21@gmail.com)
    Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AdminAuthController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/forgot-password/otp', [AdminAuthController::class, 'showResetOtpForm'])->name('password.otp');
    Route::post('/forgot-password/otp', [AdminAuthController::class, 'verifyResetOtp'])->name('password.otp.verify');
    Route::post('/forgot-password/resend-otp', [AdminAuthController::class, 'resendResetOtp'])->name('password.otp.resend');
    Route::get('/reset-password', [AdminAuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AdminAuthController::class, 'updatePassword'])->name('password.update');
});

// Authenticated Admin Portal Routes
Route::middleware(['admin.auth'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'dashboard'])->name('index');
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');

    // Profile & Password Update (Any Admin / Superadmin)
    Route::post('/profile/password', [AdminDashboardController::class, 'updatePassword'])->name('profile.password');

    // Superadmin Only Routes (Staff & Activity Logs)
    Route::middleware(['superadmin'])->group(function () {
        Route::get('/staff', [AdminDashboardController::class, 'adminsIndex'])->name('staff.index');
        Route::post('/staff', [AdminDashboardController::class, 'adminsStore'])->name('staff.store');
        Route::put('/staff/{id}', [AdminDashboardController::class, 'adminsUpdate'])->name('staff.update');
        Route::put('/staff/{id}/password', [AdminDashboardController::class, 'adminsForcePassword'])->name('staff.force-password');
        Route::delete('/staff/{id}', [AdminDashboardController::class, 'adminsDestroy'])->name('staff.destroy');

        Route::get('/logs', [AdminDashboardController::class, 'activityLogs'])->name('logs.index');
    });

    // Organizer Verification (Superadmin & Admin Verifier)
    Route::get('/organizers', [AdminDashboardController::class, 'organizersIndex'])->name('organizers.index');
    Route::post('/organizers/{id}/approve', [AdminDashboardController::class, 'organizerApprove'])->name('organizers.approve');
    Route::post('/organizers/{id}/reject', [AdminDashboardController::class, 'organizerReject'])->name('organizers.reject');

    // Event Publishing Verification (Superadmin & Admin Verifier)
    Route::get('/events-verification', [AdminDashboardController::class, 'eventsVerificationIndex'])->name('events.verification.index');
    Route::get('/events-verification/{id}', [AdminDashboardController::class, 'eventsVerificationShow'])->name('events.verification.show');
    Route::post('/events-verification/{id}/approve', [AdminDashboardController::class, 'eventsVerificationApprove'])->name('events.verification.approve');
    Route::post('/events-verification/{id}/reject', [AdminDashboardController::class, 'eventsVerificationReject'])->name('events.verification.reject');
    Route::get('/events-verification/{id}/document/{key}', [AdminDashboardController::class, 'eventsVerificationDocument'])->name('events.verification.document');

    // CS Support: Attendees & Tickets (Superadmin & Admin CS)
    Route::get('/cs/participants', [AdminDashboardController::class, 'csParticipants'])->name('cs.participants');
    Route::post('/cs/participants/{id}/confirm', [AdminDashboardController::class, 'csConfirmTicket'])->name('cs.confirm');

    // Live Support Chat (Superadmin & Admin CS)
    Route::get('/cs/chats', [SupportChatController::class, 'adminIndex'])->name('cs.chats.index');
    Route::get('/cs/chats/{id}', [SupportChatController::class, 'adminShow'])->name('cs.chats.show');
    Route::post('/cs/chats/{id}/reply', [SupportChatController::class, 'adminReply'])->name('cs.chats.reply');
    Route::post('/cs/chats/{chatId}/escalate', [SupportTicketController::class, 'adminEscalateFromChat'])->name('cs.chats.escalate');

    // CS Support: Official Complaint Tickets & Password Management
    Route::get('/cs/tickets', [SupportTicketController::class, 'adminIndex'])->name('cs.tickets.index');
    Route::get('/cs/tickets/{id}', [SupportTicketController::class, 'adminShow'])->name('cs.tickets.show');
    Route::post('/cs/tickets/{id}/reply', [SupportTicketController::class, 'adminReply'])->name('cs.tickets.reply');
    Route::post('/cs/tickets/{id}/status', [SupportTicketController::class, 'adminUpdateStatus'])->name('cs.tickets.status');
    Route::post('/cs/tickets/{id}/change-password', [SupportTicketController::class, 'adminChangeUserPassword'])->name('cs.tickets.change-password');

    // VIP Subscriptions & Status Management (Superadmin & Admins)
    Route::get('/vip', [AdminDashboardController::class, 'vipIndex'])->name('vip.index');
    Route::post('/vip/{id}/cancel', [AdminDashboardController::class, 'vipCancel'])->name('vip.cancel');
    Route::post('/vip/{id}/grant', [AdminDashboardController::class, 'vipGrant'])->name('vip.grant');
});
