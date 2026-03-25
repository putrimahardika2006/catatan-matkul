<?php

$data = [
   ["name" => "Milk", "qty" => 2, "price" => 5000],
   ["name" => "Tofu", "qty" => 4, "price" => 10000],
   ["name" => "Tea", "qty" => 3, "price" => 3000],
   ["name" => "Candy", "qty" => 5, "price" => 1000],
   ["name" => "Cookies", "qty" => 4, "price" => 4500],
];

$grandTotal = 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Grocery Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 0px;
        }
        th, td {
            border: 1px solid black;
            padding: 0px;
        }
    </style>
</head>
<body>

<h2>Grocery Data</h2>

<table>
<tr>
    <th>Name</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Subtotal</th>
</tr>

<?php foreach ($data as $item): 
    $subtotal = $item["qty"] * $item["price"];
    $grandTotal += $subtotal;
?>
<tr>
    <td><?php echo $item["name"]; ?></td>
    <td><?php echo $item["qty"]; ?></td>
    <td><?php echo $item["price"]; ?></td>
    <td><?php echo $subtotal; ?></td>
</tr>
<?php endforeach; ?>

<tr>
    <th colspan="3">Grand Total</th>
    <th><?php echo $grandTotal; ?></th>
</tr>

</table>

</body>
</html>