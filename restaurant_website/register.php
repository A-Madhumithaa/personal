<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Register | Spice Garden</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "header.html"; ?>
<main class="section page">
    <p class="tagline">CREATE YOUR ACCOUNT</p><h2>Customer Registration</h2>
    <form class="form" action="register1.php" method="post">
        <label>Full Name</label><input type="text" name="name" required>
        <label>Email</label><input type="email" name="email" required>
        <label>Phone Number</label><input type="tel" name="phone" required>
        <label>Password</label><input type="password" name="password" minlength="6" required>
        <button type="submit">Register</button>
    </form>
</main>
<?php include "footer.html"; ?>
</body></html>
