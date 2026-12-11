<!DOCTYPE html>
<html lang="en-US">
  <head>
  <title>Register</title>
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
    .reg-input-field {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 1);
        max-width: 400px;
        width: 100%;
        text-align: center;
    }
    .reg-input-field h1 {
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
    
  </style>
  </head>
  
<div class="reg-input-field">
<h1>Register</h1>
        <h3>Please Fill-out All Fields</h3>
        <form method="post" action="#" >
          <div class="form-group">
            <label>Fullname</label>
            <input type="text" class="form-control" name="fname" style="width:20em;" placeholder="Enter your Fullname" required />
          </div>
          <div class="form-group">
            <label>Age</label>
            <input type="number" class="form-control" name="age" style="width:20em;" placeholder="Enter your Age">
          </div>
          <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" name="gender" id="gender" style="width:20em;">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="number" class="form-control" name="contact" style="width:20em;" placeholder="Enter your Phone number">
          </div>
          <div class="form-group">
            <label>Address</label>
            <input type="text" class="form-control" name="address" style="width:20em;" required placeholder="Enter your Address"></textarea>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" name="user" style="width:20em;" placeholder="Enter your Username">
          </div><div class="form-group">
            <label>Password</label>
            <input type="Password" class="form-control" name="pass" style="width:20em;" required  placeholder="Enter your Password">
          </div>
          <div class="form-group">
          <label>
             <a href="login.php">LogIn</a>
           </label>
            <input type="submit" name="submit" class="btn btn-primary submitBtn" style="width:20em; margin:0;" /><br><br>
          </div>
        </form>
      </div>
      </html>
      <?php
      include 'connection.php';
if(isset($_POST['submit'])){
$fname = $_POST['fname'];
$age = $_POST['age'];
$address = $_POST['address'];
$contact = $_POST['contact'];
$user = $_POST['user'];
$pass = $_POST['pass'];
$gender = $_POST['gender'];



  $query = "INSERT INTO users
                (username, password, full_name,age,address, contact, gender)
                VALUES ('".$user."','".$pass."','".$fname."','".$age."','".$address."','".$contact."','".$gender."')";
                mysqli_query($db,$query)or die ('Error in updating Database');
                ?>
                <script type="text/javascript">
            alert("Successfull Added.");
            window.location = "login.php";
        </script>
                <?php
}
      ?>