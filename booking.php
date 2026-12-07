
<?php
?>

<!DOCTYPE html>
<html>
<head>
    <title>Car Wash Booking</title>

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

form {
    background-color: white;
    width: 350px;
    margin: 30px auto;
    padding: 20px;
}

input, select {
    width: 95%;
    padding: 10px;
    margin: 8px 0;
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
    <h1>Car Wash Management System</h1>
    <p>Book Your Car Wash Service</p>
</header>

<div class="booking-form">

    <h2>Car Wash Booking</h2>

    <form action="#" method="post">

        <label>Customer Name:</label>
        <input type="text" name="customer_name" required>
        
        <label>Customer Email:</label>
<input type="email" name="customer_email" required>

        <label>Select Car Wash Company:</label>
        <select name="company" required>
            <option value="">Choose Company</option>
            <option>Premium Car Wash - Bole</option>
            <option>Smart Car Wash - Megenagna</option>
            <option>Royal Car Wash - Sar Bet</option>
        </select>

        <label>Car Model:</label>
        <input type="text" name="car_model" required>

        <label>Car Wash Service:</label>
        <select name="service" required>
    <option value="">Choose Service</option>
    <option <?php if(isset($_GET['service']) && $_GET['service']=="Exterior Wash") echo "selected"; ?>>Exterior Wash</option>
    <option <?php if(isset($_GET['service']) && $_GET['service']=="Interior Cleaning") echo "selected"; ?>>Interior Cleaning</option>
    <option <?php if(isset($_GET['service']) && $_GET['service']=="Full Car Wash") echo "selected"; ?>>Full Car Wash</option>
    
       </select>
        <label>Booking Date:</label>
        <input type="date" name="booking_date" required>

        <label>Booking Time:</label>
        <input type="time" name="booking_time" required>

        <button type="submit">Book Now</button>

    </form>

</div>
<p style="text-align:center;">
    <a href="index.php">Go to Home</a>
</p>
</body>
</html>


