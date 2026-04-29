<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - DealOnly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Admin<span>Login</span></div>

    <div class="nav-buttons">
        <a href="index.php" class="btn outline">Home</a>
    </div>
</div>

<!-- LOGIN BOX -->
<div class="center-box">
    <div class="card">

        <h2 class="text-center mb-20">Admin Login</h2>

        <label>Admin ID</label>
        <input type="text" id="adminId" placeholder="Enter Admin ID">

        <label>Password</label>
        <input type="password" id="adminPass" placeholder="Enter Password">

        <button class="btn mt-20" style="width:100%;" onclick="checkLogin()">
            Login
        </button>

        <p id="errorMsg" class="text-center mt-20" style="color:red;"></p>

    </div>
</div>

<!-- JS -->
<script>
function checkLogin() {
    let id = document.getElementById("adminId").value.trim();
    let pass = document.getElementById("adminPass").value.trim();

    let correctId = "2023-301-095";
    let correctPass = "zaid@p1";

    if (id === correctId && pass === correctPass) {
        window.location.href = "admin.php";
    } else {
        document.getElementById("errorMsg").innerText = "Invalid ID or Password";
    }
}
</script>

</body>
</html>