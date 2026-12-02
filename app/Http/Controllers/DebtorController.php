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
            'loans' => fn ($query) => $query->orderByDesc('start_date')->orderBy('id'),
            'loans.paymentSchedules' => fn ($query) => $query->orderBy('date'),
            'loans.paymentSchedules.paidPaymentSchedules',
        ]);

        return view('debtors.show', ['debtor' => $debtor]);
    }
}
