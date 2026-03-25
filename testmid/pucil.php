<?php
$tax = "";
$totalTax = "";
$error = "";
$hasNpwp = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tax = $_POST["tax"];

    if (!is_numeric($tax) || $tax <= 0) {
        $error = "Tax amount must be a positive number.";
    } else {

        if (isset($_POST["npwp"])) {
            $hasNpwp = true;
            $totalTax = $tax;
        } else {
            $totalTax = $tax + ($tax * 0.20);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tax Helper Application</title>
</head>
<body>

<h2>Tax Calculator</h2>

<form method="POST">
    <label>Enter Tax Amount:</label><br>
    <input type="number" step="any" name="tax" required><br><br>

    <label>
        <input type="checkbox" name="npwp" value="yes">
        I have NPWP
    </label><br><br>

    <button type="submit">Submit</button>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) : ?>
    <h3>Result:</h3>
    <p>Initial Tax: <?php echo $tax; ?></p>
    <p>NPWP: <?php echo $hasNpwp ? "YES" : "NO"; ?></p>
    <p>Total Tax: <?php echo $totalTax; ?></p>
<?php endif; ?>

</body>
</html>