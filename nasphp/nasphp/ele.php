<html>
<head>
<title>Electricity Bill</title>
</head>
<body>
<table border="1">
<tr>
<th>UNITS</th>
<th>PRICE</th>
</tr>
<tr>
<td>units<= 100</td>
<td>₹1.50</td>
</tr>
<tr>
<td>101-200</td>
<td>₹2.50</td>
</tr>
<tr>
<td>201-300</td>
<td>₹4.00</td>
</tr>
<tr>
<td>units>300</td>
<td>₹5.00</td>
</tr>
</table>
<br>
<form method="post" action="">
Name: <input type="text" name="name" required>
Units: <input type="number" name="units" min="0" required>
<button type="submit">Send</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $units = (int)($_POST['units'] ?? 0);
    $bill = 0;

    if ($units <= 100) {
        $bill = $units * 1.50;
    } elseif ($units <= 200) {
        $bill = (100 * 1.50) + (($units - 100) * 2.50);
    } elseif ($units <= 300) {
        $bill = (100 * 1.50) + (100 * 2.50) + (($units - 200) * 4.00);
    } else {
        $bill = (100 * 1.50) + (100 * 2.50) + (100 * 4.00) + (($units - 300) * 5.00);
    }

    echo "<h3>Bill Details</h3>";
    echo "Customer Name: " . $name . "<br>";
    echo "Total Units Consumed: " . $units . " units<br>";
    echo "Total Electricity Bill Amount: ₹" . number_format($bill, 2);
}
?>
</body>
</html>
