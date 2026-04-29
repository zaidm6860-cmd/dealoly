<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) exit();

$current_user = $_SESSION['user_id'];

/* DELETE ITEM */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM items WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $_GET['delete'], $current_user);
    $stmt->execute();
    header("Location: myads.php");
    exit();
}

/* FETCH ITEMS */
$stmt = $conn->prepare("SELECT * FROM items WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $current_user);
$stmt->execute();
$items = $stmt->get_result();

/* CHAT STATE */
$other_user = $_GET['user'] ?? null;
$item_id = $_GET['item'] ?? null;

/* SEND MESSAGE (AJAX ONLY) */
if(isset($_POST['send'])){
    $msg = trim($_POST['message']);

    if($msg!="" && $other_user && $item_id){
        $stmt=$conn->prepare("INSERT INTO messages (sender_id,receiver_id,item_id,message) VALUES (?,?,?,?)");
        $stmt->bind_param("iiis",$current_user,$other_user,$item_id,$msg);
        $stmt->execute();
    }
    exit(); // VERY IMPORTANT
}

/* LOAD CHAT */
if($other_user && $item_id){

    $stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
    $stmt->bind_param("i", $other_user);
    $stmt->execute();
    $other_name = $stmt->get_result()->fetch_assoc()['name'];

    $p = $conn->prepare("SELECT title, price, image FROM items WHERE id=?");
    $p->bind_param("i", $item_id);
    $p->execute();
    $product = $p->get_result()->fetch_assoc();

    $stmt=$conn->prepare("
        SELECT * FROM messages 
        WHERE item_id=? AND 
        ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)) 
        ORDER BY id ASC
    ");
    $stmt->bind_param("iiiii",$item_id,$current_user,$other_user,$other_user,$current_user);
    $stmt->execute();
    $msgs=$stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Ads - Deal Only</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Deal<span>Only</span></div>

    <div class="nav-buttons">
        <a href="dashboard.php" class="btn outline">Home</a>
        <a href="myads.php" class="btn">My Ads</a>
        <a href="mybids.php" class="btn outline">My Bids</a>
        <a href="profile.php" class="btn outline">Profile</a>
    </div>
</div>

<!-- ITEMS -->
<div class="container">
<div class="grid">

<?php while($item = $items->fetch_assoc()) { ?>
<div class="card">

<?php if($item['image']) { ?>
<img src="<?php echo $item['image']; ?>" style="height:150px; object-fit:cover;">
<?php } ?>

<h3><?php echo $item['title']; ?></h3>
<p>₹<?php echo $item['price']; ?></p>

<?php
$b=$conn->prepare("SELECT bids.*, users.name FROM bids JOIN users ON bids.user_id=users.id WHERE item_id=?");
$b->bind_param("i",$item['id']);
$b->execute();
$bids=$b->get_result();

while($bid=$bids->fetch_assoc()){
?>
<div style="margin-top:8px;">
<?php echo $bid['name']; ?> (₹<?php echo $bid['amount']; ?>)
<a href="?user=<?php echo $bid['user_id']; ?>&item=<?php echo $item['id']; ?>" class="btn outline">Chat</a>
</div>
<?php } ?>

</div>
<?php } ?>

</div>
</div>

<!-- CHAT -->
<?php if($other_user && $item_id){ ?>
<div class="chat-box">

<div class="chat-header">
<?php echo $other_name; ?>
<span onclick="window.location='myads.php'" style="float:right;cursor:pointer;">✖</span>
</div>

<div class="flex" style="padding:10px;">
<img src="<?php echo $product['image']; ?>" width="40">
<div>
<?php echo $product['title']; ?><br>
₹<?php echo $product['price']; ?>
</div>
</div>

<div class="chat-messages" id="chatBox">
<?php while($m=$msgs->fetch_assoc()){ ?>
<div class="msg <?php echo ($m['sender_id']==$current_user)?'me':'other'; ?>">
<?php echo htmlspecialchars($m['message']); ?>
</div>
<?php } ?>
</div>

<!-- FINAL FIXED FORM -->
<form onsubmit="return false;" class="chat-input">
<input id="msgInput" placeholder="Type message..." required>
<button type="button" onclick="sendMsg()">Send</button>
</form>

</div>

<script>
let box = document.getElementById("chatBox");

function scrollDown(){
    box.scrollTop = box.scrollHeight;
}

function loadMessages(){
    fetch("get_messages.php?user=<?php echo $other_user; ?>&item=<?php echo $item_id; ?>")
    .then(res=>res.text())
    .then(data=>{
        box.innerHTML = data;
        scrollDown();
    });
}

function sendMsg(){
    let input = document.getElementById("msgInput");
    let msg = input.value.trim();

    if(msg=="") return;

    fetch("myads.php?user=<?php echo $other_user; ?>&item=<?php echo $item_id; ?>",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"message="+encodeURIComponent(msg)+"&send=1"
    }).then(()=>{
        input.value="";
        loadMessages();
    });
}

scrollDown();
setInterval(loadMessages,2000);
</script>

<?php } ?>

</body>
</html>