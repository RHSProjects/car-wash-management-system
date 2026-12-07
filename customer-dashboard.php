<?php
?>

<!DOCTYPE html>
<html>
<head>

    <title>Customer Portal</title>

    <style>

        body {
    font-family: Arial;
    background-color: #f2f2f2;
    margin: 0;
    text-align: center;
}

header {
    background-color: #222222;
    color: white;
    padding: 20px;
}

nav {
    background-color: #222222;
    padding: 15px;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 15px;
}

.card {
    background-color: white;
    display: inline-block;
    width: 220px;
    padding: 25px;
    margin: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #cccccc;
}

h2 {
    color: #222222;
}

button {
    background-color: #FFD700;
    color: black;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button {
    background-color: #FFD700;
    color: black;
    padding: 10px;
    border: none;
    cursor: pointer;
}
    </style>

</head>

<body>

    <h1>Customer Portal</h1>

<nav>
    <a href="index.php">Home</a>

    <a href="services.php">Services</a>

    <a href="booking.php">Book Now</a>
</nav>
    
    <h2>Welcome to Your Customer Portal</h2>

    <div class="box">

        <h3>View Services</h3>

        <p>See the available car wash services.</p>

        <a href="services.php">

            <button>View Services</button>

        </a>

    </div>

    <div class="box">

        <h3>Book Appointment</h3>

        <p>Book a car wash appointment.</p>

        <a href="booking.php">

            <button>Book Now</button>

        </a>

    </div>

    <div class="box">

        <h3>My Bookings</h3>

        <p>Check your bookings.</p>

        <button>My Bookings</button>

    </div>

</body>

</html>


