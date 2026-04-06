<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
            max-width: 1000px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #e6f2e6;
        }
        .btn {
            background: #2f7a3e;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            margin: 0 5px;
        }
        .btn:hover {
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
        <h2>Admin Dashboard – Manage Users</h2>
        <table>
            <tr>
                <th>Serial</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
            <?php
            $serial = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>$serial</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['role']}</td>
                    <td>{$row['location']}</td>
                    <td>
                        <a href='edit_user.php?id={$row['user_id']}' class='btn'>Edit</a>
                        <a href='delete_user.php?id={$row['user_id']}' class='btn' onclick=\"return confirm('Are you sure you want to delete this user?')\">Delete</a>
                    </td>
                </tr>";
                $serial++;
            }
            ?>
        </table>
    </div>
</body>
</html>
