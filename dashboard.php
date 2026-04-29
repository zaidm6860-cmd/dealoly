<?php
session_start();
include "config.php";

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* ===== HANDLE PRODUCT SUBMISSION ===== */
if (isset($_POST['post_item'])) {

    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];

    if (!empty($imageName)) {
        $uploadPath = "uploads/" . time() . "_" . $imageName;
        move_uploaded_file($tempName, $uploadPath);
    } else {
        $uploadPath = "";
    }

    $stmt = $conn->prepare("INSERT INTO items (user_id, title, description, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $user_id, $title, $description, $price, $uploadPath);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

/* ===== FETCH ITEMS ===== */
$query = "SELECT items.*, users.name 
          FROM items 
          JOIN users ON items.user_id = users.id 
          ORDER BY items.id DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Deal Only</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Common CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Deal<span>Only</span></div>

    <div class="nav-buttons">
        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
        <a href="myads.php" class="btn outline">My Ads</a>
        <a href="mybids.php" class="btn outline">My Bids</a>
        <a href="profile.php" class="btn outline">Profile</a>
    </div>
</div>

<!-- MAIN -->
<div class="container">

    <!-- POST BUTTON -->
    <button class="btn" onclick="openModal()">+ Post Item</button>

    <br><br>

    <!-- GRID -->
    <div class="grid">

    <?php while($row = $result->fetch_assoc()) { ?>
        
        <div class="card">

            <?php if (!empty($row['image'])) { ?>
                <img src="<?php echo $row['image']; ?>" style="width:100%; height:180px; object-fit:cover; border-radius:8px;">
            <?php } ?>

            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <h4 style="color:#38bdf8;">₹<?php echo $row['price']; ?></h4>
            <p>Seller: <?php echo $row['name']; ?></p>

            <a href="product.php?id=<?php echo $row['id']; ?>" class="btn">View</a>

        </div>

    <?php } ?>

    </div>

</div>

<!-- MODAL -->
<div id="modal" class="modal">

    <div class="card" style="max-width:400px; margin:auto;">

        <h3>Post Item</h3>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="number" name="price" placeholder="Price" required>
            <input type="file" name="image">

            <button type="submit" name="post_item" class="btn">Submit</button>
        </form>

    </div>

</div>

<!-- SCRIPT -->
<script>
function openModal() {
    document.getElementById("modal").style.display = "flex";
}

window.onclick = function(e) {
    if (e.target.id === "modal") {
        document.getElementById("modal").style.display = "none";
    }
}
</script>

</body>
</html>