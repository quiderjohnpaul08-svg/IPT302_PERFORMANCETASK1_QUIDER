<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionReportController extends Controller
{
    public function index(Request $request): View
    {
        $selectedDate = null;
        $payments = collect();

        if ($request->query->has('date')) {
            $validated = $request->validate([
                'date' => ['required', 'date_format:Y-m-d'],
            ]);

            $selectedDate = $validated['date'];
            $payments = Payment::query()
                ->with([
                    'loan.debtor',
                    'paidPaymentSchedules.paymentSchedule.loan.debtor',
                    'paidPaymentSchedules.paymentSchedule.paidPaymentSchedules',
                ])
                ->whereDate('paid_at', $selectedDate)
                ->orderBy('paid_at')
                ->orderBy('id')
                ->get();
        }

        $rows = $payments->map(function (Payment $payment): array {
            $allocations = $payment->paidPaymentSchedules
                ->sortBy(fn ($allocation) => $allocation->paymentSchedule->date->toDateString())
                ->values();

            $debtor = $payment->loan?->debtor
                ?? $allocations->first()?->paymentSchedule?->loan?->debtor;

            $debtorName = $debtor
                ? trim("{$debtor->fname} {$debtor->lname}")
                : trim((string) $payment->payor);

            $allocationText = $allocations
                ->map(function ($allocation): string {
                    $schedule = $allocation->paymentSchedule;
                    $remainingBalance = $schedule->balance !== null
                        ? (float) $schedule->balance
                        : max(0, (float) $schedule->payable - (float) $schedule->paidPaymentSchedules->sum('amount'));

                    return sprintf(
                        '%s %s Bal: %s',
                        $schedule->date->format('M Y'),
                        $this->formatAmount((float) $allocation->amount),
                        $this->formatAmount($remainingBalance),
                    );
                })
                ->implode('; ');

            return [
                'time' => $payment->paid_at->format('g:i A'),
                'debtor_name' => $debtorName,
                'amount' => (float) $payment->amount,
                'allocation' => $allocationText !== '' ? $allocationText : 'No allocation recorded',
            ];
        });

        return view('daily-collection-report.index', [
            'selectedDate' => $selectedDate,
            'rows' => $rows,
        ]);
    }

    private function formatAmount(float $amount): string
    {
        if (fmod($amount, 1.0) === 0.0) {
            return number_format($amount, 0, '.', ',');
        }

        return number_format($amount, 2, '.', ',');
    }
}
