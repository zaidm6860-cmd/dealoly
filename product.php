<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "Item not found!";
    exit();
}

$item_id = $_GET['id'];

/* FETCH ITEM */
$stmt = $conn->prepare("SELECT items.*, users.name 
                        FROM items 
                        JOIN users ON items.user_id = users.id 
                        WHERE items.id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    echo "Item not found!";
    exit();
}

/* UPDATE DESCRIPTION */
if (isset($_POST['update_desc'])) {
    if ($item['user_id'] == $user_id) {
        $new_desc = trim($_POST['description']);
        $stmt = $conn->prepare("UPDATE items SET description=? WHERE id=?");
        $stmt->bind_param("si", $new_desc, $item_id);
        $stmt->execute();
        header("Location: product.php?id=" . $item_id);
        exit();
    }
}

/* PLACE BID */
if (isset($_POST['place_bid'])) {

    if ($item['user_id'] == $user_id) {
        $error = "You can't bid on your own item!";
    } else {

        $bid_amount = $_POST['bid_amount'];

        $check = $conn->prepare("SELECT MAX(amount) as max_bid FROM bids WHERE item_id=?");
        $check->bind_param("i", $item_id);
        $check->execute();
        $max = $check->get_result()->fetch_assoc()['max_bid'];

        $current = $max ?? $item['price'];

        if ($bid_amount > $current) {
            $stmt = $conn->prepare("INSERT INTO bids (item_id, user_id, amount) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $item_id, $user_id, $bid_amount);
            $stmt->execute();
            $success = "Bid placed successfully!";
        } else {
            $error = "Bid must be higher than current!";
        }
    }
}

/* GET HIGHEST BID */
$bidQuery = $conn->prepare("SELECT MAX(amount) as max_bid FROM bids WHERE item_id=?");
$bidQuery->bind_param("i", $item_id);
$bidQuery->execute();
$highest = $bidQuery->get_result()->fetch_assoc()['max_bid'] ?? $item['price'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Product - Deal Only</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Deal<span>Only</span></div>

    <div class="nav-buttons">
        <a href="dashboard.php" class="btn outline">Home</a>
        <a href="myads.php" class="btn outline">My Ads</a>
        <a href="mybids.php" class="btn outline">My Bids</a>
        <a href="profile.php" class="btn outline">Profile</a>
    </div>
</div>

<!-- MAIN -->
<div class="container">

<div class="grid">

<!-- IMAGE -->
<div class="card">
    <?php if($item['image']) { ?>
        <img src="<?php echo $item['image']; ?>" class="img-cover">
    <?php } ?>
</div>

<!-- DETAILS -->
<div class="card">

    <h2><?php echo $item['title']; ?></h2>

    <p class="mt-10"><?php echo $item['description']; ?></p>

    <?php if ($item['user_id'] == $user_id) { ?>
        <form method="POST" class="mt-10">
            <textarea name="description" placeholder="Edit description"></textarea>
            <button name="update_desc" class="btn mt-10">Update</button>
        </form>
    <?php } ?>

    <p class="mt-10">Seller: <?php echo $item['name']; ?></p>

    <h3 class="mt-20">Highest Bid: ₹<?php echo $highest; ?></h3>

    <?php if ($item['user_id'] != $user_id) { ?>
        <form method="POST" class="mt-10">
            <input type="number" name="bid_amount" placeholder="Enter bid" required>
            <button name="place_bid" class="btn mt-10">Place Bid</button>
        </form>

        <a href="mybids.php?user=<?php echo $item['user_id']; ?>&item=<?php echo $item_id; ?>" class="btn mt-10">
            Chat with Seller
        </a>
    <?php } ?>

    <?php if(isset($error)) echo "<p class='mt-10' style='color:red;'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p class='mt-10' style='color:lightgreen;'>$success</p>"; ?>

</div>

</div>

</div>

</body>
</html>