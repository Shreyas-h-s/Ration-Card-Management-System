<html>
<head>
<style>
body{
background-color:lightpink;
}
</style>
</head>
<body>
<center>
<?php
    $name = $_POST['name'];
    $dob = $_POST['DOB'];
    $fatherName = $_POST['FATHER_NAME'];
    $motherName = $_POST['MOTHER_NAME'];
    $gender = $_POST['GENDER'];
    $address = $_POST['ADDRESS'];
    $contactNo = $_POST['CONTACT_NO'];
    $area = $_POST['AREA'];
    $wardNo = $_POST['WARD_NO'];
    $status = "New";


	$con=mysqli_connect("localhost","root","","ss");
	mysqli_query($con, "update app set name='$name',dob='$dob',fatherName='$fatherName',motherName='$motherName',gender='$gender',address='$address',contactNo='$contactNo',area='$area',wardNo='$wardNo',id='$uniqueID' where id='$uniqueID'");

	echo"<br><br>  employee records updated successfully";
?>
<br><br>
<a href="html/admin.html">home</a>


</body>
</html>