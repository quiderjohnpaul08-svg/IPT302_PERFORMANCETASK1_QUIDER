<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection Report</h1>
        </div>

        <form method="GET" action="{{ route('daily-collection-report') }}" class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="w-full sm:w-64">
                    <label for="date" class="block text-sm font-semibold">Date</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ old('date', $selectedDate) }}"
                        required
                        class="mt-2 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/20 dark:border-stone-700 dark:bg-stone-950 dark:text-stone-100"
                    >
                    @error('date')
                        <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex justify-center rounded-lg bg-teal-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2 dark:ring-offset-stone-900">
                    Generate
                </button>
            </div>
        </form>

        @if ($selectedDate !== null)
            <section aria-labelledby="report-heading">
                <h2 id="report-heading" class="sr-only">Payments for {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('F j, Y') }}</h2>

                @if ($rows->isNotEmpty())
                    <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                        <table class="w-full text-left text-sm">
                            <caption class="sr-only">Daily collection report for {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('F j, Y') }}</caption>
                            <thead class="bg-stone-50 text-stone-700 dark:bg-stone-950 dark:text-stone-300">
                                <tr>
                                    <th scope="col" class="px-4 py-3 font-semibold">TIME</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">DEBTOR NAME</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold">AMOUNT</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">PAYMENT ALLOCATION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-3 tabular-nums">{{ $row['time'] }}</td>
                                        <td class="px-4 py-3 font-medium">{{ $row['debtor_name'] }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right font-medium tabular-nums">₱{{ number_format($row['amount'], 2) }}</td>
                                        <td class="min-w-80 px-4 py-3">{{ $row['allocation'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rounded-xl border border-stone-200 bg-white px-5 py-8 text-center text-sm text-stone-600 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-400">
                        No payments exist for {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('F j, Y') }}.
                    </div>
                @endif
            </section>
        @endif
    </div>
</x-layouts.app>
