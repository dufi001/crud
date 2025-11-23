<?php 
include 'connection.php';
if (isset($_POST['sign'])) {
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $birth=$_POST['birth'];
    $gender=$_POST['gender'];
    $user=$_POST['username'];
    $email=$_POST['email'];
    $pass=$_POST['pasword'];


    $insert=mysqli_query($connect,"INSERT INTO signup(id,fname,lname,birth,gender,username,email,pasword) values('','$fname','$lname','$birth','$gender','$user','$email','$pass')");
    if ($insert==true) {
    header("location:fb_login.php");
    }
    
}
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Sign Up</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f0f2f5;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .left {
            margin-right: 80px;
        }

        .logo {
            color: #1877f2;
            font-size: 56px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 24px;
            color: #1c1e21;
            max-width: 350px;
        }

        .right {
            width: 350px;
        }

        .signup-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1c1e21;
        }

        .signup-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .signup-box input {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #dddfe2;
        }

        .signup-btn {
            width: 100%;
            padding: 14px;
            background: #42b72a;
            color: white;
            border: none;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .create-page {
            text-align: center;
            margin-top: 20px;
            color: #1c1e21;
        }

        .create-page a {
            font-weight: bold;
            color: #000;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="left">
            <h1 class="logo">facebook</h1>
            <p class="subtitle">
                Connect with friends and the world around you on Facebook.
            </p>
        </div>

        <div class="right">

           <marquee> <p class="signup-title">Sign Up With Facebook Together</p></marquee>

            <form method="POST" class="signup-box">

                <input type="text" name="fname" placeholder="Firstname" required>
                <input type="text" name="lname" placeholder="Lastname" required>

                <!-- Date of Birth field added here -->
                <input type="date" name="birth" placeholder="Date of Birth" required>
                Gender         
  <select name="gender">
    <option value="" disabled selected>Select Gender</option>
    <option value="male">Male</option>
    <option value="female">Female</option>
    <option value="unknown">Unknown</option>
</select>



                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="pasword" placeholder="Password" required>

                <button class="signup-btn" name="sign">Sign Up</button><br><br><br>
                <button class="signup-btn" type="reset" name="">No</button>

            </form>

            <p class="create-page">
                <a href="#">Create a Page</a> for a celebrity, brand or business.
            </p>

        </div>

    </div>

</body>
</html>
