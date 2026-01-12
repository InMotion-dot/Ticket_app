<?php
session_start();
$db = new PDO("sqlite:ticket_app.db");

$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: ticket_index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login Page</title>
</head>

<body class="bg-light">
    <div class="container p-5 d-flex flex-column align-items-center">

        <?php if ($error): ?>
            <div class="alert alert-danger w-50 text-center">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="post" class="form-control mt-5 p-4"
            style="height:auto; width:380px; box-shadow: rgba(60, 64, 67, 0.3) 
            0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 2px 6px 2px;">
            
            <div class="text-center mb-3">
                <i class="fa fa-user-circle-o fa-3x" style="color: green;"></i>
                <h5 class="mt-3">Login Into Your Account</h5>
            </div>

            <div class="mb-3">
                <label><i class="fa fa-user"></i> Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label><i class="fa fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-2">Login</button>

            <p class="text-center mt-4">
                <a href="./ticket_register.php">Create Account</a> |
                <a href="./ticket_resetpassword.php">Forgot Password?</a>
            </p>

        </form>
    </div>
</body>

</html>

