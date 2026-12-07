<?php
?>

<!DOCTYPE html>
<html>
<head>
    <title>Car Wash Services</title>

    <style>
        body {
    font-family: Arial;
    background-color: #f2f2f2;
    margin: 0;
    text-align: center;
}

h1 {
    background-color: #222222;
    color: white;
    padding: 20px;
}

.companies {
    padding: 30px;
}

.company {
    background-color: white;
    display: inline-block;
    width: 220px;
    padding: 20px;
    margin: 10px;
}

button {
    background-color: #FFD700;
    color: black;
    padding: 10px;
    border: none;
    cursor: pointer;
}

a {
    color: #222222;
}
    </style>
</head>

<body>

<header>
    <h1>Our Car Wash Services</h1>
</header>

<div class="services">

    <div class="service">
        <h2>Exterior Wash</h2>
        <p>Cleaning the outside of your car.</p>
        <p>Price: 200 ETB</p>
       <a href="booking.php?service=Exterior%20Wash">
    <button>Book Now</button>
      </a>
    </div>

    <div class="service">
        <h2>Interior Cleaning</h2>
        <p>Cleaning seats and the dashboard.</p>
        <p>Price: 250 ETB</p>
        <a href="booking.php?service=Interior%20Cleaning">
    <button>Book Now</button>
        </a>
    </div>

    <div class="service">
        <h2>Full Car Wash</h2>
        <p>Complete interior and exterior cleaning.</p>
        <p>Price: 400 ETB</p>
        <a href="booking.php?service=Full%20Car%20Wash">
    <button>Book Now</button>
        </a>
    </div>

</div>
<p style="text-align:center;">
   <a href="index.php">Go to Home</a>
</p>
</body>
</html>

