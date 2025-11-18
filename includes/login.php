<?php

error_reporting(E_ALL);
ini_set("display_errors",1);

include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo "<script>
            alert('Login successful!');
            window.location.href='dashboard.php';
          </script>";
        } else {
            echo "<script>
                alert('Invalid Credentials!');
                window.location.href='../public/login.html';
          </script>";
        }
    } else {
        echo "No user found with that email!";
    }
}
$conn->close();
?>
