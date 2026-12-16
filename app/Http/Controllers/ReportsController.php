<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSchedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function dailyCollection(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $selectedDate = $validated['date'] ?? null;

        $payments = collect();

        if ($selectedDate !== null) {
            $payments = Payment::query()
                ->with([
                    'paidPaymentSchedules.paymentSchedule.loan.debtor',
                ])
                ->whereDate('paid_at', $selectedDate)
                ->orderBy('paid_at')
                ->orderBy('id')
                ->get();
        }

        return view('reports.daily-collection', [
            'payments' => $payments,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function overdue(): View
    {
        $overdue = PaymentSchedule::query()
            ->with(['loan.debtor'])
            ->where('balance', '>', 0)
            ->whereDate('date', '<', now()->toDateString())
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        return view('overdue', ['overdue' => $overdue]);
    }
}
