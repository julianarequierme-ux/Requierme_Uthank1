<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Reports Generation Project</h1>
        </div>

        <section aria-labelledby="daily-collection-heading">
            <h2 id="daily-collection-heading" class="text-2xl font-semibold">Daily Collection Report</h2>
            <p class="mt-3 text-sm text-stone-700 dark:text-stone-300">
                Pick a single date. After generating the report, only payments received on that date are shown.
            </p>

            <form method="GET" action="{{ route('reports.daily-collection') }}" class="mt-5 flex flex-wrap items-end gap-3">
                <div>
                    <label for="date" class="block text-sm font-semibold">Date</label>
                    <input
                        id="date"
                        name="date"
                        type="date"
                        value="{{ $selectedDate }}"
                        required
                        class="mt-1 rounded-md border border-stone-300 bg-white px-3 py-2 text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100"
                    >
                </div>
                <button type="submit" class="rounded-md bg-teal-700 px-4 py-2 font-semibold text-white hover:bg-teal-800">
                    Generate
                </button>
            </form>

            @error('date')
                <p class="mt-2 text-sm font-semibold text-red-700">{{ $message }}</p>
            @enderror

            <div class="mt-6 overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">
                        Daily collection report{{ $selectedDate ? ' for '.$selectedDate : '' }}
                    </caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">TIME</th>
                            <th scope="col" class="px-4 py-3 font-semibold">DEBTOR NAME</th>
                            <th scope="col" class="px-4 py-3 text-right font-semibold">AMOUNT</th>
                            <th scope="col" class="px-4 py-3 font-semibold">PAYMENT ALLOCATION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            @php
                                $allocations = $payment->paidPaymentSchedules
                                    ->filter(fn ($allocation) => $allocation->paymentSchedule !== null)
                                    ->sortBy(fn ($allocation) => $allocation->paymentSchedule->date);
                                $debtors = $allocations
                                    ->map(fn ($allocation) => $allocation->paymentSchedule->loan?->debtor)
                                    ->filter()
                                    ->unique(fn ($debtor) => $debtor->id)
                                    ->map(fn ($debtor) => $debtor->fname.' '.$debtor->lname)
                                    ->implode(', ');
                            @endphp
                            <tr>
                                <td class="px-4 py-4">{{ $payment->paid_at->format('g:i A') }}</td>
                                <td class="px-4 py-4">{{ $debtors ?: $payment->payor }}</td>
                                <td class="px-4 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-4 py-4 whitespace-normal">
                                    @forelse ($allocations as $allocation)
                                        @php
                                            $schedule = $allocation->paymentSchedule;
                                        @endphp
                                        <div>
                                            {{ $schedule->date instanceof \Carbon\CarbonInterface
                                                ? $schedule->date->format('M Y')
                                                : \Illuminate\Support\Carbon::parse($schedule->date)->format('M Y') }}
                                            ₱{{ number_format($allocation->amount, 2) }}
                                            Bal: ₱{{ number_format($schedule->balance ?? 0, 2) }}
                                        </div>
                                    @empty
                                        <span>No allocation recorded</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-stone-600 dark:text-stone-400">
                                    {{ $selectedDate ? 'No payments received on '.$selectedDate.'.' : 'Select a date to generate the report.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
