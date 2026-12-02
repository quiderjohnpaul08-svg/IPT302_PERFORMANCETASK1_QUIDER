<?php

namespace Database\Seeders;

use App\Models\Debtor;
use App\Models\Loan;
use App\Models\PaidPaymentSchedule;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use LogicException;

class SampleCompoundEloquentSeeder extends Seeder
{
    /**
     * Seed the application with fictional Philippine lending records.
     */
    public function run(): void
    {
        foreach ($this->sampleDebtors() as $debtorData) {
            $loanData = $debtorData['loans'];
            unset($debtorData['loans']);

            $debtor = Debtor::query()->firstOrCreate(
                ['email' => $debtorData['email']],
                $debtorData,
            );

            foreach ($loanData as $attributes) {
                $this->seedLoan($debtor, $attributes);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function seedLoan(Debtor $debtor, array $attributes): void
    {
        $paymentDetails = $attributes['first_payment'];
        $loanAttributes = Arr::only($attributes, [
            'type',
            'principal',
            'terms',
            'interest_rate',
            'start_date',
            'end_date',
            'status',
            'release_date',
            'remarks',
        ]);

        $loan = $debtor->loans()->firstOrCreate(
            ['remarks' => $loanAttributes['remarks']],
            Arr::except($loanAttributes, 'remarks'),
        );

        $principal = (float) $loan->principal;
        $terms = (int) $loan->terms;
        $principalPerPayment = round($principal / $terms, 2);
        $totalInterest = round($principal * ((float) $loan->interest_rate / 100), 2);
        $interestPerPayment = round($totalInterest / $terms, 2);
        $principalPaid = 0.0;
        $interestPaid = 0.0;

        for ($installment = 1; $installment <= $terms; $installment++) {
            $dueDate = $this->dueDate($loan, $installment);
            $principalDue = $installment === $terms
                ? round($principal - $principalPaid, 2)
                : $principalPerPayment;
            $interestDue = $installment === $terms
                ? round($totalInterest - $interestPaid, 2)
                : $interestPerPayment;

            $principalPaid += $principalDue;
            $interestPaid += $interestDue;

            $schedule = $loan->paymentSchedules()
                ->whereDate('date', $dueDate->toDateString())
                ->first();

            if ($schedule === null) {
                $schedule = $loan->paymentSchedules()->create([
                    'date' => $dueDate->toDateString(),
                    'payable' => round($principalDue + $interestDue, 2),
                    'principal' => $principalDue,
                    'interest' => $interestDue,
                    'balance' => max(0, round($principal - $principalPaid, 2)),
                ]);
            }

            if ($installment === 1 && $paymentDetails !== null) {
                $this->seedPayment($debtor, $loan, $schedule, $paymentDetails);
            }
        }
    }

    private function dueDate(Loan $loan, int $installment): CarbonImmutable
    {
        $startDate = CarbonImmutable::parse($loan->start_date);

        return match ($loan->type) {
            'weekly' => $startDate->addWeeks($installment),
            'daily' => $startDate->addDays($installment),
            default => $startDate->addMonths($installment),
        };
    }

    /**
     * @param  array{receipt_no: int, method: string}  $details
     */
    private function seedPayment(
        Debtor $debtor,
        Loan $loan,
        PaymentSchedule $schedule,
        array $details,
    ): void {
        $payment = Payment::query()->firstOrCreate(
            ['receipt_no' => $details['receipt_no']],
            [
                'loan_id' => $loan->id,
                'paid_at' => $schedule->date->setTime(9, 0),
                'method' => $details['method'],
                'amount' => $schedule->payable,
                'payor' => "{$debtor->fname} {$debtor->lname}",
            ],
        );

        if ($payment->loan_id !== $loan->id) {
            throw new LogicException(
                "Sample receipt number {$details['receipt_no']} is already assigned to a different loan.",
            );
        }

        PaidPaymentSchedule::query()->firstOrCreate(
            [
                'payment_id' => $payment->id,
                'payment_schedule_id' => $schedule->id,
            ],
            [
                'amount' => $payment->amount,
                'principal' => $schedule->principal,
                'interest' => $schedule->interest,
            ],
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function sampleDebtors(): array
    {
        return [
            [
                'fname' => 'Maria',
                'lname' => 'Santos',
                'barangay' => 'San Roque',
                'town' => 'Antipolo City',
                'province' => 'Rizal',
                'email' => 'maria.santos@example.test',
                'cell_no' => '09171234501',
                'reference' => 'Jose Santos',
                'reference_no' => 'REF-MDS-001',
                'occupation' => 'Public school teacher',
                'credit_limit' => 100000,
                'loans' => [
                    [
                        'type' => 'monthly',
                        'principal' => 45000,
                        'terms' => 12,
                        'interest_rate' => 5.0,
                        'start_date' => '2025-01-15',
                        'end_date' => '2026-01-15',
                        'status' => 'approved',
                        'release_date' => '2025-01-15',
                        'remarks' => 'Compound Eloquent sample loan 1',
                        'first_payment' => ['receipt_no' => 99010001, 'method' => 'gcash'],
                    ],
                    [
                        'type' => 'weekly',
                        'principal' => 12000,
                        'terms' => 8,
                        'interest_rate' => 3.0,
                        'start_date' => '2025-06-02',
                        'end_date' => '2025-07-28',
                        'status' => 'approved',
                        'release_date' => '2025-06-02',
                        'remarks' => 'Compound Eloquent sample loan 2',
                        'first_payment' => ['receipt_no' => 99010002, 'method' => 'cash'],
                    ],
                ],
            ],
            [
                'fname' => 'Jose',
                'lname' => 'Dela Cruz',
                'barangay' => 'Poblacion',
                'town' => 'San Jose',
                'province' => 'Batangas',
                'email' => 'jose.delacruz@example.test',
                'cell_no' => '09171234502',
                'reference' => 'Ramon Dela Cruz',
                'reference_no' => 'REF-JDC-002',
                'occupation' => 'Tricycle operator',
                'credit_limit' => 85000,
                'loans' => [
                    [
                        'type' => 'monthly',
                        'principal' => 60000,
                        'terms' => 12,
                        'interest_rate' => 6.0,
                        'start_date' => '2025-02-01',
                        'end_date' => '2026-02-01',
                        'status' => 'approved',
                        'release_date' => '2025-02-01',
                        'remarks' => 'Compound Eloquent sample loan 1',
                        'first_payment' => ['receipt_no' => 99010003, 'method' => 'cash'],
                    ],
                    [
                        'type' => 'monthly',
                        'principal' => 25000,
                        'terms' => 10,
                        'interest_rate' => 4.0,
                        'start_date' => '2025-08-01',
                        'end_date' => '2026-06-01',
                        'status' => 'approved',
                        'release_date' => '2025-08-01',
                        'remarks' => 'Compound Eloquent sample loan 2',
                        'first_payment' => null,
                    ],
                ],
            ],
            [
                'fname' => 'Liza',
                'lname' => 'Mendoza',
                'barangay' => 'Lahug',
                'town' => 'Cebu City',
                'province' => 'Cebu',
                'email' => 'liza.mendoza@example.test',
                'cell_no' => '09171234503',
                'reference' => 'Elena Mendoza',
                'reference_no' => 'REF-LM-003',
                'occupation' => 'Sari-sari store owner',
                'credit_limit' => 90000,
                'loans' => [
                    [
                        'type' => 'weekly',
                        'principal' => 20000,
                        'terms' => 12,
                        'interest_rate' => 5.0,
                        'start_date' => '2025-03-03',
                        'end_date' => '2025-05-26',
                        'status' => 'approved',
                        'release_date' => '2025-03-03',
                        'remarks' => 'Compound Eloquent sample loan 1',
                        'first_payment' => ['receipt_no' => 99010004, 'method' => 'maya'],
                    ],
                    [
                        'type' => 'monthly',
                        'principal' => 35000,
                        'terms' => 12,
                        'interest_rate' => 4.5,
                        'start_date' => '2025-11-15',
                        'end_date' => '2026-11-15',
                        'status' => 'approved',
                        'release_date' => '2025-11-15',
                        'remarks' => 'Compound Eloquent sample loan 2',
                        'first_payment' => null,
                    ],
                ],
            ],
            [
                'fname' => 'Mark',
                'lname' => 'Villanueva',
                'barangay' => 'San Isidro',
                'town' => 'Davao City',
                'province' => 'Davao del Sur',
                'email' => 'mark.villanueva@example.test',
                'cell_no' => '09171234504',
                'reference' => 'Rene Villanueva',
                'reference_no' => 'REF-MV-004',
                'occupation' => 'Construction worker',
                'credit_limit' => 120000,
                'loans' => [
                    [
                        'type' => 'monthly',
                        'principal' => 80000,
                        'terms' => 12,
                        'interest_rate' => 4.5,
                        'start_date' => '2025-01-10',
                        'end_date' => '2026-01-10',
                        'status' => 'approved',
                        'release_date' => '2025-01-10',
                        'remarks' => 'Compound Eloquent sample loan 1',
                        'first_payment' => ['receipt_no' => 99010005, 'method' => 'bank transfer'],
                    ],
                    [
                        'type' => 'daily',
                        'principal' => 8000,
                        'terms' => 10,
                        'interest_rate' => 2.5,
                        'start_date' => '2025-05-01',
                        'end_date' => '2025-05-11',
                        'status' => 'approved',
                        'release_date' => '2025-05-01',
                        'remarks' => 'Compound Eloquent sample loan 2',
                        'first_payment' => null,
                    ],
                ],
            ],
            [
                'fname' => 'Angela',
                'lname' => 'Garcia',
                'barangay' => 'Maligaya',
                'town' => 'Cabanatuan City',
                'province' => 'Nueva Ecija',
                'email' => 'angela.garcia@example.test',
                'cell_no' => '09171234505',
                'reference' => 'Rosa Garcia',
                'reference_no' => 'REF-AG-005',
                'occupation' => 'Market vendor',
                'credit_limit' => 75000,
                'loans' => [
                    [
                        'type' => 'weekly',
                        'principal' => 15000,
                        'terms' => 10,
                        'interest_rate' => 3.5,
                        'start_date' => '2025-02-10',
                        'end_date' => '2025-04-21',
                        'status' => 'approved',
                        'release_date' => '2025-02-10',
                        'remarks' => 'Compound Eloquent sample loan 1',
                        'first_payment' => ['receipt_no' => 99010006, 'method' => 'gcash'],
                    ],
                    [
                        'type' => 'monthly',
                        'principal' => 50000,
                        'terms' => 12,
                        'interest_rate' => 6.0,
                        'start_date' => '2025-08-20',
                        'end_date' => '2026-08-20',
                        'status' => 'approved',
                        'release_date' => '2025-08-20',
                        'remarks' => 'Compound Eloquent sample loan 2',
                        'first_payment' => null,
                    ],
                ],
            ],
        ];
    }
}
