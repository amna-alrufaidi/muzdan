<?php
include "db.php";
session_start();

/* ===================== PROVIDERS ACTIONS ===================== */
if (isset($_GET['approve_provider'])) {
    $id = $_GET['approve_provider'];
    $conn->query("UPDATE providers SET status='approved' WHERE id=$id");
    header("Location: admin_ar.php");
    exit();
}

if (isset($_GET['reject_provider'])) {
    $id = $_GET['reject_provider'];
    $conn->query("UPDATE providers SET status='rejected' WHERE id=$id");
    header("Location: admin_ar.php");
    exit();
}

if(isset($_GET['delete_provider'])){

    $id = $_GET['delete_provider'];

    $check = $conn->query("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE provider_id='$id'
    ");

    $row = $check->fetch_assoc();

    if($row['total'] > 0){

        echo "
        <script>
        alert('Cannot delete the provider because they have active bookings');
        window.location='admin_ar.php';
        </script>
        ";

    }else{

        $conn->query("
        DELETE FROM providers
        WHERE id='$id'
        ");

        echo "
        <script>
        alert(' Service provider deleted successfully ');
        window.location='admin_ar.php';
        </script>
        ";

    }
}

/* ===================== BOOKINGS ===================== */
if (isset($_GET['delete_booking'])) {
    $id = $_GET['delete_booking'];
    $conn->query("DELETE FROM bookings WHERE id=$id");
    header("Location: admin_ar.php");
    exit();
}

/* ===================== PAYMENTS ===================== */
if (isset($_GET['approve_payment'])) {
    $id = $_GET['approve_payment'];
    $conn->query("UPDATE payments SET status='approved' WHERE id=$id");
    header("Location: admin_ar.php");
    exit();
}

if (isset($_GET['reject_payment'])) {
    $id = $_GET['reject_payment'];
    $conn->query("UPDATE payments SET status='rejected' WHERE id=$id");
    header("Location: admin_ar.php");
    exit();
}

/* ===================== MESSAGES ===================== */
if (isset($_POST['reply_message'])) {

    $id = $_POST['id'];
    $reply = $_POST['reply'];

    $conn->query("
        UPDATE messages 
        SET reply='$reply', status='replied'
        WHERE id='$id'
    ");

    header("Location: admin_ar.php");
    exit();
}
if (isset($_GET['delete_user'])) {

    $id = $_GET['delete_user'];

    // حذف بيانات مرتبطة أولاً (مهم)
    $conn->query("DELETE FROM bookings WHERE id='$id'");
    $conn->query("DELETE FROM payments WHERE id='$id'");
    $conn->query("DELETE FROM messages WHERE user_name IN (SELECT user_name FROM users WHERE id='$id')");

    // ثم حذف المستخدم
    $conn->query("DELETE FROM users WHERE id='$id'");

    header("Location: admin_ar.php");
    exit();
}

/* ===================== STATS ===================== */
$users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$providers = $conn->query("SELECT COUNT(*) as c FROM providers")->fetch_assoc()['c'];
$bookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$payments = $conn->query("SELECT COUNT(*) as c FROM payments")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> Admin Dashboard - Muzdan </title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
<style>





/* ===== LAYOUT ===== */
.admin-container{
    display:flex;
    min-height:100vh;
}

/* ===== SIDEBAR ===== */
.admin-sidebar{
    width:230px;
    background:#fff;
    padding:15px;
    box-shadow:2px 0 10px rgba(0,0,0,0.05);
}

.admin-sidebar- button{
    width:100%;
    padding:12px;
    margin:6px 0;
    border:none;
    background:#f5f5f5;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    transition:0.2s;
}

.admin-sidebar- button:hover{
    background:#B56480;
    color:white;
}

/* ===== CONTENT ===== */
.section{
    display:none;
    padding:20px;
    flex:1;
}

.section.active{
    display:block;
}

/* ===== CARDS ===== */
.admin-card{
    background:#fff;
    padding:15px;
    margin:10px 0;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
    transition:0.2s;
}

.admin-card:hover{
    transform:translateY(-2px);
}

/* ===== LINKS ===== */
a-{
    display:inline-block;
    margin:5px 5px 0 0;
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    background:#eee;
    color:#333;
}

a-:hover{
    background:#B56480;
    color:white;
}

/* ===== STATUS COLORS ===== */
.status{
    padding:4px 10px;
    border-radius:6px;
    font-size:12px;
    display:inline-block;
}

.pending{background:#ffe08a;}
.confirmed{background:#b8f2c2;}
.rejected{background:#ffb3b3;}
.paid{background:#a7c7ff;}

/* ===== TEXTAREA ===== */
textarea{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
    margin-top:10px;
}

/* ===== BUTTON ===== */
button[type="submit"]{
    margin-top:10px;
    padding:8px 12px;
    border:none;
    background:#B56480;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

button[type="submit"]:hover{
    background:#8f3f5d;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px){
    .admin-container{
        flex-direction:column;
    }

    .admin-sidebar{
        width:100%;
        display:flex;
        flex-wrap:wrap;
        justify-content:center;
    }

    .admin-sidebar button{
        width:45%;
    }
}

</style>
</head>

<body>

<header>
      <div class="logo-section">
            <img src="logo.jpg" alt="MUZDAN Logo">
            <h1>MUZDAN</h1>
        </div>
 <nav>
            
            <a href="logout.php">Log Out</a>
           
        </nav>
       

</header>
<h2> Admin Dashboard - Muzdan </h2>
<div class="admin-container">
<!-- SIDEBAR -->
<div class="admin-sidebar">
<button onclick="show('stats')">stats</button>
<button onclick="show('users')">users </button>
<button onclick="show('providers')">providers </button>
<button onclick="show('bookings')">bookings</button>
<button onclick="show('payments')">payments</button>
<button onclick="show('messages')">messages</button>
</div>

<!-- CONTENT -->
<div style="flex:1;padding:15px">

<!-- STATS -->
<div id="stats" class="section active">
<h3>Stats</h3>
<div class="admin-card">
<p>Users: <?php echo $users; ?></p>
<p>Providers: <?php echo $providers; ?></p>
<p>Bookings: <?php echo $bookings; ?></p>
<p>Payments: <?php echo $payments; ?></p>
</div>
</div>
<div id="users" class="section">
<h3>Users </h3>
<?php $p = $conn->query("SELECT * FROM users"); ?>
<?php while($row = $p->fetch_assoc()){ ?>
<div class="admin-card">
<p><?= $row['name'] ?></p>
<p><?= $row['email'] ?></p>
<p><?= $row['phone'] ?></p>

<a href="?delete_user=<?= $row['id'] ?>" 
   onclick="return confirm('Are you sure you want to delete the user account?')"
   style="color:red;">
حذف
</a>
</div>
<?php } ?>
</div>
<!-- PROVIDERS -->
<div id="providers" class="section">
<h3> Providers</h3>
<?php $p = $conn->query("SELECT * FROM providers"); ?>
<?php while($row = $p->fetch_assoc()){ ?>
<div class="admin-card">
<p><?= $row['name'] ?></p>
<p><?= $row['service_type'] ?></p>
<p><?= $row['phone'] ?></p>
<p><?= $row['status'] ?></p>

<a href="?approve_provider=<?= $row['id'] ?>">Approve</a>
<a href="?reject_provider=<?= $row['id'] ?>">Reject</a>
<a  style="color:red;" href="?delete_provider=<?= $row['id'] ?>">Delete</a>
</div>
<?php } ?>
</div>

<!-- BOOKINGS -->
<div id="bookings" class="section">
<h3>Bookings</h3>
<?php $b = $conn->query("SELECT
bookings.*,
providers.name AS provider_name,
providers.service_type

FROM bookings

LEFT JOIN providers
ON bookings.provider_id = providers.id"); ?>
<?php while($row = $b->fetch_assoc()){ ?>
<div class="admin-card">
    <p><?= $row['user_name'] ?></p>
<p> Service Providers : <?= $row['provider_name'] ?></p>
<p><?= $row['booking_date'] ?></p>

<p><?= $row['status'] ?></p>

</div>
<?php } ?>
</div>

<!-- PAYMENTS -->
<div id="payments" class="section">
<h3>Payments</h3>
<?php $pay = $conn->query("SELECT * FROM payments"); ?>
<?php while($row = $pay->fetch_assoc()){ ?>
<div class="admin-card">
<p><?= $row['user_name'] ?></p>
<p><?= $row['amount'] ?></p>
<p><?= $row['payment_method'] ?></p>
<p><?= $row['status'] ?></p>

<?php if($row['receipt_image']){ ?>
<img src="uploads/<?= $row['receipt_image'] ?>" width="100">
<?php } ?>

<a href="?approve_payment=<?= $row['id'] ?>">Approve</a>
<a href="?reject_payment=<?= $row['id'] ?>">Reject</a>
</div>
<?php } ?>
</div>

<!-- MESSAGES -->
<div id="messages" class="section">
<h3>Messages</h3>

<?php $m = $conn->query("SELECT * FROM messages
WHERE message_type='admin' ORDER BY id DESC"); ?>
<?php while($row = $m->fetch_assoc()){ ?>

<div class="admin-card">

<p><strong>Name:</strong> <?= $row['user_name'] ?></p>
<p><strong>Message:</strong> <?= $row['message'] ?></p>

<?php if($row['reply']){ ?>
    <p style="color:green;"><strong>Reply:</strong> <?= $row['reply'] ?></p>
<?php } else { ?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <textarea name="reply" placeholder=" Write a reply"></textarea>
    <button type="submit" name="reply_message"> Send Reply </button>
</form>

<?php } ?>

</div>

<?php } ?>

</div>

</div>
</div>

<script>
function show(id){
document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
document.getElementById(id).classList.add('active');
}
</script>
 <footer>
       © 2026 Muzdan | All Rights Reserved
    </footer>
</body>
</html>