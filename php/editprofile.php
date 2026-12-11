<!DOCTYPE html>
<html lang="en-US">
  <head>
  <title>Edit Profile</title>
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
    .profile-input-field {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 1);
        max-width: 400px;
        width: 100%;
        text-align: center;
    }
    .profile-input-field h1 {
        font-size: 32px;
        font-weight: bold;
        color: #000;
        margin-bottom: 20px;
    }
    .form-group {
        width: 100%;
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
    
    input[type="text"],
    input[type="number"],
    select {
        flex-grow: 1;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }
    button[type="submit"] {
      margin-right: 10px;
      text-align: right;
      background-color: darkorchid;
    }
  </style>
  </head>
  <?php
  include 'connection.php';
  session_start();
$id=$_SESSION['id'];
$query=mysqli_query($db,"SELECT * FROM users where user_id='$id'")or die(mysqli_error($db));
$row=mysqli_fetch_array($query);
  ?>
  
<div class="profile-input-field">
<h1>User Profile</h1>
        <form method="post" action="#" >
          <div class="form-group">
            <label>Fullname :</label>
            <input type="text" class="form-control" name="fname" placeholder="Enter your Fullname" value="<?php echo $row['full_name']; ?>" required />
          </div>
          <div class="form-group">
            <label>Phone :</label>
            <input type="number" class="form-control" name="contact"  placeholder="Enter your phone" required value="<?php echo $row['contact']; ?>" />
          </div>
          <div class="form-group">
            <label>Age :</label>
            <input type="number" class="form-control" name="age"  placeholder="Enter your Age" value="<?php echo $row['age']; ?>">
          </div>
          <div class="form-group">
            <label for="gender">Gender :</label>
            <select class="form-control" name="gender" id="gender">
                <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if($row['gender'] == 'Other') echo 'selected'; ?>>Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Address :</label>
            <input type="text" class="form-control" name="address" required placeholder="Enter your Address" value="<?php echo $row['address']; ?>"></textarea>
          </div>
          <div class="form-group">
          <center>
             <a href="profile.php">Kembali</a>
           </center>
            <button name="submit">Submit</button>
          </div>
        </form>
      </div>
      </html>
      <?php
      if(isset($_POST['submit'])){
        $fullname = $_POST['fname'];
        $gender = $_POST['gender'];
        $age = $_POST['age'];
        $address = $_POST['address'];
        $contact = $_POST['contact'];
      $query = "UPDATE users SET full_name = '$fullname',
                      gender = '$gender', age = $age, address = '$address', contact = '$contact'
                      WHERE user_id = '$id'";
                    $result = mysqli_query($db, $query) or die(mysqli_error($db));
                    ?>
                     <script type="text/javascript">
            alert("Update Successfull.");
            window.location = "profile.php";
        </script>
        <?php
             }               
?>