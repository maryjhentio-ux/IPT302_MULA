<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Collection Report</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #333;
        }

        nav {
            background: #ffffff;
            padding: 18px 35px;
            border-bottom: 1px solid #ddd;
            display: flex;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #444;
            font-weight: 600;
        }

        nav a.active {
            color: #2563eb;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input[type="date"] {
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 250px;
            max-width: 100%;
        }

        button {
            padding: 11px 22px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 8px;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8fafc;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .allocation {
            margin-top: 30px;
        }

        .empty {
            color: #777;
            padding: 20px 0;
        }

        .error {
            color: #dc2626;
            margin-bottom: 15px;
        }

        @media(max-width: 650px) {
            .container {
                margin-top: 20px;
            }

            .card {
                overflow-x: auto;
            }

            button {
                margin: 10px 0 0;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ url('/debtors') }}">Debtors</a>
    <a href="{{ url('/loans') }}">Loans</a>
    <a href="{{ route('reports.daily-collection') }}"
       class="active">Daily Collection Report</a>
</nav>

<div class="container">

    <h1>Daily Collection Report</h1>

    <p class="subtitle">
        Generate a report of payments received on a selected date.
    </p>

    <div class="card">

        <form method="GET"
              action="{{ route('reports.daily-collection') }}">

            <label for="date">Select Date</label>

            <input
                type="date"
                id="date"
                name="date"
                value="{{ $selectedDate }}"
                required
            >

            <button type="submit">
                Generate Report
            </button>

        </form>

        @if($errors->any())
            <p class="error">
                Please select a valid date.
            </p>
        @endif

    </div>

    <div class="card">

        <h2>Collection Records</h2>

        <p>
            Report Date:
            <strong>
                {{ \Carbon\Carbon::parse($selectedDate)->format('F d, Y') }}
            </strong>
        </p>

        @if($payments->count() > 0)

            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Debtor Name</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($payments as $payment)

                        @php
                            $debtorNames = $payment->paidPaymentSchedules
                                ->map(function ($allocation) {
                                    $debtor = $allocation->paymentSchedule
                                        ?->loan?->debtor;

                                    return $debtor
                                        ? $debtor->fname . ' ' . $debtor->lname
                                        : null;
                                })
                                ->filter()
                                ->unique()
                                ->values();
                        @endphp

                        <tr>
                            <td>
                                {{ $payment->paid_at->format('h:i A') }}
                            </td>

                            <td>
                                {{ $debtorNames->isNotEmpty()
                                    ? $debtorNames->join(', ')
                                    : $payment->payor }}
                            </td>

                            <td>
                                ₱{{ number_format((float) $payment->amount, 2) }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>

            <div class="total">
                Total Collection:
                ₱{{ number_format((float) $totalCollection, 2) }}
            </div>

        @else

            <p class="empty">
                No payment records found for this date.
            </p>

        @endif

    </div>

    <div class="card allocation">

        <h2>Payment Allocation</h2>

        @if($payments->sum(fn($payment) =>
            $payment->paidPaymentSchedules->count()) > 0)

            <table>
                <thead>
                    <tr>
                        <th>Payment Date</th>
                        <th>Debtor Name</th>
                        <th>Schedule Month</th>
                        <th>Amount Paid</th>
                        <th>Principal</th>
                        <th>Interest</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($payments as $payment)

                        @foreach($payment->paidPaymentSchedules as $allocation)

                            @php
                                $schedule = $allocation->paymentSchedule;
                                $debtor = $schedule?->loan?->debtor;
                            @endphp

                            <tr>
                                <td>
                                    {{ $payment->paid_at->format('M d, Y') }}
                                </td>

                                <td>
                                    {{ $debtor
                                        ? $debtor->fname . ' ' . $debtor->lname
                                        : $payment->payor }}
                                </td>

                                <td>
                                    {{ $schedule
                                        ? \Carbon\Carbon::parse($schedule->date)->format('F Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    ₱{{ number_format((float) $allocation->amount, 2) }}
                                </td>

                                <td>
                                    ₱{{ number_format((float) $allocation->principal, 2) }}
                                </td>

                                <td>
                                    ₱{{ number_format((float) $allocation->interest, 2) }}
                                </td>
                            </tr>

                        @endforeach

                    @endforeach

                </tbody>
            </table>

        @else

            <p class="empty">
                No payment allocations found for this date.
            </p>

        @endif

    </div>

</div>

</body>
</html>
