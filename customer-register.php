
<?php
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>

    <style>
       body {
    font-family: Arial;
    background-color: #f2f2f2;
    margin: 0;
}

header {
    background-color: #222222;
    color: white;
    text-align: center;
    padding: 20px;
}

form {
    background-color: white;
    width: 350px;
    margin: 30px auto;
    padding: 20px;
}

input {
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
    <p>Customer Registration</p>
</header>

<div class="form-container">

    <h2>Register as a Customer</h2>

    <form action="#" method="post">

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="tel" name="phone" required>

        <label>Address:</label>
        <input type="text" name="address" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>

    </form>

    <p>Already registered? <a href="index.php">Go to Home</a></p>

<p>Are you a car wash company?
<a href="company-register.php">Register your Company</a></p>

</div>

</body>
</html>



