<!DOCTYPE html>
<html>
<head>
    <title>Credit Application</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Submit Your Credit Request</h1>

    <form id="creditForm">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Location:</label>
        <input type="text" name="location" required><br><br>

        <label>Income:</label>
        <input type="number" step="10000" name="income" required><br><br>

        <label>Loan Request:</label>
        <input type="number" step="3000" name="loan_request" required><br><br>

        <label>Payment Period (months):</label>
        <input type="number" name="payment_period" required><br><br>

        <button type="submit">Submit</button>
    </form>

    <p id="message"></p>

    <script>
        document.getElementById('creditForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            let response = await fetch('/api/credits', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            });

            let result = await response.json();
            document.getElementById('message').innerText = 
                result.message ?? 'Submitted successfully!';
        });
    </script>
</body>
</html>
