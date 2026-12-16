<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function dailyCollection(Request $request): View
    {
        $selectedDate = $request->input(
            'date',
            Carbon::today()->toDateString()
        );

        $request->validate([
            'date' => ['sometimes', 'required', 'date'],
        ]);

        $payments = Payment::with([
            'paidPaymentSchedules.paymentSchedule.loan.debtor'
        ])
        ->whereDate('paid_at', $selectedDate)
        ->orderBy('paid_at')
        ->get();

        $totalCollection = $payments->sum('amount');

        return view('reports.daily-collection', compact(
            'payments',
            'selectedDate',
            'totalCollection'
        ));
    }
}
