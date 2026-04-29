<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) exit();

$current_user = $_SESSION['user_id'];

/* FETCH BIDS */
$stmt = $conn->prepare("
SELECT bids.*, items.title, items.image, items.user_id AS seller_id
FROM bids
JOIN items ON bids.item_id = items.id
WHERE bids.user_id = ?
ORDER BY bids.id DESC
");
$stmt->bind_param("i", $current_user);
$stmt->execute();
$result = $stmt->get_result();

/* CHAT STATE */
$other_user = $_GET['user'] ?? null;
$item_id = $_GET['item'] ?? null;

/* SEND MESSAGE (NO RELOAD) */
if(isset($_POST['send'])){
    $msg = trim($_POST['message']);

    if($msg!="" && $other_user && $item_id){
        $stmt=$conn->prepare("INSERT INTO messages (sender_id,receiver_id,item_id,message) VALUES (?,?,?,?)");
        $stmt->bind_param("iiis",$current_user,$other_user,$item_id,$msg);
        $stmt->execute();
        exit(); // STOP reload
    }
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
<title>My Bids - Deal Only</title>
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
        <a href="mybids.php" class="btn">My Bids</a>
        <a href="profile.php" class="btn outline">Profile</a>
    </div>
</div>

<!-- ITEMS -->
<div class="container">
<div class="grid">

<?php while($row = $result->fetch_assoc()) { ?>

<div class="card">
    <img src="<?php echo $row['image']; ?>" style="height:150px; object-fit:cover;">
    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
    <p>Your Bid: ₹<?php echo $row['amount']; ?></p>

    <a href="?user=<?php echo $row['seller_id']; ?>&item=<?php echo $row['item_id']; ?>" class="btn">
        Chat
    </a>
</div>

<?php } ?>

</div>
</div>

<!-- CHAT BOX -->
<?php if($other_user && $item_id){ ?>

<div class="chat-box">

    <div class="chat-header">
        <?php echo $other_name; ?>
        <span onclick="window.location='mybids.php'" style="float:right;cursor:pointer;">✖</span>
    </div>

    <div class="flex" style="padding:10px; border-bottom:1px solid #333;">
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

    <!-- UPDATED FORM -->
    <form class="chat-input" id="chatForm" onsubmit="sendMsg(event)">
        <input name="message" id="msgInput" placeholder="Type message..." required>
        <button type="submit" class="btn">Send</button>
    </form>

</div>

<script>
let box = document.getElementById("chatBox");

function scrollDown(){
    box.scrollTop = box.scrollHeight;
}
scrollDown();

/* LOAD MESSAGES */
function loadMessages(){
    fetch("get_messages.php?user=<?php echo $other_user; ?>&item=<?php echo $item_id; ?>")
    .then(res => res.text())
    .then(data => {
        box.innerHTML = data;
        scrollDown();
    });
}

/* SEND MESSAGE */
function sendMsg(e){
    if(e) e.preventDefault();

    let input = document.getElementById("msgInput");
    let msg = input.value.trim();

    if(msg === "") return;

    fetch("mybids.php?user=<?php echo $other_user; ?>&item=<?php echo $item_id; ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "message=" + encodeURIComponent(msg) + "&send=1"
    })
    .then(()=>{
        input.value = "";
        loadMessages();
    });
}

/* ENTER KEY FIX */
document.getElementById("msgInput").addEventListener("keydown", function(e){
    if(e.key === "Enter" && !e.shiftKey){
        e.preventDefault();
        sendMsg(e);
    }
});

/* AUTO REFRESH CHAT ONLY */
setInterval(loadMessages, 2000);
</script>

<?php } ?>

</body>
</html>