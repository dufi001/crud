<?php  

session_start();
include 'connection.php'; 

if (isset($_POST['login'])) {
    $user=$_POST['username'];
    $email = $_POST['email'];
    $pass  = $_POST['pasword'];

    // Check user
    $query = mysqli_query($connect,"SELECT * FROM signup WHERE username='$user' AND email='$email' AND pasword='$pass'");


        $_SESSION['username']=$user;
        $_SESSION['email']   = $email;
        $_SESSION['pasword'] = $pass;
        header("location: emp_home.php");
        if ($query==true) {
            header("location:emp_home.php");
        
    }
        
else {
        // User not found
        echo "<script>alert('Invalid credentials! Please try again.')</script>";
    
}}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Login</title>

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

        .login-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1c1e21;
        }

        .login-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-box input {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #dddfe2;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #1877f2;
            color: white;
            border: none;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #1c1e21;
        }

        .signup-link a {
            font-weight: bold;
            color: #000;
            text-decoration: none;
        }

        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
            text-align: center;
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
        <marquee><p class="login-title">Login to Facebook</p></marquee>

        <form method="POST" class="login-box">
             <input type="text" name="username" placeholder="username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="pasword" placeholder="Password" required>

            <button class="login-btn" name="login">Login</button>

            <?php 
            if (isset($error)) {
                echo "<p class='error'>$error</p>";
            }
            ?>
        </form>

        <p class="signup-link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </p>
    </div>

</div>

</body>
</html>
