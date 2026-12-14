
<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get customer details
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    // Securely hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert customer details into database
    $sql = "INSERT INTO restaurant_db 
            (`Name`, `email`, `phone number`, `password`)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Query error: " . $conn->error);
    }

    $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
        echo "<h2>Registration Successful!</h2>";
        echo "<p>Thank you, " . htmlspecialchars($name) . ".</p>";
        echo "<p>Your details have been saved successfully.</p>";
        echo '<a href="home.php">Back to Home</a>';
    } else {
        echo "Registration failed: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}
?>
