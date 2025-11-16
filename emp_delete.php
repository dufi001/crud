<?php 
include 'connection.php';
$id=$_GET['deleteid'];
$del=mysqli_query($connect,"Delete from employees where id='$id'");
if ($del) {
	header("location:emp_retrieve.php");
}




 ?>