<?php
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Portal</title>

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
<h1>Admin Portal</h1>
<nav>
<a href="index.php">Home</a>
<a href="index.php">Logout</a>
</nav>
<h2>Welcome to the Admin Portal</h2>

<div class="box">
    <h3>Manage Customers</h3>
    <p>View and manage registered customers.</p>
    <button>View Customers</button>
</div>

<div class="box">
    <h3>Manage Companies</h3>
    <p>View and manage car wash companies.</p>
    <button>View Companies</button>
</div>

<div class="box">
    <h3>Manage Bookings</h3>
    <p>View all customer bookings.</p>
    <button>View Bookings</button>
</div>

<div class="box">
    <h3>Platform Revenue</h3>
    <p>View the overall platform revenue.</p>
    <button>View Revenue</button>
</div>

</body>
</html>