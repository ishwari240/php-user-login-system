<?php
session_start();
include "db.php";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password']))
        {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
        }
        else
        {
            echo "Wrong password";
        }
    }
    else
    {
        echo "User not found";
    }
}
?>

<h2>Login</h2>

<form method="POST">
Email: <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br>
<input type="submit" name="login" value="Login">
</form>