<html>
<body>
<center>
<?php
   $N=$_POST['name'];
   $R=$_POST['dob'];
   $D=$_POST['father_name'];
   $S=$_POST['mother_name'];
   $G=$_POST['gender'];
   $A=$_POST['address'];
   $C=$_POST['contact_no'];
   $E=$_POST['area'];
   $W=$_POST['ward_no'];
   $I=$_POST['id'];
	
	$con=mysqli_connect("localhost","root","","ration");
	mysqli_query($con, "insert into ration values('$N','$R','$D','$S','$R','$A','$C','$E','$W','$I')");
	echo "<br> NEW USER RECORDS ADDDED SUCCESSFULLY...";
?>
<BR><BR>

<a href="html/main.html">HOME</a><br><br>
<a href="database connectivity.php">DISPLAY RECORDS</a><br><br>

</center>
</body>
</html>