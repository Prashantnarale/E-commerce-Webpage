<?php
include 'components/connect.php';
session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
    header('location:user_login.php');
    exit();
}

// Delete item from cart
if (isset($_POST['delete'])) {
    $cart_id = $_POST['cart_id'];
    $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
    $delete_cart_item->execute([$cart_id]);
}

// Update quantity
if (isset($_POST['update_qty'])) {
    $cart_id = $_POST['cart_id'];
    $qty = filter_var($_POST['qty'], FILTER_SANITIZE_NUMBER_INT);
    $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
    $update_qty->execute([$qty, $cart_id]);
    $message[] = 'Cart quantity updated';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="products shopping-cart">
    <h3 class="heading">Shopping Cart</h3>
    <div class="box-container">
        <?php
        $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
        $select_cart->execute([$user_id]);

        $cart_items = [];
        if ($select_cart->rowCount() > 0) {
            while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
                $cart_items[] = [
                    'id' => $fetch_cart['id'],
                    'pid' => $fetch_cart['pid'],
                    'name' => $fetch_cart['name'],
                    'price' => $fetch_cart['price'],
                    'quantity' => $fetch_cart['quantity'],
                    'sub_total' => $sub_total
                ];
        ?>
                <form action="" method="post" class="box">
                    <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
                    <input type="hidden" name="pid" value="<?= $fetch_cart['pid']; ?>">
                    <img src="uploaded_img/<?= $fetch_cart['image']; ?>" alt="">
                    <div class="name"><?= $fetch_cart['name']; ?></div>
                    <div class="flex">
                        <div class="price">Nrs. <?= $fetch_cart['price']; ?>/-</div>
                        <input type="number" name="qty" class="qty" min="1" max="99" value="<?= $fetch_cart['quantity']; ?>">
                        <button type="submit" class="fas fa-edit" name="update_qty"></button>
                    </div>
                    <div class="sub-total">Sub Total: <span>Nrs. <?= $sub_total; ?>/-</span></div>

                    <!-- Proceed to checkout for a single product -->
                    <a href="checkout.php?pid=<?= $fetch_cart['pid']; ?>&qty=<?= $fetch_cart['quantity']; ?>" class="btn">Proceed to Checkout</a>

                    <input type="submit" value="Delete Item" onclick="return confirm('Delete this item from the cart?');" class="delete-btn" name="delete">
                </form>
        <?php
            }
        } else {
            echo '<p class="empty">Your cart is empty</p>';
        }
        ?>
    </div>

    <?php if (count($cart_items) > 0): ?>
    <form action="checkout.php" method="POST">
        <h3>Proceed to Checkout for All Items</h3>
        <input type="hidden" name="all_items" value="1">
        <?php foreach ($cart_items as $item): ?>
            <input type="hidden" name="cart_ids[]" value="<?= $item['id']; ?>">
            <input type="hidden" name="pids[]" value="<?= $item['pid']; ?>">
            <input type="hidden" name="quantities[]" value="<?= $item['quantity']; ?>">
        <?php endforeach; ?>
        <button type="submit" class="btn">Proceed to Checkout All</button>
    </form>
    <?php endif; ?>
</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
