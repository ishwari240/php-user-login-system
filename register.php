<?php
include "db.php";

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if($conn->query($sql))
    {
        echo "User Registered Successfully!";
    }
    else
    {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>User Registration</h2>

<form method="POST">
Username: <input type="text" name="username" required><br><br>
Email: <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br>

<input type="submit" name="register" value="Register">
</form>