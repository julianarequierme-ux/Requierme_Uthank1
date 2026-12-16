<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportsControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_generate_a_daily_collection_report_for_a_selected_date(): void
    {
        $this->withoutVite();

        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $scheduleId = $this->insertPaymentSchedule($loanId);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-08-15 09:10:00',
            'method' => 'cash',
            'amount' => 1200,
            'payor' => 'Virgilio Asotigue',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 1200,
            'principal' => 1000,
            'interest' => 200,
        ]);

        $response = $this->get(route('reports.daily-collection', ['date' => '2026-08-15']));

        $response->assertOk()
            ->assertViewIs('reports.daily-collection')
            ->assertSeeText('Daily Collection Report')
            ->assertSeeText('TIME')
            ->assertSeeText('DEBTOR NAME')
            ->assertSeeText('AMOUNT')
            ->assertSeeText('PAYMENT ALLOCATION')
            ->assertSeeText('9:10 AM')
            ->assertSeeText('Virgilio Asotigue')
            ->assertSeeText('₱1,200.00')
            ->assertSeeText('Aug 2026');

        $this->assertSame('/reports/daily-collection', route('reports.daily-collection', [], false));
    }

    public function test_daily_collection_report_excludes_payments_from_other_dates(): void
    {
        $this->withoutVite();

        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $selectedScheduleId = $this->insertPaymentSchedule($loanId);
        $otherDebtorId = $this->insertDebtor('Rebecca', 'Malmis');
        $otherLoanId = $this->insertLoan($otherDebtorId);
        $otherScheduleId = $this->insertPaymentSchedule($otherLoanId);

        foreach ([
            ['receipt_no' => 800000002, 'paid_at' => '2026-08-15 10:00:00', 'schedule_id' => $selectedScheduleId, 'payor' => 'Selected Date'],
            ['receipt_no' => 800000003, 'paid_at' => '2026-08-16 10:00:00', 'schedule_id' => $otherScheduleId, 'payor' => 'Other Date'],
        ] as $payment) {
            $paymentId = DB::table('payments')->insertGetId([
                'receipt_no' => $payment['receipt_no'],
                'paid_at' => $payment['paid_at'],
                'method' => 'cash',
                'amount' => 500,
                'payor' => $payment['payor'],
            ]);
            DB::table('paid_payment_schedules')->insert([
                'payment_id' => $paymentId,
                'payment_schedule_id' => $payment['schedule_id'],
                'amount' => 500,
                'principal' => 400,
                'interest' => 100,
            ]);
        }

        $response = $this->get(route('reports.daily-collection', ['date' => '2026-08-15']));

        $response->assertOk()
            ->assertSeeText('Virgilio Asotigue')
            ->assertDontSeeText('Rebecca Malmis');
    }

    public function test_daily_collection_report_rejects_an_invalid_date(): void
    {
        $this->withoutVite();

        $this->get(route('reports.daily-collection', ['date' => 'not-a-date']))
            ->assertSessionHasErrors('date');
    }

    private function insertDebtor(string $firstName = 'Virgilio', string $lastName = 'Asotigue'): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($firstName.'.'.$lastName).'@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Vendor',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 12000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertPaymentSchedule(int $loanId): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-08-01',
            'payable' => 1200,
            'principal' => 1000,
            'interest' => 200,
            'balance' => 0,
        ]);
    }
}
