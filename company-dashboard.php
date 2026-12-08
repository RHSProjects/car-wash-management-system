<?php
?>

<!DOCTYPE html>

<html>

<head>

    <title>Company Portal</title>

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
<h1>Company Portal</h1>
<nav>
<a href="index.php">Home</a>
<a href="services.php">Services</a>
<a href="index.php">Logout</a>
</nav>
<h2>Welcome to Your Company Portal</h2>

<div class="box">
    <h3>Manage Services</h3>
    <p>View and manage your car wash services.</p>
    <button>Manage Services</button>
</div>

<div class="box">
    <h3>Manage Bookings</h3>
    <p>View customer appointments.</p>
    <button>Manage Bookings</button>
</div>

<div class="box">
    <h3>Manage Staff</h3>
    <p>View your car wash staff.</p>
   <a href="staff-register.php">
    <button>Register Staff</button>
  </a>
</div>

<div class="box">
    <h3>Company Revenue</h3>
    <p>View your company revenue.</p>
    <button>View Revenue</button>
</div>
</body>
</html>