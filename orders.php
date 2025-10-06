<?php

include 'components/connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders for the logged-in user
$select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
$select_orders->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="orders">
    <h1 class="heading">My Orders</h1>

    <div class="box-container">
        <?php
        if ($select_orders->rowCount() > 0) {
            while ($order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <div class="box">
                <p><strong>Order ID:</strong> <?= $order['id']; ?></p>
                <p><strong>Placed On:</strong> <?= $order['placed_on']; ?></p>
                <p><strong>Total Products:</strong> <?= $order['total_products']; ?></p>
                <p><strong>Total Price:</strong> Nrs.<?= $order['total_price']; ?>/-</p>
                <p><strong>Payment Method:</strong> <?= $order['method']; ?></p>
                <p><strong>Payment Status:</strong> 
                    <span class="<?= ($order['payment_status'] === 'completed') ? 'status completed' : 'status pending'; ?>">
                        <?= $order['payment_status']; ?>
                    </span>
                </p>

                <p><strong>Order Status:</strong> 
                    <span class="status">
                        <?php 
                        if (isset($order['order_status'])) {
                            echo $order['order_status'];
                        } else {
                            echo 'Confirmed'; // Default status if not set
                        }
                        ?>
                    </span>
                </p>

                <div class="progress-bar">
                    <div class="step <?= ($order['order_status'] === 'confirmed' || $order['order_status'] === 'shipped' || $order['order_status'] === 'out for delivery' || $order['order_status'] === 'delivered') ? 'active' : ''; ?>">Confirmed</div>
                    <div class="step <?= ($order['order_status'] === 'shipped' || $order['order_status'] === 'out for delivery' || $order['order_status'] === 'delivered') ? 'active' : ''; ?>">Shipped</div>
                    <div class="step <?= ($order['order_status'] === 'out for delivery' || $order['order_status'] === 'delivered') ? 'active' : ''; ?>">Out for Delivery</div>
                    <div class="step <?= ($order['order_status'] === 'delivered') ? 'active' : ''; ?>">Delivered</div>
                </div>
            </div>
        <?php
            }
        } else {
            echo '<p class="empty">No orders placed yet!</p>';
        }
        ?>
    </div>
</section>

<script src="js/script.js"></script>
<style>
   body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: #f9f9f9;
}

.heading {
    text-align: center;
    margin: 20px 0;
    font-size: 2em;
}

.orders {
    padding: 20px;
}

.box-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.box {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    width: calc(33.333% - 20px);
}

.status {
    padding: 5px 10px;
    border-radius: 5px;
}

.status.completed {
    background: #4CAF50;
    color: #fff;
}

.status.pending {
    background: #FF9800;
    color: #fff;
}

.progress-bar {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    position: relative;
}

.progress-bar::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 4px;
    background: #ccc;
    z-index: 0;
}

.step {
    z-index: 1;
    background: #ccc;
    padding: 10px;
    border-radius: 50%;
    text-align: center;
    font-size: 12px;
}

.step.active {
    background: #4CAF50;
    color: #fff;
}

   </style>
</body>
</html>
