<?php
// Demo registration handler. It validates the form but does not save details to a database.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}
$name = htmlspecialchars(trim($_POST["name"] ?? ""));
$email = htmlspecialchars(trim($_POST["email"] ?? ""));
$phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
if ($name === "" || $email === "" || $phone === "" || empty($_POST["password"])) {
    die("Please fill in all the fields. <a href='register.php'>Go back</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Registration Successful</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "header.html"; ?>
<main class="section page">
    <h2>Thank You, <?php echo $name; ?>!</h2>
    <p>Your sample registration form was submitted successfully.</p>
    <p>Email: <?php echo $email; ?></p>
    <p>Phone: <?php echo $phone; ?></p>
    <p class="note">This demo does not store passwords or save registrations in a database.</p>
    <a class="button" href="home.php">Back to Home</a>
</main>
<?php include "footer.html"; ?>
</body></html>
