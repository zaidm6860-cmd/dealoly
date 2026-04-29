<?php
include "config.php";

/* FETCH ALL ADS FROM ITEMS TABLE */
$stmt = $conn->prepare("SELECT * FROM items ORDER BY id DESC");
$stmt->execute();
$items = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deal Only</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Deal<span>Only</span></div>

    <div class="nav-buttons">
        <a href="login.php" class="btn outline">Login</a>
        <a href="signup.php" class="btn">Sign Up</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Turn Your Old Items Into Value</h1>
    <p>Browse ads and place bids after login.</p>
</div>

<!-- ADS SECTION -->
<div class="container">

    <h2 class="mb-20">Latest Listings</h2>

    <div class="grid">

        <?php if ($items && $items->num_rows > 0) { ?>

            <?php while($item = $items->fetch_assoc()) { ?>

                <!-- Redirect to login if not logged in -->
                <a href="login.php" style="text-decoration:none; color:inherit;">
                    <div class="card">

                        <?php if(!empty($item['image'])) { ?>
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" class="img-cover" alt="Item Image">
                        <?php } ?>

                        <h3 class="mt-10">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </h3>

                        <p>₹<?php echo htmlspecialchars($item['price']); ?></p>

                        <p class="mt-10">
                            <?php echo htmlspecialchars(substr($item['description'], 0, 80)); ?>...
                        </p>

                    </div>
                </a>

            <?php } ?>

        <?php } else { ?>

            <div class="card empty-state">
                <h3>No Listings Yet</h3>
                <p>Be the first to post an item for bidding.</p>
                <a href="login.php" class="btn">Post an Item</a>
            </div>

        <?php } ?>

    </div>

</div>

<!-- ADMIN BUTTON -->
<div style="text-align:center; margin:40px 0;">
    <a href="admin_login.php" class="btn">Admin Panel</a>
</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 Deal Only | Final Year BCA Project
</div>

</body>
</html>