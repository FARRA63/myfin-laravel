<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan MyFin</title>
    <style>
        body { 
            font-family: sans-serif; font-size: 12px; 
        }
        table { 
            width: 100%; border-collapse: collapse; margin-bottom: 20px; 
        }
        th, td {
            border: 1px solid #000; padding: 6px; 
        }
        th { 
            background: #f0f0f0; 
        }
        .summary span:first-child {
            display: inline-block;
            width: 150px;
        }
        .colon {
            display: inline-block;
            width: 10px;
            text-align: center;
        }

    </style>
</head>
<body>

<h2>Laporan Keuangan - MyFin</h2>
<p>
    <strong>Periode:</strong>
    {{ \Carbon\Carbon::createFromDate($year, (int) $month, 1)->translatedFormat('F Y') }}
</p>


<h4>Income</h4>
<table>
    <tr>
        <th>No</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Decription</th>
    </tr>
    @foreach ($incomes as $i => $income)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ number_format($income->amount) }}</td>
        <td>{{ $income->date }}</td>
        <td>{{ $income->description }}</td>
    </tr>
    @endforeach
</table>

<h4>Expense</h4>
<table>
    <tr>
        <th>No</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Decription</th>
    </tr>
    @foreach ($expenses as $i => $expense)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ number_format($expense->amount) }}</td>
        <td>{{ $expense->date }}</td>
        <td>{{ $expense->description }}</td>
    </tr>
    @endforeach
</table>

<h4>Tabungan</h4>
<table>
    <tr>
        <th>No</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Description</th>
    </tr>
    @forelse ($tabungan as $i => $t)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ number_format($t->amount) }}</td>
        <td>{{ $t->date }}</td>
        <td>{{ $t->description }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="4" align="center">Tidak ada tabungan</td>
    </tr>
    @endforelse
</table>

<h4>Summary</h4>
<ul class="summary">
    <li>
        <span>Total Income</span>
        <span>:</span>
        <span>{{ number_format($totalIncome) }}</span>
    </li>
    <li>
        <span>Total Expense</span>
        <span>:</span>
        <span>{{ number_format($totalExpense) }}</span>
    </li>
    <li>
        <span>Total Tabungan</span>
        <span>:</span>
        <span>{{ number_format($totalTabungan) }}</span>
    </li>
    <li>
        <span>Balance</span>
        <span>:</span>
        <span>{{ number_format($balance) }}</span>
    </li>
</ul>

</body>
</html>
