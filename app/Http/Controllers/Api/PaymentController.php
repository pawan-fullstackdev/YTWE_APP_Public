<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::query()
            ->with(['user', 'order.plan'])
            ->forAdminOverview();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('user', function ($relation) use ($search) {
                    $relation->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('razorpay_order_id', 'like', "%{$search}%")
                ->orWhere('razorpay_payment_id', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('payments.status', $request->input('status'));
        }

        // Method filter
        if ($request->filled('method')) {
            $query->where('payments.payment_method', $request->input('method'));
        }

        // Date range filters
        if ($request->filled('from')) {
            try {
                $from = Carbon::parse($request->input('from'))->startOfDay();
                $query->where('payments.created_at', '>=', $from);
            } catch (\Throwable $e) {
                // ignore invalid date
            }
        }

        if ($request->filled('to')) {
            try {
                $to = Carbon::parse($request->input('to'))->endOfDay();
                $query->where('payments.created_at', '<=', $to);
            } catch (\Throwable $e) {
                // ignore invalid date
            }
        }

        // Clone query for stats calculation
        $filteredQuery = clone $query;

        // Sorting
        $sortColumn = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');
        
        if (!in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        if ($sortColumn === 'user_name') {
            $query->leftJoin('users', 'payments.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('payments.*');
        } elseif (in_array($sortColumn, ['amount', 'status', 'created_at'])) {
            $query->orderBy($sortColumn, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Get paginated payments
        $payments = $query->paginate(50);

        // Calculate stats
        $capturedAmount = (clone $filteredQuery)
            ->where('payments.status', Payment::STATUS_CAPTURED)
            ->sum('amount');

        $successfulPayments = (clone $filteredQuery)
            ->where('payments.status', Payment::STATUS_CAPTURED)
            ->count();

        $failedPayments = (clone $filteredQuery)
            ->where('payments.status', Payment::STATUS_FAILED)
            ->count();

        // Transform payments data
        $paymentsData = $payments->map(function ($payment) {
            return [
                'id' => $payment->id,
                'order_id' => $payment->razorpay_order_id ?? $payment->id,
                'user_name' => $payment->user->name ?? 'Unknown',
                'email' => $payment->user->email ?? '',
                'amount' => $payment->amount / 100, // Convert paise to rupees
                'status' => $payment->status,
                'method' => $payment->payment_method ?? 'card',
                'created_at' => $payment->created_at->toIso8601String(),
                'plan_name' => $payment->order->plan->name ?? 'N/A',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $paymentsData,
            'stats' => [
                'captured_amount' => $capturedAmount / 100, // Convert paise to rupees
                'successful_payments' => $successfulPayments,
                'failed_payments' => $failedPayments,
            ],
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ],
        ]);
    }
}
