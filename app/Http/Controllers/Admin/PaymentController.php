<?php

namespace App\Http\Controllers\Admin;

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
            ->forAdminOverview()
            ->latest('created_at');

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

        $status = $request->input('status');
        if (!empty($status)) {
            $query->where('status', $status);
        }

        $method = $request->input('method');
        if (!empty($method)) {
            $query->where('payment_method', $method);
        }

        if ($request->filled('from')) {
            $fromInput = $request->input('from');
            try {
                $from = Carbon::parse($fromInput)->startOfDay();
                $query->where('created_at', '>=', $from);
            } catch (\Throwable $e) {
                // ignore invalid date
            }
        }

        if ($request->filled('to')) {
            $toInput = $request->input('to');
            try {
                $to = Carbon::parse($toInput)->endOfDay();
                $query->where('created_at', '<=', $to);
            } catch (\Throwable $e) {
                // ignore invalid date
            }
        }

        $filteredQuery = clone $query;

        $payments = $query->paginate(20)->withQueryString();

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
            ->whereNotNull('payment_method')
            ->select('payment_method')
            ->distinct()
            ->orderBy('payment_method')
            ->pluck('payment_method');

        return view('admin.payments.index', compact(
            'payments',
            'statusOptions',
            'methodOptions',
            'successAmount',
            'successCount',
            'failedCount'
        ));
    }
}
