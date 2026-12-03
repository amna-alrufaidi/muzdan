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

        // التحقق من كلمة المرور (نص عادي حسب نظامك الحالي)
        if ($password == $user['password']) {

            if ($user['role'] == 'admin') {

                // حفظ الجلسة
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_name'] = $user['name'] ?? "Admin";

                // تحويل مباشر للوحة التحكم
                header("Location: admin_ar.php");
                exit();

            } else {
                $message = "غير مصرح لك بالدخول لوحة الأدمن ❌";
            }

        } else {
            $message = "كلمة المرور غير صحيحة ❌";
        }

    } else {
        $message = "الإيميل غير موجود ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>تسجيل دخول الأدمن</title>

<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

<header>
    <div class="logo-section">
        <img src="logo.jpg" alt="MUZDAN Logo">
        <h1>مُـــزدان</h1>
    </div>
</header>

<section class="features">

    <div class="card" style="max-width:450px; margin:auto; text-align:center;">

        <h2>تسجيل دخول الأدمن</h2>

        <form method="POST">

            <input type="email" name="email" placeholder="البريد الإلكتروني" required
                   style="width:100%; padding:10px; margin:10px 0;">

            <input type="password" name="password" placeholder="كلمة المرور" required
                   style="width:100%; padding:10px; margin:10px 0;">

            <button type="submit"
                    style="width:50%; padding:12px; border:none; border-radius:8px; background:#B56480; color:white;">
                دخول
            </button>

        </form>

        <p style="color:red; margin-top:10px;">
            <?= $message ?>
        </p>

    </div>

</section>

<footer>
    © ٢٠٢٦ مُـــزدان | جميع الحقوق محفوظة
</footer>

</body>
</html>