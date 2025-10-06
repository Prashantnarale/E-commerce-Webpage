<?php
include 'components/connect.php';
session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
    header('location:user_login.php');
}

if (isset($_POST['order'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);
    $address = 'Flat No. ' . $_POST['flat'] . ', ' . $_POST['street'] . ', ' . $_POST['city'] . ', ' . $_POST['state'] . ', ' . $_POST['country'] . ' - ' . $_POST['pin_code'];
    $address = filter_var($address, FILTER_SANITIZE_STRING);
    $total_products = $_POST['total_products'];
    $total_price = $_POST['total_price'];

    $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
    $check_cart->execute([$user_id]);

    if ($check_cart->rowCount() > 0) {
        $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price) VALUES(?,?,?,?,?,?,?,?)");
        $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $total_price]);

        $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
        $delete_cart->execute([$user_id]);

        $message[] = 'Order placed successfully! Thank you for shopping with us.';
    } else {
        $message[] = 'Your cart is empty';
    }
}

if (isset($_GET['remove'])) {
    $pid_to_remove = $_GET['remove'];
    $remove_product = $conn->prepare("DELETE FROM `cart` WHERE user_id = ? AND pid = ?");
    $remove_product->execute([$user_id, $pid_to_remove]);
    $message[] = 'Product removed from cart!';
}

if (isset($_GET['update'])) {
    $pid_to_update = $_GET['update'];
    $new_quantity = $_GET['quantity'];
    $update_product = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE user_id = ? AND pid = ?");
    $update_product->execute([$new_quantity, $user_id, $pid_to_update]);
    $message[] = 'Product quantity updated!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Your Store</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="checkout-container">
    <form action="" method="POST" class="checkout-form">
        <h2>Order Summary</h2>
        <div class="order-summary">
            <?php
            $grand_total = 0;
            $cart_items = [];

            $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $select_cart->execute([$user_id]);

            if ($select_cart->rowCount() > 0) {
                while ($fetch_product = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                    $cart_items[] = $fetch_product['name'] . ' (' . $fetch_product['price'] . ' x ' . $fetch_product['quantity'] . ')';
                    $grand_total += $fetch_product['price'] * $fetch_product['quantity'];
                    ?>
                    <div class="item">
                        <p><?= $fetch_product['name']; ?> <span>(Nrs. <?= $fetch_product['price']; ?> x <?= $fetch_product['quantity']; ?>)</span></p>
                        <a href="checkout.php?remove=<?= $fetch_product['pid']; ?>" class="remove-btn">Remove</a>
                        <form action="checkout.php" method="get" class="update-form">
                           
                        </form>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">No products in cart!</p>';
            }
            ?>
            <input type="hidden" name="total_products" value="<?= implode(', ', $cart_items); ?>">
            <input type="hidden" name="total_price" value="<?= $grand_total; ?>">
            <div class="grand-total">Total Amount: <span>Nrs. <?= $grand_total; ?>/-</span></div>
        </div>

        <h2>Shipping Details</h2>
        <div class="input-group">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="number" placeholder="Phone Number" maxlength="10" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <select name="method" required>
                <option value="cash on delivery">Cash On Delivery</option>
                <option value="credit card">Credit Card</option>
                <option value="phonepe">PhonePe</option>
                <option value="googlepay">Google Pay</option>
            </select>
            <input type="text" name="flat" placeholder="Flat/House No." required>
            <input type="text" name="street" placeholder="Street Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="state" placeholder="State/Province" required>
            <input type="text" name="country" placeholder="Country" required>
            <input type="text" name="pin_code" placeholder="ZIP Code" maxlength="6" required>
        </div>

        <button type="submit" name="order" class="btn" <?= ($grand_total > 0) ? '' : 'disabled'; ?>>Place Order</button>
    </form>
</section>

<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>

<style>
/* Responsive Checkout CSS */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: #f5f5f5;
    color: #333;
}

.checkout-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

.checkout-form h2 {
    font-size: 24px;
    margin-bottom: 20px;
    color: #007bff;
}

.order-summary {
    padding: 15px;
    border: 2px solid #007bff;
    border-radius: 10px;
    background: #e3f2fd;
    margin-bottom: 20px;
}

.order-summary .item p {
    font-size: 18px;
    margin: 10px 0;
}

.grand-total {
    font-size: 20px;
    font-weight: bold;
    text-align: right;
    padding: 10px 0;
    color: #28a745;
}

.input-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.input-group input, 
.input-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

.btn {
    display: block;
    width: 100%;
    padding: 12px;
    background: #007bff;
    color: #fff;
    font-size: 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.btn:hover {
    background: #0056b3;
}

.btn:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.update-form {
    display: inline;
}

.update-btn, .remove-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    font-size: 14px;
    margin-left: 10px;
}

.update-btn:hover, .remove-btn:hover {
    background: #c82333;
}

@media (max-width: 768px) {
    .input-group {
        grid-template-columns: 1fr;
    }
    .checkout-container {
        padding: 15px;
    }
    .checkout-form h2 {
        font-size: 20px;
    }
}
</style>

</body>
</html>
