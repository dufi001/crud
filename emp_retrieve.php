<?php 
session_start();
if (!isset($_SESSION['username'])) {
    header("location:emp_home.php");
    exit();
}
include 'connection.php';

$sel=mysqli_query($connect,"select * from employees");


 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title></title>
    <style type="text/css">
        body{
            background-color: grey;
        }
        a{
            text-decoration:none; none;
        }
        a:hover{
            background-color: white;
            color: grey;

        }
    </style>
 </head>
 <body>
 <form method="POST">
 	<center>
             <b>TABLE OF EMPLOYEES'S DETAILS</b>
 		<table border="1" cellpadding="8" cellspacing="0">
 			<tr><th>EMPLOYEE</th>
 			<th>FIRSTNAME</th>
 			<th>LASTNAME</th>
 			<th>ACCOUNT TYPE</th>
 			<th>ACCOUNT NO</th>
 			<th>TELEPHONE</th>
 			<th>Update/Delete User</th>


 			<?php 
             if (mysqli_num_rows($sel)>0) {
             	while ($rows=mysqli_fetch_assoc($sel)) {
             		$id=$rows['id'];
             		echo "<tr>
             		       <td>".$rows['id']."</td>
                          <td>".$rows['firstname']."</td>
                          <td>".$rows['lastname']."</td>
                          <td>".$rows['account_type']."</td>
                          <td>".$rows['account_no']."</td>
                          <td>".$rows['telephone']."</td>
                          <td><button><a href='emp_update.php? updateid=$id'>Update</a></button><button><a href='emp_delete.php? deleteid=$id'>Delete</a></button>









             		</tr>";
             		
             	}
             }





 			 ?>
 			</tr>
 		</table>

        <a href="emp_insert.php">Register New Employee.</a>&nbsp;&nbsp;<a href="user_logout.php">Logout</a>
 	</center>
 </form>
 </body>
 </html>