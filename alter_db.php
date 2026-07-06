<?php
require_once 'db.php';

$sql = "ALTER TABLE items MODIFY COLUMN status ENUM('available','claimed','pending','reported','rejected') DEFAULT 'available';";
if ($conn->query($sql) === TRUE) {
    echo "Database table altered successfully.\n";
} else {
    echo "Error altering table: " . $conn->error . "\n";
}
$conn->close();
?>
