<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
$user_id = $_SESSION['user_id'] ?? '';

// Check if there are any messages to display
if (isset($message)) {
    foreach ($message as $msg) {
        echo '
        <div class="message">
            <span>' . htmlspecialchars($msg) . '</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<header class="header">
    <section class="flex">
        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="orders.php">Orders</a>
            <a href="shop.php">Shop Now</a>
            <a href="contact.php">Contact Us</a>
            <a href="search_page.php"><i class="fas fa-search"></i> Search</a>
        </nav>

        <div class="icons">
            <?php
            // Initialize wishlist and cart counts
            $total_wishlist_counts = 0;
            $total_cart_counts = 0;

            if ($user_id) {
                $count_wishlist_items = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
                $count_wishlist_items->execute([$user_id]);
                $total_wishlist_counts = $count_wishlist_items->rowCount();

                $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                $count_cart_items->execute([$user_id]);
                $total_cart_counts = $count_cart_items->rowCount();
            }
            ?>

            <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?= $total_wishlist_counts; ?>)</span></a>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?= $total_cart_counts; ?>)</span></a>
            <div id="user-btn" class="fas fa-user"></div>
            <div id="admin-btn" class="fas fa-user-shield"></div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="profile" id="user-dropdown">
            <?php
            if ($user_id) {
                $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                $select_profile->execute([$user_id]);
                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            ?>
                    <p>Welcome, <?= htmlspecialchars($fetch_profile["name"]); ?>!</p>
                    <a href="update_user.php" class="btn">Update Profile</a>
                    <div class="flex-btn">
                        <a href="components/user_logout.php" class="delete-btn" onclick="return confirm('Logout from the website?');">Logout</a>
                    </div>
                <?php
                } else {
                    echo "<p>User not found. Please log in again.</p>";
                }
            } else {
                ?>
                <p>Please Login or Register to proceed!</p>
                <div class="flex-btn">
                    <a href="user_register.php" class="option-btn">Register</a>
                    <a href="user_login.php" class="option-btn">Login</a>
                </div>
            <?php
            }
            ?>
        </div>

        <!-- Admin Profile Dropdown -->
        <div class="profile" id="admin-dropdown">
            <p>Admin Panel</p>
            <div class="flex-btn">
                <a href="admin/register_admin.php" class="option-btn">Register</a>
                <a href="admin/admin_login.php" class="option-btn">Login</a>
            </div>
        </div>
    </section>
</header>

<style>
/* Basic reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    background: #f5f5f5;
    margin: 0;
}

/* Header styling */
.header {
    background: linear-gradient(135deg, #4CAF50, #2E8B57);
    color: white;
    padding: 10px 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header .flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.navbar a {
    text-decoration: none;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    transition: background 0.3s;
}

.navbar a:hover {
    background: #45a049;
}

.icons {
    display: flex;
    gap: 20px;
}

.icons a {
    text-decoration: none;
    color: white;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.icons a span {
    font-size: 14px;
}

#user-btn, #admin-btn {
    font-size: 20px;
    cursor: pointer;
}

/* Profile dropdown */
.profile {
    position: absolute;
    top: 60px;
    right: 20px;
    background: white;
    color: #333;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    display: none;
    z-index: 1001;
}

.profile p {
    margin-bottom: 10px;
}

.profile .btn, .option-btn, .delete-btn {
    display: block;
    text-align: center;
    padding: 10px;
    margin: 10px 0;
    text-decoration: none;
    border-radius: 5px;
    color: white;
}

.btn {
    background: #4CAF50;
}

.option-btn {
    background: #007bff;
}

.delete-btn {
    background: #ff6b6b;
}

.btn:hover, .option-btn:hover, .delete-btn:hover {
    opacity: 0.9;
}

/* Responsive styling */
@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
    }

    .navbar a {
        padding: 10px;
    }

    .icons {
        justify-content: center;
    }

    .profile {
        width: 90%;
        right: 5%;
    }
}
</style>

<script>
document.getElementById('user-btn').addEventListener('click', function(event) {
    toggleDropdown('user-dropdown', event);
});

document.getElementById('admin-btn').addEventListener('click', function(event) {
    toggleDropdown('admin-dropdown', event);
});

function toggleDropdown(id, event) {
    const dropdown = document.getElementById(id);
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';

    document.addEventListener('click', function closeDropdown(e) {
        if (!event.target.closest('.icons') && !e.target.closest('.profile')) {
            dropdown.style.display = 'none';
            document.removeEventListener('click', closeDropdown);
        }
    });
}
</script>
