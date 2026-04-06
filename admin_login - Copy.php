<?php
session_start();
session_unset();     
session_destroy();   
session_start();      // 
?>

<?php
 
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($conn, $query);
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['user_id'];
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Invalid credentials or not an admin.</p>";
    }
}
?>

<!-- HTML Form -->
<form method="POST" autocomplete="off">
    Email: <input type="email" name="email" autocomplete="off" required><br><br>
    Password: <input type="password" name="password" autocomplete="off" required><br><br>
    <input type="submit" value="Login">
</form>