<?php
session_start();
include __DIR__ . "/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* DELETE ITEM */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM items WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $_GET['delete'], $user_id);
    $stmt->execute();

    header("Location: profile.php");
    exit();
}

/* UPDATE PROFILE */
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];

    $stmt = $conn->prepare("UPDATE users SET name=?, mobile=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $mobile, $user_id);
    $stmt->execute();

    $_SESSION['user_name'] = $name;

    header("Location: profile.php");
    exit();
}

/* FETCH USER */
$stmt = $conn->prepare("SELECT name, mobile FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* COUNT */
$ads = $conn->query("SELECT COUNT(*) as total FROM items WHERE user_id=$user_id")->fetch_assoc()['total'];
$bids = $conn->query("SELECT COUNT(*) as total FROM bids WHERE user_id=$user_id")->fetch_assoc()['total'];

/* FETCH USER ADS */
$stmt = $conn->prepare("SELECT * FROM items WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_ads = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile - Deal Only</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Deal<span>Only</span></div>

    <div class="nav-buttons">
        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
        <a href="dashboard.php" class="btn outline">Home</a>
        <a href="myads.php" class="btn outline">My Ads</a>
        <a href="mybids.php" class="btn outline">My Bids</a>
        <a href="login.php" class="btn outline">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="container" style="max-width:700px; margin:auto; margin-top:50px;">

    <div class="card">

        <h2>Edit Profile</h2>

        <form method="POST">

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

            <label>Mobile</label>
            <input type="text" name="mobile" value="<?php echo $user['mobile']; ?>" required>

            <button class="btn" name="update" style="margin-top:15px;">Update Profile</button>

        </form>

        <!-- STATS -->
        <div style="display:flex; gap:10px; margin-top:20px;">

            <div class="card" style="flex:1; text-align:center;">
                <h3><?php echo $ads; ?></h3>
                <p>Ads</p>
            </div>

            <div class="card" style="flex:1; text-align:center;">
                <h3><?php echo $bids; ?></h3>
                <p>Bids</p>
            </div>

        </div>

    </div>

    <!-- MY ADS -->
    <h3 class="mt-30">My Ads</h3>

    <?php if($user_ads->num_rows == 0) { ?>
        <p class="mt-10">You have no ads yet.</p>
    <?php } ?>

    <div class="grid mt-20">

    <?php while($ad = $user_ads->fetch_assoc()) { ?>

        <div class="card">

            <?php if($ad['image']) { ?>
                <img src="<?php echo $ad['image']; ?>" class="img-cover">
            <?php } ?>

            <h3><?php echo htmlspecialchars($ad['title']); ?></h3>
            <p>₹<?php echo $ad['price']; ?></p>

            <div class="flex mt-10">
                <a href="product.php?id=<?php echo $ad['id']; ?>" class="btn">View</a>

                <a href="?delete=<?php echo $ad['id']; ?>" 
                   class="btn outline"
                   onclick="return confirm('Delete this ad?')">
                   Delete
                </a>
            </div>

        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>