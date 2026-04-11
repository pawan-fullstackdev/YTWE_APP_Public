<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionOrder;
use App\Models\TrialIntake;
use App\Models\ZoomMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // Date range handling
        $range = $request->input('range', 'this_month');
        $from = $request->date('from');
        $to = $request->date('to');

        if (!$from || !$to) {
            [$from, $to] = $this->resolveDateRange($range);
        }

        [$defaultFrom, $defaultTo] = $this->resolveDateRange('this_month');

        $rangeStart = $from->copy()->startOfDay();
        $rangeEnd = $to->copy()->endOfDay();

        // Subscriptions within range
        $subscriptions = Subscription::with(['user', 'plan'])
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        // Trial intakes within range
        $trials = TrialIntake::with('user')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        // Subscription orders / payments within range
        $orders = SubscriptionOrder::with(['user', 'plan'])
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        // Meetings within range with attendance counts and details
        $meetings = ZoomMeeting::with(['attendances.user'])
            ->withCount('attendances')
            ->whereBetween('start_time', [$rangeStart, $rangeEnd])
            ->orderByDesc('start_time')
            ->limit(200)
            ->get();

        // Simple payment summary stats for header cards
        $totalPaymentAmount = $orders->sum('amount');
        $successfulPaymentsCount = $orders->where('status', 'paid')->count();
        $failedPaymentsCount = $orders->where('status', 'failed')->count();

        $viewData = [
            'from'                    => $from,
            'to'                      => $to,
            'range'                   => $range,
            'subscriptions'           => $subscriptions,
            'trials'                  => $trials,
            'orders'                  => $orders,
            'meetings'                => $meetings,
            'totalPaymentAmount'      => $totalPaymentAmount,
            'successfulPaymentsCount' => $successfulPaymentsCount,
            'failedPaymentsCount'     => $failedPaymentsCount,
            'defaultFilters'          => [
                'range' => 'this_month',
                'from'  => $defaultFrom,
                'to'    => $defaultTo,
            ],
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'html'    => view('admin.reports.partials.data', $viewData)->render(),
                'filters' => [
                    'range' => $range,
                    'from'  => $from->format('Y-m-d'),
                    'to'    => $to->format('Y-m-d'),
                ],
            ]);
        }

        return view('admin.reports.index', $viewData);
    }

    public function exportSubscriptions(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $rows = Subscription::with(['user', 'plan'])
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at')
            ->cursor();

        $filename = 'subscriptions_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($rows) {
            fputcsv($output, ['Student', 'Email', 'Plan', 'Amount', 'Status', 'Start Date', 'Valid Until']);
            foreach ($rows as $sub) {
                fputcsv($output, [
                    optional($sub->user)->name,
                    optional($sub->user)->email,
                    optional($sub->plan)->name,
                    optional($sub->plan)->price,
                    $sub->status,
                    optional($sub->activated_at)->format('Y-m-d'),
                    optional($sub->valid_until)->format('Y-m-d'),
                ]);
            }
        });
    }

    public function exportTrials(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $rows = TrialIntake::with('user')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at')
            ->cursor();

        $filename = 'trials_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($rows) {
            fputcsv($output, [
                'Student', 
                'Email', 
                'Phone',
                'City',
                'Type', 
                'Profession', 
                'Yoga Level', 
                'Medical Conditions',
                'Primary Goal',
                'Goal Details',
                'Nutrition Interest',
                'Referral Source',
                'Industry Association',
                'Association Details',
                'Created At'
            ]);
            foreach ($rows as $trial) {
                $meta = $trial->meta ?? [];
                fputcsv($output, [
                    $trial->name ?? optional($trial->user)->name,
                    $trial->email ?? optional($trial->user)->email,
                    $trial->phone ?: '',
                    $trial->city ?: '',
                    $trial->type,
                    $meta['profession'] ?? '',
                    $meta['yoga_level'] ?? '',
                    $trial->medical_conditions ?: '',
                    $meta['reason'] ?? '',
                    $meta['reason_other'] ?? '',
                    $meta['nutrition_interest'] ?? '',
                    $meta['referral_source'] ?? '',
                    $meta['fitness_association'] ?? '',
                    $meta['fitness_association_other'] ?? '',
                    optional($trial->created_at)->format('Y-m-d H:i'),
                ]);
            }
        });
    }

    public function exportPayments(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $rows = SubscriptionOrder::with(['user', 'plan'])
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at')
            ->cursor();

        $filename = 'payments_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($rows) {
            fputcsv($output, ['Student', 'Email', 'Plan', 'Amount (₹)', 'Status', 'Paid At']);
            foreach ($rows as $order) {
                fputcsv($output, [
                    optional($order->user)->name,
                    optional($order->user)->email,
                    optional($order->plan)->name,
                    $order->amount / 100,
                    $order->status,
                    optional($order->paid_at)->format('Y-m-d H:i'),
                ]);
            }
        });
    }

    public function exportMeetingAttendance(Request $request, ZoomMeeting $zoomMeeting): StreamedResponse
    {
        $zoomMeeting->load(['attendances.user']);

        $filename = 'attendance_meeting_' . $zoomMeeting->id . '_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($zoomMeeting) {
            fputcsv($output, ['Student', 'Email', 'Join Time', 'Leave Time', 'Duration (mins)', 'Status']);
            foreach ($zoomMeeting->attendances as $attendance) {
                fputcsv($output, [
                    optional($attendance->user)->name,
                    optional($attendance->user)->email,
                    optional($attendance->join_time)->format('Y-m-d H:i'),
                    optional($attendance->leave_time)->format('Y-m-d H:i'),
                    $attendance->duration,
                    $attendance->status,
                ]);
            }
        });
    }

    private function resolveDateRange(string $range): array
    {
        $today = now();

        return match ($range) {
            'last_7_days' => [$today->copy()->subDays(7), $today],
            'last_30_days' => [$today->copy()->subDays(30), $today],
            'this_month' => [$today->copy()->startOfMonth(), $today],
            default => [$today->copy()->startOfMonth(), $today],
        };
    }

    private function resolveDateRangeFromRequest(Request $request): array
    {
        $range = $request->input('range', 'this_month');
        $from = $request->date('from');
        $to = $request->date('to');

        if (!$from || !$to) {
            return $this->resolveDateRange($range);
        }

        return [$from, $to];
    }

    private function streamCsv(string $filename, callable $callback): StreamedResponse
    {
        return response()->streamDownload(function () use ($callback) {
            $output = fopen('php://output', 'w');
            $callback($output);
            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
