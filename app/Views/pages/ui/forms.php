<!DOCTYPE html>
<html>

<head>
    <title>Stationery Order Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <div class="container">
        <h2>Place Stationery Order</h2>
        <form action="<?= site_url('ui/submitOrder') ?>" method="post">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item => $price) : ?>
                        <tr>
                            <td><?= $item ?></td>
                            <td><?= $price ?></td>
                            <td><input type="number" name="qty[<?= $item ?>]" min="0" class="form-control" required></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>

            <button class="btn btn-success w-100">Submit Order</button>
        </form>
    </div>

</body>

</html>