<?php

require_once __DIR__ . '/db.php';

$rating = $_GET['rating'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$sql = "

SELECT DISTINCT
providers.*

FROM providers

LEFT JOIN provider_packages
ON providers.id = provider_packages.provider_id

LEFT JOIN reviews
ON providers.id = reviews.provider_id

WHERE providers.service_type='Photography'
AND status= 'approved'
";

if($max_price != ''){

    $sql .= "
    AND provider_packages.price <= '$max_price'
    ";
}

$sql .= "
GROUP BY providers.id
";

if($rating != ''){

    $sql .= "
    HAVING AVG(reviews.rating) >= '$rating'
    ";
}

$result = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photography</title>
      <link rel="stylesheet" href="style.css">
      <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- ===== Header ===== -->

    <header>

        <div class="logo-section">
            <img src="logo.jpg" alt="MUZDAN Logo">
            <h1>MUZDAN</h1>
        </div>

        <nav>
            <a href="home2.php">Home </a>
            <a href="services.php">Service</a>
            <a href="about2.php"> About </a>
            <a href="contact2.php"> Contact</a>
           
        </nav>

    </header>

    <!-- ===== Hero Section ===== --> 

    <section class="services-container">

    <div class="service-card">

        <h2>Photography</h2>
        <form method="GET" class="filter-container">

    <select name="rating">

        <option value="">
            All Reviews 
        </option>

        <option value="5">
            5+ Stars 
        </option>

        <option value="4">
            4+ Stars 
        </option>

        <option value="3">
            3+ Stars 
        </option>

        <option value="2">
             2+ Stars
        </option>

    </select>

    <br><br>

    <input
    type="number"
    name="max_price"
    placeholder=" Max Price">

    

    <button
    type="submit"
    class="filter-btn">

         Apply Filters

    </button>

</form>

<br>

        <div class="services-container">

            <?php while($provider = mysqli_fetch_assoc($result)) { ?>

<div class="service-card">

    <h3>
        <?php echo $provider['name']; ?>
    </h3>

    <div class="buttons-service">

        <a
        href="service_details_ar.php?id=<?php echo $provider['id']; ?>"
        class="service-btn">

            View Service Details  

        </a>

    </div>

</div>

<?php } ?>

            

        </div>

    </div>

</section>


    <!-- ===== Footer ===== -->

    <footer>
         © 2026 Muzdan | All Rights Reserved
    </footer>

</body>
</html>