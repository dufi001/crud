<?php 	
include 'connection.php';
$id=$_GET['updateid'];
$sel=mysqli_query($connect,"select*from employees where id=$id");
$rows=mysqli_fetch_assoc($sel);
     
     $f=$rows['firstname'];
	$l=$rows['lastname'];
	$type=$rows['account_type'];
	$no=$rows['account_no'];
	$tel=$rows['telephone'];
     


if (isset($_POST['update'])) {
	$f=$_POST['firstname'];
	$l=$_POST['lastname'];
	$type=$_POST['accaunt_type'];
	$no=$_POST['accaunt_no'];
	$tel=$_POST['telephone'];
	$sql=mysqli_query($connect,"Update employees Set firstname='$f',lastname='$l',account_type='$type',account_no='$no',telephone='$tel' where id='$id'");
	if ($sql==true) {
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
 		form{
 			background-color: grey;
 			height: 400px;
 			width: 600px;
 			margin-left: 300px;
 		}
 	</style>
 </head>
 <body>
 <form method="POST">
 	<center>
 		<b><cite>Update here your details</cite></b><br><br>
 		<input type="text" name="firstname" value="<?php echo $f; ?>" placeholder="Update your firstname" required><br><br>
 		<input type="text" name="lastname" value="<?php echo $l; ?>" placeholder="Update your lastname" required><br><br>
 		<input type="text" name="accaunt_type" value="<?php echo $type; ?>" placeholder="Update your account_type" required><br><br>
 		<input type="number" name="accaunt_no" value="<?php echo $no; ?>" placeholder="Update your account_no" required><br><br>
 		<input type="telephone" name="telephone" value="<?php echo $tel; ?>" placeholder="Update your telephone" required><br><br>
 		<button type="submit" name="update">update</button>&nbsp;&nbsp;&nbsp;<button type="reset" name="cancel">Cancel</button>
 	</center>
 </form>
 </body>
 </html>