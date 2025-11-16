<?php 
include 'connection.php';
if (isset($_POST['submit'])) {
	$f=$_POST['firstname'];
	$l=$_POST['lastname'];
	$type=$_POST['account_type'];
	$no=$_POST['account_no'];
	$tel=$_POST['telephone'];
	$query=mysqli_query($connect,"INSERT INTO employees(id,firstname,lastname,account_type,account_no,telephone) VALUES('','$f','$l','$type','$no','$tel')");
if ($query==true) {
	header("location:emp_retrieve.php");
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
 		form{background-color: lightskyblue;
 			margin-left: 30px;
 			height: 450px;
 			border-radius: 2px;
 			width: 600px;
 		}
 		input{margin-top: 20px;
 			margin-left: 80px;
 			text-align: center;
 			height: 30px;
 			width: 400px;
 			border-radius: 3px;

 		}
 		button:hover{background-color: white;
 			color: black;

 		}
 		a{
 			text-decoration: none;
 		}
 		button{margin-left: 80px;
 			height: 30px;
 			width: 70px;
 		}
 	</style>
 </head>
 <h2><b>FILL REQUIRED DETAILS HERE IN ORDER TO GET EMPLOYEE MONTHLY SALARY. </b></h2>
 <body>
 <form method="POST">
 	
 		
 		<input type="text" name="firstname" placeholder="Enter your firstname" required><br><br>
 		<input type="text" name="lastname" placeholder="Enter your lastname" required><br><br>
 		<input type="text" name="account_type" placeholder="Enter your Account type" required><br><br>
 		<input type="number" name="account_no" placeholder="Enter your Account number" required><br><br>
 		<input type="telephone" name="telephone" placeholder="Enter your telephone number" required><br><br>
 		<button type="submit" name="submit">Continue</button>&nbsp;&nbsp;<button type="reset" name="no"><a href="user_login.php">No</a></button>

 	
 </form>
 </body>
 </html>