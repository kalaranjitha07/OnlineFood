<?php
$conn = mysqli_connect("localhost", "root", "", "online_food");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* INSERT DATA */
if (isset($_POST['submit'])) {

    $name    = $_REQUEST['name'];
    $email   = $_REQUEST['email'];
    $phone   = $_REQUEST['phone'];
    $address = $_REQUEST['address'];

    $item1 = isset($_REQUEST['item1']) ? $_REQUEST['item1'] : '';
    $qty1  = $_REQUEST['qty1'];

    $item2 = isset($_REQUEST['item2']) ? $_REQUEST['item2'] : '';
    $qty2  = $_REQUEST['qty2'];

    $item3 = isset($_REQUEST['item3']) ? $_REQUEST['item3'] : '';
    $qty3  = $_REQUEST['qty3'];

    $payment = $_REQUEST['pay'];
    $notes   = $_REQUEST['notes'];

    $sql = "INSERT INTO food_order 
            (name, email, phone, address, item1, qty1, item2, qty2, item3, qty3, payment, notes)
            VALUES 
            ('$name','$email','$phone','$address',
             '$item1','$qty1','$item2','$qty2','$item3','$qty3',
             '$payment','$notes')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Order placed successfully!</h3>";
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}

/* DISPLAY DATA */
else {

    $sql = "SELECT * FROM food_order";
    $result = mysqli_query($conn, $sql);

    echo "<h2>Food Order Details</h2>";
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Item 1</th>
                <th>Qty</th>
                <th>Item 2</th>
                <th>Qty</th>
                <th>Item 3</th>
                <th>Qty</th>
                <th>Payment</th>
                <th>Notes</th>
            </tr>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".$row['name']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['phone']."</td>
                    <td>".$row['address']."</td>
                    <td>".$row['item1']."</td>
                    <td>".$row['qty1']."</td>
                    <td>".$row['item2']."</td>
                    <td>".$row['qty2']."</td>
                    <td>".$row['item3']."</td>
                    <td>".$row['qty3']."</td>
                    <td>".$row['payment']."</td>
                    <td>".$row['notes']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='12'>No orders found</td></tr>";
    }

    echo "</table>";
}

mysqli_close($conn);
?>
