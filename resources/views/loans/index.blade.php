<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Loan ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Terms</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4">{{ $loan->id }}</td>
                            <td class="px-5 py-4">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname}}</td>
                            <td class="px-5 py-4">{{ $loan->type }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                    aria-label="View {{ $loan->fname }} {{ $loan->lname }}"
                                    class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
