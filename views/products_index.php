<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>

    <table>
        <tr>
            <th>Name</th>
            <th>Description</th>
        </tr>
        <tbody>
            <?php foreach ($products as $product) : ?>
                <tr>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['description']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Total Products</td>
                <td><?= count($products) ?></td>
            </tr>
        </tfoot>
    </table>

    
</body>
</html>