<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("connection.php");
echo "PHP is working!";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>PHP CRUD Operations</title>
</head>
<body>
    <div class="container">
        <form action="#" method="POST">
        <div class="title">
            Join the Resistance
        </div>
        <div class="form">
            <div class="input_field">
                <label>First Name</label>
                <input type="text" class="input" name="fname" required>
            </div>
            <div class="input_field">
                <label>Last Name</label>
                <input type="text" class="input" name="lname" required>
            </div>
            <div class="input_field">
                <label>Password</label>
                <input type="password" class="input" name="password" required>
            </div>
            <div class="input_field">
                <label>Confirm Password</label>
                <input type="password" class="input" name="conpassword" required>
            </div>
            <div class="input_field">
                <label>Gender</label>
                <div class="custom_select">
                <select name="gender" required>
                    <option value="Not selected">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                </div>
            </div>
            <div class="input_field">
                <label>Email</label>
                <input type="text" class="input" name="email" required>
            </div>
            <div class="input_field">
                <label>Phone</label>
                <input type="text" class="input" name="phone" required>
            </div>
            <div class="input_field">
                <label>Address</label>
                <textarea class="textarea" name="address" required></textarea>
            </div>
            <div class="input_field terms">
                <label class="check">
                    <input type="checkbox">
                    <span class="checkmark"></span>
                </label>
                <p>I agree to the terms and conditions</p>
            </div>
            <div class="input_field">
                <input type="submit" value="Register" class="btn" name="register">
            </div>
        </div>
        </form>
    </div>
</body>
</html>

<?php
    if($_POST['register'])
    {
        $fname =$_POST['fname'];
        $lname =$_POST['lname'];
        $pwd   =$_POST['password'];
        $cpwd  =$_POST['conpassword'];
        $gender=$_POST['gender'];
        $email =$_POST['email'];
        $phone =$_POST['phone'];
        $address=$_POST['address'];

        if($fname != "" && $lname != "" && $pwd != "" && $cpwd != "" && $gender != "" && $email != "" &&  $phone != "" && $address != "")
        {
        $query = "INSERT INTO form (fname, lname, password, conpassword, gender, email, phone, address)
          VALUES ('$fname', '$lname', '$pwd', '$cpwd', '$gender', '$email', '$phone', '$address')";

        $data = mysqli_query($conn, $query);

        if($data)
        {
            echo "Data inserted into Database";
        }
        else{
            echo "Failed";
        }
        }
        else
        {
        echo "<script>alert('Fill the Form');</script>";
        }
    }
?>
