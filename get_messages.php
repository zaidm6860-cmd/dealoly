<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) exit();

$current_user = $_SESSION['user_id'];
$other_user = $_GET['user'];
$item_id = $_GET['item'];

$stmt=$conn->prepare("
    SELECT * FROM messages 
    WHERE item_id=? AND 
    ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)) 
    ORDER BY id ASC
");
$stmt->bind_param("iiiii",$item_id,$current_user,$other_user,$other_user,$current_user);
$stmt->execute();
$msgs=$stmt->get_result();

while($m=$msgs->fetch_assoc()){
?>
<div class="msg <?php echo ($m['sender_id']==$current_user)?'me':'other'; ?>">
    <?php echo htmlspecialchars($m['message']); ?>
</div>
<?php } ?>