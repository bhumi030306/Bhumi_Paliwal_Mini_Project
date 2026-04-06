<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $phone = $_POST['phone'];
    $land_size = $_POST['land_size'];
    $crop_type = $_POST['crop_type'];

    $query = "UPDATE users SET location='$location', phone='$phone', land_size='$land_size', crop_type='$crop_type' WHERE user_id='$user_id'";
    mysqli_query($conn, $query);
    header("Location: farmer_dashboard.php");
    exit();
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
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
        input[type="text"] {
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
        <a href="farmer_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <h2>Update Your Profile</h2>
        <form method="POST">
            <label for="location">Location:</label>
            <input type="text" name="location" value="<?= htmlspecialchars($user['location']) ?>" required>

            <label for="phone">Phone:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">

            <label for="land_size">Land Size (acres):</label>
            <input type="text" name="land_size" value="<?= htmlspecialchars($user['land_size']) ?>">

            <label for="crop_type">Crop Type:</label>
            <input type="text" name="crop_type" value="<?= htmlspecialchars($user['crop_type']) ?>">

            <input type="submit" value="Update">
        </form>
    </div>
</body>
</html>
