    <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, mobile, password FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_mobile'] = $row['mobile'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Wrong Password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Deal Only</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Common CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="container" style="max-width:400px; margin:auto; margin-top:80px;">

    <div class="card">

        <h2 style="text-align:center;">Login</h2>

        <?php if (isset($error)) { ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">

            <label>Mobile Number</label>
            <input type="tel" name="mobile" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn" style="margin-top:15px;">Login</button>

        </form>

        <p style="margin-top:15px; text-align:center;">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </p>

        <p style="text-align:center;">
            <a href="index.php">← Back to Home</a>
        </p>

    </div>

</div>

</body>
</html>