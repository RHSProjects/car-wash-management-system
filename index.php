<!DOCTYPE html>
<html>
<head>

    <title>Car Wash Management System</title>

    <style>

       body {

    font-family: Arial;

    margin: 0;

    background-color: #f2f2f2;

}

header {

    background-color: #222222;

    color: white;

    padding: 20px;

    text-align: center;

}

nav {

    background-color: #222222;

    padding: 15px;

    text-align: center;

}

nav a {

    color: white;

    text-decoration: none;

    margin: 15px;

}

.welcome {

    text-align: center;

    padding: 50px;

    background-color: white;

}

.welcome h1 {

    color: #222222;

}

.companies {

    padding: 30px;

    text-align: center;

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

footer {

    background-color: #222222;

    color: white;

    text-align: center;

    padding: 20px;
}

    </style>

</head>

<body>

<header>

    <h1>CAR WASH MANAGEMENT SYSTEM</h1>

    <p>Find and Book the Best Car Wash Near You</p>

</header>

<nav>

    <a href="index.php">Home</a>

    <a href="#companies">Companies</a>

    <a href="services.php">Services</a>

    <a href="booking.php">Booking</a>

    <a href="customer-register.php">Customer Registration</a>

    <a href="company-register.php">Company Registration</a>

    <a href="#contact">Contact</a>

</nav>

<div class="welcome">

    <h1>Welcome to Our Car Wash Platform</h1>

    <p>Find nearby car wash companies and book your service easily.</p>

    <input type="text" placeholder="Enter your location">

    <button>Search</button>

</div>

<div class="companies" id="companies">

    <h2>Available Car Wash Companies</h2>

    <div class="company">

        <h3>Premium Car Wash</h3>

        <p>Location: Bole</p>

        <p>Price: 250 ETB</p>

        <button>View Details</button>

    </div>

    <div class="company">

        <h3>Smart Car Wash</h3>

        <p>Location: Megenagna</p>

        <p>Price: 200 ETB</p>

        <button>View Details</button>

    </div>

    <div class="company">

        <h3>Royal Car Wash</h3>

        <p>Location: Sar Bet</p>

        <p>Price: 300 ETB</p>

        <button>View Details</button>

    </div>

</div>

<div class="companies">

    <h2>Choose Your Portal</h2>

    <p><a href="customer-dashboard.php">Customer Portal</a></p>

    <p><a href="company-dashboard.php">Company Portal</a></p>

    <p><a href="staff-dashboard.php">Staff Portal</a></p>

    <p><a href="admin-dashboard.php">Admin Portal</a></p>

</div>

<div class="companies">

    <h2>Join Our Platform</h2>

    <p>Register as a customer or a car wash company.</p>

    <a href="customer-register.php">

        <button>Customer Registration</button>

    </a>

    <a href="company-register.php">

        <button>Company Registration</button>

    </a>

</div>

<footer id="contact">

    <h3>CAR WASH MANAGEMENT SYSTEM</h3>

    <p>Connecting customers with car wash companies.</p>

    <p>Copyright 2026</p>

</footer>

</body>

</html>
