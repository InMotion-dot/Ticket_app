<?php
session_start();
$db = new PDO("sqlite:ticket_app.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = "";
$toastClass = "#28a745";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username)) {
        $message = "Username cannot be empty.";
        $toastClass = "red";
    } else {

        $check = $db->prepare("SELECT * FROM users WHERE username = ?");
        $check->execute([$username]);

        if ($check->fetch()) {
            $message = "Username already taken.";
            $toastClass = "red";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");

            try {
                $stmt->execute([$username, $hashed]);
                header("Location: ticket_login.php");
                exit();
            } catch (Exception $e) {
                $message = "Registration failed.";
                $toastClass = "red";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/295/295128.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Registration</title>
</head>

<body class="bg-light">
    <div class="container p-5 d-flex flex-column align-items-center">

        <?php if ($message): ?>
            <div class="toast align-items-center text-white border-0"
                 role="alert" aria-live="assertive" aria-atomic="true"
                 style="background-color: <?= $toastClass ?>;">
                <div class="d-flex">
                    <div class="toast-body">
                        <?= $message ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" class="form-control mt-5 p-4"
              style="height:auto; width:380px;
                     box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px,
                                 rgba(60, 64, 67, 0.15) 0px 2px 6px 2px;">

            <div class="row text-center">
                <i class="fa fa-user-circle-o fa-3x mt-1 mb-2" style="color: green;"></i>
                <h5 class="p-4" style="font-weight: 700;">Create Your Account</h5>
            </div>

            <div class="mb-2">
                <label for="username"><i class="fa fa-user"></i> Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <div class="mb-2 mt-2">
                <label for="password"><i class="fa fa-lock"></i> Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="mb-2 mt-3">
                <button type="submit" class="btn btn-success bg-success" style="font-weight: 600;">
                    Create Account
                </button>
            </div>

            <div class="mb-2 mt-4 text-center">
                <p style="font-weight: 600; color: navy;">
                    I have an account <a href="ticket_login.php" style="text-decoration: none;">Login</a>
                </p>
            </div>
        </form>
    </div>

    <script>
        let toastList = [].slice.call(document.querySelectorAll('.toast'))
            .map(t => new bootstrap.Toast(t, { delay: 3000 }));
        toastList.forEach(toast => toast.show());
    </script>

</body>
</html>

