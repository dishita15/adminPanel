<!DOCTYPE html>
<html>

<head>
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <div class="container">
        <h2>Order Summary</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price (₹)</th>
                    <th>Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grandTotal = 0;

                foreach ($items as $item => $qty):

                    $price = ($item == "Pen") ? 10 : (($item == "Book") ? 50 : (($item == "Pencil") ? 5 : 3));

                    $subtotal = $qty * $price;
                    $grandTotal += $subtotal;
                ?>
                    <tr>
                        <td><?= $item ?></td>
                        <td><?= $qty ?></td>
                        <td><?= $price ?></td>
                        <td><?= $subtotal ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Grand Total</strong></td>
                    <td><strong><?= $grandTotal ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <h3>Total Amount: ₹<?= $grandTotal ?></h3>



    </div>

</body>

</html>