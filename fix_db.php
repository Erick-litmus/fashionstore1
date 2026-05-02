<?php
include 'config.php';

echo "<h2>Database Synchronization Tool</h2>";

$queries = [
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `CheckoutRequestID` VARCHAR(255) UNIQUE AFTER `OrderID` ",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `MpesaReceiptNumber` VARCHAR(100) AFTER `CheckoutRequestID` ",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `PhoneNumber` VARCHAR(20) AFTER `MpesaReceiptNumber` ",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `PaymentStatus` ENUM('pending', 'confirmed', 'failed') DEFAULT 'pending' AFTER `Status` ",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `PaymentTimestamp` TIMESTAMP NULL AFTER `PaymentStatus` ",
    "ALTER TABLE `products` ADD COLUMN IF NOT EXISTS `Description` TEXT AFTER `Name` "
];

$update_desc = [
    "Leather Handbag" => ["Bags", "Crafted from premium Italian leather, this elegant handbag features a spacious interior, gold-tone hardware, and a versatile detachable shoulder strap. Perfect for both office elegance and evening sophistication."],
    "Floral Summer Dress" => ["Clothes", "Feel the breeze in this lightweight, breathable cotton dress. Featuring a vibrant hand-painted floral print and a flattering A-line silhouette, it's your go-to for sunny garden parties."],
    "Canvas Sneakers" => ["Shoes", "Combining street style with all-day comfort, these durable canvas sneakers feature a cushioned insole and a non-slip rubber sole. A timeless classic for any casual wardrobe."],
    "Matte Lipstick" => ["Cosmetics", "Long-lasting, high-pigment matte color that won't dry out your lips. Enriched with Vitamin E and Jojoba oil for a smooth, velvety finish that stays flawless for up to 12 hours."]
];

foreach ($queries as $sql) {
    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Success: Database column handled.</p>";
    }
}

foreach ($update_desc as $name => $data) {
    $cat = $data[0];
    $desc = $conn->real_escape_string($data[1]);
    $conn->query("UPDATE products SET Category = '$cat', Description = '$desc' WHERE Name = '$name'");
}

echo "<p><strong>Done!</strong> Products and categories synchronized. <a href='index.php'>Back to Store</a></p>";
?>
