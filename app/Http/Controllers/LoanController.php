<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with('debtor')
            ->orderBy('id')
            ->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'debtor',
            'payments' => fn ($query) => $query->orderByDesc('paid_at')->orderBy('id'),
        ]);

        return view('loans.show', ['loan' => $loan]);
    }
}
