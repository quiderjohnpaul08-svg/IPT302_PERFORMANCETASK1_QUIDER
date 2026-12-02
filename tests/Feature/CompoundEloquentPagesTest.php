<?php

namespace Tests\Feature;

use App\Models\Debtor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompoundEloquentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_debtor_directory_shows_required_columns_and_paginates(): void
    {
        $firstDebtor = null;

        for ($number = 1; $number <= 26; $number++) {
            $debtor = Debtor::query()->create($this->debtorAttributes($number));
            $firstDebtor ??= $debtor;
        }

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSee('Credit limit')
            ->assertSee('Address')
            ->assertSee('Phone')
            ->assertSee('Student 01')
            ->assertDontSee('Student 26')
            ->assertSee(route('debtors.show', $firstDebtor), false);

        $this->get(route('debtors.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Student 26');
    }

    public function test_debtor_detail_lists_only_the_selected_debtors_loans(): void
    {
        $debtor = Debtor::query()->create($this->debtorAttributes(1));
        $otherDebtor = Debtor::query()->create($this->debtorAttributes(2));
        $loan = $debtor->loans()->create($this->loanAttributes('monthly'));
        $otherDebtor->loans()->create($this->loanAttributes('daily'));

        $this->get(route('debtors.show', $debtor))
            ->assertOk()
            ->assertSee('Debtor ID')
            ->assertSee('Loan ID')
            ->assertSee('Monthly')
            ->assertDontSee('Daily')
            ->assertSee(route('loans.show', $loan), false);
    }

    public function test_loan_directory_shows_related_debtor_names_and_detail_links(): void
    {
        $debtor = Debtor::query()->create($this->debtorAttributes(1));
        $loan = $debtor->loans()->create($this->loanAttributes('weekly'));

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSee('Debtor Name')
            ->assertSee('Type')
            ->assertSee('Terms')
            ->assertSee('Principal')
            ->assertSee('Student 01')
            ->assertSee('Weekly')
            ->assertSee(route('loans.show', $loan), false);
    }

    public function test_loan_detail_lists_only_its_payments(): void
    {
        $debtor = Debtor::query()->create($this->debtorAttributes(1));
        $loan = $debtor->loans()->create($this->loanAttributes('monthly'));
        $otherLoan = $debtor->loans()->create($this->loanAttributes('weekly'));
        $loan->payments()->create([
            'receipt_no' => 101,
            'paid_at' => '2026-02-01 09:00:00',
            'method' => 'cash',
            'amount' => 500,
            'payor' => 'Student 01',
        ]);
        $otherLoan->payments()->create([
            'receipt_no' => 202,
            'paid_at' => '2026-03-01 09:00:00',
            'method' => 'cash',
            'amount' => 700,
            'payor' => 'Other Borrower',
        ]);

        $this->get(route('loans.show', $loan))
            ->assertOk()
            ->assertSee('Payments')
            ->assertSee('OR No')
            ->assertSee('Payee')
            ->assertSee('Feb 1, 2026')
            ->assertSee('101')
            ->assertSee('₱500.00')
            ->assertDontSee('Other Borrower')
            ->assertDontSee('Mar 1, 2026')
            ->assertDontSee('₱700.00');
    }

    public function test_missing_debtors_and_loans_return_not_found(): void
    {
        $this->get('/debtor/999')->assertNotFound();
        $this->get('/loans/999')->assertNotFound();
    }

    /**
     * @return array<string, string|int>
     */
    private function debtorAttributes(int $number): array
    {
        return [
            'fname' => 'Student',
            'lname' => sprintf('%02d', $number),
            'barangay' => 'Central',
            'town' => 'London',
            'province' => 'London',
            'email' => sprintf('student%02d@example.test', $number),
            'cell_no' => '09123456789',
            'reference' => 'Reference',
            'reference_no' => sprintf('REF-%03d', $number),
            'occupation' => 'Student',
            'credit_limit' => 50000,
        ];
    }

    /**
     * @return array<string, string|int>
     */
    private function loanAttributes(string $type): array
    {
        return [
            'type' => $type,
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
