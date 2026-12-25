<?php

namespace App\Http\Controllers;

use App\Models\EventPass;
use App\Models\Registration;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VipSubscription;
use App\Services\MidtransService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VipSubscriptionController extends Controller
{
    /**
     * Display VIP Membership benefits & subscription page.
     */
    public function index(MidtransService $midtransService): View
    {
        $user = Auth::user();
        $isVip = $user->isVip();
        $latestSubscription = $user->latestVipSubscription;

        return view('participant.vip.index', [
            'user' => $user,
            'isVip' => $isVip,
            'latestSubscription' => $latestSubscription,
            'clientKey' => $midtransService->getClientKey(),
            'snapJsUrl' => $midtransService->getSnapJsUrl(),
            'isProduction' => $midtransService->isProduction(),
        ]);
    }

    /**
     * Create Midtrans Snap Token for VIP Subscription.
     */
    public function checkout(Request $request, MidtransService $midtransService): JsonResponse
    {
        $user = Auth::user();
        $months = 1;
        $amount = 49000;
        $orderId = 'VIP-'.$user->id.'-'.date('YmdHis');

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '08123456789',
            ],
            'item_details' => [
                [
                    'id' => 'VIP-1MONTH',
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Langganan PlanEvent VIP (1 Bulan)',
                ],
            ],
            'callbacks' => [
                'finish' => route('vip.finish'),
            ],
        ];

        try {
            $snapResult = $midtransService->createSnapTransaction($params);

            // Record pending subscription
            VipSubscription::create([
                'user_id' => $user->id,
                'order_id' => $orderId,
                'plan_name' => 'VIP Bulanan (1 Bulan)',
                'amount' => $amount,
                'period_months' => $months,
                'status' => 'pending',
                'snap_token' => $snapResult['token'],
            ]);

            return response()->json([
                'success' => true,
                'token' => $snapResult['token'],
                'redirect_url' => $snapResult['redirect_url'],
                'simulated' => $snapResult['simulated'],
                'order_id' => $orderId,
            ]);
        } catch (Exception $e) {
            Log::error('VIP Checkout Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat sesi pembayaran Midtrans: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Finish Payment Callback (Success / Return page from Midtrans).
     */
    public function finish(Request $request): View
    {
        $orderId = (string) ($request->query('order_id') ?? $request->input('order_id'));
        $user = Auth::user();

        if ($orderId) {
            $subscription = VipSubscription::where('order_id', $orderId)->first();
            if ($subscription) {
                $user = $subscription->user;
            }
        }

        if ($user) {
            // Activate VIP for 1 month
            $user->activateVip(1, $orderId, 'midtrans');

            // Notify user
            UserNotification::firstOrCreate([
                'user_id' => $user->id,
                'title' => 'Selamat Datang di VIP PlanEvent! 👑',
            ], [
                'type' => 'vip_activated',
                'message' => 'Status VIP bulanan Anda telah aktif. Nikmati akses prioritas, diskon eksklusif, dan lencana mahkota VIP.',
                'action_url' => route('participant.profile'),
                'action_text' => 'Lihat Profil VIP',
                'icon_type' => 'badge',
                'is_read' => false,
            ]);
        }

        return view('participant.vip.payment-status', [
            'status' => 'success',
            'orderId' => $orderId,
            'user' => $user,
        ]);
    }

    /**
     * Unfinished / Failed Payment Callback from Midtrans.
     */
    public function unfinish(Request $request): View
    {
        $orderId = (string) ($request->query('order_id') ?? $request->input('order_id'));

        return view('participant.vip.payment-status', [
            'status' => 'failed',
            'orderId' => $orderId,
            'user' => Auth::user(),
        ]);
    }

    /**
     * Instant Simulation Activation for Local / Testing.
     */
    public function simulate(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $orderId = 'VIP-SIM-'.$user->id.'-'.date('YmdHis');

        $user->activateVip(1, $orderId, 'simulated_midtrans');

        UserNotification::create([
            'user_id' => $user->id,
            'type' => 'vip_activated',
            'title' => 'Aktivasi VIP Berhasil (Simulasi Midtrans) 👑',
            'message' => 'Status VIP bulanan Anda telah aktif melalui simulasi Midtrans Sandbox.',
            'action_url' => route('participant.profile'),
            'action_text' => 'Lihat Profil VIP',
            'icon_type' => 'badge',
            'is_read' => false,
        ]);

        return redirect()->route('participant.profile')
            ->with('success', 'Aktivasi Berhasil! Akun Anda kini berstatus VIP Member 👑 dengan masa aktif 1 bulan.');
    }

    /**
     * Midtrans Webhook Notification Handler.
     */
    public function webhook(Request $request, MidtransService $midtransService): JsonResponse
    {
        $payload = $request->all();
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? 'midtrans');

        Log::info('Midtrans Webhook Received', $payload);

        // Verify signature if in production or valid key
        if (! empty($signatureKey) && ! $midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans Webhook Signature Mismatch: '.$orderId);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Handle Event Ticket Registration Orders
        if (str_starts_with($orderId, 'TIKET-')) {
            $registration = Registration::with(['event', 'participant'])->where('order_id', $orderId)->first();
            if (! $registration) {
                return response()->json(['message' => 'Registration not found'], 404);
            }

            if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
                $registration->update([
                    'status' => 'confirmed',
                    'payment_status' => 'settlement',
                    'payment_type' => $paymentType,
                    'paid_at' => now(),
                ]);

                // Ensure pass is generated
                $event = $registration->event;
                $dateCode = $event && $event->event_date ? $event->event_date->format('ymd') : now()->format('ymd');
                $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);

                EventPass::firstOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'pass_code' => $passCode,
                        'qr_token' => (string) Str::uuid(),
                        'issued_at' => now(),
                    ]
                );
            } elseif ($transactionStatus === 'cancel' || $transactionStatus === 'deny' || $transactionStatus === 'expire') {
                $registration->update([
                    'status' => 'rejected',
                    'payment_status' => $transactionStatus,
                ]);
            }

            return response()->json(['status' => 'OK']);
        }

        $subscription = VipSubscription::where('order_id', $orderId)->first();
        if (! $subscription) {
            return response()->json(['message' => 'Subscription not found'], 404);
        }

        $user = $subscription->user;

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus === 'challenge') {
                $subscription->update(['status' => 'challenge']);
            } else {
                $user->activateVip(1, $orderId, $paymentType);
            }
        } elseif ($transactionStatus === 'cancel' || $transactionStatus === 'deny' || $transactionStatus === 'expire') {
            $subscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => 'Transaksi Midtrans: '.$transactionStatus,
            ]);
            $user->cancelVip(null, 'Pembayaran Midtrans dibatalkan atau kedaluwarsa.');
        } elseif ($transactionStatus === 'pending') {
            $subscription->update(['status' => 'pending']);
        }

        return response()->json(['status' => 'OK']);
    }
}
