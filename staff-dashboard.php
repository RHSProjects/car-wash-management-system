<?php
?>

<!DOCTYPE html>
<html>
<head>

    <title>Staff Portal</title>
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
    width: 200px;
    padding: 20px;
    margin: 15px;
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

<h1>Staff Portal</h1>
<nav>
<a href="index.php">Home</a>
<a href="index.php">Logout</a>
</nav>
<h2>Welcome to Your Staff Portal</h2>

<div class="box">
    <h3>Assigned Bookings</h3>
    <p>View the car wash bookings assigned to you.</p>
    <button>View Bookings</button>
</div>

<div class="box">
    <h3>Customer Information</h3>
    <a href="staff-dashboard.php"></a>
    <p>View customer and vehicle information.</p>
    <button>View Information</button>
</div>

<div class="box">
    <h3>Update Service Status</h3>
    <p>Update the washing status.</p>
    <button>Update Status</button>
</div>

</body>
</html>