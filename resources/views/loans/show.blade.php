<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">
                &larr; Back to Loans
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Loan Info</h2>
                <hr class="my-4 border-stone-200 dark:border-stone-800">

                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Loan ID</dt>
                        <dd class="mt-1 font-medium tabular-nums">{{ $loan->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Debtor</dt>
                        <dd class="mt-1 font-medium">
                            <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-teal-800 hover:underline dark:text-teal-300">
                                {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Type</dt>
                        <dd class="mt-1 font-medium">{{ ucfirst($loan->type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Terms</dt>
                        <dd class="mt-1 font-medium">{{ $loan->terms }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Principal</dt>
                        <dd class="mt-1 font-medium tabular-nums">₱{{ number_format((float) $loan->principal, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Interest rate</dt>
                        <dd class="mt-1 font-medium">{{ $loan->interest_rate }}%</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Status</dt>
                        <dd class="mt-1 font-medium">{{ ucfirst($loan->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Start date</dt>
                        <dd class="mt-1 font-medium">{{ $loan->start_date->format('M j, Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Payments</h2>
                <hr class="my-4 border-stone-200 dark:border-stone-800">

                <div class="overflow-x-auto rounded-lg border border-stone-200 dark:border-stone-800">
                    <table class="w-full whitespace-nowrap text-left text-sm">
                        <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                        <thead class="bg-stone-50 text-stone-700 dark:bg-stone-950 dark:text-stone-300">
                            <tr>
                                <th scope="col" class="px-3 py-2 font-semibold">Date</th>
                                <th scope="col" class="px-3 py-2 font-semibold">OR No</th>
                                <th scope="col" class="px-3 py-2 font-semibold">Payee</th>
                                <th scope="col" class="px-3 py-2 text-right font-semibold">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($loan->payments as $payment)
                                <tr>
                                    <td class="px-3 py-2">{{ $payment->paid_at->format('M j, Y') }}</td>
                                    <td class="px-3 py-2 tabular-nums">{{ $payment->receipt_no }}</td>
                                    <td class="px-3 py-2">{{ $payment->payor }}</td>
                                    <td class="px-3 py-2 text-right tabular-nums">₱{{ number_format((float) $payment->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-8 text-center text-stone-600 dark:text-stone-400">No payments to display.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
