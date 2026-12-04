<x-layouts.app title="View Loan">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
        Loan Details
    </h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Loan Info</h2>

            <hr>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Loan ID:</b></div>
                <div class="px-2 py-1">{{ $loan->id }}</div>
            </div>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Debtor Name:</b></div>
                <div class="px-2 py-1">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</div>
            </div>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Loan Type:</b></div>
                <div class="px-2 py-1">{{ ucfirst($loan->type) }}</div>
            </div>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Terms:</b></div>
                <div class="px-2 py-1">{{ $loan->terms }}</div>
            </div>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Principal:</b></div>
                <div class="px-2 py-1">{{ number_format($loan->principal, 2) }}</div>
            </div>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Interest Rate:</b></div>
                <div class="px-2 py-1">{{ $loan->interest_rate }}%</div>
            </div>

            <div class="grid-cols-2 grid">
                <div class="px-2 py-1"><b>Status:</b></div>
                <div class="px-2 py-1">{{ ucfirst($loan->status) }}</div>
            </div>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Payments</h2>

            <hr>

            <div class="mt-3 overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr>
                            <th class="px-3 py-2">Date</th>
                            <th class="px-3 py-2">OR No.</th>
                            <th class="px-3 py-2">Payee</th>
                            <th class="px-3 py-2">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $payments = $loan->paymentSchedules
                                ->flatMap(fn ($schedule) => $schedule->paidPaymentSchedules)
                                ->unique('payment_id');
                        @endphp

                        @forelse ($payments as $paid)
                            <tr>
                                <td class="px-3 py-2">
                                    {{ $paid->payment->paid_at }}
                                </td>

                                <td class="px-3 py-2">
                                    {{ $paid->payment->receipt_no }}
                                </td>

                                <td class="px-3 py-2">
                                    {{ $paid->payment->payor }}
                                </td>

                                <td class="px-3 py-2">
                                    {{ number_format($paid->payment->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-2 text-center">
                                    No recorded payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>