<?php
include 'connection.php';
session_start();
$id = $_SESSION['id'];

$query = mysqli_query($db, "SELECT * FROM users WHERE user_id = '$id'") or die(mysqli_error($db));
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        body, h1, h2, p, input, button, table, tr, td {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }
    body {
        background-image: url('../foto/background.jpg');
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .container {
        background-color: #ffffff;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 1);
        max-width: 400px;
        width: 100%;
        text-align: center;
    }
    .container h1 {
        font-size: 32px;
        font-weight: bold;
        color: #000;
        margin-bottom: 20px;
    }
    .form-group {
        background-color: #ffffff;
        padding: 10px;
        border: 1px solid rgb(179, 6, 135);
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }
    .form-group label {
        width: 120px;
        text-align: left;
        font-size: 14px;
        margin-right: 10px;
    }
    .btn {
        text-decoration: none;
        background-color:rgb(236, 222, 17);
        padding: 10px;
        font-weight: bold;
        color: black;
        border-radius: 5px;
        display: flex;
        width: 6rem;
        justify-content: space-between;
        margin-bottom: 15px;
        text-align: center;
    }
    .bttn {
        text-decoration: none;
        background-color:rgb(221, 0, 0);
        padding: 10px;
        font-weight: bold;
        color: black;
        border-radius: 5px;
        width: 5rem;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
        text-align: center;
    }
    .logout {
        margin-top: 25px;
    }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Profile</h1>
        <div class="profile-display">
            <div class="form-group">
                <label>Username:</label>
                <p class="form-control-static"><?php echo htmlspecialchars($row['username']);?></p>
            </div>
            <div class="form-group">
                <label>Fullname:</label>
                <p class="form-control-static"><?php echo htmlspecialchars($row['full_name']); ?></p>
            </div>
            <div class="form-group">
                <label>Address:</label>
                <p class="form-control-static"><?php echo htmlspecialchars($row['address']); ?></p>
            </div>
            <div class="form-group">
                <label>Gender:</label>
                <p class="form-control-static"><?php echo htmlspecialchars($row['gender']); ?></p>
            </div>
            <div class="form-group">
                <label>Age:</label>
                <p class="form-control-static"><?php echo htmlspecialchars($row['age']); ?></p>
            </div>
            <div class="form-group">
                <label>Phone:</label>
                <p class="form-control-static"><?php echo htmlspecialchars($row['contact']); ?></p>
            </div>
            <div>
                <center><div><a href="editprofile.php" class="btn" >Edit Profile</a></div></center>
                <center><div><a href="../html/after_login.html" class="bttn" >Beranda</a></div></center>
                <div class="logout"><a href="logout.php" class="bttn" >Log out</a></div>
            </div>
        </div>
    </div>
</body>
</html>
