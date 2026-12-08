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
    width: 280px;
    padding: 20px;
    margin: 15px;
    vertical-align: top;
    border-radius: 8px;
    box-shadow: 0 2px 5px gray;
}

    .company h2 {
    color: #222222;
    border-bottom: 2px solid #FFD700;
    padding-bottom: 10px;
}

    .service {
    border-bottom: 1px solid #dddddd;
    padding: 10px;
}

    .price {
    color: green;
    font-weight: bold;
    font-size: 18px;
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
    width: 100%;
    box-sizing: border-box;
  }
        a {
            text-decoration: none;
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

    <a href="services.php">
        <button>View Services</button>
    </a>
</div>

<div class="companies" id="companies">

    <h2>Available Car Wash Companies</h2>

    <div class="company">
        <h2>Premium</h2>

        <div class="service">
            <h3>Exterior Wash</h3>
            <p>Cleaning the outside of your car.</p>
            <p class="price">200 ETB</p>
        </div>

        <div class="service">
            <h3>Interior Cleaning</h3>
            <p>Cleaning seats and dashboard.</p>
            <p class="price">250 ETB</p>
        </div>

        <div class="service">
            <h3>Full Car Wash</h3>
            <p>Complete interior and exterior cleaning.</p>
            <p class="price">400 ETB</p>
        </div>

        <a href="services.php">
            <button>View Details</button>
        </a>
    </div>

    <div class="company">
        <h2>Smart</h2>

        <div class="service">
            <h3>Exterior Wash</h3>
            <p>Cleaning the outside of your car.</p>
            <p class="price">250 ETB</p>
        </div>

        <div class="service">
            <h3>Interior Cleaning</h3>
            <p>Cleaning seats and dashboard.</p>
            <p class="price">300 ETB</p>
        </div>

        <div class="service">
            <h3>Full Car Wash</h3>
            <p>Complete interior and exterior cleaning.</p>
            <p class="price">450 ETB</p>
        </div>

        <a href="services.php">
            <button>View Details</button>
        </a>
    </div>

    <div class="company">
        <h2>Royal</h2>

        <div class="service">
            <h3>Exterior Wash</h3>
            <p>Cleaning the outside of your car.</p>
            <p class="price">300 ETB</p>
        </div>

        <div class="service">
            <h3>Interior Cleaning</h3>
            <p>Cleaning seats and dashboard.</p>
            <p class="price">350 ETB</p>
        </div>

        <div class="service">
            <h3>Full Car Wash</h3>
            <p>Complete interior and exterior cleaning.</p>
            <p class="price">500 ETB</p>
        </div>

        <a href="services.php">
            <button>View Details</button>
        </a>
    </div>

</div>

<footer id="contact">
    <h3>CAR WASH MANAGEMENT SYSTEM</h3>
    <p>Connecting customers with car wash companies.</p>
    <p>Copyright 2026</p>
</footer>

</body>
</html>