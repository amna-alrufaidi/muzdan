<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if ($password == $user['password']) {

            if ($user['role'] == 'admin') {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];

                header("Location: admin.php");
                exit();

            } else {
                $message = "This account is not an admin ❌";
            }

        } else {
            $message = "Incorrect password ❌";
        }

    } else {
        $message = "Email not found ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

<header>
    <div class="logo-section">
        <img src="logo.jpg" alt="MUZDAN Logo">
        <h1>Muzdan</h1>
    </div>
</header>

<section class="features">

    <div class="card" style="max-width:450px; margin:auto; text-align:center;">

        <h2>Admin Login</h2>

        <form method="POST">

            <input type="email" name="email" placeholder="Email Address" required
                   style="width:100%; padding:10px; margin:10px 0;">

            <input type="password" name="password" placeholder="Password" required
                   style="width:100%; padding:10px; margin:10px 0;">

            <button type="submit"
                    style="width:50%; padding:12px; border:none; border-radius:8px;">
                Login
            </button>

        </form>

        <p style="color:red;">
            <?php echo $message; ?>
        </p>

    </div>

</section>

<footer>
    © 2026 Muzdan | All Rights Reserved
</footer>

</body>
</html>