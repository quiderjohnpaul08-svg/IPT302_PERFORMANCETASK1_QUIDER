<?php

namespace Tests\Feature;

use App\Models\Debtor;
use App\Models\Loan;
use App\Models\PaidPaymentSchedule;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SampleCompoundEloquentSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_database_seeder_creates_a_repeatable_compound_eloquent_sample_graph(): void
    {
        Artisan::call('db:seed', ['--class' => DatabaseSeeder::class, '--no-interaction' => true]);
        Artisan::call('db:seed', ['--class' => DatabaseSeeder::class, '--no-interaction' => true]);

        $this->assertDatabaseCount('debtors', 5);
        $this->assertDatabaseCount('loans', 10);
        $this->assertDatabaseCount('payment_schedules', 110);
        $this->assertDatabaseCount('payments', 6);
        $this->assertDatabaseCount('paid_payment_schedules', 6);
        $this->assertDatabaseCount('users', 1);

        $debtors = Debtor::query()->with('loans')->get();
        $this->assertCount(5, $debtors);

        foreach ($debtors as $debtor) {
            $this->assertCount(2, $debtor->loans);
        }

        $payment = Payment::query()
            ->with(['loan.debtor', 'paidPaymentSchedules.paymentSchedule'])
            ->where('receipt_no', 99010001)
            ->firstOrFail();

        $this->assertSame('Maria', $payment->loan->debtor->fname);
        $this->assertCount(1, $payment->paidPaymentSchedules);
        $this->assertSame(
            $payment->loan_id,
            $payment->paidPaymentSchedules->first()->paymentSchedule->loan_id,
        );
        $this->assertSame(10, Loan::query()->count());
        $this->assertSame(110, PaymentSchedule::query()->count());
        $this->assertSame(6, PaidPaymentSchedule::query()->count());

        $debtor = Debtor::query()->where('email', 'maria.santos@example.test')->firstOrFail();
        $loan = $debtor->loans()->orderBy('id')->firstOrFail();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSee('Maria Santos');

        $this->get(route('debtors.show', $debtor))
            ->assertOk()
            ->assertSee('Loans')
            ->assertSee('Payment schedule');

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertSee($loan->id);

        $this->get(route('loans.show', $loan))
            ->assertOk()
            ->assertSee('99010001')
            ->assertSee('₱3,937.50');
    }
}
