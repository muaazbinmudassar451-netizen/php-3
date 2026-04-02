<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Savor Foods Report</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">
    <h1 class="text-center mb-4">Savor Foods - Daily Sales Report</h1>

    <table class="table table-dark table-bordered text-center">
        <thead>
            <tr>
                <th>Food Item</th>
                <th>Quantity Sold</th>
            </tr>
        </thead>

        <tbody>

        <?php
        // Associative Array
        $dailySales = [
            "Chicken Pulao" => 450,
            "Zinger Burger" => 200,
            "Fries" => 150
        ];

        // Loop
        foreach ($dailySales as $food => $quantity) {
            echo "<tr>
                    <td>$food</td>
                    <td>$quantity</td>
                  </tr>";
        }
        ?>

        </tbody>
    </table>
</div>

</body>
</html>