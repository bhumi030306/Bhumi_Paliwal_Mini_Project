<?php
include 'db.php';
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $location = $_POST['location'];

    $query = "UPDATE users SET name='$name', email='$email', role='$role', location='$location' WHERE user_id=$id";
    mysqli_query($conn, $query);
    header("Location: admin_dashboard.php");
    exit();
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id=$id"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f9f4;
            margin: 0;
            padding: 0;
        }
        nav {
            background: #25632f;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
            margin-top: 40px;
        }
        h2 {
            color: #25632f;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"] {
            background: #2f7a3e;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            margin-top: 20px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #25632f;
        }
    </style>
</head>
<body>
    <nav>
        <a href="homepage.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="deleted_history.php">Deleted Users</a>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <h2>Edit User Access</h2>
        <form method="POST">
            <label for="name">Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <label for="role">Role:</label>
            <select name="role" required>
                <option value="farmer" <?= $user['role'] == 'farmer' ? 'selected' : '' ?>>Farmer</option>
                <option value="worker" <?= $user['role'] == 'worker' ? 'selected' : '' ?>>Worker</option>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>

            <label for="location">Location:</label>
            <input type="text" name="location" value="<?= htmlspecialchars($user['location']) ?>" required>

            <input type="submit" value="Update User">
        </form>
    </div>
</body>
</html>
