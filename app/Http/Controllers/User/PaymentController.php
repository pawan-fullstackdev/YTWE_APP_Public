<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Payment::query()
            ->with('order.plan')
            ->where('user_id', $user->id)
            ->latest('created_at');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($builder) use ($search) {
                $builder->where('razorpay_order_id', 'like', "%{$search}%")
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%");
            });
        }

        $status = $request->input('status');
        if (!empty($status)) {
            $query->where('status', $status);
        }

        $method = $request->input('method');
        if (!empty($method)) {
            $query->where('payment_method', $method);
        }

        if ($request->filled('from')) {
            $from = Carbon::parse($request->input('from'))->startOfDay();
            $query->where('created_at', '>=', $from);
        }

        if ($request->filled('to')) {
            $to = Carbon::parse($request->input('to'))->endOfDay();
            $query->where('created_at', '<=', $to);
        }

        $filteredQuery = clone $query;

        $payments = $query->paginate(15)->withQueryString();

        $successAmount = (clone $filteredQuery)
            ->where('status', Payment::STATUS_CAPTURED)
            ->sum('amount');

        $successCount = (clone $filteredQuery)
            ->where('status', Payment::STATUS_CAPTURED)
            ->count();

        $failedCount = (clone $filteredQuery)
            ->where('status', Payment::STATUS_FAILED)
            ->count();

        $statusOptions = [
            Payment::STATUS_CAPTURED => 'Success',
            Payment::STATUS_FAILED => 'Failed',
            Payment::STATUS_AUTHORIZED => 'Authorized',
            Payment::STATUS_CREATED => 'Created',
        ];

        $methodOptions = Payment::query()
            ->where('user_id', $user->id)
            ->whereNotNull('payment_method')
            ->distinct()
            ->orderBy('payment_method')
            ->pluck('payment_method');

        return view('user.payments.index', compact(
            'payments',
            'statusOptions',
            'methodOptions',
            'successAmount',
            'successCount',
            'failedCount'
        ));
    }
}
