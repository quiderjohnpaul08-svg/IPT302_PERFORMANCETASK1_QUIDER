<?php

namespace Tests\Feature;

use App\Models\Debtor;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DebtorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_home_and_debtor_directory_show_the_paginated_directory(): void
    {
        Debtor::query()->create($this->debtorAttributes());

        $this->get('/')
            ->assertOk()
            ->assertSee('Debtors')
            ->assertSee('Ada Lovelace');

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSee('1 debtor')
            ->assertSee('London, London');
    }

    public function test_debtor_details_show_related_loans_and_payment_schedules(): void
    {
        $debtor = Debtor::query()->create($this->debtorAttributes());
        $loan = $debtor->loans()->create([
            'type' => 'monthly',
            'principal' => 10000,
            'terms' => 10,
            'interest_rate' => 3.5,
            'start_date' => '2026-01-01',
            'end_date' => '2026-10-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
        $schedule = $loan->paymentSchedules()->create([
            'date' => '2026-02-01',
            'payable' => 1200,
            'principal' => 1000,
            'interest' => 200,
            'balance' => 9000,
        ]);
        $payment = Payment::query()->create([
            'receipt_no' => 123,
            'paid_at' => '2026-02-01 09:00:00',
            'method' => 'cash',
            'amount' => 500,
            'payor' => 'Ada Lovelace',
        ]);
        $schedule->paidPaymentSchedules()->create([
            'payment_id' => $payment->id,
            'amount' => 500,
            'principal' => 400,
            'interest' => 100,
        ]);

        $this->get(route('debtors.show', $debtor))
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertSee('Monthly')
            ->assertSee('₱500.00')
            ->assertSee('₱9,000.00');
    }

    /**
     * @return array<string, string|int>
     */
    private function debtorAttributes(): array
    {
        return [
            'fname' => 'Ada',
            'lname' => 'Lovelace',
            'barangay' => 'Central',
            'town' => 'London',
            'province' => 'London',
            'email' => 'ada@example.test',
            'cell_no' => '09123456789',
            'reference' => 'Charles Babbage',
            'reference_no' => 'REF-001',
            'occupation' => 'Mathematician',
            'credit_limit' => 50000,
        ];
    }
}
