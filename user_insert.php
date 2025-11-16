<?php 
include 'connection.php';
if (isset($_POST['ok'])) {
	$name=$_POST['username'];
	$em=$_POST['email'];
	$pass=$_POST['pasword'];

	$ins=mysqli_query($connect,"Insert into users(user_id,username,email,pasword) values('','$name','$em','$pass')");
	if ($ins==true) {
	header("location:user_login.php");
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
 		form{
 			background-color: grey;
 			height: 350px;
 			width: 550px;
 			margin-left: 300px;
 		}
 		button:hover{background-color: grey;
			color: wheat;

		}
		a{
			text-decoration: none;
		}
		input{
			height: 40px;
			width: 300px;
			border-radius: 3px;
		}
		button{
			height: 30px;
			width: 70px;
		}
 	</style>
 </head>
 <body>
 <form method="POST">
 	<center>
 		<b><h1>Sign Up Here</h1></b>
 		<input type="text" name="username" placeholder="Enter your username" required><br><br>
 		<input type="email" name="email" placeholder="Enter your email" required><br><br>
 	    <input type="password" name="pasword" placeholder="Enter your password" required><br><br>
 	    <button type="submit" name="ok">Sign Up</button>&nbsp;&nbsp;&nbsp;<button type="reset" name="cancel">No</button><br><br>
 	    <a href="user_login.php">Already you have account</a>
 	 </center>
 </form>
 </body>
 </html>