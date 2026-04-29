<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config.php";

/* LOGIN CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user = $_SESSION['user_id'];

/* ADMIN CHECK (NO get_result USED) */
$stmt = $conn->prepare("SELECT role FROM users WHERE id=?");
$stmt->bind_param("i", $current_user);
$stmt->execute();
$stmt->bind_result($role);
$stmt->fetch();
$stmt->close();

if ($role !== 'admin') {
    echo "Access Denied!";
    exit();
}

/* DELETE USER */
if (isset($_GET['delete_user'])) {

    $id = intval($_GET['delete_user']);

    // delete user's ads
    $stmt = $conn->prepare("DELETE FROM items WHERE user_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // delete messages
    $stmt = $conn->prepare("DELETE FROM messages WHERE sender_id=? OR receiver_id=?");
    $stmt->bind_param("ii", $id, $id);
    $stmt->execute();
    $stmt->close();

    // delete user
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();
}

/* DELETE ITEM */
if (isset($_GET['delete_item'])) {

    $id = intval($_GET['delete_item']);

    // delete bids
    $stmt = $conn->prepare("DELETE FROM bids WHERE item_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // delete messages
    $stmt = $conn->prepare("DELETE FROM messages WHERE item_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // delete item
    $stmt = $conn->prepare("DELETE FROM items WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();
}

/* FETCH USERS (NO get_result) */
$users = [];
$result = $conn->query("SELECT id, name, mobile FROM users ORDER BY id DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

/* FETCH ITEMS (NO get_result) */
$items = [];
$result = $conn->query("
    SELECT items.*, users.name 
    FROM items 
    JOIN users ON items.user_id = users.id 
    ORDER BY items.id DESC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Deal Only</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Admin Panel</div>
    <div class="nav-buttons">
        <a href="dashboard.php" class="btn outline">Back</a>
    </div>
</div>

<div class="container">

<h2>Users</h2>

<div class="grid">

<?php if (!empty($users)) { ?>
<?php foreach($users as $u){ ?>

<div class="card">
    <h3><?php echo htmlspecialchars($u['name']); ?></h3>
    <p>ID: <?php echo $u['id']; ?></p>
    <p>Mobile: <?php echo htmlspecialchars($u['mobile']); ?></p>

    <a href="?delete_user=<?php echo $u['id']; ?>" 
       class="btn"
       onclick="return confirm('Delete this user and all data?')">
       Delete User
    </a>
</div>

<?php } ?>
<?php } else { ?>
<p>No users found.</p>
<?php } ?>

</div>

<br><br>

<h2>Ads (Items)</h2>

<div class="grid">

<?php if (!empty($items)) { ?>
<?php foreach($items as $i){ ?>

<div class="card">

    <?php if(!empty($i['image'])) { ?>
        <img src="<?php echo htmlspecialchars($i['image']); ?>" 
             style="height:120px; width:100%; object-fit:cover;">
    <?php } ?>

    <h3><?php echo htmlspecialchars($i['title']); ?></h3>
    <p>Owner: <?php echo htmlspecialchars($i['name']); ?></p>
    <p>₹<?php echo htmlspecialchars($i['price']); ?></p>

    <a href="?delete_item=<?php echo $i['id']; ?>" 
       class="btn"
       onclick="return confirm('Delete this ad?')">
       Delete Ad
    </a>

</div>

<?php } ?>
<?php } else { ?>
<p>No items found.</p>
<?php } ?>

</div>

</div>

</body>
</html>