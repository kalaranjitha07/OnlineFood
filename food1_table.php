<?php
$conn = mysqli_connect("localhost", "root", "", "online_food");

$sql ="CREATE TABLE food_order (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    email VARCHAR(50),
    phone VARCHAR(15),
    address TEXT,
    item1 VARCHAR(20),
    qty1 INT,
    item2 VARCHAR(20),
    qty2 INT,
    item3 VARCHAR(20),
    qty3 INT,
    payment VARCHAR(20),
    notes TEXT
)";

if (mysqli_query($conn, $sql)) {
    echo "Table created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);



?>