<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];

    if (empty($name) || empty($mobile) || empty($password)) {
        $error = "All fields are required!";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE mobile = ?");
        $check->bind_param("s", $mobile);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Mobile number already registered!";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (name, mobile, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $mobile, $hashedPassword);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Deal Only</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Common CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="container" style="max-width:400px; margin:auto; margin-top:80px;">

    <div class="card">

        <h2 style="text-align:center;">Create Account</h2>

        <?php if (isset($error)) { ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Mobile Number</label>
            <input type="tel" name="mobile" placeholder="Enter your mobile number" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" required>

            <button type="submit" class="btn" style="margin-top:15px;">Sign Up</button>

        </form>

        <p style="margin-top:15px; text-align:center;">
            Already have an account? <a href="login.php">Login</a>
        </p>

        <p style="text-align:center;">
            <a href="index.php">← Back to Home</a>
        </p>

    </div>

</div>

</body>
</html>