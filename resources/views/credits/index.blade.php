<!DOCTYPE html>
<html>
<head>
    <title>Credit Records</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">User Credit Data</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Location</th>
            <th>Income</th>
            <th>Loan Request</th>
            <th>Payment Period</th>
            <th>Credit Score</th>
        </tr>
        @foreach ($credits as $credit)
        <tr>
            <td>{{ $credit->id }}</td>
            <td>{{ $credit->name }}</td>
            <td>{{ $credit->location }}</td>
            <td>{{ $credit->income }}</td>
            <td>{{ $credit->loan_request }}</td>
            <td>{{ $credit->payment_period }}</td>
            <td>{{ $credit->credit_score }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
