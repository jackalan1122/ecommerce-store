<?php
require_once 'config.php';

// Generate new password hash
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update the admin password
$query = "UPDATE admins SET password = '$hashed_password' WHERE username = 'admin'";

if (mysqli_query($conn, $query)) {
    echo "Password reset successful!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<br>Please delete this file after use for security.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>