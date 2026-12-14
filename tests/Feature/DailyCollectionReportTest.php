<?php

namespace Tests\Feature;

use App\Models\Debtor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyCollectionReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_report_requires_a_valid_date(): void
    {
        $this->get(route('daily-collection-report'))
            ->assertOk()
            ->assertSee('Daily Collection Report');

        $this->get(route('daily-collection-report', ['date' => 'not-a-date']))
            ->assertSessionHasErrors('date');
    }

    public function test_report_shows_only_payments_received_on_the_selected_date(): void
    {
        $debtor = Debtor::query()->create($this->debtorAttributes());
        $loan = $debtor->loans()->create($this->loanAttributes());
        $augustSchedule = $loan->paymentSchedules()->create([
            'date' => '2026-08-15',
            'payable' => 1200,
            'principal' => 1000,
            'interest' => 200,
            'balance' => 0,
        ]);
        $septemberSchedule = $loan->paymentSchedules()->create([
            'date' => '2026-09-15',
            'payable' => 1200,
            'principal' => 1000,
            'interest' => 200,
            'balance' => 600,
        ]);

        $payment = $loan->payments()->create([
            'receipt_no' => 7001,
            'paid_at' => '2026-08-15 09:10:00',
            'method' => 'cash',
            'amount' => 1800,
            'payor' => 'Ada Lovelace',
        ]);
        $augustSchedule->paidPaymentSchedules()->create([
            'payment_id' => $payment->id,
            'amount' => 1200,
            'principal' => 1000,
            'interest' => 200,
        ]);
        $septemberSchedule->paidPaymentSchedules()->create([
            'payment_id' => $payment->id,
            'amount' => 600,
            'principal' => 500,
            'interest' => 100,
        ]);

        $loan->payments()->create([
            'receipt_no' => 7002,
            'paid_at' => '2026-08-16 10:12:00',
            'method' => 'cash',
            'amount' => 300,
            'payor' => 'Ada Lovelace',
        ]);

        $this->get(route('daily-collection-report', ['date' => '2026-08-15']))
            ->assertOk()
            ->assertSee('9:10 AM')
            ->assertSee('Ada Lovelace')
            ->assertSee('₱1,800.00')
            ->assertSee('Aug 2026')
            ->assertSee('Sep 2026')
            ->assertSee('600')
            ->assertDontSee('10:12 AM')
            ->assertDontSee('₱300.00');
    }

    public function test_report_shows_a_helpful_message_when_no_payments_exist(): void
    {
        $this->get(route('daily-collection-report', ['date' => '2026-12-31']))
            ->assertOk()
            ->assertSee('No payments exist for December 31, 2026');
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

    /**
     * @return array<string, mixed>
     */
    private function loanAttributes(): array
    {
        return [
            'type' => 'monthly',
            'principal' => 10000,
            'terms' => 10,
            'interest_rate' => 3.5,
            'start_date' => '2026-01-01',
            'end_date' => '2026-10-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ];
    }
}
