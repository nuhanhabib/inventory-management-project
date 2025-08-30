<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Superstore Items</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="header">
    <h1>Welcome to Our Superstore</h1>
</div>

<div class="container">
    <?php
    // Include the PHP script to fetch items
    include 'fetch_items.php';
    if (!empty($items)) {
        foreach ($items as $item) {
            echo '<div class="item">';
            echo '<div class="item-details">';
            echo '<h2 class="item-title">Item ID: ' . htmlspecialchars($item['Item_ID']) . '</h2>';
            echo '<h3 class="item-description">' . htmlspecialchars($item['description']) . '</h3>';
            echo '<p class="item-quantity">Available Quantity: ' . htmlspecialchars($item['total_quantity']) . '</p>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<p>No items available</p>';
    }
    ?>
</div>

</body>
</html>
