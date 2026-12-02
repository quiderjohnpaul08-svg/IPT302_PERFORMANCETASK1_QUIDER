<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">
                &larr; Back to Debtors
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Debtor Info</h2>
                <hr class="my-4 border-stone-200 dark:border-stone-800">

                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Name</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Debtor ID</dt>
                        <dd class="mt-1 font-medium tabular-nums">{{ $debtor->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Occupation</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->occupation }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Email</dt>
                        <dd class="mt-1 break-words font-medium">{{ $debtor->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Cell number</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->cell_no }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Address</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Credit limit</dt>
                        <dd class="mt-1 font-medium tabular-nums">₱{{ number_format((float) $debtor->credit_limit, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Reference</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->reference }} ({{ $debtor->reference_no }})</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Loans</h2>
                <hr class="my-4 border-stone-200 dark:border-stone-800">

                @if ($debtor->loans->isNotEmpty())
                    <div class="overflow-x-auto rounded-lg border border-stone-200 dark:border-stone-800">
                        <table class="w-full whitespace-nowrap text-left text-sm">
                            <caption class="sr-only">Loans belonging to {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                            <thead class="bg-stone-50 text-stone-700 dark:bg-stone-950 dark:text-stone-300">
                                <tr>
                                    <th scope="col" class="relative px-3 py-2 font-semibold">Loan ID</th>
                                    <th scope="col" class="px-3 py-2 font-semibold">Type</th>
                                    <th scope="col" class="px-3 py-2 text-right font-semibold">Terms</th>
                                    <th scope="col" class="px-3 py-2 text-right font-semibold">Principal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                                @foreach ($debtor->loans as $loan)
                                    <tr>
                                        <td class="px-3 py-2">
                                            <a href="{{ route('loans.show', $loan) }}" class="font-semibold text-teal-800 hover:underline dark:text-teal-300">
                                                {{ $loan->id }}
                                            </a>
                                        </td>
                                        <td class="px-3 py-2">{{ ucfirst($loan->type) }}</td>
                                        <td class="px-3 py-2 text-right tabular-nums">{{ $loan->terms }}</td>
                                        <td class="px-3 py-2 text-right tabular-nums">₱{{ number_format((float) $loan->principal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="py-4 text-sm text-stone-600 dark:text-stone-400">No loans to display.</p>
                @endif

                @foreach ($debtor->loans as $loan)
                    @if ($loan->paymentSchedules->isNotEmpty())
                        <div class="mt-5">
                            <h3 class="font-semibold">{{ ucfirst($loan->type) }} loan payment schedule</h3>
                            <div class="mt-3 overflow-x-auto rounded-lg border border-stone-200 dark:border-stone-800">
                                <table class="w-full whitespace-nowrap text-left text-sm">
                                    <caption class="sr-only">Payment schedule for {{ $loan->type }} loan {{ $loan->id }}</caption>
                                    <thead class="bg-stone-50 text-stone-700 dark:bg-stone-950 dark:text-stone-300">
                                        <tr>
                                            <th scope="col" class="px-3 py-2 font-semibold">Date</th>
                                            <th scope="col" class="px-3 py-2 text-right font-semibold">Payable</th>
                                            <th scope="col" class="px-3 py-2 text-right font-semibold">Paid</th>
                                            <th scope="col" class="px-3 py-2 text-right font-semibold">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                                        @foreach ($loan->paymentSchedules as $schedule)
                                            <tr>
                                                <td class="px-3 py-2">{{ $schedule->date->format('M j, Y') }}</td>
                                                <td class="px-3 py-2 text-right tabular-nums">₱{{ number_format((float) $schedule->payable, 2) }}</td>
                                                <td class="px-3 py-2 text-right tabular-nums">₱{{ number_format((float) $schedule->paidPaymentSchedules->sum('amount'), 2) }}</td>
                                                <td class="px-3 py-2 text-right tabular-nums">₱{{ number_format((float) $schedule->balance, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endforeach
            </section>
        </div>
    </div>
</x-layouts.app>
