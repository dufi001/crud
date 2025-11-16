<?php
session_start();
require "connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = htmlspecialchars($_POST['username']);
    $pasword = $_POST['pasword'];

    // Fetch user info
    $stmt = $connect->prepare("SELECT user_id, pasword FROM users WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $stmt->bind_result($id, $paswordFromDB);
        $stmt->fetch();

        // Compare password directly
        if ($pasword === $paswordFromDB) {

            // Create session
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;

            // Remember me cookie
            if (isset($_POST['remember'])) {
                setcookie("user", $username, time() + (86400 * 30), "/");
            }

            header("Location: emp_retrieve.php");
            exit();
        } 
        else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <style type="text/css">
    	a{
    		text-decoration: none;
    	}
    	input{
    		margin-top: 10px;
    		height: 30px;
    	}
    	button{
    		height: 50px;
    		width: 70px;
    	}
    	form{width: 400px;
    		height: 400px;
    		border-radius:2px ;

    		text-align: center;
    		background-color: grey;
    	}
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <center><h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" value="<?= isset($_COOKIE['user']) ? $_COOKIE['user'] : '' ?>" placeholder="Username" required><br><br>
        <input type="password" name="pasword" placeholder="Password" required><br><br>	

        <label>
            <input type="checkbox" name="remember"> Remember Me
        </label><br><br>

        <button class="btn" name="login">Login</button>
        <div class="link"><br>
             <a href="user_insert.php">If you don't have account.</a>
        </div>
    </form>
</center>
</div>
</body>
</html>




