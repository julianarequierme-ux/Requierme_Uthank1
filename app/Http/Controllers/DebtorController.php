<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\View\View;

class DebtorController extends Controller
{
    public function index(): View
    {
        $debtors = Debtor::query()
            ->orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(25);

        return view('debtors.index', ['debtors' => $debtors]);
    }

    public function show(Debtor $debtor): View
    {
        $debtor->load([
            'loans' => fn ($query) => $query
                ->with('paymentSchedules')
                ->orderByDesc('id'),
        ]);

        return view('debtors.show', [
            'debtor' => $debtor,
            'loans' => $debtor->loans,
        ]);
    }
}
