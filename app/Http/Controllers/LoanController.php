<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');

        abort_unless(
            $type === null || (is_string($type) && in_array($type, ['daily', 'weekly', 'monthly'], true)),
            422,
            'The selected loan type is invalid.',
        );

        $loans = Loan::query()
            ->with('debtor')
            ->when($type !== null, fn (Builder $query) => $query->where('type', $type))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'selectedType' => $type,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');

        $payments = Payment::query()
            ->whereHas(
                'paidPaymentSchedules.paymentSchedule',
                fn (Builder $query) => $query->whereBelongsTo($loan),
            )
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        return view('loans.show', [
            'loan' => $loan,
            'payments' => $payments,
        ]);
    }
}
