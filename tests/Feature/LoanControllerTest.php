<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_with_debtor_names(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertSeeText('Debtor Name')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSee(route('loans.show', $loanId));

        $this->assertSame('/loans', route('loans.index', [], false));
    }

    public function test_guests_can_filter_loans_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $dailyLoanId = $this->insertLoan($debtorId, 'daily');
        $weeklyLoanId = $this->insertLoan($debtorId, 'weekly');
        $monthlyLoanId = $this->insertLoan($debtorId, 'monthly');

        $response = $this->get(route('loans.index', ['type' => 'weekly']));

        $response->assertOk()
            ->assertSeeText('Filter by type')
            ->assertSeeText('Weekly')
            ->assertSee('value="weekly" selected', false)
            ->assertSee(route('loans.show', $weeklyLoanId))
            ->assertDontSee(route('loans.show', $dailyLoanId))
            ->assertDontSee(route('loans.show', $monthlyLoanId));
    }

    public function test_guests_cannot_filter_loans_by_an_unsupported_type(): void
    {
        $this->get(route('loans.index', ['type' => 'yearly']))->assertUnprocessable();
    }

    public function test_guests_can_view_loan_details_and_unique_related_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $otherLoanId = $this->insertLoan($debtorId, 'weekly');
        $firstScheduleId = $this->insertPaymentSchedule($loanId);
        $secondScheduleId = $this->insertPaymentSchedule($loanId, '2026-02-01');
        $otherScheduleId = $this->insertPaymentSchedule($otherLoanId);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-01-15 10:30:00',
            'method' => 'cash',
            'amount' => 2000,
            'payor' => 'Cashier One',
        ]);
        DB::table('paid_payment_schedules')->insert([
            [
                'payment_id' => $paymentId,
                'payment_schedule_id' => $firstScheduleId,
                'amount' => 1000,
                'principal' => 900,
                'interest' => 100,
            ],
            [
                'payment_id' => $paymentId,
                'payment_schedule_id' => $secondScheduleId,
                'amount' => 1000,
                'principal' => 900,
                'interest' => 100,
            ],
        ]);
        $otherPaymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000002,
            'paid_at' => '2026-01-16 10:30:00',
            'method' => 'cash',
            'amount' => 1000,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $otherPaymentId,
            'payment_schedule_id' => $otherScheduleId,
            'amount' => 1000,
            'principal' => 900,
            'interest' => 100,
        ]);

        $response = $this->get(route('loans.show', $loanId));

        $response->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan #'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Payments')
            ->assertSeeText('Date')
            ->assertSeeText('OR No')
            ->assertSeeText('Payee')
            ->assertSeeText('Amount')
            ->assertSeeText('800000001')
            ->assertSeeText('Cashier One')
            ->assertDontSeeText('800000002');

        $this->assertSame(1, substr_count($response->getContent(), '800000001'));
    }

    public function test_the_loan_detail_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId, string $type = 'monthly'): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => 12000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertPaymentSchedule(int $loanId, string $date = '2026-01-01'): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => 1000,
            'principal' => 900,
            'interest' => 100,
        ]);
    }
}
