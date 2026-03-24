<?php
include 'connect.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Product details
    $product_id = $_POST['product_id'];
    $quantity = $_POST['total_order'];
    
    // Delivery details
    $customer_name = $_POST['customers-name'];
    $address = $_POST['customers-address'];
    $contact_no = $_POST['customers-contact'];

    // Connect to product database
    $sql = "SELECT * FROM product WHERE product_id = '$product_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if($quantity > $row['stock']){
        echo "<script>alert('Order exceeds available stocks. Only {$row['stock']} left.'); window.location.href='Johanne.php';</script>";
        exit();
    } else {
        // Update product stock in product database
        $stocksremain = $row['stock'] - $quantity;
        $sql_update = "UPDATE product SET stock='$stocksremain' WHERE product_id='$product_id'";
        $result_sql = $conn->query($sql_update);

        // Insert delivery details 
        $total_price = $row['price'] * $quantity;
        
        $delivery_sql = "INSERT INTO delivery_details (product_id, product_name, customer_name, `address`, contact_no, quantity, total_price, order_date) 
                        VALUES ('$product_id', '{$row['product_name']}', '$customer_name', '$address', '$contact_no', '$quantity', '$total_price', NOW())";
        
        if ($conn->query($delivery_sql) === TRUE) {
            echo "<script>alert('Order placed successfully!'); window.location.href='e_commerce.php';</script>";
        } else {
            echo "<script>alert('Error saving delivery details: " . $conn->error . "'); window.location.href='e_commerce.php';</script>";
        }
        exit();
    }
}
?>